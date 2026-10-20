<x-publik-layout title="Buat Laporan" :crumbs="['Beranda' => route('home'), 'Buat Laporan' => null]">

    <h1 class="mt-4 text-[30px] font-semibold leading-tight text-[#12282A]">Formulir Laporan</h1>
    <p class="mt-1 max-w-[480px] text-[14px] leading-6 text-[#6b7a77]">
        Sampaikan laporan dengan aman. Informasi akan ditangani sesuai prosedur dan ketentuan kerahasiaan yang berlaku.
    </p>

    <section class="mt-6 rounded-2xl bg-[#F3F6F5] p-6 sm:p-8">
        <h2 class="text-[22px] font-semibold text-[#12282A]">Buat Laporan</h2>
        <p class="mt-1 text-[13px] text-[#6b7a77]">Pilih metode pelaporan yang sesuai dengan kebutuhanmu.</p>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">

            <div
                class="flex min-h-[300px] flex-col items-center justify-center rounded-xl bg-[#E4F1EE] p-8 text-center">
                <span class="flex h-[130px] w-[130px] items-center justify-center rounded-full bg-[#D0E8E3]">
                    <svg class="h-[70px] w-[70px] text-[#17665E]" viewBox="0 0 64 64" fill="none" stroke="currentColor"
                        stroke-width="3" stroke-linejoin="round" stroke-linecap="round">
                        <path d="M32 4l24 14v28L32 60 8 46V18z" />
                        <path d="M21 32l8 8 15-16" />
                    </svg>
                </span>
                <h3 class="mt-5 text-[20px] font-semibold text-[#17665E]">Ruang Aman untuk Melapor</h3>
                <p class="mt-2 max-w-[240px] text-[13px] leading-5 text-[#6b7a77]">
                    Pilih metode pelaporan yang nyaman dan sesuai dengan kebutuhanmu.
                </p>
            </div>

            {{-- Pilih metode --}}
            <form method="POST" action="{{ route('laporan.metode.simpan') }}"
                class="rounded-xl border border-[#e6ecea] bg-white p-6 sm:p-8"
                x-data="{ metode: '{{ old('metode', $metode) }}' }">
                @csrf

                <h3 class="text-[20px] font-semibold text-[#12282A]">Metode Pelaporan</h3>
                <p class="mt-1 text-[13px] text-[#6b7a77]">Tentukan apakah kamu ingin menyertakan informasi kontak.</p>

                <div class="mt-5 space-y-3">
                    {{-- Dengan Kontak --}}
                    <label
                        class="block cursor-pointer rounded-lg border p-4 focus-within:ring-2 focus-within:ring-[#17665E]"
                        :class="metode === 'kontak' ? 'border-[#17665E] bg-[#EEF6F4]' : 'border-[#e6ecea] bg-white'">
                        <input type="radio" name="metode" value="kontak" x-model="metode" class="sr-only">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border"
                                :class="metode === 'kontak' ? 'border-[#17665E] bg-[#17665E] text-white' : 'border-[#9aa9a6]'">
                                <svg x-show="metode === 'kontak'" class="h-3 w-3" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12l5 5 9-10" />
                                </svg>
                            </span>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <b class="text-[15px] text-[#12282A]">Dengan Kontak</b>
                                    <span x-show="metode === 'kontak'" x-cloak
                                        class="text-[12px] text-[#17665E]">Dipilih</span>
                                </div>
                                <p class="mt-1 text-[13px] leading-5 text-[#6b7a77]">
                                    Sertakan informasi kontak agar petugas dapat menghubungimu jika diperlukan.
                                </p>
                            </div>
                        </div>
                    </label>

                    {{-- Anonim --}}
                    <label
                        class="block cursor-pointer rounded-lg border p-4 focus-within:ring-2 focus-within:ring-[#17665E]"
                        :class="metode === 'anonim' ? 'border-[#17665E] bg-[#EEF6F4]' : 'border-[#e6ecea] bg-white'">
                        <input type="radio" name="metode" value="anonim" x-model="metode" class="sr-only">
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border"
                                :class="metode === 'anonim' ? 'border-[#17665E] bg-[#17665E] text-white' : 'border-[#9aa9a6]'">
                                <svg x-show="metode === 'anonim'" class="h-3 w-3" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12l5 5 9-10" />
                                </svg>
                            </span>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <b class="text-[15px] text-[#12282A]">Anonim</b>
                                    <span x-show="metode === 'anonim'" x-cloak
                                        class="text-[12px] text-[#17665E]">Dipilih</span>
                                </div>
                                <p class="mt-1 text-[13px] leading-5 text-[#6b7a77]">
                                    Kirim laporan tanpa mengisi nama dan informasi kontak. Simpan Ticket ID dan PIN
                                    untuk melacaknya.
                                </p>
                            </div>
                        </div>
                    </label>
                </div>

                @error('metode')
                <p class="mt-2 text-[12px] text-[#b42318]">{{ $message }}</p> @enderror

                <div class="mt-4">
                    <x-publik.info>Informasi laporan akan ditangani sesuai prosedur kerahasiaan yang
                        berlaku.</x-publik.info>
                </div>

                <p class="mt-4 text-center text-[12px] leading-5 text-[#6b7a77]">
                    <span class="text-[#b42318]">Usahakan simpan Ticket ID & PIN anda.</span> Lupa Ticket ID & PIN?
                    Laporan dengan kontak dapat dibantu
                    <a href="{{ route('home') }}#faq" class="text-[#17665E] hover:underline">layanan Satgas PPKS</a>.
                    Ticket ID & PIN Laporan anonim tidak dapat dipulihkan.
                </p>

                <button type="submit"
                    class="mt-5 h-[44px] w-full rounded-md bg-[#17665E] text-[14px] font-semibold text-white transition hover:bg-[#0f4f49]">
                    Lanjutkan
                </button>
            </form>
        </div>
    </section>
</x-publik-layout>