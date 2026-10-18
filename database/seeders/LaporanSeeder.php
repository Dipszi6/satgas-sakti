<?php

namespace Database\Seeders;

use App\Models\Laporan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = config('satgas.kategori');
        $subjek = [
            'Pesan bernada ancaman',
            'Perilaku tidak pantas',
            'Perundungan di grup chat',
            'Insiden di area kampus',
            'Komentar tidak pantas',
            'Ejekan di media sosial',
            'Bentakan di ruang kelas',
            'Pesan tidak pantas',
        ];
        $status = [
            'diterima',
            'diterima',
            'diterima',
            'diterima',
            'diterima',
            'diterima',
            'perlu_dilengkapi',
            'perlu_dilengkapi',
            'terverifikasi',
            'terverifikasi',
            'terverifikasi',
            'investigasi',
            'investigasi',
            'tindak_lanjut',
            'selesai',
            'selesai',
            'selesai',
            'selesai',
        ];

        $pin = Hash::make('123456');  

        for ($i = 0; $i < 30; $i++) {
            $dibuat = now()->subDays(random_int(0, 40))->subMinutes(random_int(0, 1000));
            $anonim = (bool) random_int(0, 1);

            $l = new Laporan([
                'is_anonim' => $anonim,
                'kontak_nama' => $anonim ? null : 'Pelapor Contoh',
                'kontak_telepon' => $anonim ? null : '081234567890',
                'kategori' => $kategori[array_rand($kategori)],
                'subjek' => $subjek[array_rand($subjek)],
                'kronologi' => 'Data contoh untuk pengujian tampilan dashboard.',
                'consent_at' => $dibuat,
            ]);

            $l->ticket_id = Laporan::buatTicketId();
            $l->pin_hash = $pin;
            $l->status = $status[array_rand($status)];
            $l->created_at = $dibuat;
            $l->updated_at = $dibuat;
            $l->save();
        }
    }
}