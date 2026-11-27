<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q'        => ['nullable', 'string', 'max:100'],
            'tanggal'  => ['nullable', Rule::in(['hari_ini', '7_hari', '30_hari'])],
            'jenis'    => ['nullable', Rule::in(array_keys(AuditLog::KELOMPOK))],
            'pengguna' => ['nullable', 'integer'],
        ]);

        $log = AuditLog::with(['user:id,name', 'laporan:id'])
            ->filter($filter)
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $pengguna = User::orderBy('name')->get(['id', 'name']);

        return view('ketua.riwayat', compact('log', 'filter', 'pengguna'));
    }
}
