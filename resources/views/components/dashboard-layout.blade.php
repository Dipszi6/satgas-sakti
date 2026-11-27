@props(['title' => 'Dashboard', 'active' => 'dashboard', 'subjudul' => null])

@php
    $user = auth()->user();
    $ketua = $user->role === 'ketua_satgas';

    $items = $ketua
        ? array_values(
            array_filter([
                ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => route('ketua.dashboard')],
                ['key' => 'pemantauan', 'label' => 'Pemantauan Laporan', 'href' => route('ketua.pemantauan')],
                ['key' => 'statistik', 'label' => 'Statistik Laporan', 'href' => route('ketua.statistik')],
                ['key' => 'riwayat', 'label' => 'Riwayat Aktivitas', 'href' => route('ketua.riwayat')],
                Route::has('ketua.petugas.index')
                    ? ['key' => 'petugas', 'label' => 'Kelola Petugas', 'href' => route('ketua.petugas.index')]
                    : null,
                ['key' => 'profil', 'label' => 'Profil', 'href' => route('ketua.profil.edit')],
            ]),
        )
        : [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => route('petugas.dashboard')],
            ['key' => 'laporan', 'label' => 'Daftar Laporan', 'href' => route('petugas.laporan.index')],
            [
                'key' => 'kb',
                'label' => 'Knowledge Base',
                'href' => Route::has('petugas.kb.index') ? route('petugas.kb.index') : '#',
            ],
            ['key' => 'profil', 'label' => 'Profil Petugas', 'href' => route('petugas.profil.edit')],
        ];

    $subjudul = $subjudul ?? ($ketua ? 'Dashboard Ketua Satgas' : 'Dashboard Petugas');
    $aktif = 'border-[#d9ebe7] border-l-[3px] border-l-[#17665E] bg-[#E4F1EE] font-semibold text-[#17665E]';
    $biasa = 'border-[#e6ecea] bg-white text-[#12282A] hover:bg-[#F7FAF9]';
    $inisial = mb_strtoupper(mb_substr($user->name, 0, 1));
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} - Satgas Sakti</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="min-h-screen bg-white text-[#1f2d2b] antialiased" x-data="{ menu: false, keluar: false }"
    @keydown.escape.window="keluar = false; menu = false">

    <header
        class="relative z-50 flex h-[64px] items-center justify-between border-b border-[#e6ecea] bg-white px-5 lg:px-7">
        <div class="flex items-center gap-3">
            <button type="button" class="text-[#12282A] lg:hidden" @click="menu = !menu" aria-label="Buka menu">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <div>
                <p class="text-[15px] font-bold tracking-wide text-[#12282A]">SATGAS SAKTI</p>
                <p class="text-[11px] text-[#6b7a77]">{{ $subjudul }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3 text-[12px] text-[#6b7a77]">
            <span class="hidden sm:inline">{{ $ketua ? 'Ketua' : $user->name }}</span>
            @if (!$ketua && $user->foto)
                <img src="{{ route('petugas.profil.foto') }}?v={{ $user->updated_at->timestamp }}" alt=""
                    class="h-8 w-8 rounded-full object-cover">
            @else
                <span
                    class="flex h-8 w-8 items-center justify-center rounded-full bg-[#EEF3F2] text-[12px] font-semibold text-[#17665E]">{{ $inisial }}</span>
            @endif
        </div>
    </header>

    <div class="lg:flex lg:min-h-[calc(100vh-64px)]">
        <div x-show="menu" x-cloak class="fixed inset-0 z-30 bg-black/30 lg:hidden" @click="menu = false"></div>

        <aside
            class="fixed bottom-0 left-0 top-[64px] z-40 w-[250px] overflow-y-auto border-r border-[#e6ecea] bg-[#F3F6F5] px-5 pb-8 pt-8 transition-transform lg:static lg:z-auto lg:shrink-0"
            :class="menu ? '' : 'max-lg:-translate-x-full'">
            <p class="text-[14px] font-semibold text-[#12282A]">Navigasi</p>

            <nav class="mt-3 space-y-2">
                @foreach ($items as $item)
                    <a href="{{ $item['href'] }}"
                        class="block rounded-md border px-4 py-2.5 text-[13px] transition {{ $active === $item['key'] ? $aktif : $biasa }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <button type="button" @click="keluar = true; menu = false"
                    class="block w-full rounded-md border px-4 py-2.5 text-left text-[13px] transition {{ $biasa }}"
                    :class="keluar ? '{{ $aktif }}' : ''">
                    Keluar
                </button>
            </nav>
        </aside>

        <main class="min-w-0 flex-1 px-5 py-7 lg:px-8">
            {{ $slot }}
        </main>
    </div>

    <div x-show="keluar" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center bg-[#1f2d2b]/40 px-4"
        role="dialog" aria-modal="true" aria-labelledby="judul-keluar">
        <div class="w-full max-w-[340px] rounded-xl bg-white p-6 shadow-xl" @click.outside="keluar = false">
            <h2 id="judul-keluar" class="text-[18px] font-semibold text-[#12282A]">Keluar dari akun?</h2>
            <p class="mt-3 text-[13px] text-[#12282A]">Apakah Anda yakin ingin keluar?</p>
            <p class="mt-1 text-[11px] text-[#6b7a77]">Anda perlu masuk lagi untuk melanjutkan.</p>

            <form method="POST" action="{{ route('logout') }}"
                class="mt-5 grid grid-cols-2 gap-3 border-t border-[#e6ecea] pt-5">
                @csrf
                <button type="button" @click="keluar = false"
                    class="h-[42px] rounded-md border border-[#d5dcda] bg-white text-[13px] text-[#12282A] transition hover:bg-[#F3F6F5]">Batal</button>
                <button type="submit"
                    class="h-[42px] rounded-md bg-[#17665E] text-[13px] font-semibold text-white transition hover:bg-[#0f4f49]">Keluar</button>
            </form>
        </div>
    </div>
</body>

</html>
