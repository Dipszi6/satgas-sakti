<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    public $timestamps = false;
    protected $fillable = ['user_id', 'laporan_id', 'aksi', 'keterangan', 'data'];

    protected function casts(): array
    {
        return ['data' => 'array', 'created_at' => 'datetime'];
    }

    public static function catat(string $aksi, ?int $laporanId = null, ?string $keterangan = null, ?array $data = null): self
    {
        return static::create([
            'user_id' => auth()->id(),
            'laporan_id' => $laporanId,
            'aksi' => $aksi,
            'keterangan' => $keterangan,
            'data' => $data,
        ]);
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