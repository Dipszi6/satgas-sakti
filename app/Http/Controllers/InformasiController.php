<?php

namespace App\Http\Controllers;

use App\Models\ArtikelKb;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class InformasiController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', Rule::in(config('satgas.kategori_artikel'))],
        ]);

        $artikel = ArtikelKb::published()
            ->when($filter['kategori'] ?? null, fn($q, $k) => $q->where('kategori', $k))
            ->when($filter['q'] ?? null, function ($q, $cari) {
                $like = '%' . addcslashes(trim($cari), '%_\\') . '%';

                $q->where(fn($w) => $w
                    ->where('judul', 'like', $like)
                    ->orWhere('ringkasan', 'like', $like)
                    ->orWhere('isi', 'like', $like));
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $ada = ArtikelKb::published()->distinct()->pluck('kategori');
        $kategori = collect(config('satgas.kategori_artikel'))->filter(fn($k) => $ada->contains($k))->values();

        $terbaru = ArtikelKb::published()->orderByDesc('published_at')->orderByDesc('id')->take(5)->get();
        $unggulan = $terbaru->shift();

        return view('informasi.index', compact('artikel', 'filter', 'kategori', 'unggulan', 'terbaru'));
    }

    public function sampul(ArtikelKb $artikel)
    {
        $terbit = $artikel->status === 'published';
        $petugas = auth()->check() && auth()->user()->hasRole('petugas', 'ketua_satgas');
        abort_unless($terbit || $petugas, 404);

        $disk = Storage::disk('local');
        abort_unless($artikel->gambar && $disk->exists($artikel->gambar), 404);

        return response()->file($disk->path($artikel->gambar), [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => $terbit ? 'public, max-age=86400' : 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function show(ArtikelKb $artikel)
    {
        abort_unless($artikel->status === 'published', 404);

        $terkait = ArtikelKb::published()
            ->where('id', '!=', $artikel->id)
            ->orderByRaw('kategori = ? desc', [$artikel->kategori])
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('informasi.show', compact('artikel', 'terkait'));
    }
}