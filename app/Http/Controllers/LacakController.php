<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Laporan;
use App\Models\PesanLaporan;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LacakController extends Controller
{
    private const MAKS_PERCOBAAN = 5;
    private const KUNCI_DETIK = 900;
    private const SESI_MENIT = 30;
    private const MAKS_BUKTI = 10;

    public function form()
    {
        return view('laporan.lacak');
    }

    public function cek(Request $request)
    {
        $data = $request->validate([
            'ticket_id' => ['required', 'string', 'max:30'],
            'pin' => ['required', 'digits:6'],
        ], [
            'pin.digits' => 'PIN pelacakan terdiri dari 6 angka.',
        ], [
            'ticket_id' => 'Ticket ID',
            'pin' => 'PIN pelacakan',
        ]);

        $ticket = Str::upper(trim($data['ticket_id']));
        $kunci = 'lacak:' . sha1($ticket);

        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_PERCOBAAN)) {
            $menit = (int) ceil(RateLimiter::availableIn($kunci) / 60);

            return back()
                ->withErrors(['ticket_id' => "Terlalu banyak percobaan. Coba lagi dalam {$menit} menit."])
                ->withInput($request->only('ticket_id'));
        }

        $laporan = Laporan::where('ticket_id', $ticket)->first();

        $hash = $laporan?->pin_hash ?? Hash::make(Str::random(12));
        $valid = Hash::check($data['pin'], $hash) && $laporan !== null;

        if (!$valid) {
            RateLimiter::hit($kunci, self::KUNCI_DETIK);

            return back()
                ->withErrors(['ticket_id' => 'Ticket ID atau PIN tidak sesuai.'])
                ->withInput($request->only('ticket_id'));
        }

        RateLimiter::clear($kunci);
        $request->session()->regenerate();
        session([
            'laporan_akses' => [
                'id' => $laporan->id,
                'sampai' => now()->addMinutes(self::SESI_MENIT)->timestamp,
            ]
        ]);

        return redirect()->route('laporan.status');
    }

    public function status()
    {
        $akses = $this->akses();

        if (!$akses) {
            return $this->sesiBerakhir();
        }

        $laporan = Laporan::with('riwayat')->findOrFail($akses['id']);

        $infoPetugas = $laporan->pesan()
            ->where('pengirim', 'petugas')
            ->reorder('created_at', 'desc')
            ->first();

        return response()
            ->view('laporan.status', compact('laporan', 'infoPetugas'))
            ->header('Cache-Control', 'no-store');
    }

    public function lengkapi(Request $request)
    {
        $akses = $this->akses();

        if (!$akses) {
            return $this->sesiBerakhir();
        }

        $request->validateWithBag('lengkapi', [
            'pesan' => ['nullable', 'string', 'max:2000', 'required_without:bukti'],
            'bukti' => ['nullable', 'array', 'max:5', 'required_without:pesan'],
            'bukti.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'pesan.required_without' => 'Isi informasi tambahan atau lampirkan berkas.',
            'bukti.required_without' => 'Isi informasi tambahan atau lampirkan berkas.',
            'bukti.*.mimes' => 'Berkas harus berformat JPG, PNG, atau PDF.',
            'bukti.*.max' => 'Ukuran tiap berkas maksimal 5 MB.',
        ]);

        $hasil = DB::transaction(function () use ($akses, $request) {
            $laporan = Laporan::lockForUpdate()->find($akses['id']);

            if (!$laporan || $laporan->status !== 'perlu_dilengkapi') {
                return 'status';
            }

            $berkas = $request->file('bukti', []);

            if ($laporan->bukti()->count() + count($berkas) > self::MAKS_BUKTI) {
                return 'batas';
            }

            if ($request->filled('pesan')) {
                PesanLaporan::create([
                    'laporan_id' => $laporan->id,
                    'pengirim' => 'pelapor',
                    'user_id' => null,
                    'isi' => $request->input('pesan'),
                ]);
            }

            if ($berkas) {
                $laporan->simpanBukti($berkas);
            }

            $laporan->status = 'diterima';
            $laporan->save();

            RiwayatStatus::create([
                'laporan_id' => $laporan->id,
                'status_dari' => 'perlu_dilengkapi',
                'status_ke' => 'diterima',
                'user_id' => null,
                'keterangan' => 'Pelapor melengkapi informasi.',
            ]);

            AuditLog::catat('pelapor_melengkapi', $laporan->id);

            return 'ok';
        });

        if ($hasil === 'status') {
            return redirect()->route('laporan.status')->withErrors(
                ['lengkapi' => 'Laporan Anda saat ini tidak sedang meminta kelengkapan informasi.'],
                'lengkapi'
            );
        }

        if ($hasil === 'batas') {
            return redirect()->route('laporan.status')->withErrors(
                ['lengkapi' => 'Jumlah berkas bukti untuk laporan ini sudah mencapai batas maksimal.'],
                'lengkapi'
            );
        }

        return redirect()->route('laporan.status')
            ->with('sukses', 'Informasi tambahan berhasil dikirim. Petugas akan memeriksanya kembali.');
    }

    private function akses(): ?array
    {
        $akses = session('laporan_akses');

        return ($akses && $akses['sampai'] >= now()->timestamp) ? $akses : null;
    }

    private function sesiBerakhir()
    {
        session()->forget('laporan_akses');

        return redirect()->route('laporan.lacak')->withErrors([
            'ticket_id' => 'Sesi pelacakan berakhir. Masukkan kembali Ticket ID dan PIN.',
        ]);
    }
}