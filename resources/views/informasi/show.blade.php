<x-publik-layout :title="$artikel->judul" active="informasi" footer="informasi" :crumbs="['Beranda' => route('home'), 'Informasi' => route('informasi.index'), 'Detail Artikel' => null]">

    <a href="{{ route('informasi.index') }}"
        class="mt-2 inline-flex items-center gap-1 text-[12px] text-[#17665E] hover:underline">← Kembali</a>

    <div class="mt-4 grid gap-8 lg:grid-cols-[1fr_340px]">

        {{-- ARTIKEL --}}
        <article class="min-w-0">
            <x-informasi.badge :artikel="$artikel" />

            <h1 class="mt-3 text-[30px] font-semibold leading-tight text-[#12282A]">{{ $artikel->judul }}</h1>

            <p class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-[12px] text-[#6b7a77]">
                <span>Tim Satgas Sakti</span>
                <span>{{ $artikel->published_at->translatedFormat('d F Y') }}</span>
                <span>{{ $artikel->menit_baca }} menit membaca</span>
            </p>

            {{-- Sampul --}}
            @if ($artikel->gambar)
                <img src="{{ $artikel->sampulUrl() }}" alt=""
                    class="mt-5 h-[230px] w-full rounded-xl object-cover sm:h-[300px]">
            @else
                <div
                    class="relative mt-5 flex h-[230px] items-center justify-center overflow-hidden rounded-xl bg-[#DDEFEA]">
                    <span class="absolute -left-6 bottom-[-30px] h-32 w-32 rounded-full bg-[#CFE7E1]"></span>
                    <span class="absolute -right-4 top-4 h-28 w-28 rounded-full bg-[#CFE7E1]"></span>
                    <span
                        class="relative flex h-[84px] w-[84px] items-center justify-center rounded-full bg-white/80 text-[#17665E]">
                        <svg class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="6" y="3" width="12" height="18" rx="2" />
                            <path d="M9 8h6M9 12h6M9 16h3" />
                        </svg>
                    </span>
                </div>
            @endif

            <div class="mt-6">
                <x-isi-artikel :html="$artikel->isiHtml()" />
            </div>

            {{-- Bagikan --}}
            <div class="mt-8 flex items-center gap-3 border-t border-[#e6ecea] pt-4" x-data="{
                tersalin: false,
                salin() {
                    navigator.clipboard.writeText(location.href);
                    this.tersalin = true;
                    setTimeout(() => this.tersalin = false, 2000);
                },
                bagikan() { navigator.share ? navigator.share({ title: document.title, url: location.href }) : this.salin(); }
            }">
                <span class="text-[12px] text-[#6b7a77]">Bagikan artikel ini</span>
                <button type="button" @click="bagikan()" aria-label="Bagikan"
                    class="flex h-8 w-8 items-center justify-center rounded-full border border-[#CFE7E1] text-[#17665E] transition hover:bg-[#E4F1EE]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </button>
                <button type="button" @click="salin()" aria-label="Salin tautan"
                    class="flex h-8 w-8 items-center justify-center rounded-full border border-[#CFE7E1] text-[#17665E] transition hover:bg-[#E4F1EE]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M10 14a4 4 0 005.7 0l3-3a4 4 0 00-5.7-5.7l-1 1M14 10a4 4 0 00-5.7 0l-3 3a4 4 0 005.7 5.7l1-1" />
                    </svg>
                </button>
                <span x-show="tersalin" x-cloak class="text-[12px] text-[#17665E]">Tautan tersalin</span>
            </div>

            {{-- Ajakan --}}
            <div class="mt-6 flex flex-wrap items-center justify-between gap-5 rounded-xl bg-[#E4F1EE] p-6">
                <div class="max-w-[420px]">
                    <h2 class="text-[18px] font-semibold text-[#12282A]">Butuh Bantuan atau Ingin Melapor?</h2>
                    <p class="mt-1 text-[12px] leading-5 text-[#4b5d5a]">
                        Kamu dapat menyampaikan laporan melalui Satgas Sakti dengan cara yang sesuai dengan ketentuanmu.
                        Informasi yang diberikan akan ditangani dengan hati-hati.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('laporan.create') }}"
                            class="flex h-[40px] items-center rounded-md bg-[#17665E] px-6 text-[13px] font-medium text-white transition hover:bg-[#0f4f49]">Buat
                            Laporan</a>
                        <a href="{{ route('informasi.index') }}"
                            class="flex h-[40px] items-center rounded-md border border-[#17665E] bg-white px-6 text-[13px] font-medium text-[#17665E] transition hover:bg-[#F3F6F5]">Pusat
                            Informasi</a>
                    </div>
                </div>
                <span class="hidden h-[80px] w-[80px] items-center justify-center rounded-full bg-[#CFE7E1] sm:flex">
                    <span
                        class="flex h-[48px] w-[48px] items-center justify-center rounded-full bg-[#17665E] text-white">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12l5 5 9-10" />
                        </svg>
                    </span>
                </span>
            </div>
        </article>

        {{-- SIDEBAR --}}
        <aside class="min-w-0 space-y-5">

            <div class="rounded-xl border border-[#e6ecea] bg-white p-5">
                <h2 class="text-[16px] font-semibold text-[#12282A]">Butuh Bantuan?</h2>
                <p class="mt-1 text-[12px] text-[#6b7a77]">Kamu tidak harus menghadapinya sendirian.</p>

                <div class="mt-3 flex items-center gap-3 rounded-lg bg-[#E4F1EE] p-3">
                    <span
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white text-[#17665E]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6l7-3z" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-[12px] font-semibold text-[#12282A]">Satgas Sakti</p>
                        <p class="text-[10px] text-[#4b5d5a]">Layanan pelaporan dan pendampingan</p>
                    </div>
                </div>

                <a href="{{ route('laporan.create') }}"
                    class="mt-3 flex h-[40px] items-center justify-center rounded-md bg-[#17665E] text-[13px] font-medium text-white transition hover:bg-[#0f4f49]">Buat
                    Laporan</a>
                <a href="{{ route('home') }}#faq"
                    class="mt-2 flex h-[40px] items-center justify-center rounded-md border border-[#17665E] bg-white text-[13px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">Lihat
                    FAQ</a>
            </div>

            <div class="rounded-xl border border-[#e6ecea] bg-white p-5">
                <h2 class="text-[16px] font-semibold text-[#12282A]">Artikel Terkait</h2>
                <p class="mt-1 text-[12px] text-[#6b7a77]">Informasi lain yang mungkin membantu.</p>

                <div class="mt-3 space-y-3">
                    @forelse ($terkait as $a)
                        <a href="{{ route('informasi.show', $a) }}"
                            class="flex items-center gap-3 rounded-lg p-1.5 transition hover:bg-[#F3F6F5]">
                            <x-informasi.sampul :artikel="$a" class="!h-[44px] !w-[44px]" />
                            <div class="min-w-0">
                                <p class="line-clamp-2 text-[12px] font-semibold leading-4 text-[#12282A]">
                                    {{ $a->judul }}</p>
                                <p class="mt-0.5 text-[10px] text-[#9aa9a6]">{{ $a->menit_baca }} menit membaca</p>
                            </div>
                        </a>
                    @empty
                        <p class="text-[12px] text-[#6b7a77]">Belum ada artikel terkait.</p>
                    @endforelse
                </div>

                <a href="{{ route('informasi.index') }}"
                    class="mt-3 inline-block text-[11px] text-[#17665E] hover:underline">Lihat semua artikel →</a>
            </div>

            <div class="rounded-xl border border-[#e6ecea] bg-white p-5">
                <h2 class="text-[16px] font-semibold text-[#12282A]">Cari Informasi</h2>
                <p class="mt-1 text-[12px] text-[#6b7a77]">Temukan topik yang kamu butuhkan.</p>
                <form method="GET" action="{{ route('informasi.index') }}" class="relative mt-3">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#6b7a77]"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M20 20l-4-4" />
                    </svg>
                    <input type="search" name="q" placeholder="Cari artikel..." aria-label="Cari artikel"
                        class="h-[40px] w-full rounded-md border border-[#dfe7e5] bg-white pl-9 pr-3 text-[12px] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]">
                </form>
            </div>

            <div class="rounded-xl bg-[#E4F1EE] p-5">
                <div class="flex items-center gap-2">
                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white text-[#17665E]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 11l8-7 8 7v9H4z" />
                        </svg>
                    </span>
                    <p class="text-[13px] font-semibold text-[#12282A]">Kamu Berhak Merasa Aman</p>
                </div>
                <p class="mt-2 text-[11px] leading-5 text-[#4b5d5a]">
                    Jika membutuhkan bantuan, jangan ragu untuk menghubungi Satgas Sakti.
                </p>
                <a href="{{ route('home') }}#faq"
                    class="mt-2 inline-block text-[11px] text-[#17665E] hover:underline">Informasi Kontak →</a>
            </div>
        </aside>
    </div>
</x-publik-layout>
