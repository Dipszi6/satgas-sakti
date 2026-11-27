<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StatistikController extends Controller
{
    public const WARNA_STATUS = [
        'diterima'         => '#17665E',
        'perlu_dilengkapi' => '#E9B44C',
        'terverifikasi'    => '#5BB8A8',
        'investigasi'      => '#7C8FD9',
        'tindak_lanjut'    => '#C28FD6',
        'selesai'          => '#9FB3AE',
    ];

    public function index(Request $request)
    {
        $data = $request->validate(['hari' => ['nullable', Rule::in([7, 14, 30])]]);
        $hari = (int) ($data['hari'] ?? 14);

        $mulai   = now()->subDays($hari - 1)->startOfDay();
        $perHari = Laporan::where('created_at', '>=', $mulai)
            ->selectRaw('DATE(created_at) as tgl, COUNT(*) as n')
            ->groupBy('tgl')
            ->pluck('n', 'tgl');

        $seri = collect(range(0, $hari - 1))->map(function ($i) use ($mulai, $perHari) {
            $t = $mulai->copy()->addDays($i);

            return [
                'label'   => $t->format('d/m'),
                'tanggal' => $t->translatedFormat('d M'),
                'jumlah'  => (int) ($perHari[$t->toDateString()] ?? 0),
            ];
        });
        $maks     = max(1, (int) $seri->max('jumlah'));
        $totalSeri = (int) $seri->sum('jumlah');

        $status = Laporan::selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');
        $total  = (int) $status->sum();

        $potongan = [];
        $legenda  = [];
        $kum      = 0;

        foreach (Laporan::STATUS as $s) {
            $n = (int) ($status[$s] ?? 0);
            $legenda[] = [
                'label' => Laporan::LABEL_PETUGAS[$s],
                'warna' => self::WARNA_STATUS[$s],
                'jumlah' => $n,
                'persen' => $total ? round($n / $total * 100) : 0,
            ];

            if ($n > 0) {
                $awal = $kum / $total * 100;
                $kum += $n;
                $akhir = $kum / $total * 100;
                $potongan[] = self::WARNA_STATUS[$s] . ' ' . round($awal, 2) . '% ' . round($akhir, 2) . '%';
            }
        }

        $gradien = $total ? 'conic-gradient(' . implode(', ', $potongan) . ')' : 'conic-gradient(#e6ecea 0% 100%)';

        return view('ketua.statistik', compact('hari', 'seri', 'maks', 'totalSeri', 'legenda', 'gradien', 'total'));
    }
}
