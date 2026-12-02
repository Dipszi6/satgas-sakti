@php
    $kolom =
        'h-[42px] w-full rounded-md border border-[#dfe7e5] bg-white px-3 text-[12px] text-[#4b5d5a] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $isian =
        'mt-1.5 w-full rounded-md border border-[#dfe7e5] bg-white px-3 py-2.5 text-[13px] placeholder:text-[#a3b0ad] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $galat = 'mt-1 text-[12px] text-[#b42318]';
    $bag = $errors->getBag('petugas');
    $kartu = [
        ['Total Petugas', $stat['total'], 'text-[#12282A]'],
        ['Akun Aktif', $stat['aktif'], 'text-[#17665E]'],
        ['Nonaktif', $stat['nonaktif'], 'text-[#12282A]'],
    ];
    $kredensial = session('kredensial');
@endphp

<x-dashboard-layout title="Kelola Petugas" active="petugas" subjudul="Kelola Petugas">

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="text-[28px] font-semibold leading-tight text-[#12282A]">Kelola Petugas</h1>
            <p class="mt-1 text-[13px] text-[#6b7a77]">Tambah akun petugas, perbarui data, dan atur status akses ke
                sistem.</p>
        </div>
        <a href="{{ route('ketua.petugas.index') }}#form-petugas"
            class="flex h-[42px] items-center gap-2 rounded-md bg-[#17665E] px-7 text-[13px] font-medium text-white transition hover:bg-[#0f4f49]">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round">
                <path d="M12 5v14M5 12h14" />
            </svg>
            Tambah Petugas
        </a>
    </div>

    {{-- Kata sandi sementara: tampil sekali --}}
    @if ($kredensial)
        <div class="mt-4 rounded-xl border border-[#f3d9a8] bg-[#FDF3E3] p-5" role="status" x-data="{
            tersalin: false,
            salin() { navigator.clipboard.writeText(@js("Email: {$kredensial['email']}\nKata sandi sementara: {$kredensial['sandi']}"));
                this.tersalin = true;
                setTimeout(() => this.tersalin = false, 2000); }
        }">
            <p class="text-[14px] font-semibold text-[#7a4a00]">
                Akun {{ $kredensial['nama'] }} berhasil {{ $kredensial['aksi'] }}.
            </p>
            <p class="mt-1 text-[12px] leading-5 text-[#7a4a00]">
                Catat kata sandi sementara ini sekarang. Halaman ini hanya menampilkannya sekali, dan petugas sebaiknya
                segera
                menggantinya melalui menu Profil Petugas.
            </p>

            <dl class="mt-3 grid gap-3 sm:grid-cols-2">
                <div class="rounded-lg bg-white px-4 py-2.5">
                    <dt class="text-[11px] text-[#6b7a77]">Email</dt>
                    <dd class="break-all font-mono text-[14px] text-[#12282A]">{{ $kredensial['email'] }}</dd>
                </div>
                <div class="rounded-lg bg-white px-4 py-2.5">
                    <dt class="text-[11px] text-[#6b7a77]">Kata sandi sementara</dt>
                    <dd class="font-mono text-[16px] font-bold tracking-wide text-[#12282A]">{{ $kredensial['sandi'] }}
                    </dd>
                </div>
            </dl>

            <button type="button" @click="salin()"
                class="mt-3 rounded-md border border-[#7a4a00] bg-white px-5 py-1.5 text-[12px] font-medium text-[#7a4a00] transition hover:bg-[#FDF3E3]">
                <span x-show="!tersalin">Salin Email dan Kata Sandi</span>
                <span x-show="tersalin" x-cloak>Tersalin</span>
            </button>
        </div>
    @endif

    @if (session('sukses'))
        <div class="mt-4 rounded-lg border border-[#CFE7E1] bg-[#E4F1EE] px-4 py-3 text-[13px] text-[#17665E]"
            role="status">{{ session('sukses') }}</div>
    @endif
    @if (session('peringatan'))
        <div class="mt-3 rounded-lg border border-[#f3d9a8] bg-[#FDF3E3] px-4 py-3 text-[13px] text-[#7a4a00]"
            role="status">{{ session('peringatan') }}</div>
    @endif

    <div class="mt-5 grid gap-4 sm:grid-cols-3">
        @foreach ($kartu as [$judul, $angka, $warna])
            <div class="rounded-lg border border-[#e6ecea] bg-white px-5 py-4">
                <p class="text-[12px] text-[#6b7a77]">{{ $judul }}</p>
                <p class="mt-1 text-[30px] font-bold leading-tight {{ $warna }}">
                    {{ number_format($angka, 0, ',', '.') }}</p>
            </div>
        @endforeach
    </div>

    <form method="GET" action="{{ route('ketua.petugas.index') }}"
        class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-[1fr_200px_120px]">
        <div class="relative">
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#6b7a77]"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <circle cx="11" cy="11" r="7" />
                <path d="M20 20l-4-4" />
            </svg>
            <input type="search" name="q" value="{{ $filter['q'] ?? '' }}"
                placeholder="Cari nama atau email petugas" class="{{ $kolom }} pl-9">
        </div>
        <select name="status" class="{{ $kolom }}">
            <option value="">Semua Status</option>
            <option value="aktif" @selected(($filter['status'] ?? '') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(($filter['status'] ?? '') === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit"
            class="h-[42px] rounded-md bg-[#17665E] text-[13px] font-medium text-white transition hover:bg-[#0f4f49]">Cari</button>
    </form>

    <div class="mt-4 overflow-x-auto rounded-lg border border-[#e6ecea] bg-white lg:overflow-visible">
        <table class="w-full min-w-[760px] text-left text-[12px]">
            <thead class="bg-[#F3F6F5] font-semibold text-[#12282A]">
                <tr>
                    <th class="px-4 py-3.5 first:rounded-tl-lg">Petugas</th>
                    <th class="px-4 py-3.5">Telepon</th>
                    <th class="px-4 py-3.5 text-center">Laporan Ditangani</th>
                    <th class="px-4 py-3.5 text-center">Status</th>
                    <th class="px-4 py-3.5 text-center last:rounded-tr-lg">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($petugas as $p)
                    <tr class="border-t border-[#eef2f1]">
                        <td class="px-4 py-3.5">
                            <p class="text-[13px] text-[#12282A]">{{ $p->name }}</p>
                            <p class="mt-0.5 text-[11px] text-[#6b7a77]">{{ $p->email }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5">{{ $p->telepon ?: '—' }}</td>
                        <td class="px-4 py-3.5 text-center">{{ $p->laporan_ditangani_count }}</td>
                        <td class="px-4 py-3.5 text-center">
                            <span
                                class="inline-flex min-w-[92px] items-center justify-center gap-2 rounded-full px-3 py-1 text-[11px]
                                {{ $p->is_active ? 'bg-[#E4F1EE] text-[#17665E]' : 'border border-[#e1e7e5] bg-[#F3F6F5] text-[#4b5d5a]' }}">
                                <span
                                    class="h-1.5 w-1.5 rounded-full {{ $p->is_active ? 'bg-[#17665E]' : 'bg-[#6b7a77]' }}"></span>
                                {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-center">
                            <a href="{{ route('ketua.petugas.index', ['edit' => $p->id]) }}#form-petugas"
                                class="px-2 text-[#17665E] hover:underline">Edit</a>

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
                                    class="absolute right-0 z-20 mt-1 w-[190px] rounded-md border border-[#e6ecea] bg-white py-1 shadow-lg">
                                    <form method="POST" action="{{ route('ketua.petugas.reset', $p) }}"
                                        onsubmit="return confirm('Buat kata sandi sementara baru untuk {{ addslashes($p->name) }}? Kata sandi lama tidak berlaku lagi.')">
                                        @csrf
                                        <button type="submit"
                                            class="block w-full px-4 py-2 text-left text-[12px] text-[#12282A] hover:bg-[#F3F6F5]">Reset
                                            Kata Sandi</button>
                                    </form>

                                    <form method="POST" action="{{ route('ketua.petugas.status', $p) }}"
                                        @if ($p->is_active) onsubmit="return confirm('Nonaktifkan akun {{ addslashes($p->name) }}? Petugas tidak dapat masuk lagi.')" @endif>
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="block w-full px-4 py-2 text-left text-[12px] {{ $p->is_active ? 'text-[#b42318] hover:bg-[#fdeceb]' : 'text-[#17665E] hover:bg-[#E4F1EE]' }}">
                                            {{ $p->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-[13px] text-[#6b7a77]">Tidak ada petugas
                            yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-petugas.pager :paginator="$petugas" satuan="petugas" />

    {{-- Formulir tambah / edit --}}
    <section id="form-petugas" class="mt-8 rounded-xl border border-[#e6ecea] bg-white p-5 sm:p-6"
        @if ($bag->any()) x-data x-init="$el.scrollIntoView({ block: 'center' })" @endif>

        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-[20px] font-semibold text-[#12282A]">{{ $edit ? 'Edit Petugas' : 'Tambah Petugas' }}</h2>
            @if ($edit)
                <a href="{{ route('ketua.petugas.index') }}" class="text-[12px] text-[#17665E] hover:underline">Batal
                    edit</a>
            @endif
        </div>

        <form method="POST"
            action="{{ $edit ? route('ketua.petugas.update', $edit) : route('ketua.petugas.store') }}"
            class="mt-4">
            @csrf
            @if ($edit)
                @method('PUT')
            @endif

            <div class="grid gap-4 lg:grid-cols-3">
                <div>
                    <label for="name" class="text-[13px] text-[#12282A]">Nama Lengkap</label>
                    <input id="name" name="name" type="text" maxlength="100" autocomplete="off"
                        placeholder="Masukkan nama petugas" value="{{ old('name', $edit->name ?? '') }}"
                        class="{{ $isian }}">
                    @if ($bag->has('name'))
                        <p class="{{ $galat }}">{{ $bag->first('name') }}</p>
                    @endif
                </div>
                <div>
                    <label for="email" class="text-[13px] text-[#12282A]">Email</label>
                    <input id="email" name="email" type="email" autocomplete="off"
                        placeholder="petugas@kampus.ac.id" value="{{ old('email', $edit->email ?? '') }}"
                        class="{{ $isian }}">
                    @if ($bag->has('email'))
                        <p class="{{ $galat }}">{{ $bag->first('email') }}</p>
                    @endif
                </div>
                <div>
                    <label for="telepon" class="text-[13px] text-[#12282A]">Nomor Telepon <span
                            class="text-[#6b7a77]">(opsional)</span></label>
                    <input id="telepon" name="telepon" type="tel" autocomplete="off"
                        placeholder="Contoh: 081234567890" value="{{ old('telepon', $edit->telepon ?? '') }}"
                        class="{{ $isian }}">
                    @if ($bag->has('telepon'))
                        <p class="{{ $galat }}">{{ $bag->first('telepon') }}</p>
                    @endif
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                <p class="text-[12px] text-[#6b7a77]">
                    @if ($edit)
                        Perubahan email memengaruhi akun yang dipakai untuk masuk. Kata sandi diatur lewat menu Reset
                        Kata Sandi.
                    @else
                        Kata sandi sementara dibuat otomatis dan ditampilkan sekali setelah akun dibuat.
                    @endif
                </p>
                <button type="submit"
                    class="h-[42px] rounded-md bg-[#17665E] px-10 text-[13px] font-semibold text-white transition hover:bg-[#0f4f49]">
                    {{ $edit ? 'Simpan Perubahan' : 'Buat Akun Petugas' }}
                </button>
            </div>
        </form>
    </section>
</x-dashboard-layout>
