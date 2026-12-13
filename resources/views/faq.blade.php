<x-publik-layout title="FAQ" active="faq" footer="informasi" :full="true">

    <script>
        function faq() {
            return {
                q: '',
                kat: 'Semua',
                data: @js($daftar->map(fn($f) => ['k' => $f['k'], 't' => $f['teks']])->values()),

                cocok(i) {
                    const d = this.data[i];
                    const cari = this.q.trim().toLowerCase();
                    return (this.kat === 'Semua' || d.k === this.kat) && (cari === '' || d.t.includes(cari));
                },
                get jumlah() {
                    return this.data.filter((_, i) => this.cocok(i)).length;
                },
            };
        }
    </script>

    <div class="mx-auto max-w-[1262px] px-6 pb-14 pt-5" x-data="faq()">

        <x-publik.crumbs :items="['Beranda' => route('home'), 'FAQ' => null]" />

        <div class="mx-auto mt-6 max-w-[860px]">
            <h1 class="text-[30px] font-semibold leading-tight text-[#12282A]">Pertanyaan yang Sering Diajukan</h1>
            <p class="mt-1 text-[14px] text-[#6b7a77]">Jawaban singkat seputar pelaporan, tiket, privasi, dan layanan
                bantuan Satgas Sakti.</p>

            {{-- Pencarian --}}
            <div class="relative mt-6">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#6b7a77]"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7" />
                    <path d="M20 20l-4-4" />
                </svg>
                <input type="search" x-model="q" placeholder="Cari pertanyaan, misalnya: lupa PIN"
                    aria-label="Cari pertanyaan"
                    class="h-[46px] w-full rounded-lg border border-[#dfe7e5] bg-white pl-11 pr-4 text-[13px] placeholder:text-[#a3b0ad] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]">
            </div>

            {{-- Kategori --}}
            <div class="mt-4 flex flex-wrap gap-2">
                <button type="button" @click="kat = 'Semua'"
                    class="rounded-full border px-4 py-1.5 text-[12px] transition"
                    :class="kat === 'Semua' ? 'border-[#17665E] bg-[#17665E] text-white' :
                        'border-[#dfe7e5] bg-white text-[#4b5d5a] hover:border-[#17665E]'">
                    Semua
                </button>
                @foreach ($kelompok as $k)
                    <button type="button" @click="kat = @js($k)"
                        class="rounded-full border px-4 py-1.5 text-[12px] transition"
                        :class="kat === @js($k) ? 'border-[#17665E] bg-[#17665E] text-white' :
                            'border-[#dfe7e5] bg-white text-[#4b5d5a] hover:border-[#17665E]'">
                        {{ $k }}
                    </button>
                @endforeach
            </div>

            {{-- Daftar pertanyaan --}}
            <div class="mt-6 space-y-3">
                @foreach ($daftar as $i => $f)
                    <details x-show="cocok({{ $i }})"
                        class="group rounded-xl border border-[#e6ecea] bg-white open:shadow-sm">
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 marker:content-none [&::-webkit-details-marker]:hidden">
                            <span>
                                <span
                                    class="block text-[10px] font-semibold uppercase tracking-wide text-[#17665E]">{{ $f['k'] }}</span>
                                <span
                                    class="mt-0.5 block text-[14px] font-semibold leading-5 text-[#12282A]">{{ $f['q'] }}</span>
                            </span>
                            <svg class="h-5 w-5 shrink-0 text-[#17665E] transition group-open:rotate-180"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 9l6 6 6-6" />
                            </svg>
                        </summary>
                        <div class="border-t border-[#eef2f1] px-5 pb-5 pt-3">
                            <x-isi-artikel :html="$f['html']" />
                        </div>
                    </details>
                @endforeach

                <div x-show="jumlah === 0" x-cloak
                    class="rounded-xl border border-[#e6ecea] bg-[#F3F6F5] px-6 py-12 text-center">
                    <p class="text-[14px] text-[#4b5d5a]">Tidak ada pertanyaan yang sesuai.</p>
                    <button type="button" @click="q = ''; kat = 'Semua'"
                        class="mt-2 text-[13px] text-[#17665E] hover:underline">Tampilkan semua</button>
                </div>
            </div>

            {{-- Ajakan --}}
            <div class="mt-10 flex flex-wrap items-center justify-between gap-5 rounded-xl bg-[#E4F1EE] p-6">
                <div class="max-w-[480px]">
                    <h2 class="text-[18px] font-semibold text-[#12282A]">Belum menemukan jawaban?</h2>
                    <p class="mt-1 text-[12px] leading-5 text-[#4b5d5a]">
                        Tanyakan ke Chatbot AI, atau hubungi Satgas PPKS di {{ $kontak['telepon'] }}
                        ({{ $kontak['email'] }}).
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('chatbot') }}"
                        class="flex h-[42px] items-center rounded-md bg-[#17665E] px-6 text-[13px] font-medium text-white transition hover:bg-[#0f4f49]">Tanya
                        Chatbot AI</a>
                    <a href="{{ route('laporan.create') }}"
                        class="flex h-[42px] items-center rounded-md border border-[#17665E] bg-white px-6 text-[13px] font-medium text-[#17665E] transition hover:bg-[#F3F6F5]">Buat
                        Laporan</a>
                </div>
            </div>
        </div>
    </div>
</x-publik-layout>
