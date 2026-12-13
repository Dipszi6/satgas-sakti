<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Satgas Sakti - Portal Pelaporan & Pendampingan PPKS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
        }
    </style>
</head>

@php
    $layanan = [
        [
            'judul' => 'Pelaporan',
            'desk' => 'Laporkan kejadian secara aman dan rahasia.',
            'icon' => '<path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
        ],
        [
            'judul' => 'Pendampingan',
            'desk' => 'Dapatkan akses layanan pendampingan korban.',
            'icon' =>
                '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.3"/><path d="M16 14.2c2.9 0 5 2 5 4.8"/>',
        ],
        [
            'judul' => 'Pusat Informasi',
            'desk' => 'Panduan, prosedur, dan edukasi seputar PPKS.',
            'icon' =>
                '<path d="M12 6c-2-1.5-5-2-8-1.5v13c3-.5 6 0 8 1.5 2-1.5 5-2 8-1.5v-13C17 4 14 4.5 12 6z"/><path d="M12 6v13"/>',
        ],
        [
            'judul' => 'Chatbot AI',
            'desk' => 'Jawaban awal tentang prosedur dan layanan.',
            'icon' =>
                '<path d="M4 14v-2a8 8 0 0116 0v2"/><rect x="3" y="13" width="4" height="6" rx="1.5"/><rect x="17" y="13" width="4" height="6" rx="1.5"/><path d="M19 19c0 1.5-2 2.5-5 2.5"/>',
        ],
    ];

@endphp

<body class="mx-auto max-w-[1440px] bg-white text-[#1f2d2b] antialiased">

    {{-- Navbar --}}
    <x-publik.navbar active="beranda" />

    <main>
        {{--  HERO  --}}
        <section class="bg-[#E4F1EE] lg:h-[356px]">
            <div
                class="mx-auto flex h-full max-w-[1116px] flex-col items-center justify-between gap-8 px-6 py-12 lg:flex-row lg:items-end lg:px-0 lg:py-0">
                <div class="w-full self-center lg:max-w-[520px]">
                    <p class="mb-4 text-[12px] font-semibold uppercase tracking-wide text-[#17665E]">Satgas Sakti</p>
                    <h1 class="text-[36px] font-semibold leading-[46px] text-[#12282A]">
                        Portal Pelaporan<br>&amp; Pendampingan PPKS
                    </h1>
                    <p class="mt-5 text-[15px] leading-[24px] text-[#4b5d5a]">
                        pelaporan anonim, pelacakan laporan, permohonan<br class="hidden sm:block">
                        pendampingan, serta Chatbot Informasi AI
                    </p>
                    <div class="mt-7 flex gap-4">
                        <a href="{{ route('laporan.create') }}"
                            class="flex h-[47px] w-[166px] items-center justify-center rounded-md bg-[#17665E] text-[15px] font-medium text-white transition hover:bg-[#0f4f49]">
                            Buat Laporan
                        </a>
                        <a href="{{ url('/laporan/lacak') }}"
                            class="flex h-[47px] w-[166px] items-center justify-center rounded-md border border-[#17665E] bg-white text-[15px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
                            Lacak Laporan
                        </a>
                    </div>
                </div>

                {{-- Ilustrasi hero --}}
                <img src="{{ asset('images/hero-ilustrasi.png') }}" alt="Ilustrasi pendampingan korban"
                    class="h-auto w-full max-w-[520px] object-contain object-bottom lg:h-[290px] lg:w-[520px] lg:mr-[10px]">
            </div>
        </section>

        {{-- LAYANAN --}}
        <section id="layanan" class="bg-white py-14 lg:h-[394px] lg:pb-0 lg:pt-[58px]">
            <div class="mx-auto max-w-[1116px] px-6 lg:px-0">
                <div class="mb-10 text-center">
                    <h2 class="inline-block text-[28px] font-semibold leading-9 text-[#12282A]">Layanan</h2>
                    <span class="mx-auto mt-1 block h-[3px] w-[50px] rounded-full bg-[#17665E]"></span>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($layanan as $item)
                        <div class="rounded-xl border border-[#e6ecea] bg-white px-5 pt-7 text-center lg:h-[212px]">
                            <span
                                class="mx-auto flex h-[58px] w-[58px] items-center justify-center rounded-full bg-[#E4F1EE] text-[#17665E]">
                                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round">{!! $item['icon'] !!}</svg>
                            </span>
                            <h3 class="mt-5 text-[18px] font-semibold text-[#12282A]">{{ $item['judul'] }}</h3>
                            <p class="mx-auto mt-2 max-w-[200px] pb-6 text-[13px] leading-[22px] text-[#6b7a77]">
                                {{ $item['desk'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CHATBOT CTA --}}
        <section class="bg-[#E4F1EE] py-10 lg:h-[313px] lg:py-0">
            <div
                class="mx-auto flex h-full max-w-[1116px] flex-col items-center gap-10 px-6 lg:flex-row lg:gap-0 lg:px-0">
                {{-- Placeholder --}}
                <div
                    class="flex aspect-[2/1] w-full shrink-0 flex-col items-center justify-center rounded-xl lg:aspect-auto lg:h-[234px] lg:w-[472px]">
                    <img src="{{ asset('images/cta-ilustrasi.png') }}" alt="Ilustrasi pendampingan korban"
                        class="h-auto w-full max-w-[472px] object-contain object-bottom lg:h-[234px] lg:w-[472px] lg:mr-[10px]">
                </div>

                <div class="lg:ml-[105px]">
                    <h2 class="text-[28px] font-semibold leading-9 text-[#12282A]">Butuh Informasi Cepat?</h2>
                    <p class="mt-4 max-w-[470px] text-[15px] leading-[26px] text-[#4b5d5a]">
                        Tanyakan prosedur pelaporan, layanan pendampingan, dan informasi umum PPKS kepada Chatbot AI
                        kapan saja.
                    </p>
                    <a href="{{ route('chatbot') }}"
                        class="mt-5 inline-flex h-[47px] w-[197px] items-center justify-center gap-2 rounded-md bg-[#17665E] text-[15px] font-medium text-white transition hover:bg-[#0f4f49]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="8" width="16" height="11" rx="3" />
                            <path d="M12 4v4M9 13v1M15 13v1" />
                            <circle cx="12" cy="3.5" r="1" />
                        </svg>
                        Mulai Chat AI
                    </a>
                </div>
            </div>
        </section>

        {{-- INFORMASI  --}}
        @php
            $gayaLencana = [
                'Pengumuman' => 'bg-[#17665E] text-white border-[#17665E]',
                'Edukasi' => 'bg-white text-[#17665E] border-[#17665E]',
                'Berita' => 'bg-white text-[#1f2d2b] border-white',
            ];
        @endphp
        <section id="informasi" class="bg-white py-12 lg:h-[492px] lg:pb-0 lg:pt-[62px]">
            <div class="mx-auto max-w-[1116px] px-6 lg:px-0">
                <div class="mb-7 flex items-center justify-between">
                    <h2 class="text-[28px] font-semibold leading-9 text-[#12282A]">Informasi Terbaru</h2>
                    <a href="{{ route('informasi.index') }}"
                        class="inline-flex items-center gap-2 text-[15px] text-[#17665E] hover:underline">
                        Lihat Semua
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 12h16M14 6l6 6-6 6" />
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-[25px] md:grid-cols-3">
                    @forelse ($terbaru as $a)
                        <a href="{{ route('informasi.show', $a) }}"
                            class="group flex flex-col overflow-hidden rounded-xl border border-[#e6ecea] bg-white transition hover:shadow-md lg:h-[314px]">
                            <div
                                class="relative flex h-[156px] shrink-0 flex-col items-center justify-center overflow-hidden bg-[#E4F1EE]">
                                @if ($a->gambar)
                                    <img src="{{ $a->sampulUrl() }}" alt="" loading="lazy"
                                        class="absolute inset-0 h-full w-full object-cover">
                                @else
                                    <svg class="h-[40px] w-[46px] text-[#A9CBC5]" viewBox="0 0 56 48"
                                        fill="currentColor">
                                        <circle cx="46" cy="8" r="6" />
                                        <path d="M0 46l20-26 12 14 8-9 16 21z" />
                                    </svg>
                                    <span class="mt-2 text-[13px] text-[#4b5d5a]">Ilustrasi Image</span>
                                @endif
                                <span
                                    class="absolute left-[18px] top-[14px] rounded-full border px-3 py-[2px] text-[12px] {{ $gayaLencana[$a->kategori] ?? 'bg-white text-[#17665E] border-[#17665E]' }}">
                                    {{ $a->kategori }}
                                </span>
                            </div>
                            <div class="flex flex-1 flex-col justify-between px-5 pb-4 pt-5">
                                <h3
                                    class="line-clamp-3 text-[15px] font-semibold leading-[24px] text-[#12282A] group-hover:text-[#17665E]">
                                    {{ $a->judul }}</h3>
                                <p class="text-right text-[12px] text-[#6b7a77]">
                                    {{ $a->published_at->translatedFormat('d F Y') }}</p>
                            </div>
                        </a>
                    @empty
                        <p
                            class="rounded-xl border border-[#e6ecea] bg-[#F3F6F5] px-6 py-12 text-center text-[14px] text-[#6b7a77] md:col-span-3">
                            Belum ada informasi yang dipublikasikan.
                        </p>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    {{-- FOOTER --}}
    <footer id="faq" class="border-t border-[#e6ecea] bg-[#F3F6F5] py-8 lg:h-[211px] lg:py-0 lg:pt-[50px]">
        <div class="mx-auto flex max-w-[1116px] flex-col justify-between gap-8 px-6 md:flex-row lg:px-0">
            <div>
                <h3 class="text-[22px] font-semibold text-[#17665E]">Satgas Sakti</h3>
                <p class="mt-2 text-[13px] text-[#4b5d5a]">Portal Pelaporan &amp; Pendampingan PPKS</p>
            </div>

            <div class="flex gap-14 lg:gap-[60px]">
                <div>
                    <h4 class="text-[15px] font-semibold text-[#12282A]">Navigasi</h4>
                    <ul class="mt-3 space-y-2 text-[13px] text-[#4b5d5a]">
                        <li><a href="{{ url('/login') }}" class="hover:text-[#17665E]">Login</a></li>
                        <li><a href="#layanan" class="hover:text-[#17665E]">Layanan</a></li>
                        <li><a href="#informasi" class="hover:text-[#17665E]">Informasi</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-[#17665E]">FAQ</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-[15px] font-semibold text-[#12282A]">Hubungi Kami</h4>
                    <ul class="mt-3 space-y-2 text-[13px] text-[#4b5d5a]">
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-[#17665E]" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path
                                    d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2z" />
                            </svg>
                            0812-3456-7890
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="h-4 w-4 text-[#17665E]" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="M3 7l9 6 9-6" />
                            </svg>
                            satgassakti@sakti.ac.id
                        </li>
                    </ul>

                    <div class="mt-3 flex gap-2">
                        <a href="#" aria-label="Instagram"
                            class="flex h-[26px] w-[26px] items-center justify-center rounded-full bg-[#17665E] text-white">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2">
                                <rect x="4" y="4" width="16" height="16" rx="5" />
                                <circle cx="12" cy="12" r="3.5" />
                            </svg>
                        </a>
                        <a href="#" aria-label="YouTube"
                            class="flex h-[26px] w-[26px] items-center justify-center rounded-full bg-[#17665E] text-white">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M3 8a3 3 0 013-3h12a3 3 0 013 3v8a3 3 0 01-3 3H6a3 3 0 01-3-3V8zm7 1.5v5l4.5-2.5L10 9.5z" />
                            </svg>
                        </a>
                        <a href="#" aria-label="Facebook"
                            class="flex h-[26px] w-[26px] items-center justify-center rounded-full bg-[#17665E] text-white">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M14 8V6.5c0-.7.3-1 1-1h2V2h-3c-2.8 0-4 1.7-4 4v2H7v3.5h3V22h4V11.5h2.7L17 8h-3z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <x-publik.quick-exit />
</body>

</html>
