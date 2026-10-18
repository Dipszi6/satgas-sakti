@php
    $input = 'mt-1.5 w-full rounded-md border border-[#dfe7e5] bg-white px-4 py-3 text-[13px] placeholder:text-[#a3b0ad] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $label = 'block text-[14px] text-[#12282A]';
@endphp

<x-publik-layout title="Lacak Laporan" :crumbs="['Beranda' => route('home'), 'Lacak Laporan' => null]">

    <h1 class="mt-4 text-[30px] font-semibold leading-tight text-[#12282A]">Lacak Laporan</h1>
    <p class="mt-1 text-[14px] text-[#6b7a77]">Masukkan informasi tiket untuk melihat perkembangan laporan Anda.</p>

    <section class="mt-6 grid gap-6 rounded-2xl bg-[#F3F6F5] p-6 sm:p-8 lg:grid-cols-2">

        <form method="POST" action="{{ route('laporan.lacak.cek') }}"
            class="rounded-xl border border-[#e6ecea] bg-white p-6 sm:p-8" x-data="{ lihat: false }">
            @csrf

            <h2 class="text-center text-[22px] font-semibold text-[#12282A]">Lacak Laporan</h2>
            <p class="mx-auto mt-1 max-w-[240px] text-center text-[12px] leading-5 text-[#6b7a77]">
                Isi informasi berikut untuk melihat perkembangan laporan Anda.
            </p>

            <div class="mt-6 space-y-4">
                <div>
                    <label for="ticket_id" class="{{ $label }}">Ticket ID <span class="text-[#b42318]">*</span></label>
                    <input id="ticket_id" name="ticket_id" type="text" autocomplete="off" autocapitalize="characters"
                        placeholder="Contoh: SS-XXXXXXXXXX" value="{{ old('ticket_id') }}" class="{{ $input }}">
                </div>

                <div>
                    <label for="pin" class="{{ $label }}">PIN Pelacakan <span class="text-[#b42318]">*</span></label>
                    <div class="relative">
                        <input id="pin" name="pin" inputmode="numeric" maxlength="6" autocomplete="off"
                            :type="lihat ? 'text' : 'password'" placeholder="Masukkan PIN pelacakan"
                            class="{{ $input }} pr-12">
                        <button type="button" @click="lihat = !lihat" aria-label="Tampilkan atau sembunyikan PIN"
                            class="absolute right-3 top-1/2 mt-[3px] -translate-y-1/2 text-[#6b7a77] hover:text-[#17665E]">
                            <svg x-show="!lihat" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg x-show="lihat" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M3 3l18 18M10.6 10.6a3 3 0 004.2 4.2M9.9 5.2A9.8 9.8 0 0112 5c6.5 0 10 7 10 7a17 17 0 01-3.2 4M6.2 6.3A17 17 0 002 12s3.5 7 10 7a9.7 9.7 0 004-.8" />
                            </svg>
                        </button>
                    </div>
                </div>

                @if ($errors->any())
                    <p class="rounded-md bg-[#fdeceb] px-3 py-2 text-[12px] text-[#b42318]" role="alert">
                        {{ $errors->first() }}
                    </p>
                @endif

                <p class="text-[11px] text-[#6b7a77]">* Kedua kolom wajib diisi.</p>
            </div>

            <button type="submit"
                class="mt-4 h-[44px] w-full rounded-md bg-[#17665E] text-[14px] font-semibold text-white transition hover:bg-[#0f4f49]">
                Lacak Sekarang
            </button>

            <div class="mt-4">
                <x-publik.info>
                    Pastikan Ticket ID dan PIN tersimpan dengan aman.<br>Jangan membagikan PIN kepada orang lain.
                </x-publik.info>
            </div>
            <p class="mt-4 text-center text-[12px] leading-5 text-[#6b7a77]">
                Lupa Ticket ID atau PIN? Laporan dengan kontak dapat dibantu
                <a href="{{ route('home') }}#faq" class="text-[#17665E] hover:underline">layanan Satgas PPKS</a>.
                Laporan anonim tidak dapat dipulihkan.
            </p>
        </form>

        <div class="flex min-h-[300px] flex-col items-center justify-center rounded-xl bg-[#E4F1EE] p-8 text-center">
            <span class="flex h-[150px] w-[150px] items-center justify-center rounded-full bg-[#D0E8E3]">
                <svg class="h-[100px] w-[80px] text-[#17665E]" viewBox="0 0 64 80" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="4" width="56" height="72" rx="6" fill="#E4F1EE" />
                    <path d="M16 20h32M16 30h32M16 40h24" stroke="#A9CBC5" stroke-width="4" />
                    <circle cx="32" cy="58" r="10" fill="currentColor" stroke="none" />
                    <path d="M27 58l4 4 7-8" stroke="#fff" stroke-width="3" />
                </svg>
            </span>
            <h3 class="mt-5 text-[20px] font-semibold text-[#17665E]">Pantau Perkembangan Laporan</h3>
            <p class="mt-2 max-w-[260px] text-[13px] leading-5 text-[#6b7a77]">
                Periksa status dan riwayat penanganan menggunakan informasi pelacakan Anda.
            </p>
        </div>
    </section>
</x-publik-layout>