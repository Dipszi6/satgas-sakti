<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['Ketua Satgas',     'ketua@sakti.ac.id',    'ketua_satgas'],
            ['Petugas Satgas 1', 'petugas1@sakti.ac.id', 'petugas'],
            ['Petugas Satgas 2', 'petugas2@sakti.ac.id', 'petugas'],
        ];

        foreach ($akun as [$nama, $email, $role]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->name = $nama;
            $user->password = env('SEED_PASSWORD', 'password'); 
            $user->role = $role;
            $user->is_active = true;
            $user->email_verified_at = now();
            $user->save();
        }
    }
}