<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ArtikelKb extends Model
{
    protected $table = 'artikel_kb';

    protected $fillable = ['judul', 'kategori', 'isi'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'archived_at' => 'datetime'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['q'] ?? null, fn($q, $cari) =>
                $q->where('judul', 'like', '%' . addcslashes(trim($cari), '%_\\') . '%'))
            ->when($f['kategori'] ?? null, fn($q, $k) => $q->where('kategori', $k))
            ->when(
                $f['status'] ?? null,
                fn($q, $s) => $q->where('status', $s),
                fn($q) => $q->where('status', '!=', 'archived')
            );
    }

    public static function buatSlug(string $judul, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($judul) ?: 'artikel';
        $slug = $dasar;
        $i = 2;

        while (
            static::where('slug', $slug)
                ->when($abaikanId, fn($q) => $q->where('id', '!=', $abaikanId))
                ->exists()
        ) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }

    public static function buatRingkasan(string $isi): string
    {
        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($isi))), 120);
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penulis_id');
    }
}