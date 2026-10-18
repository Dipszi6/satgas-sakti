<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(Laporan::STATUS)],
            'kategori' => ['nullable', Rule::in(config('satgas.kategori'))],
        ]);

        $laporan = Laporan::filter($filter)
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('petugas.laporan.index', compact('laporan', 'filter'));
    }
}