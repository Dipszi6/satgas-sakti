@php
    $kolom =
        'h-[42px] w-full rounded-md border border-[#dfe7e5] bg-white px-3 text-[12px] text-[#4b5d5a] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $kartu = [
        ['Total Laporan', $stat['total']],
        ['Menunggu Verifikasi', $stat['baru']],
        ['Sedang Ditangani', $stat['diproses']],
        ['Selesai', $stat['selesai']],
    ];
@endphp

<x-dashboard-layout title="Pemantauan Laporan" active="pemantauan" subjudul="Pemantauan Laporan">

    <h1 class="text-[28px] font-semibold leading-tight text-[#12282A]">Pemantauan Laporan</h1>
    <p class="mt-1 text-[13px] text-[#6b7a77]">Pantau perkembangan penanganan laporan yang masuk ke Satgas Sakti.</p>

    <div class="mt-5 grid grid-cols-2 gap-4 xl:grid-cols-4">
        @foreach ($kartu as [$judul, $angka])
            <div class="rounded-lg border border-[#e6ecea] bg-white px-5 py-4">
                <p class="text-[12px] text-[#6b7a77]">{{ $judul }}</p>
                <p class="mt-1 text-[30px] font-bold leading-tight text-[#12282A]">
                    {{ number_format($angka, 0, ',', '.') }}</p>
            </div>
        @endforeach
    </div>

    <form method="GET" action="{{ route('ketua.pemantauan') }}"
        class="mt-5 grid gap-3 sm:grid-cols-2 xl:grid-cols-[1fr_180px_180px_160px]">
        <div class="relative">
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#6b7a77]"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <circle cx="11" cy="11" r="7" />
                <path d="M20 20l-4-4" />
            </svg>
            <input type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Cari ID laporan"
                class="{{ $kolom }} pl-9">
        </div>

        <select name="status" onchange="this.form.submit()" class="{{ $kolom }}">
            <option value="">Semua Status</option>
            @foreach (\App\Models\Laporan::LABEL_PETUGAS as $nilai => $label)
                <option value="{{ $nilai }}" @selected(($filter['status'] ?? '') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="tanggal" onchange="this.form.submit()" class="{{ $kolom }}">
            <option value="">Semua Periode</option>
            <option value="hari_ini" @selected(($filter['tanggal'] ?? '') === 'hari_ini')>Hari ini</option>
            <option value="7_hari" @selected(($filter['tanggal'] ?? '') === '7_hari')>7 hari terakhir</option>
            <option value="30_hari" @selected(($filter['tanggal'] ?? '') === '30_hari')>30 hari terakhir</option>
        </select>

        <a href="{{ route('ketua.pemantauan') }}"
            class="flex h-[42px] items-center justify-center rounded-md border border-[#17665E] bg-white text-[13px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
            Reset Filter
        </a>
    </form>

    <div class="mt-4 overflow-x-auto rounded-lg border border-[#e6ecea] bg-white">
        <table class="w-full min-w-[760px] text-left text-[12px]">
            <thead class="bg-[#F3F6F5] font-semibold text-[#12282A]">
                <tr>
                    <th class="px-4 py-3.5">ID Laporan</th>
                    <th class="px-4 py-3.5">Tanggal Masuk</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5 text-center">Status Terkini</th>
                    <th class="px-4 py-3.5">Terakhir Diperbarui</th>
                    <th class="px-4 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan as $l)
                    <tr class="border-t border-[#eef2f1]">
                        <td class="whitespace-nowrap px-4 py-3.5">{{ $l->kode }}</td>
                        <td class="whitespace-nowrap px-4 py-3.5">{{ $l->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3.5">{{ $l->kategori }}</td>
                        <td class="px-4 py-3.5 text-center"><x-petugas.status :status="$l->status" /></td>
                        <td class="whitespace-nowrap px-4 py-3.5">{{ $l->updated_at->translatedFormat('d M Y, H.i') }}
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <a href="{{ route('ketua.laporan.show', $l) }}"
                                class="inline-block w-[110px] rounded-md border border-[#17665E] bg-white py-1.5 text-[12px] text-[#17665E] transition hover:bg-[#E4F1EE]">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-[13px] text-[#6b7a77]">Tidak ada laporan
                            yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-petugas.pager :paginator="$laporan" />

    <p class="mt-4 text-[11px] italic text-[#6b7a77]">Catatan: Identitas dan detail sensitif pelapor tidak ditampilkan
        pada tabel ringkasan ini.</p>
</x-dashboard-layout>
