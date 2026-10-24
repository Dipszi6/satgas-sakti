<?php

namespace App\Models;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ArtikelKb extends Model
{

    public const WARNA = [
        'Pengumuman' => 'mint',
        'Berita' => 'amber',
        'Edukasi' => 'mint',
        'Panduan' => 'lavender',
        'Pendampingan' => 'amber',
        'Layanan' => 'mint',
        'Privasi' => 'lavender',
        'Prosedur' => 'lavender',
    ];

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

    public function warna(): string
    {
        return self::WARNA[$this->kategori] ?? 'mint';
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

    public function getMenitBacaAttribute(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->isi)) / 200));
    }

    public static function buatRingkasan(string $isi): string
    {
        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($isi))), 120);
    }

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penulis_id');
    }

    public function isiHtml(): string
    {
        $html = Str::markdown($this->isi, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return preg_replace('/<img\b[^>]*>/i', '', $html);
    }

    public function sampulUrl(): ?string
    {
        return $this->gambar
            ? route('informasi.sampul', $this) . '?v=' . $this->updated_at->timestamp
            : null;
    }

    public function simpanSampul(UploadedFile $berkas): void
    {
        $asal = @imagecreatefromstring((string) file_get_contents($berkas->getRealPath()));

        if (!$asal) {
            throw ValidationException::withMessages([
                'sampul' => 'Gambar tidak dapat diproses. Gunakan berkas JPG, PNG, atau WebP yang valid.',
            ]);
        }

        $w = imagesx($asal);
        $h = imagesy($asal);
        $lebar = min($w, 1280);
        $tinggi = (int) round($h * $lebar / $w);

        $kanvas = imagecreatetruecolor($lebar, $tinggi);
        imagefill($kanvas, 0, 0, imagecolorallocate($kanvas, 255, 255, 255));
        imagecopyresampled($kanvas, $asal, 0, 0, 0, 0, $lebar, $tinggi, $w, $h);

        ob_start();
        imagejpeg($kanvas, null, 82);
        $jpeg = ob_get_clean();

        imagedestroy($asal);
        imagedestroy($kanvas);

        $this->hapusSampul();

        $path = 'sampul/' . Str::uuid() . '.jpg';
        Storage::disk('local')->put($path, $jpeg);
        $this->gambar = $path;
    }
    public function hapusSampul(): void
    {
        if ($this->gambar) {
            Storage::disk('local')->delete($this->gambar);
            $this->gambar = null;
        }
    }
}