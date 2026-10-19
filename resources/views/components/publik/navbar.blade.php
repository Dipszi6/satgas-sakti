@props(['active' => null])

@php
    $nav = fn($key) => $active === $key
        ? 'font-medium text-[#17665E]'
        : 'text-[#1f2d2b] hover:text-[#17665E]';
@endphp

<header class="sticky top-0 left-0 right-0 w-full border-b border-[#e6ecea] bg-white z-50">
    <nav class="mx-auto flex h-[72px] w-full max-w-[1440px] items-center justify-between px-6">
        <a href="{{ route('home') }}" class="text-[22px] font-semibold text-[#17665E]">Satgas Sakti</a>

        <ul class="hidden items-center gap-10 text-[14px] md:flex">
            <li><a href="{{ route('home') }}" class="{{ $nav('beranda') }}">Beranda</a></li>
            <li><a href="{{ route('home') }}#layanan" class="{{ $nav('layanan') }}">Layanan</a></li>
            <li><a href="{{ route('home') }}#informasi" class="{{ $nav('informasi') }}">Informasi</a></li>
            <li><a href="{{ route('home') }}#faq" class="{{ $nav('faq') }}">FAQ</a></li>
        </ul>

        <div class="flex items-center gap-3">
            <button type="button" aria-label="Cari" class="mr-1 hidden text-[#1f2d2b] hover:text-[#17665E] sm:block">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                    stroke-linecap="round">
                    <circle cx="11" cy="11" r="7" />
                    <path d="M20 20l-4-4" />
                </svg>
            </button>
            @if (Route::has('login'))
                <a href="{{ route('login') }}"
                    class="hidden h-[38px] w-[84px] items-center justify-center rounded-md border border-[#17665E] text-[13px] text-[#17665E] transition hover:bg-[#E4F1EE] sm:flex">
                    Login
                </a>
            @endif
            <a href="{{ route('laporan.create') }}"
                class="flex h-[38px] items-center justify-center rounded-md bg-[#17665E] px-5 text-[13px] font-medium text-white transition hover:bg-[#0f4f49]">
                Buat Laporan
            </a>
        </div>
    </nav>
</header>