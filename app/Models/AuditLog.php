<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'laporan_id', 'aksi', 'keterangan', 'data'];

    public const AKSI = [
        'laporan_dibuat'      => 'Menerima laporan baru',
        'laporan_dilihat'     => 'Membuka detail laporan',
        'laporan_ditinjau'    => 'Meninjau laporan',
        'bukti_diunduh'       => 'Mengunduh bukti laporan',
        'pelapor_melengkapi'  => 'Pelapor melengkapi informasi',
        'status_diubah'       => 'Memperbarui status laporan',
        'urgensi_diubah'      => 'Mengubah tingkat urgensi',
        'catatan_ditambah'    => 'Menambahkan catatan internal',
        'pesan_dikirim'       => 'Mengirim informasi ke pelapor',
        'artikel_dibuat'      => 'Membuat artikel Knowledge Base',
        'artikel_diubah'      => 'Mengubah artikel Knowledge Base',
        'artikel_diarsipkan'  => 'Mengarsipkan artikel Knowledge Base',
        'artikel_dipulihkan'  => 'Memulihkan artikel Knowledge Base',
        'artikel_dihapus'     => 'Menghapus draf artikel',
        'profil_diubah'       => 'Memperbarui profil akun',
        'petugas_dibuat'        => 'Membuat akun petugas',
        'petugas_diubah'        => 'Mengubah data petugas',
        'petugas_dinonaktifkan' => 'Menonaktifkan akun petugas',
        'petugas_diaktifkan'    => 'Mengaktifkan akun petugas',
        'sandi_direset'         => 'Mereset kata sandi petugas',
        'pin_direset' => 'Mereset PIN pelacakan',
        'laporan_dianonimkan' => 'Anonimisasi otomatis (retensi)',
        'bukti_dilihat' => 'Melihat pratinjau bukti',
    ];

    public const KELOMPOK = [
        'laporan' => ['label' => 'Akses & Laporan', 'aksi' => ['laporan_dibuat', 'laporan_dilihat', 'laporan_ditinjau', 'bukti_diunduh', 'pelapor_melengkapi', 'pin_direset', 'bukti_dilihat']],
        'status'     => ['label' => 'Status & Urgensi',  'aksi' => ['status_diubah', 'urgensi_diubah']],
        'komunikasi' => ['label' => 'Catatan & Pesan',   'aksi' => ['catatan_ditambah', 'pesan_dikirim']],
        'artikel'    => ['label' => 'Knowledge Base',    'aksi' => ['artikel_dibuat', 'artikel_diubah', 'artikel_diarsipkan', 'artikel_dipulihkan', 'artikel_dihapus']],
        'akun' => ['label' => 'Akun', 'aksi' => ['profil_diubah', 'petugas_dibuat', 'petugas_diubah', 'petugas_dinonaktifkan', 'petugas_diaktifkan', 'sandi_direset']],
    ];

    protected function casts(): array
    {
        return ['data' => 'array', 'created_at' => 'datetime'];
    }

    public static function catat(string $aksi, ?int $laporanId = null, ?string $keterangan = null, ?array $data = null): self
    {
        return static::create([
            'user_id'    => auth()->id(),
            'laporan_id' => $laporanId,
            'aksi'       => $aksi,
            'keterangan' => $keterangan,
            'data'       => $data,
        ]);
    }

    public function label(): string
    {
        return self::AKSI[$this->aksi] ?? $this->aksi;
    }

    public function pelaku(): string
    {
        return $this->user?->name
            ?? (in_array($this->aksi, ['laporan_dibuat', 'pelapor_melengkapi'], true) ? 'Pelapor' : 'Sistem');
    }

    public function perubahan(): string
    {
        $d     = $this->data ?? [];
        $label = Laporan::LABEL_PETUGAS;

        return match ($this->aksi) {
            'laporan_dibuat'     => '— → Diterima',
            'pelapor_melengkapi' => 'Perlu Dilengkapi → Diterima',
            'status_diubah'      => ($label[$d['dari'] ?? ''] ?? '—') . ' → ' . ($label[$d['ke'] ?? ''] ?? '—'),
            'urgensi_diubah'     => ucfirst($d['dari'] ?? '—') . ' → ' . ucfirst($d['ke'] ?? '—'),
            default              => '—',
        };
    }

    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['q'] ?? null, function ($q, $cari) {
                $cari = trim($cari);

                if (preg_match('/^LP-?0*(\d+)$/i', $cari, $m)) {
                    return $q->where('laporan_id', (int) $m[1]);
                }

                $kunci = collect(self::AKSI)
                    ->filter(fn($label) => Str::contains(Str::lower($label), Str::lower($cari)))
                    ->keys()->all();

                return $kunci ? $q->whereIn('aksi', $kunci) : $q->whereRaw('1 = 0');
            })
            ->when($f['jenis'] ?? null, fn($q, $j) => $q->whereIn('aksi', self::KELOMPOK[$j]['aksi'] ?? []))
            ->when($f['pengguna'] ?? null, fn($q, $u) => $q->where('user_id', $u))
            ->when($f['tanggal'] ?? null, function ($q, $t) {
                match ($t) {
                    'hari_ini' => $q->whereDate('created_at', today()),
                    '7_hari'   => $q->where('created_at', '>=', now()->subDays(7)->startOfDay()),
                    '30_hari'  => $q->where('created_at', '>=', now()->subDays(30)->startOfDay()),
                    default    => null,
                };
            });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class);
    }
}
