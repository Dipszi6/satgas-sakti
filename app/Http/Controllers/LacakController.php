<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LacakController extends Controller
{
    private const MAKS_PERCOBAAN = 5;
    private const KUNCI_DETIK = 900;
    private const SESI_MENIT = 30;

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
        $akses = session('laporan_akses');

        if (!$akses || $akses['sampai'] < now()->timestamp) {
            session()->forget('laporan_akses');

            return redirect()->route('laporan.lacak')->withErrors([
                'ticket_id' => 'Sesi pelacakan berakhir. Masukkan kembali Ticket ID dan PIN.',
            ]);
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
}