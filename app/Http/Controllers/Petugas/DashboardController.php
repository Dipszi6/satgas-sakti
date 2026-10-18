<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(Laporan::STATUS)],
            'kategori' => ['nullable', Rule::in(config('satgas.kategori'))],
            'tanggal' => ['nullable', Rule::in(['hari_ini', '7_hari', '30_hari'])],
        ]);

        $stat = [
            'total' => Laporan::count(),
            'baru' => Laporan::where('status', 'diterima')->count(),
            'diproses' => Laporan::whereIn('status', ['perlu_dilengkapi', 'terverifikasi', 'investigasi', 'tindak_lanjut'])->count(),
            'selesai' => Laporan::where('status', 'selesai')->count(),
        ];

        $laporan = Laporan::filter($filter)
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        return view('petugas.dashboard', compact('stat', 'laporan', 'filter'));
    }
}