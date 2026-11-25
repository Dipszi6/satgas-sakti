<x-publik-layout title="Chatbot AI" active="informasi" :crumbs="['Beranda' => route('home'), 'Chatbot AI' => null]">

    <script>
        function chatbot() {
            return {
                url: @json(route('chatbot.tanya')),
                token: @json(csrf_token()),
                pesan: [{
                    dari: 'bot',
                    jenis: 'sambutan',
                    judul: 'Halo! Saya Asisten Satgas Sakti',
                    teks: 'Saya siap membantu menjawab pertanyaan seputar PPKS, panduan pelaporan, dan layanan bantuan di kampus.',
                    kecil: 'Silakan pilih pertanyaan atau ketik pesanmu.',
                }],
                input: '',
                memuat: false,
                sudah: [],
                saran: ['Bagaimana cara membuat laporan?', 'Apa itu PPKS?', 'Ke mana mencari bantuan?'],

                get saranSisa() {
                    return this.saran.filter(s => !this.sudah.includes(s));
                },

                waktu() {
                    return new Date().toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit'
                    }).replace(':', '.');
                },
                gulir() {
                    this.$nextTick(() => {
                        this.$refs.gulir.scrollTop = this.$refs.gulir.scrollHeight;
                    });
                },

                async kirim(teks) {
                    teks = (teks ?? this.input).trim();
                    if (!teks || this.memuat) return;

                    this.sudah.push(teks);
                    this.pesan.push({
                        dari: 'user',
                        teks,
                        waktu: this.waktu()
                    });
                    this.input = '';
                    this.memuat = true;
                    this.gulir();

                    try {
                        const res = await fetch(this.url, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.token,
                            },
                            body: JSON.stringify({
                                pertanyaan: teks
                            }),
                        });
                        if (res.status === 429) throw new Error('batas');
                        if (!res.ok) throw new Error('gagal');
                        this.pesan.push({
                            dari: 'bot',
                            ...(await res.json())
                        });
                    } catch (e) {
                        this.pesan.push({
                            dari: 'bot',
                            jenis: 'cadangan',
                            sumber: [],
                            aksi: [],
                            kontak: [],
                            teks: e.message === 'batas' ?
                                'Terlalu banyak pertanyaan dalam waktu singkat. Coba lagi sebentar lagi.' :
                                'Maaf, terjadi gangguan. Silakan coba lagi atau hubungi Satgas PPKS.',
                        });
                    } finally {
                        this.memuat = false;
                        this.gulir();
                    }
                },
            };
        }
    </script>

    <a href="{{ route('home') }}"
        class="mt-3 inline-flex items-center gap-2 text-[14px] font-semibold text-[#17665E] hover:underline">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M19 12H5M11 6l-6 6 6 6" />
        </svg>
        Kembali
    </a>

    <div x-data="chatbot()" class="mt-4 overflow-hidden rounded-2xl border border-[#e6ecea] bg-[#F3F6F5]">

        {{-- Kepala --}}
        <div class="flex items-center justify-between gap-4 border-b border-[#e6ecea] bg-white px-5 py-4">
            <div class="flex items-center gap-3">
                <span
                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#E4F1EE] text-[#17665E]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="8" width="16" height="11" rx="3" />
                        <path d="M12 4v4M9 13v1M15 13v1" />
                        <circle cx="12" cy="3.5" r="1" />
                    </svg>
                </span>
                <div>
                    <h1 class="text-[18px] font-semibold text-[#12282A]">Asisten Satgas Sakti</h1>
                    <p class="text-[12px] text-[#6b7a77]">Asisten informasi PPKS dan layanan bantuan kampus</p>
                </div>
            </div>
            <span class="hidden items-center gap-2 text-[12px] text-[#4b5d5a] sm:flex">
                <span class="h-2.5 w-2.5 rounded-full bg-[#27A468]"></span>Siap membantu
            </span>
        </div>

        {{-- Percakapan --}}
        <div x-ref="gulir" class="h-[420px] space-y-5 overflow-y-auto px-5 py-5 sm:h-[460px]" aria-live="polite"
            aria-label="Percakapan">
            <template x-for="(p, i) in pesan" :key="i">
                <div>
                    {{-- Pesan pengguna --}}
                    <template x-if="p.dari === 'user'">
                        <div class="flex justify-end">
                            <div class="max-w-[85%] rounded-xl bg-[#17665E] px-5 py-3 text-white sm:max-w-[520px]">
                                <p class="whitespace-pre-line break-words text-[13px] leading-6" x-text="p.teks"></p>
                                <p class="mt-1 text-[10px] text-white/70" x-text="'Pengguna · ' + p.waktu"></p>
                            </div>
                        </div>
                    </template>

                    {{-- Pesan asisten --}}
                    <template x-if="p.dari === 'bot'">
                        <div class="flex items-start gap-3">
                            <span
                                class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#E4F1EE] text-[#17665E]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="4" y="8" width="16" height="11" rx="3" />
                                    <path d="M12 4v4M9 13v1M15 13v1" />
                                </svg>
                            </span>

                            <div class="min-w-0 max-w-[88%] sm:max-w-[680px]">
                                <div class="rounded-xl border px-5 py-3"
                                    :class="p.jenis === 'darurat' ? 'border-[#f3d9a8] bg-[#FDF3E3]' :
                                        'border-[#e1e9e7] bg-white'">
                                    <p class="text-[13px] font-semibold text-[#17665E]"
                                        x-text="p.judul || 'Asisten Satgas Sakti'"></p>
                                    <p class="mt-1 whitespace-pre-line break-words text-[13px] leading-6 text-[#2b3a38]"
                                        x-text="p.teks"></p>
                                    <p x-show="p.kecil" class="mt-1 text-[11px] text-[#9aa9a6]" x-text="p.kecil"></p>

                                    <ul x-show="p.kontak && p.kontak.length" class="mt-3 space-y-2 text-[12px]">
                                        <template x-for="k in (p.kontak || [])" :key="k.label">
                                            <li>
                                                <p class="text-[#7a4a00]" x-text="k.label"></p>
                                                <a :href="k.href" class="font-semibold text-[#12282A] underline"
                                                    x-text="k.nilai"></a>
                                            </li>
                                        </template>
                                    </ul>

                                    <p x-show="p.jenis === 'jawaban'" class="mt-2 text-[11px] text-[#9aa9a6]">
                                        Informasi awal berdasarkan Knowledge Base Satgas Sakti. Bukan pengganti
                                        keputusan resmi Satgas PPKS.
                                    </p>
                                </div>

                                <div x-show="(p.sumber && p.sumber.length) || (p.aksi && p.aksi.length)"
                                    class="mt-2 flex flex-wrap gap-2">
                                    <template x-for="s in (p.sumber || [])" :key="s.url">
                                        <a :href="s.url"
                                            class="inline-flex items-center gap-2 rounded-md bg-[#DDEFEA] px-3 py-1.5 text-[12px] text-[#17665E] hover:bg-[#CFE7E1]">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <rect x="8" y="8" width="12" height="12" rx="2" />
                                                <path d="M4 16V6a2 2 0 012-2h10" />
                                            </svg>
                                            <span>Sumber: <span x-text="s.judul"></span></span>
                                        </a>
                                    </template>
                                    <template x-for="a in (p.aksi || [])" :key="a.url">
                                        <a :href="a.url"
                                            class="rounded-md border border-[#17665E] bg-white px-3 py-1.5 text-[12px] text-[#17665E] hover:bg-[#E4F1EE]"
                                            x-text="a.label"></a>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            {{-- Sedang mengetik --}}
            <div x-show="memuat" x-cloak class="flex items-center gap-3">
                <span
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#E4F1EE] text-[#17665E]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="8" width="16" height="11" rx="3" />
                        <path d="M12 4v4M9 13v1M15 13v1" />
                    </svg>
                </span>
                <div class="flex gap-1.5 rounded-xl border border-[#e1e9e7] bg-white px-4 py-3" role="status"
                    aria-label="Asisten sedang mengetik">
                    <span class="h-2 w-2 animate-bounce rounded-full bg-[#9fcbc4]"></span>
                    <span class="h-2 w-2 animate-bounce rounded-full bg-[#9fcbc4] [animation-delay:150ms]"></span>
                    <span class="h-2 w-2 animate-bounce rounded-full bg-[#9fcbc4] [animation-delay:300ms]"></span>
                </div>
            </div>
        </div>

        {{-- Saran pertanyaan --}}
        <div class="px-5 pb-3" x-show="saranSisa.length">
            <p class="text-[13px] font-semibold text-[#4b5d5a]"
                x-text="sudah.length ? 'Pertanyaan lainnya' : 'Pertanyaan yang mungkin kamu butuhkan'"></p>
            <div class="mt-2 flex flex-wrap gap-3">
                <template x-for="(s, i) in saranSisa" :key="s">
                    <button type="button" @click="kirim(s)" :disabled="memuat"
                        class="flex items-center gap-2 rounded-lg border border-[#d4e5e1] bg-white px-4 py-2.5 text-[12px] text-[#17665E] transition hover:bg-[#E4F1EE] disabled:opacity-50">
                        <span x-show="!sudah.length"
                            class="flex h-5 w-5 items-center justify-center rounded-full bg-[#E4F1EE] text-[11px] font-semibold"
                            x-text="i + 1"></span>
                        <span x-text="s"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- Kolom input --}}
        <form @submit.prevent="kirim()" class="px-5 pb-5">
            <div class="flex items-center gap-3 rounded-xl border border-[#d4e5e1] bg-white px-4 py-2.5">
                <label for="pertanyaan" class="sr-only">Ketik pertanyaan Anda</label>
                <input id="pertanyaan" type="text" x-model="input" maxlength="500" autocomplete="off"
                    placeholder="Ketik pertanyaan Anda..."
                    class="min-w-0 flex-1 border-0 bg-transparent px-1 py-2 text-[14px] placeholder:text-[#a3b0ad] focus:outline-none focus:ring-0">
                <button type="submit" :disabled="memuat || !input.trim()" aria-label="Kirim pertanyaan"
                    class="flex h-10 w-11 shrink-0 items-center justify-center rounded-lg bg-[#17665E] text-white transition hover:bg-[#0f4f49] disabled:opacity-50">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 11.5L20 4l-5 16-3.5-6.5z" />
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <p class="mt-3 px-2 text-[11px] leading-5 text-[#6b7a77]">
        Hindari memasukkan nama, nomor telepon, atau informasi pribadi sensitif ke dalam percakapan.
        Asisten ini hanya memberi informasi awal, bukan pengganti keputusan resmi Satgas PPKS atau konsultasi
        profesional.
    </p>
</x-publik-layout>
