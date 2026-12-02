<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PetugasController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q'      => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif'])],
            'edit'   => ['nullable', 'integer'],
        ]);

        $petugas = User::where('role', 'petugas')
            ->withCount('laporanDitangani')
            ->when($filter['q'] ?? null, function ($q, $cari) {
                $like = '%' . addcslashes(trim($cari), '%_\\') . '%';
                $q->where(fn($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->when(($filter['status'] ?? null) === 'aktif', fn($q) => $q->where('is_active', true))
            ->when(($filter['status'] ?? null) === 'nonaktif', fn($q) => $q->where('is_active', false))
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        $stat = [
            'total'    => User::where('role', 'petugas')->count(),
            'aktif'    => User::where('role', 'petugas')->where('is_active', true)->count(),
            'nonaktif' => User::where('role', 'petugas')->where('is_active', false)->count(),
        ];

        // Hanya akun berperan petugas yang boleh diedit lewat halaman ini
        $edit = ! empty($filter['edit'])
            ? User::where('role', 'petugas')->find($filter['edit'])
            : null;

        return response()
            ->view('ketua.petugas.index', compact('petugas', 'stat', 'filter', 'edit'))
            ->header('Cache-Control', 'no-store');   
    }

    public function store(Request $request)
    {
        $data = $request->validateWithBag('petugas', [
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'telepon' => ['nullable', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ], [
            'telepon.regex' => 'Nomor telepon tidak valid. Gunakan angka, contoh: 081234567890.',
        ], ['name' => 'nama lengkap', 'telepon' => 'nomor telepon']);

        $sandi = $this->buatSandi();

        $user = new User($data);
        $user->password          = $sandi;         
        $user->role              = 'petugas';      
        $user->is_active         = true;
        $user->email_verified_at = now();
        $user->save();

        AuditLog::catat('petugas_dibuat', null, $user->email, ['id' => $user->id]);

        return redirect()->route('ketua.petugas.index')->with('kredensial', [
            'aksi'  => 'dibuat',
            'nama'  => $user->name,
            'email' => $user->email,
            'sandi' => $sandi,
        ]);
    }

    public function update(Request $request, User $petugas)
    {
        $this->pastikanPetugas($petugas);

        $data = $request->validateWithBag('petugas', [
            'name'    => ['required', 'string', 'max:100'],
            'email'   => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($petugas->id)],
            'telepon' => ['nullable', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ], [
            'telepon.regex' => 'Nomor telepon tidak valid. Gunakan angka, contoh: 081234567890.',
        ], ['name' => 'nama lengkap', 'telepon' => 'nomor telepon']);

        $petugas->fill($data)->save();

        AuditLog::catat('petugas_diubah', null, $petugas->email, ['id' => $petugas->id]);

        return redirect()->route('ketua.petugas.index')->with('sukses', 'Data petugas diperbarui.');
    }

    public function ubahStatus(User $petugas)
    {
        $this->pastikanPetugas($petugas);

        $petugas->is_active      = ! $petugas->is_active;
        $petugas->remember_token = null;  
        $petugas->save();

        AuditLog::catat(
            $petugas->is_active ? 'petugas_diaktifkan' : 'petugas_dinonaktifkan',
            null,
            $petugas->email,
            ['id' => $petugas->id]
        );

        $pesan = $petugas->is_active
            ? 'Akun petugas diaktifkan kembali.'
            : 'Akun petugas dinonaktifkan. Petugas tidak dapat masuk lagi.';

        $redirect = redirect()->route('ketua.petugas.index')->with('sukses', $pesan);

        if (! $petugas->is_active) {
            $tersisa = $petugas->laporanDitangani()->where('status', '!=', 'selesai')->count();

            if ($tersisa > 0) {
                $redirect->with('peringatan', "{$petugas->name} masih menjadi penanggung jawab {$tersisa} laporan yang belum selesai.");
            }
        }

        return $redirect;
    }

    public function resetSandi(User $petugas)
    {
        $this->pastikanPetugas($petugas);

        $sandi = $this->buatSandi();

        $petugas->password       = $sandi;
        $petugas->remember_token = null;
        $petugas->save();

        AuditLog::catat('sandi_direset', null, $petugas->email, ['id' => $petugas->id]);

        return redirect()->route('ketua.petugas.index')->with('kredensial', [
            'aksi'  => 'direset',
            'nama'  => $petugas->name,
            'email' => $petugas->email,
            'sandi' => $sandi,
        ]);
    }

    private function pastikanPetugas(User $user): void
    {
        abort_unless($user->role === 'petugas', 404);
    }

    private function buatSandi(): string
    {
        return Str::password(12, symbols: false);
    }
}
