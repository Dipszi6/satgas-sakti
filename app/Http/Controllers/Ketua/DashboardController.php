<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public const PERIODE = [
        'bulan_ini' => 'Bulan ini',
        '30_hari'   => '30 hari terakhir',
        'tahun_ini' => 'Tahun ini',
        'semua'     => 'Semua waktu',
    ];

    public function index(Request $request)
    {
        $filter = $request->validate([
            'q'        => ['nullable', 'string', 'max:100'],
            'status'   => ['nullable', Rule::in(Laporan::STATUS)],
            'petugas'  => ['nullable', 'integer'],
            'kategori' => ['nullable', Rule::in(config('satgas.kategori'))],
            'periode'  => ['nullable', Rule::in(array_keys(self::PERIODE))],
        ]);

        $periode = $filter['periode'] ?? 'bulan_ini';
        $dari = match ($periode) {
            'bulan_ini' => now()->startOfMonth(),
            '30_hari'   => now()->subDays(30)->startOfDay(),
            'tahun_ini' => now()->startOfYear(),
            default     => null,
        };

        $perKategori = Laporan::query()
            ->when($dari, fn($q, $d) => $q->where('created_at', '>=', $d))
            ->selectRaw('kategori, COUNT(*) as jumlah')
            ->groupBy('kategori')
            ->orderByDesc('jumlah')
            ->get();

        $batang = $perKategori->take(4)
            ->map(fn($r) => ['label' => $r->kategori, 'jumlah' => (int) $r->jumlah])
            ->values();

        $lainnya = (int) $perKategori->slice(4)->sum('jumlah');
        if ($lainnya > 0) {
            $batang->push(['label' => 'Lainnya', 'jumlah' => $lainnya]);
        }
        $maks = max(1, (int) ($batang->max('jumlah') ?? 1));

        $aktivitas = AuditLog::with(['user:id,name', 'laporan:id'])
            ->whereIn('aksi', ['status_diubah', 'laporan_dibuat', 'pelapor_melengkapi'])
            ->orderByDesc('id')
            ->take(4)
            ->get();

        $laporan = Laporan::with('petugas:id,name')
            ->filter($filter)
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        $petugas = User::where('role', 'petugas')->orderBy('name')->get(['id', 'name']);

        return view('ketua.dashboard', [
            'stat'      => Laporan::ringkasan(),
            'batang'    => $batang,
            'maks'      => $maks,
            'periode'   => $periode,
            'periodes'  => self::PERIODE,
            'aktivitas' => $aktivitas,
            'laporan'   => $laporan,
            'petugas'   => $petugas,
            'filter'    => $filter,
        ]);
    }
}
