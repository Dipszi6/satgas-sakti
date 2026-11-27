<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PemantauanController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q'       => ['nullable', 'string', 'max:100'],
            'status'  => ['nullable', Rule::in(Laporan::STATUS)],
            'tanggal' => ['nullable', Rule::in(['hari_ini', '7_hari', '30_hari'])],
        ]);

        $laporan = Laporan::filter($filter)
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('ketua.pemantauan.index', [
            'stat'    => Laporan::ringkasan(),
            'laporan' => $laporan,
            'filter'  => $filter,
        ]);
    }

    public function show(Laporan $laporan)
    {
        $laporan->load(['riwayat.user', 'petugas'])->loadCount(['bukti', 'caseNotes', 'pesan']);

        $sudahDicatat = AuditLog::where('aksi', 'laporan_ditinjau')
            ->where('laporan_id', $laporan->id)
            ->where('user_id', auth()->id())
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();

        if (! $sudahDicatat) {
            AuditLog::catat('laporan_ditinjau', $laporan->id);
        }

        return view('ketua.pemantauan.show', compact('laporan'));
    }
}
