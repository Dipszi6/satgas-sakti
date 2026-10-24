<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('petugas.profil', ['user' => $request->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validateWithBag('profil', [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
            'telepon' => ['nullable', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ], [
            'telepon.regex' => 'Nomor telepon tidak valid. Gunakan angka, contoh: 081234567890.',
        ], [
            'name' => 'nama lengkap',
            'telepon' => 'nomor telepon',
        ]);

        $user->fill($data)->save(); 

        AuditLog::catat('profil_diubah');

        return redirect()->route('petugas.profil.edit')->with('sukses_profil', 'Perubahan berhasil disimpan.');
    }

    public function ubahFoto(Request $request)
    {
        $request->validateWithBag('foto', [
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'foto.image' => 'Berkas harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $user = $request->user();
        $disk = Storage::disk('local');

        if ($user->foto) {
            $disk->delete($user->foto);
        }

        $user->foto = $request->file('foto')->store('foto-profil', 'local');
        $user->save();

        return redirect()->route('petugas.profil.edit')->with('sukses_foto', 'Foto profil diperbarui.');
    }

    public function foto(Request $request)
    {
        $user = $request->user();
        $disk = Storage::disk('local');

        abort_unless($user->foto && $disk->exists($user->foto), 404);

        return response()->file($disk->path($user->foto), [
            'Cache-Control' => 'private, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}