<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanBukti extends Model
{
    protected $table = 'laporan_bukti';
    protected $fillable = ['laporan_id', 'path', 'nama_asli', 'mime', 'ukuran'];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class);
    }
}