@php
    $kolom =
        'h-[40px] w-full rounded-md border border-[#dfe7e5] bg-white px-3 text-[12px] text-[#4b5d5a] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $kartu = [
        ['Total Laporan', $stat['total']],
        ['Laporan Baru', $stat['baru']],
        ['Sedang Diproses', $stat['diproses']],
        ['Laporan Selesai', $stat['selesai']],
    ];
@endphp

<x-dashboard-layout title="Dashboard Ketua Satgas" active="dashboard">

    <h1 class="text-[28px] font-semibold leading-tight text-[#12282A]">Dashboard Ketua Satgas</h1>

    <div class="mt-5 grid grid-cols-2 gap-4 xl:grid-cols-4">
        @foreach ($kartu as [$judul, $angka])
            <div class="rounded-lg border border-[#e6ecea] bg-white px-5 py-4">
                <p class="text-[12px] text-[#6b7a77]">{{ $judul }}</p>
                <p class="mt-1 text-[30px] font-bold leading-tight text-[#12282A]">
                    {{ number_format($angka, 0, ',', '.') }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-[1.35fr_1fr]">

        {{-- Statistik per kategori --}}
        <section class="rounded-xl border border-[#e6ecea] bg-white p-5">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-[18px] font-semibold text-[#12282A]">Statistik per Kategori</h2>
                <select aria-label="Periode statistik"
                    class="h-[36px] rounded-md border border-[#dfe7e5] bg-white px-3 text-[12px] text-[#4b5d5a]"
                    onchange="const u = new URL(location.href); u.searchParams.set('periode', this.value); u.searchParams.delete('page'); location.href = u;">
                    @foreach ($periodes as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($periode === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-5 space-y-3">
                @forelse ($batang as $b)
                    <div class="flex items-center gap-3 text-[12px]">
                        <span class="w-[110px] shrink-0 text-[#12282A]">{{ $b['label'] }}</span>
                        <div class="h-[14px] flex-1 rounded-sm bg-[#F3F6F5]">
                            <div class="h-full rounded-sm bg-[#17665E]"
                                style="width: {{ round(($b['jumlah'] / $maks) * 100) }}%"></div>
                        </div>
                        <span class="w-8 shrink-0 text-right text-[#4b5d5a]">{{ $b['jumlah'] }}</span>
                    </div>
                @empty
                    <p class="py-8 text-center text-[13px] text-[#6b7a77]">Belum ada laporan pada periode ini.</p>
                @endforelse
            </div>
        </section>

        {{-- Aktivitas terbaru --}}
        <section class="rounded-xl border border-[#e6ecea] bg-white p-5">
            <h2 class="text-[18px] font-semibold text-[#12282A]">Aktivitas Terbaru</h2>

            <ul class="mt-4 space-y-4">
                @forelse ($aktivitas as $a)
                    @php
                        $kode = $a->laporan?->kode ?? 'laporan';
                        $kalimat = match ($a->aksi) {
                            'status_diubah' => $a->pelaku() . ' memperbarui ' . $kode,
                            'laporan_dibuat' => 'Laporan baru ' . $kode . ' diterima',
                            'pelapor_melengkapi' => 'Pelapor melengkapi ' . $kode,
                            default => $a->label() . ' ' . $kode,
                        };
                        $statusBaru = match ($a->aksi) {
                            'status_diubah' => \App\Models\Laporan::LABEL_PETUGAS[$a->data['ke'] ?? ''] ?? '-',
                            default => 'Diterima',
                        };
                    @endphp
                    <li class="flex items-start gap-3">
                        <span class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#E4F1EE]">
                            <span class="h-2 w-2 rounded-full bg-[#17665E]"></span>
                        </span>
                        <div>
                            <p class="text-[12px] text-[#12282A]">{{ $kalimat }}</p>
                            <p class="text-[11px] text-[#6b7a77]">Status: {{ $statusBaru }} ·
                                {{ $a->created_at->diffForHumans() }}</p>
                        </div>
                    </li>
                @empty
                    <li class="py-8 text-center text-[13px] text-[#6b7a77]">Belum ada aktivitas.</li>
                @endforelse
            </ul>
        </section>
    </div>

    {{-- Pemantauan laporan --}}
    <div class="mt-8 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-[22px] font-semibold text-[#12282A]">Pemantauan Laporan</h2>
    </div>

    <form method="GET" action="{{ route('ketua.dashboard') }}"
        class="mt-3 grid gap-3 sm:grid-cols-2 xl:grid-cols-[1fr_150px_150px_170px]">
        <input type="hidden" name="periode" value="{{ $periode }}">
        <input type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Cari ID atau subjek laporan"
            class="{{ $kolom }}">

        <select name="status" onchange="this.form.submit()" class="{{ $kolom }}">
            <option value="">Status</option>
            @foreach (\App\Models\Laporan::LABEL_PETUGAS as $nilai => $label)
                <option value="{{ $nilai }}" @selected(($filter['status'] ?? '') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="petugas" onchange="this.form.submit()" class="{{ $kolom }}">
            <option value="">Petugas</option>
            @foreach ($petugas as $p)
                <option value="{{ $p->id }}" @selected((string) ($filter['petugas'] ?? '') === (string) $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>

        <select name="kategori" onchange="this.form.submit()" class="{{ $kolom }}">
            <option value="">Kategori</option>
            @foreach (config('satgas.kategori') as $k)
                <option value="{{ $k }}" @selected(($filter['kategori'] ?? '') === $k)>{{ $k }}</option>
            @endforeach
        </select>
    </form>

    <div class="mt-4 overflow-x-auto rounded-lg border border-[#e6ecea] bg-white">
        <table class="w-full min-w-[820px] text-left text-[12px]">
            <thead class="bg-[#F3F6F5] font-semibold text-[#12282A]">
                <tr>
                    <th class="px-4 py-3.5">ID Laporan</th>
                    <th class="px-4 py-3.5">Tanggal Masuk</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5">Subjek</th>
                    <th class="px-4 py-3.5">Petugas</th>
                    <th class="px-4 py-3.5 text-center">Status</th>
                    <th class="px-4 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan as $l)
                    <tr class="border-t border-[#eef2f1]">
                        <td class="whitespace-nowrap px-4 py-4">{{ $l->kode }}</td>
                        <td class="whitespace-nowrap px-4 py-4">{{ $l->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-4">{{ $l->kategori }}</td>
                        <td class="px-4 py-4">{{ $l->subjek }}</td>
                        <td class="whitespace-nowrap px-4 py-4">{{ $l->petugas?->name ?? '—' }}</td>
                        <td class="px-4 py-4 text-center"><x-petugas.status :status="$l->status" /></td>
                        <td class="px-4 py-4 text-center">
                            <a href="{{ route('ketua.laporan.show', $l) }}"
                                class="inline-block w-[110px] rounded-md border border-[#17665E] bg-white py-1.5 text-[12px] text-[#17665E] transition hover:bg-[#E4F1EE]">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-[13px] text-[#6b7a77]">Tidak ada laporan
                            yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-petugas.pager :paginator="$laporan" />
</x-dashboard-layout>
