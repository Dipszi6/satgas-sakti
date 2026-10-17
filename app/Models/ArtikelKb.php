<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArtikelKb extends Model
{
    protected $table = 'artikel_kb';

    public const KATEGORI = ['pengumuman', 'edukasi', 'berita', 'panduan'];

    protected $fillable = ['judul', 'slug', 'kategori', 'ringkasan', 'isi'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'archived_at' => 'datetime'];
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published');
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penulis_id');
    }
}