@props(['active' => null])

@php
    $link = fn($key) => $active === $key ? 'font-medium text-[#17665E]' : 'text-[#1f2d2b] hover:text-[#17665E]';
    $bergaris = in_array($active, ['beranda', 'informasi'], true);
@endphp

<header class="sticky top-0 z-40 border-b border-[#e6ecea] bg-white transition-shadow" x-data="{ turun: false }"
    @scroll.window.passive="turun = window.scrollY > 4" :class="turun ? 'shadow-sm' : ''">
    <nav class="mx-auto flex h-[72px] max-w-[1262px] items-center justify-between px-6 lg:h-[94px]">

        <a href="{{ route('home') }}" class="text-[22px] font-semibold text-[#17665E] lg:text-[24px]">Satgas Sakti</a>

        <ul class="hidden items-center gap-10 text-[16px] md:flex">
            <li>
                <a href="{{ route('home') }}" class="relative inline-block pb-1 {{ $link('beranda') }}">
                    Beranda
                    @if ($active === 'beranda')
                        <span class="absolute bottom-0 left-0 h-[3px] w-full rounded-full bg-[#17665E]"></span>
                    @endif
                </a>
            </li>
            <li><a href="{{ route('home') }}#layanan" class="inline-block pb-1 {{ $link('layanan') }}">Layanan</a></li>
            <li>
                <a href="{{ route('informasi.index') }}" class="relative inline-block pb-1 {{ $link('informasi') }}">
                    Informasi
                    @if ($active === 'informasi')
                        <span class="absolute bottom-0 left-0 h-[3px] w-full rounded-full bg-[#17665E]"></span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('faq') }}" class="relative inline-block pb-1 {{ $link('faq') }}">
                    FAQ
                    @if ($active === 'faq')
                        <span class="absolute bottom-0 left-0 h-[3px] w-full rounded-full bg-[#17665E]"></span>
                    @endif
                </a>
            </li>
        </ul>

        <div class="flex items-center gap-3 lg:gap-4">
            <a href="{{ route('informasi.index') }}#overview" aria-label="Cari informasi"
                class="mr-1 hidden text-[#1f2d2b] hover:text-[#17665E] sm:block">
                <svg class="h-7 w-7 lg:h-8 lg:w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.5" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7" />
                    <path d="M20 20l-4-4" />
                </svg>
            </a>

            @if (Route::has('login'))
                <a href="{{ route('login') }}"
                    class="hidden h-[43px] w-[103px] items-center justify-center rounded-md border border-[#17665E] text-[15px] text-[#17665E] transition hover:bg-[#E4F1EE] sm:flex">
                    Login
                </a>
            @endif

            <a href="{{ route('laporan.create') }}"
                class="flex h-[43px] items-center justify-center rounded-md bg-[#17665E] px-5 text-[14px] font-medium text-white transition hover:bg-[#0f4f49] lg:w-[158px] lg:px-0 lg:text-[15px]">
                Buat Laporan
            </a>
        </div>
    </nav>
</header>
