@php
    $q = $filter['q'] ?? '';
    $kat = $filter['kategori'] ?? '';
    $adaFilter = $q !== '' || $kat !== '';
    $tampilHero = !$adaFilter && $artikel->currentPage() === 1 && $unggulan;
    $chip = 'rounded-full border px-4 py-1.5 text-[12px] transition';
@endphp

<x-publik-layout title="Pusat Informasi" active="informasi" footer="informasi" :full="true">

    {{-- Header --}}
    <div class="mx-auto max-w-[1262px] px-6 pb-4 pt-5">
        <x-publik.crumbs :items="['Beranda' => route('home'), 'Informasi' => null]" />
        <a href="{{ route('home') }}"
            class="mt-2 inline-flex items-center gap-1 text-[12px] text-[#17665E] hover:underline">← Kembali</a>

        <h1 class="mt-2 text-[30px] font-semibold leading-tight text-[#12282A]">Pusat Informasi PPKS</h1>
        <p class="mt-1 text-[14px] text-[#6b7a77]">Temukan informasi, panduan pelaporan, dan edukasi seputar PPKS.</p>

        @if ($tampilHero)
            <div class="mt-6 grid gap-6 lg:grid-cols-[1.1fr_1fr]">

                {{-- Unggulan --}}
                <a href="{{ route('informasi.show', $unggulan) }}"
                    class="group block overflow-hidden rounded-xl border border-[#e6ecea] bg-white transition hover:shadow-md">
                    <x-informasi.sampul :artikel="$unggulan" :besar="true" class="!h-[230px]" />
                    <div class="p-5">
                        <x-informasi.badge :artikel="$unggulan" />
                        <h2
                            class="mt-3 text-[22px] font-semibold leading-snug text-[#12282A] group-hover:text-[#17665E]">
                            {{ $unggulan->judul }}</h2>
                        <p class="mt-1 line-clamp-2 text-[13px] leading-5 text-[#6b7a77]">{{ $unggulan->ringkasan }}</p>
                        <div class="mt-3 flex items-center justify-between text-[12px]">
                            <span class="font-medium text-[#17665E]">Baca Artikel →</span>
                            <span class="text-[#9aa9a6]">{{ $unggulan->published_at->translatedFormat('d F Y') }}</span>
                        </div>
                    </div>
                </a>

                {{-- Artikel Terbaru --}}
                <div>
                    <div class="flex items-center justify-between">
                        <h2 class="text-[20px] font-semibold text-[#12282A]">Artikel Terbaru</h2>
                        <a href="#overview" class="text-[12px] text-[#17665E] hover:underline">Lihat Semua →</a>
                    </div>

                    <div class="mt-3 space-y-3">
                        @forelse ($terbaru as $a)
                            <a href="{{ route('informasi.show', $a) }}"
                                class="flex items-center gap-3 rounded-lg border border-[#e6ecea] bg-white p-3 transition hover:shadow-md">
                                <x-informasi.sampul :artikel="$a" />
                                <div class="min-w-0 flex-1">
                                    <x-informasi.badge :artikel="$a" />
                                    <p class="mt-1 truncate text-[13px] font-semibold text-[#12282A]">
                                        {{ $a->judul }}</p>
                                    <p class="truncate text-[11px] text-[#6b7a77]">{{ $a->ringkasan }}</p>
                                </div>
                                <span
                                    class="hidden shrink-0 text-[11px] text-[#9aa9a6] sm:block">{{ $a->published_at->translatedFormat('d M Y') }}</span>
                            </a>
                        @empty
                            <p class="rounded-lg border border-[#e6ecea] bg-white p-4 text-[13px] text-[#6b7a77]">Belum
                                ada artikel lainnya.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif
    </div>

    {{-- Overview --}}
    <section id="overview" class="mt-8 bg-[#F3F6F5] py-10">
        <div class="mx-auto max-w-[1262px] px-6">
            <h2 class="text-[26px] font-semibold text-[#12282A]">Overview</h2>
            <p class="mt-1 text-[13px] text-[#6b7a77]">Jelajahi artikel berdasarkan topik yang ingin kamu pelajari.</p>

            <form method="GET" action="{{ route('informasi.index') }}#overview" class="relative mt-5">
                @if ($kat)
                    <input type="hidden" name="kategori" value="{{ $kat }}">
                @endif
                <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#6b7a77]"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7" />
                    <path d="M20 20l-4-4" />
                </svg>
                <input type="search" name="q" value="{{ $q }}"
                    placeholder="Cari artikel atau topik informasi..."
                    class="h-[46px] w-full rounded-lg border border-[#dfe7e5] bg-white pl-11 pr-4 text-[13px] placeholder:text-[#a3b0ad] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]">
            </form>

            <div class="mt-4 flex flex-wrap gap-2">
                <a href="{{ route('informasi.index', array_filter(['q' => $q])) }}#overview"
                    class="{{ $chip }} {{ $kat === '' ? 'border-[#17665E] bg-[#17665E] text-white' : 'border-[#dfe7e5] bg-white text-[#4b5d5a] hover:border-[#17665E]' }}">
                    Semua Artikel
                </a>
                @foreach ($kategori as $k)
                    <a href="{{ route('informasi.index', array_filter(['kategori' => $k, 'q' => $q])) }}#overview"
                        class="{{ $chip }} {{ $kat === $k ? 'border-[#17665E] bg-[#17665E] text-white' : 'border-[#dfe7e5] bg-white text-[#4b5d5a] hover:border-[#17665E]' }}">
                        {{ $k }}
                    </a>
                @endforeach
            </div>

            @if ($artikel->count())
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($artikel as $a)
                        <a href="{{ route('informasi.show', $a) }}"
                            class="group block overflow-hidden rounded-lg border border-[#e6ecea] bg-white transition hover:shadow-md">
                            <x-informasi.sampul :artikel="$a" :besar="true" />
                            <div class="p-4">
                                <x-informasi.badge :artikel="$a" />
                                <h3
                                    class="mt-3 text-[14px] font-semibold leading-5 text-[#12282A] group-hover:text-[#17665E]">
                                    {{ $a->judul }}</h3>
                                <p class="mt-1 line-clamp-2 text-[12px] leading-5 text-[#6b7a77]">{{ $a->ringkasan }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>

                <x-informasi.paging :paginator="$artikel" />
            @else
                <div class="mt-6 rounded-lg border border-[#e6ecea] bg-white px-6 py-14 text-center">
                    <p class="text-[14px] text-[#4b5d5a]">Tidak ada artikel yang sesuai.</p>
                    @if ($adaFilter)
                        <a href="{{ route('informasi.index') }}#overview"
                            class="mt-2 inline-block text-[13px] text-[#17665E] hover:underline">Tampilkan semua
                            artikel</a>
                    @endif
                </div>
            @endif

            {{-- Ajakan --}}
            <div class="mt-10 flex flex-wrap items-center justify-between gap-4 rounded-xl bg-[#E4F1EE] px-6 py-5">
                <div class="flex items-center gap-4">
                    <span
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#17665E] text-[15px] font-bold text-white">i</span>
                    <div>
                        <p class="text-[15px] font-semibold text-[#12282A]">Butuh informasi atau ingin melapor?</p>
                        <p class="text-[12px] text-[#4b5d5a]">Kunjungi layanan resmi Satgas PPKS kampus atau gunakan
                            portal pelaporan.</p>
                    </div>
                </div>
                <a href="{{ route('laporan.create') }}"
                    class="flex h-[42px] items-center rounded-md bg-[#17665E] px-7 text-[13px] font-medium text-white transition hover:bg-[#0f4f49]">
                    Buat Laporan →
                </a>
            </div>
        </div>
    </section>
</x-publik-layout>
