<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaporanRequest;
use App\Models\AuditLog;
use App\Models\Laporan;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    public function metode()
    {
        return view('laporan.create', ['metode' => session('laporan.metode', 'kontak')]);
    }

    public function simpanMetode(Request $request)
    {
        $data = $request->validate([
            'metode' => ['required', Rule::in(['kontak', 'anonim'])],
        ]);

        session(['laporan.metode' => $data['metode']]);

        if ($data['metode'] === 'anonim') {
            session()->forget('laporan.kontak');
            return redirect()->route('laporan.rincian');
        }

        return redirect()->route('laporan.kontak');
    }

    public function kontak()
    {
        if (session('laporan.metode') !== 'kontak') {
            return redirect()->route('laporan.create');
        }

        return view('laporan.kontak', ['kontak' => session('laporan.kontak', [])]);
    }

    public function simpanKontak(Request $request)
    {
        if (session('laporan.metode') !== 'kontak') {
            return redirect()->route('laporan.create');
        }

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'email' => ['nullable', 'email', 'max:150'],
        ], [
            'telepon.regex' => 'Nomor telepon tidak valid. Gunakan angka, contoh: 081234567890.',
        ], [
            'nama' => 'nama pelapor',
            'telepon' => 'nomor WhatsApp / telepon',
        ]);

        session(['laporan.kontak' => $data]);

        return redirect()->route('laporan.rincian');
    }

    public function rincian()
    {
        if ($redirect = $this->pastikanLangkah()) {
            return $redirect;
        }

        return view('laporan.detail', ['metode' => session('laporan.metode')]);
    }

    public function store(StoreLaporanRequest $request)
    {
        if ($redirect = $this->pastikanLangkah()) {
            return $redirect;
        }

        $data = $request->validated();
        $anonim = session('laporan.metode') === 'anonim';
        $kontak = $anonim ? [] : session('laporan.kontak', []);
        $pin = Laporan::buatPin();

        $laporan = DB::transaction(function () use ($request, $data, $anonim, $kontak, $pin) {
            $laporan = new Laporan([
                'is_anonim' => $anonim,
                'kontak_nama' => $kontak['nama'] ?? null,
                'kontak_telepon' => $kontak['telepon'] ?? null,
                'kontak_email' => $kontak['email'] ?? null,
                'kategori' => $data['kategori'],
                'subjek' => $data['subjek'],
                'kronologi' => $data['kronologi'],
                'tanggal_kejadian' => $data['tanggal_kejadian'] ?? null,
                'consent_at' => now(),
            ]);

            $laporan->ticket_id = Laporan::buatTicketId();
            $laporan->pin_hash = Hash::make($pin);
            $laporan->status = 'diterima';
            $laporan->save();

            foreach ($request->file('bukti', []) as $berkas) {
                $path = "bukti/{$laporan->id}/" . Str::uuid() . '.enc';

                Storage::disk('local')->put($path, Crypt::encryptString($berkas->get()));

                $laporan->bukti()->create([
                    'path' => $path,
                    'nama_asli' => Str::limit($berkas->getClientOriginalName(), 200, ''),
                    'mime' => $berkas->getMimeType(),
                    'ukuran' => $berkas->getSize(),
                ]);
            }

            RiwayatStatus::create([
                'laporan_id' => $laporan->id,
                'status_dari' => null,
                'status_ke' => 'diterima',
                'keterangan' => 'Laporan diterima oleh sistem.',
            ]);

            AuditLog::catat('laporan_dibuat', $laporan->id);

            return $laporan;
        });

        session()->forget(['laporan.metode', 'laporan.kontak']);

        return redirect()->route('laporan.konfirmasi')->with('tiket', [
            'ticket_id' => $laporan->ticket_id,
            'pin' => $pin,
        ]);
    }

    public function konfirmasi()
    {
        $tiket = session('tiket');

        if (!$tiket) {
            return redirect()->route('home');
        }

        return response()
            ->view('laporan.konfirmasi', compact('tiket'))
            ->header('Cache-Control', 'no-store');
    }

    private function pastikanLangkah()
    {
        $metode = session('laporan.metode');

        if (!$metode) {
            return redirect()->route('laporan.create');
        }

        if ($metode === 'kontak' && !session('laporan.kontak')) {
            return redirect()->route('laporan.kontak');
        }

        return null;
    }
}