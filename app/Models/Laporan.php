<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


use Illuminate\Support\Str;

class Laporan extends Model
{
    protected $table = 'laporan';

    public const STATUS = [
        'diterima',
        'perlu_dilengkapi',
        'terverifikasi',
        'investigasi',
        'tindak_lanjut',
        'selesai',
    ];

    public const URGENSI = ['rendah', 'sedang', 'tinggi'];

    public const TRANSISI = [
        'diterima' => ['perlu_dilengkapi', 'terverifikasi'],
        'perlu_dilengkapi' => ['terverifikasi'],
        'terverifikasi' => ['investigasi'],
        'investigasi' => ['tindak_lanjut'],
        'tindak_lanjut' => ['selesai'],
        'selesai' => [],
    ];

    public const LABEL = [
        'diterima' => 'Diterima',
        'perlu_dilengkapi' => 'Perlu Dilengkapi',
        'terverifikasi' => 'Terverifikasi',
        'investigasi' => 'Dalam Penanganan',
        'tindak_lanjut' => 'Tindak Lanjut',
        'selesai' => 'Selesai',
    ];

    public const LABEL_PETUGAS = [
        'diterima' => 'Diterima',
        'perlu_dilengkapi' => 'Perlu Dilengkapi',
        'terverifikasi' => 'Terverifikasi',
        'investigasi' => 'Investigasi',
        'tindak_lanjut' => 'Tindak Lanjut',
        'selesai' => 'Selesai',
    ];

    public const TAHAP = [
        'diterima' => [1, null],
        'perlu_dilengkapi' => [1, 2],
        'terverifikasi' => [2, null],
        'investigasi' => [2, 3],
        'tindak_lanjut' => [3, 4],
        'selesai' => [4, null],
    ];

    protected $fillable = [
        'is_anonim',
        'kontak_nama',
        'kontak_telepon',
        'kontak_email',
        'kategori',
        'subjek',
        'kronologi',
        'tanggal_kejadian',
        'consent_at',
    ];

    protected $hidden = ['pin_hash'];

    protected function casts(): array
    {
        return [
            'is_anonim' => 'boolean',
            'kontak_nama' => 'encrypted',
            'kontak_email' => 'encrypted',
            'kontak_telepon' => 'encrypted',
            'kronologi' => 'encrypted',
            'tanggal_kejadian' => 'date',
            'consent_at' => 'datetime',
            'selesai_at' => 'datetime',
            'dianonimkan_at' => 'datetime',
        ];
    }

    public static function buatTicketId(): string
    {
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $kode = '';
            for ($i = 0; $i < 16; $i++) {
                $kode .= $huruf[random_int(0, strlen($huruf) - 1)];
            }
            $id = 'SS-' . $kode;
        } while (static::where('ticket_id', $id)->exists());

        return $id;
    }

    public static function buatPin(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    public function bisaPindahKe(string $statusBaru): bool
    {
        return in_array($statusBaru, self::TRANSISI[$this->status] ?? [], true);
    }

    public function labelStatus(): string
    {
        return self::LABEL[$this->status] ?? ucfirst($this->status);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function getKodeAttribute(): string
    {
        return 'LP-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['q'] ?? null, function ($q, $cari) {
                $cari = trim($cari);

                if (preg_match('/^LP-?0*(\d+)$/i', $cari, $m)) {
                    $q->where('id', (int) $m[1]);
                } else {
                    $q->where('subjek', 'like', '%' . addcslashes($cari, '%_\\') . '%');
                }
            })
            ->when($f['status'] ?? null, fn($q, $s) => $q->where('status', $s))
            ->when($f['kategori'] ?? null, fn($q, $k) => $q->where('kategori', $k))
            ->when($f['petugas'] ?? null, fn($q, $p) => $q->where('petugas_id', $p))
            ->when($f['tanggal'] ?? null, function ($q, $t) {
                match ($t) {
                    'hari_ini' => $q->whereDate('created_at', today()),
                    '7_hari' => $q->where('created_at', '>=', now()->subDays(7)->startOfDay()),
                    '30_hari' => $q->where('created_at', '>=', now()->subDays(30)->startOfDay()),
                    default => null,
                };
            });
    }

    public function bukti(): HasMany
    {
        return $this->hasMany(LaporanBukti::class);
    }

    public function simpanBukti(array $berkas): void
    {
        foreach ($berkas as $b) {
            $path = "bukti/{$this->id}/" . Str::uuid() . '.enc';

            Storage::disk('local')->put($path, Crypt::encryptString($b->get()));

            $this->bukti()->create([
                'path' => $path,
                'nama_asli' => Str::limit($b->getClientOriginalName(), 200, ''),
                'mime' => $b->getMimeType(),
                'ukuran' => $b->getSize(),
            ]);
        }
    }
    public function pesan(): HasMany
    {
        return $this->hasMany(PesanLaporan::class)->oldest();
    }
    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class)->oldest();
    }
    public function caseNotes(): HasMany
    {
        return $this->hasMany(CaseNote::class)->latest();
    }
    public function pendampingan(): HasMany
    {
        return $this->hasMany(Pendampingan::class);
    }

    public static function ringkasan(): array
    {
        return [
            'total'    => static::count(),
            'baru'     => static::where('status', 'diterima')->count(),
            'diproses' => static::whereIn('status', ['perlu_dilengkapi', 'terverifikasi', 'investigasi', 'tindak_lanjut'])->count(),
            'selesai'  => static::where('status', 'selesai')->count(),
        ];
    }

    public function bisaResetPin(): bool
    {
        return ! $this->is_anonim && $this->dianonimkan_at === null;
    }

    public function resetPin(): string
    {
        if (! $this->bisaResetPin()) {
            throw new \LogicException('Laporan ini tidak dapat direset PIN-nya.');
        }

        $pin = self::buatPin();

        $this->pin_hash = Hash::make($pin);
        $this->save();

        RateLimiter::clear('lacak:' . sha1($this->ticket_id));

        return $pin;
    }
}
