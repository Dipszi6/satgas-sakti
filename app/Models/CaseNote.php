<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseNote extends Model
{
    protected $fillable = ['laporan_id', 'user_id', 'isi'];

    protected function casts(): array
    {
        return ['isi' => 'encrypted'];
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