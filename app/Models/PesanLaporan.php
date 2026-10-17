<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PesanLaporan extends Model
{
    protected $table = 'pesan_laporan';
    protected $fillable = ['laporan_id', 'pengirim', 'user_id', 'isi'];

    protected function casts(): array
    {
        return ['isi' => 'encrypted', 'dibaca_at' => 'datetime'];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class);
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}