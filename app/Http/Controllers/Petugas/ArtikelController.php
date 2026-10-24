<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\ArtikelKb;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ArtikelController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', Rule::in(config('satgas.kategori_artikel'))],
            'status' => ['nullable', Rule::in(['draft', 'published', 'archived'])],
            'edit' => ['nullable', 'integer'],
        ]);

        $stat = [
            'total' => ArtikelKb::where('status', '!=', 'archived')->count(),
            'terbit' => ArtikelKb::where('status', 'published')->count(),
            'draf' => ArtikelKb::where('status', 'draft')->count(),
        ];

        $artikel = ArtikelKb::filter($filter)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(5)
            ->withQueryString();

        $edit = !empty($filter['edit']) ? ArtikelKb::find($filter['edit']) : null;

        return view('petugas.kb.index', compact('stat', 'artikel', 'filter', 'edit'));
    }

    public function show(ArtikelKb $artikel)
    {
        $artikel->load('penulis');

        return view('petugas.kb.show', compact('artikel'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $artikel = new ArtikelKb($data);
        $artikel->slug = ArtikelKb::buatSlug($data['judul']);
        $artikel->ringkasan = ArtikelKb::buatRingkasan($data['isi']);
        $artikel->penulis_id = auth()->id();
        $this->terapkanStatus($artikel, $data['status']);
        $this->terapkanSampul($request, $artikel);
        $artikel->save();

        AuditLog::catat('artikel_dibuat', null, $artikel->judul, ['id' => $artikel->id, 'status' => $artikel->status]);

        return redirect()->route('petugas.kb.index')
            ->with('sukses', $artikel->status === 'published' ? 'Artikel dipublikasikan.' : 'Draf artikel disimpan.');
    }

    public function update(Request $request, ArtikelKb $artikel)
    {
        $data = $this->validasi($request);

        $artikel->fill($data);
        $artikel->slug = ArtikelKb::buatSlug($data['judul'], $artikel->id);
        $artikel->ringkasan = ArtikelKb::buatRingkasan($data['isi']);
        $this->terapkanStatus($artikel, $data['status']);
        $this->terapkanSampul($request, $artikel);
        $artikel->save();

        AuditLog::catat('artikel_diubah', null, $artikel->judul, ['id' => $artikel->id, 'status' => $artikel->status]);

        return redirect()->route('petugas.kb.index')
            ->with('sukses', $artikel->status === 'published' ? 'Artikel diperbarui dan diterbitkan.' : 'Draf artikel diperbarui.');
    }

    public function arsipkan(ArtikelKb $artikel)
    {
        $artikel->status = 'archived';
        $artikel->archived_at = now();
        $artikel->save();

        AuditLog::catat('artikel_diarsipkan', null, $artikel->judul, ['id' => $artikel->id]);

        return back()->with('sukses', 'Artikel diarsipkan dan tidak tampil lagi di publik.');
    }

    public function pulihkan(ArtikelKb $artikel)
    {
        $artikel->status = 'draft';
        $artikel->archived_at = null;
        $artikel->save();

        AuditLog::catat('artikel_dipulihkan', null, $artikel->judul, ['id' => $artikel->id]);

        return back()->with('sukses', 'Artikel dipulihkan sebagai draf.');
    }

    public function destroy(ArtikelKb $artikel)
    {
        if ($artikel->status !== 'draft') {
            return back()->withErrors(['hapus' => 'Hanya draf yang dapat dihapus. Artikel lain cukup diarsipkan.']);
        }

        $judul = $artikel->judul;
        $id = $artikel->id;
        $artikel->hapusSampul();
        $artikel->delete();

        AuditLog::catat('artikel_dihapus', null, $judul, ['id' => $id]);

        return back()->with('sukses', 'Draf artikel dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(config('satgas.kategori_artikel'))],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'isi' => ['required', 'string', 'min:20', 'max:20000'],
        ], [
            'sampul.image' => 'Berkas harus berupa gambar.',
            'sampul.mimes' => 'Sampul harus berformat JPG, PNG, atau WebP.',
            'sampul.max' => 'Ukuran sampul maksimal 2 MB.',
            'sampul.dimensions' => 'Dimensi gambar maksimal 4000 x 4000 piksel.',
        ], [
            'judul' => 'judul artikel',
            'isi' => 'isi artikel',
            'sampul' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:max_width=4000,max_height=4000'],
            'hapus_sampul' => ['nullable', 'boolean'],
        ]);
    }

    private function terapkanSampul(Request $request, ArtikelKb $artikel): void
    {
        if ($request->boolean('hapus_sampul')) {
            $artikel->hapusSampul();
        }

        if ($request->hasFile('sampul')) {
            $artikel->simpanSampul($request->file('sampul'));
        }
    }

    private function terapkanStatus(ArtikelKb $artikel, string $status): void
    {
        $artikel->status = $status;
        $artikel->archived_at = null;

        if ($status === 'published' && !$artikel->published_at) {
            $artikel->published_at = now();
        }
    }
}