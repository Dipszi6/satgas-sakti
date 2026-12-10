<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\Laporan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class AnonimkanLaporan extends Command
{
    protected $signature = 'laporan:anonimkan
                            {--bulan= : Ubah masa retensi (bulan), untuk pengujian}
                            {--dry-run : Hanya tampilkan jumlah, tanpa mengubah data}';

    protected $description = 'Anonimkan data pribadi pada laporan yang telah melewati masa retensi setelah selesai';

    public function handle(): int
    {
        $bulan = (int) ($this->option('bulan') ?? config('satgas.retensi_bulan', 12));
        $batas = now()->subMonths($bulan);

        $query = Laporan::where('status', 'selesai')
            ->whereNotNull('selesai_at')
            ->where('selesai_at', '<=', $batas)
            ->whereNull('dianonimkan_at');

        $jumlah = $query->count();
        $this->info("Laporan selesai yang melewati retensi {$bulan} bulan: {$jumlah}");

        if ($this->option('dry-run') || $jumlah === 0) {
            return self::SUCCESS;
        }

        $berhasil = 0;
        $gagal    = 0;

        $query->chunkById(100, function ($kumpulan) use (&$berhasil, &$gagal) {
            foreach ($kumpulan as $laporan) {
                try {
                    $this->anonimkan($laporan);
                    $berhasil++;
                } catch (Throwable $e) {
                    $gagal++;
                    report($e);
                }
            }
        });

        $this->info("Berhasil dianonimkan: {$berhasil}. Gagal: {$gagal}.");

        return $gagal > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function anonimkan(Laporan $laporan): void
    {
        $paths = $laporan->bukti()->pluck('path')->all();

        DB::transaction(function () use ($laporan, $paths) {
            $laporan->forceFill([
                'kontak_nama'    => null,
                'kontak_telepon' => null,
                'kontak_email'   => null,
                'subjek'         => '[Dianonimkan]',
                'kronologi'      => '[Data dianonimkan sesuai kebijakan retensi]',
                'pin_hash'       => Hash::make(Str::random(40)),
                'dianonimkan_at' => now(),
            ])->save();

            $laporan->bukti()->delete();
            $laporan->pesan()->reorder()->delete();
            $laporan->caseNotes()->reorder()->delete();
            $laporan->riwayat()->reorder()->update(['keterangan' => null]);

            AuditLog::create([
                'user_id'    => null,
                'laporan_id' => $laporan->id,
                'aksi'       => 'laporan_dianonimkan',
                'keterangan' => 'Masa retensi terlampaui',
                'data'       => ['bukti_dihapus' => count($paths)],
            ]);
        });

        $disk = Storage::disk('local');
        foreach ($paths as $path) {
            $disk->delete($path);
        }
        $disk->deleteDirectory("bukti/{$laporan->id}");
    }
}
