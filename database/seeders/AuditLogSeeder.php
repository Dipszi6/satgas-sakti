<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuditLogSeeder extends Seeder
{
    public function run(): void
    {
        $petugas = User::where('role', 'petugas')->pluck('id');
        $ketua   = User::where('role', 'ketua_satgas')->value('id');

        if ($petugas->isEmpty()) {
            return;
        }

        $alur = ['diterima', 'terverifikasi', 'investigasi', 'tindak_lanjut', 'selesai'];

        foreach (Laporan::inRandomOrder()->limit(15)->get() as $l) {
            $waktu = $l->created_at->copy();
            $this->catat(null, $l->id, 'laporan_dibuat', null, $waktu);

            $langkah = random_int(0, 4);
            $pj      = $petugas->random();

            for ($i = 1; $i <= $langkah; $i++) {
                $waktu = $waktu->copy()->addHours(random_int(2, 30));
                $this->catat($pj, $l->id, 'status_diubah', ['dari' => $alur[$i - 1], 'ke' => $alur[$i]], $waktu);
            }

            if ($langkah > 0 && $ketua && random_int(0, 2) === 0) {
                $this->catat($ketua, $l->id, 'laporan_ditinjau', null, $waktu->copy()->addHour());
            }

            DB::table('laporan')->where('id', $l->id)->update([
                'status'     => $alur[$langkah],
                'petugas_id' => $langkah > 0 ? $pj : null,
            ]);
        }
    }

    private function catat(?int $user, int $laporan, string $aksi, ?array $data, $waktu): void
    {
        $log = new AuditLog(['user_id' => $user, 'laporan_id' => $laporan, 'aksi' => $aksi, 'data' => $data]);
        $log->created_at = $waktu;
        $log->save();
    }
}
