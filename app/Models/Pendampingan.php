<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pendampingan extends Model
{
    protected $table = 'pendampingan';

    public const JENIS = ['psikologis', 'hukum', 'administrasi'];
    public const STATUS = ['diajukan', 'ditinjau', 'diproses', 'selesai', 'ditolak'];

    protected $fillable = ['laporan_id', 'jenis', 'keterangan'];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class);
    }
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}