@php
    $kolom =
        'h-[42px] w-full rounded-md border border-[#dfe7e5] bg-white px-3 text-[12px] text-[#4b5d5a] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $isian =
        'mt-1.5 w-full rounded-md border border-[#dfe7e5] bg-white px-3 py-2.5 text-[13px] placeholder:text-[#a3b0ad] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $galat = 'mt-1 text-[12px] text-[#b42318]';
    $statusAwal = old('status', $edit && $edit->status === 'published' ? 'published' : 'draft');
    $kartu = [
        ['Total Artikel', $stat['total'], 'text-[#12282A]'],
        ['Dipublikasikan', $stat['terbit'], 'text-[#17665E]'],
        ['Draf', $stat['draf'], 'text-[#12282A]'],
    ];
@endphp

<x-petugas-layout title="Knowledge Base" active="kb">

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-[28px] font-semibold leading-tight text-[#12282A]">Knowledge Base</h1>
            <p class="mt-1 text-[13px] text-[#6b7a77]">Kelola artikel informasi dan panduan untuk mendukung chatbot
                Satgas Sakti.</p>
        </div>
        <a href="{{ route('petugas.kb.index') }}#form-artikel"
            class="flex h-[42px] items-center gap-2 rounded-md bg-[#17665E] px-7 text-[13px] font-medium text-white transition hover:bg-[#0f4f49]">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round">
                <path d="M12 5v14M5 12h14" />
            </svg>
            Tambah Artikel
        </a>
    </div>

    @if (session('sukses'))
        <div class="mt-4 rounded-lg border border-[#CFE7E1] bg-[#E4F1EE] px-4 py-3 text-[13px] text-[#17665E]"
            role="status">{{ session('sukses') }}</div>
    @endif
    @if ($errors->has('hapus'))
        <div class="mt-4 rounded-lg bg-[#fdeceb] px-4 py-3 text-[13px] text-[#b42318]" role="alert">
            {{ $errors->first('hapus') }}</div>
    @endif

    <div class="mt-5 grid gap-4 sm:grid-cols-3">
        @foreach ($kartu as [$judul, $angka, $warna])
            <div class="rounded-lg border border-[#e6ecea] bg-white px-5 py-4">
                <p class="text-[12px] text-[#6b7a77]">{{ $judul }}</p>
                <p class="mt-1 text-[30px] font-bold leading-tight {{ $warna }}">
                    {{ number_format($angka, 0, ',', '.') }}
                </p>
            </div>
        @endforeach
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('petugas.kb.index') }}"
        class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-[1fr_200px_180px_120px]">
        <div class="relative">
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#6b7a77]"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <circle cx="11" cy="11" r="7" />
                <path d="M20 20l-4-4" />
            </svg>
            <input type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Cari judul artikel..."
                class="{{ $kolom }} pl-9">
        </div>
        <select name="kategori" class="{{ $kolom }}">
            <option value="">Semua Kategori</option>
            @foreach (config('satgas.kategori_artikel') as $k)
                <option value="{{ $k }}" @selected(($filter['kategori'] ?? '') === $k)>{{ $k }}</option>
            @endforeach
        </select>
        <select name="status" class="{{ $kolom }}">
            <option value="">Semua Status</option>
            <option value="published" @selected(($filter['status'] ?? '') === 'published')>Terbit</option>
            <option value="draft" @selected(($filter['status'] ?? '') === 'draft')>Draf</option>
            <option value="archived" @selected(($filter['status'] ?? '') === 'archived')>Diarsipkan</option>
        </select>
        <button type="submit"
            class="h-[42px] rounded-md bg-[#17665E] text-[13px] font-medium text-white transition hover:bg-[#0f4f49]">Cari</button>
    </form>

    {{-- Tabel --}}
    <div class="mt-4 overflow-x-auto rounded-lg border border-[#e6ecea] bg-white lg:overflow-visible">
        <table class="w-full min-w-[720px] text-left text-[12px]">
            <thead class="bg-[#F3F6F5] font-semibold text-[#12282A]">
                <tr>
                    <th class="px-4 py-3.5 first:rounded-tl-lg">Judul Artikel</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5">Terakhir Diperbarui</th>
                    <th class="px-4 py-3.5 text-center">Status</th>
                    <th class="px-4 py-3.5 text-center last:rounded-tr-lg">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($artikel as $a)
                    <tr class="border-t border-[#eef2f1]">
                        <td class="max-w-[340px] px-4 py-3.5">
                            <p class="text-[13px] text-[#12282A]">{{ $a->judul }}</p>
                            <p class="mt-0.5 truncate text-[11px] text-[#6b7a77]">{{ $a->ringkasan }}</p>
                        </td>
                        <td class="px-4 py-3.5">{{ $a->kategori }}</td>
                        <td class="whitespace-nowrap px-4 py-3.5">{{ $a->updated_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3.5 text-center"><x-petugas.status-artikel :status="$a->status" /></td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-center">
                            <a href="{{ route('petugas.kb.index', ['edit' => $a->id]) }}#form-artikel"
                                class="px-2 text-[#17665E] hover:underline">Edit</a>
                            <a href="{{ route('petugas.kb.show', $a) }}"
                                class="px-2 text-[#6b7a77] hover:underline">Lihat</a>

                            <div class="relative inline-block text-left" x-data="{ buka: false }"
                                @click.outside="buka = false" @keydown.escape="buka = false">
                                <button type="button" @click="buka = !buka" aria-label="Menu lainnya"
                                    aria-haspopup="true" :aria-expanded="buka"
                                    class="px-2 text-[#4b5d5a] hover:text-[#17665E]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                        <circle cx="5" cy="12" r="1.8" />
                                        <circle cx="12" cy="12" r="1.8" />
                                        <circle cx="19" cy="12" r="1.8" />
                                    </svg>
                                </button>

                                <div x-show="buka" x-cloak
                                    class="absolute right-0 z-20 mt-1 w-[170px] rounded-md border border-[#e6ecea] bg-white py-1 shadow-lg">
                                    @if ($a->status === 'archived')
                                        <form method="POST" action="{{ route('petugas.kb.pulihkan', $a) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                class="block w-full px-4 py-2 text-left text-[12px] text-[#12282A] hover:bg-[#F3F6F5]">Pulihkan
                                                ke Draf</button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('petugas.kb.arsip', $a) }}"
                                            onsubmit="return confirm('Arsipkan artikel ini? Artikel tidak akan tampil di publik.')">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                class="block w-full px-4 py-2 text-left text-[12px] text-[#12282A] hover:bg-[#F3F6F5]">Arsipkan</button>
                                        </form>
                                    @endif

                                    @if ($a->status === 'draft')
                                        <form method="POST" action="{{ route('petugas.kb.destroy', $a) }}"
                                            onsubmit="return confirm('Hapus draf ini secara permanen?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="block w-full px-4 py-2 text-left text-[12px] text-[#b42318] hover:bg-[#fdeceb]">Hapus
                                                Draf</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-[13px] text-[#6b7a77]">Tidak ada artikel
                            yang
                            sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-petugas.pager :paginator="$artikel" satuan="artikel" />

    {{-- Form Tambah / Edit --}}
    <section id="form-artikel" class="mt-8 rounded-xl border border-[#e6ecea] bg-white p-5 sm:p-6"
        x-data="{ status: '{{ $statusAwal }}', preview: null }"
        @if ($errors->any() && !$errors->has('hapus')) x-init="$el.scrollIntoView({ block: 'center' })" @endif>

        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-[20px] font-semibold text-[#12282A]">{{ $edit ? 'Edit Artikel' : 'Tambah Artikel' }}</h2>
            @if ($edit)
                <a href="{{ route('petugas.kb.index') }}" class="text-[12px] text-[#17665E] hover:underline">Batal
                    edit</a>
            @endif
        </div>

        <form method="POST" action="{{ $edit ? route('petugas.kb.update', $edit) : route('petugas.kb.store') }}"
            enctype="multipart/form-data" class="mt-4">
            @csrf
            @if ($edit)
                @method('PUT')
            @endif

            <div class="grid gap-4 lg:grid-cols-[1fr_260px_260px]">
                <div>
                    <label for="judul" class="text-[13px] text-[#12282A]">Judul Artikel</label>
                    <input id="judul" name="judul" type="text" maxlength="150"
                        placeholder="Masukkan judul artikel" value="{{ old('judul', $edit->judul ?? '') }}"
                        class="{{ $isian }}">
                    @error('judul')
                        <p class="{{ $galat }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kategori" class="text-[13px] text-[#12282A]">Kategori</label>
                    <select id="kategori" name="kategori" class="{{ $isian }}">
                        <option value="">Pilih kategori</option>
                        @foreach (config('satgas.kategori_artikel') as $k)
                            <option value="{{ $k }}" @selected(old('kategori', $edit->kategori ?? '') === $k)>{{ $k }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <p class="{{ $galat }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="text-[13px] text-[#12282A]">Status Publikasi</label>
                    <select id="status" name="status" x-model="status" class="{{ $isian }}">
                        <option value="draft">Draf</option>
                        <option value="published">Terbit</option>
                    </select>
                    @error('status')
                        <p class="{{ $galat }}">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4">
                <label for="sampul" class="text-[13px] text-[#12282A]">Gambar Sampul <span
                        class="text-[#6b7a77]">(opsional)</span></label>

                <div class="mt-1.5 flex flex-wrap items-center gap-4">
                    <div
                        class="h-[72px] w-[128px] shrink-0 overflow-hidden rounded-md bg-[#F3F6F5] ring-1 ring-[#e6ecea]">
                        <img x-show="preview" x-cloak :src="preview" alt="Pratinjau sampul"
                            class="h-full w-full object-cover">
                        @if ($edit?->gambar)
                            <img x-show="!preview" src="{{ $edit->sampulUrl() }}" alt="Sampul saat ini"
                                class="h-full w-full object-cover">
                        @else
                            <span x-show="!preview"
                                class="flex h-full items-center justify-center text-[10px] text-[#9aa9a6]">Belum ada
                                sampul</span>
                        @endif
                    </div>

                    <div>
                        <input id="sampul" name="sampul" type="file" accept=".jpg,.jpeg,.png,.webp"
                            @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                            class="block text-[12px] file:mr-3 file:rounded-md file:border file:border-[#17665E] file:bg-white file:px-4 file:py-1.5 file:text-[12px] file:font-medium file:text-[#17665E]">
                        <p class="mt-1 text-[11px] text-[#6b7a77]">JPG, PNG, atau WebP, maksimal 2 MB. Disarankan rasio
                            16:9 (contoh 1200 x 675 piksel).</p>

                        @if ($edit?->gambar)
                            <label class="mt-2 flex items-center gap-2 text-[12px] text-[#4b5d5a]">
                                <input type="checkbox" name="hapus_sampul" value="1"
                                    class="rounded border-[#9aa9a6] text-[#17665E] focus:ring-[#17665E]">
                                Hapus sampul saat ini
                            </label>
                        @endif
                    </div>
                </div>

                @error('sampul')
                    <p class="{{ $galat }}">{{ $message }}</p>
                @enderror
                @error('hapus_sampul')
                    <p class="{{ $galat }}">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-4 grid gap-4 lg:grid-cols-[1fr_auto] lg:items-end">
                <div>
                    <label for="isi" class="text-[13px] text-[#12282A]">Isi Artikel</label>
                    <textarea id="isi" name="isi" rows="7" maxlength="20000"
                        placeholder="Tulis isi artikel atau panduan di sini..." class="{{ $isian }}">{{ old('isi', $edit->isi ?? '') }}</textarea>
                    @error('isi')
                        <p class="{{ $galat }}">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-[11px] leading-4 text-[#6b7a77]">
                        Format: <code>## Subjudul</code>, <code>- poin</code>, <code>1. langkah</code>, <code>&gt;
                            catatan penting</code>, <code>**tebal**</code>. Pisahkan paragraf dengan satu baris kosong.
                    </p>
                </div>

                <div class="flex gap-3">
                    <button type="submit" @click="status = 'draft'"
                        class="h-[42px] rounded-md border border-[#d5dcda] bg-white px-7 text-[13px] text-[#12282A] transition hover:bg-[#F3F6F5]">
                        Simpan Draf
                    </button>
                    <button type="submit" @click="status = 'published'"
                        class="h-[42px] rounded-md bg-[#17665E] px-7 text-[13px] font-semibold text-white transition hover:bg-[#0f4f49]">
                        Publikasikan
                    </button>
                </div>
            </div>
        </form>
    </section>
</x-petugas-layout>
