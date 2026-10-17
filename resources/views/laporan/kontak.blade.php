@php
    $input = 'mt-1.5 w-full rounded-md border border-[#dfe7e5] bg-white px-4 py-2.5 text-[13px] placeholder:text-[#a3b0ad] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $label = 'block text-[14px] text-[#12282A]';
    $error = 'mt-1 text-[12px] text-[#b42318]';
@endphp

<x-publik-layout title="Dengan Kontak" :crumbs="['Beranda' => route('home'), 'Buat Laporan' => route('laporan.create'), 'Dengan Kontak' => null]">

    <h1 class="mt-4 text-[30px] font-semibold leading-tight text-[#12282A]">Formulir Laporan | Dengan Kontak</h1>
    <p class="mt-1 max-w-[440px] text-[14px] leading-6 text-[#6b7a77]">
        Lengkapi informasi pelapor agar petugas dapat menghubungi kamu jika diperlukan dalam proses penanganan laporan.
    </p>

    <section class="mt-6 grid gap-6 rounded-2xl bg-[#F3F6F5] p-6 sm:p-8 lg:grid-cols-2">

        <form method="POST" action="{{ route('laporan.kontak.simpan') }}"
            class="rounded-xl border border-[#e6ecea] bg-white p-6 sm:p-8">
            @csrf

            <h2 class="text-[22px] font-semibold text-[#12282A]">Informasi Pelapor</h2>
            <p class="mt-1 max-w-[260px] text-[12px] leading-5 text-[#6b7a77]">
                Informasi ini digunakan petugas untuk menghubungi kamu jika diperlukan.
            </p>

            <div class="mt-5 space-y-4">
                <div>
                    <label for="nama" class="{{ $label }}">Nama Pelapor <span class="text-[#b42318]">*</span></label>
                    <input id="nama" name="nama" type="text" autocomplete="off" placeholder="Masukkan nama"
                        value="{{ old('nama', $kontak['nama'] ?? '') }}" class="{{ $input }}">
                    @error('nama')
                    <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="telepon" class="{{ $label }}">Nomor WhatsApp / Telepon <span
                            class="text-[#b42318]">*</span></label>
                    <input id="telepon" name="telepon" type="tel" inputmode="tel" autocomplete="off"
                        placeholder="Contoh: 081234567890" value="{{ old('telepon', $kontak['telepon'] ?? '') }}"
                        class="{{ $input }}">
                    <p class="mt-1 text-[11px] text-[#6b7a77]">Gunakan nomor yang aktif dan dapat dihubungi.</p>
                    @error('telepon')
                    <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="{{ $label }}">Email <span class="text-[#6b7a77]">(opsional)</span></label>
                    <input id="email" name="email" type="email" autocomplete="off" placeholder="nama@email.com"
                        value="{{ old('email', $kontak['email'] ?? '') }}" class="{{ $input }}">
                    @error('email')
                    <p class="{{ $error }}">{{ $message }}</p> @enderror
                </div>

                <x-publik.info>Informasi kontak bersifat rahasia dan digunakan sesuai kebutuhan penanganan
                    laporan.</x-publik.info>
            </div>

            <button type="submit"
                class="mt-5 h-[44px] w-full rounded-md bg-[#17665E] text-[14px] font-semibold text-white transition hover:bg-[#0f4f49]">
                Lanjutkan ke Detail Laporan
            </button>
        </form>

        <div class="flex min-h-[300px] flex-col items-center justify-center rounded-xl bg-[#E4F1EE] p-8 text-center">
            <span class="relative flex h-[150px] w-[150px] items-center justify-center rounded-full bg-[#D0E8E3]">
                <svg class="h-[100px] w-[100px] text-[#17665E]" viewBox="0 0 80 80" fill="none" stroke="currentColor"
                    stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="16" y="8" width="48" height="64" rx="6" fill="#E4F1EE" />
                    <path d="M28 18h24" stroke-width="4" />
                    <circle cx="40" cy="38" r="7" fill="#A9CBC5" stroke="none" />
                    <path d="M27 58c0-7 6-11 13-11s13 4 13 11z" fill="#A9CBC5" stroke="none" />
                </svg>
                <span
                    class="absolute left-0 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-[#17665E] text-white">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12l5 5 9-10" />
                    </svg>
                </span>
            </span>
            <h3 class="mt-5 text-[20px] font-semibold text-[#17665E]">Privasi Tetap Dijaga</h3>
            <p class="mt-2 max-w-[260px] text-[13px] leading-5 text-[#6b7a77]">
                Kontak hanya diminta untuk memudahkan komunikasi selama penanganan laporan.
            </p>
        </div>
    </section>
</x-publik-layout>