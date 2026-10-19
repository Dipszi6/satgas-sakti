@php
    [$selesai, $aktif] = \App\Models\Laporan::TAHAP[$laporan->status];

    $langkah = [
        ['judul' => 'Laporan Diterima', 'status' => 'diterima', 'desk' => 'Laporan berhasil diterima oleh sistem.'],
        ['judul' => 'Verifikasi Laporan', 'status' => 'terverifikasi', 'desk' => 'Menunggu pemeriksaan kelengkapan informasi.'],
        ['judul' => 'Penanganan Laporan', 'status' => 'tindak_lanjut', 'desk' => 'Dilakukan sesuai hasil verifikasi dan prosedur.'],
        ['judul' => 'Tindak Lanjut dan Penyelesaian', 'status' => 'selesai', 'desk' => 'Status akan diperbarui sesuai perkembangan laporan.'],
    ];

    $tahapDari = ['diterima' => 1, 'perlu_dilengkapi' => 2, 'terverifikasi' => 2, 'investigasi' => 3, 'tindak_lanjut' => 4, 'selesai' => 4];
    $catatanTahap = [];
    foreach ($laporan->riwayat as $r) {
        if ($r->user_id && $r->keterangan) {
            $catatanTahap[$tahapDari[$r->status_ke]] = $r->keterangan;
        }
    }
@endphp

<x-publik-layout title="Detail Status Laporan" :crumbs="['Beranda' => route('home'), 'Lacak Laporan' => route('laporan.lacak'), 'Detail Status Laporan' => null]">

    <h1 class="mt-4 text-[30px] font-semibold leading-tight text-[#12282A]">Detail Status Laporan</h1>
    <p class="mt-1 text-[14px] text-[#6b7a77]">Pantau perkembangan dan riwayat penanganan laporan Anda.</p>
    @if (session('sukses'))
        <div class="mt-4 rounded-lg border border-[#CFE7E1] bg-[#E4F1EE] px-4 py-3 text-[13px] text-[#17665E]"
            role="status">
            {{ session('sukses') }}
        </div>
    @endif

    <section class="mt-6 rounded-2xl bg-[#F3F6F5] p-6 sm:p-8">

        <div class="rounded-xl border border-[#e6ecea] bg-white p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex items-start gap-3">
                    <span
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#E4F1EE] text-[#17665E]">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="5" y="3" width="14" height="18" rx="2" />
                            <path d="M9 8h6M9 12h6M9 16h4" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-[20px] font-semibold text-[#12282A]">Ringkasan Laporan</h2>
                        <p class="text-[12px] text-[#6b7a77]">Informasi dasar dan status terkini laporan Anda.</p>
                    </div>
                </div>
                <span
                    class="inline-flex items-center gap-2 rounded-full bg-[#E4F1EE] px-4 py-1.5 text-[12px] font-semibold text-[#17665E]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#17665E]"></span>
                    {{ $laporan->labelStatus() }}
                </span>
            </div>

            <dl class="mt-5 grid gap-4 border-t border-[#e6ecea] pt-5 text-[13px] sm:grid-cols-3">
                <div>
                    <dt class="text-[11px] text-[#6b7a77]">Ticket ID</dt>
                    <dd class="mt-1 break-all text-[#12282A]">{{ $laporan->ticket_id }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] text-[#6b7a77]">Tanggal Laporan</dt>
                    <dd class="mt-1 text-[#12282A]">{{ $laporan->created_at->translatedFormat('d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] text-[#6b7a77]">Subjek Laporan</dt>
                    <dd class="mt-1 text-[#12282A]">{{ $laporan->subjek }}</dd>
                </div>
            </dl>
        </div>

        @if ($laporan->status === 'perlu_dilengkapi')
            <div class="mt-5 rounded-xl border border-[#f3d9a8] bg-[#FDF3E3] p-6">
                <div class="flex items-start gap-3">
                    <span
                        class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#F0A83A] text-[12px] font-bold text-white">!</span>
                    <div>
                        <h2 class="text-[18px] font-semibold text-[#7a4a00]">Lengkapi Laporan</h2>
                        <p class="mt-1 text-[12px] leading-5 text-[#7a4a00]">
                            Petugas membutuhkan informasi tambahan. Lengkapi laporan pada kartu di atas.
                            lalu kirim jawaban atau berkas tambahan di sini.
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('laporan.lengkapi') }}" enctype="multipart/form-data"
                    class="mt-4 space-y-4" x-data="{ nama: [] }">
                    @csrf

                    <div>
                        <label for="pesan" class="block text-[13px] text-[#12282A]">Informasi tambahan</label>
                        <textarea id="pesan" name="pesan" rows="4" maxlength="2000"
                            placeholder="Tulis informasi yang diminta petugas..."
                            class="mt-1.5 w-full rounded-md border border-[#e6d3ad] bg-white px-4 py-2.5 text-[13px] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]">{{ old('pesan') }}</textarea>
                    </div>

                    <div>
                        <label for="bukti" class="block text-[13px] text-[#12282A]">Berkas tambahan <span
                                class="text-[#6b7a77]">(opsional)</span></label>
                        <input id="bukti" name="bukti[]" type="file" multiple accept=".jpg,.jpeg,.png,.pdf"
                            @change="nama = [...$event.target.files].map(f => f.name)"
                            class="mt-1.5 block w-full text-[12px] file:mr-4 file:rounded-md file:border-0 file:bg-white file:px-4 file:py-2 file:text-[12px] file:font-medium file:text-[#17665E]">
                        <p class="mt-1 text-[11px] text-[#7a4a00]">JPG, PNG, atau PDF. Maksimal 5 berkas, masing-masing 5
                            MB. Hindari data pribadi yang tidak diperlukan.</p>
                        <ul x-show="nama.length" x-cloak class="mt-2 space-y-0.5 text-[12px] text-[#12282A]">
                            <template x-for="n in nama" :key="n">
                                <li x-text="'• ' + n"></li>
                            </template>
                        </ul>
                    </div>

                    @if ($errors->getBag('lengkapi')->any())
                        <p class="rounded-md bg-[#fdeceb] px-3 py-2 text-[12px] text-[#b42318]" role="alert">
                            {{ $errors->getBag('lengkapi')->first() }}
                        </p>
                    @endif

                    <button type="submit"
                        class="h-[42px] rounded-md bg-[#17665E] px-8 text-[13px] font-semibold text-white transition hover:bg-[#0f4f49]">
                        Kirim Informasi
                    </button>
                </form>
            </div>
        @endif

        <div class="mt-5 grid gap-5 lg:grid-cols-[1fr_340px]">

            <div class="rounded-xl border border-[#e6ecea] bg-white p-6">
                <h2 class="text-[20px] font-semibold text-[#12282A]">Riwayat Penanganan</h2>
                <p class="mt-1 text-[12px] text-[#6b7a77]">Perkembangan status laporan dari waktu ke waktu.</p>

                <ol class="mt-6">
                    @foreach ($langkah as $i => $l)
                        @php
                            $no = $i + 1;
                            $done = $no <= $selesai;
                            $act = $no === $aktif;
                            $waktu = $done ? $laporan->riwayat->firstWhere('status_ke', $l['status'])?->created_at : null;
                            $catatan = $catatanTahap[$no] ?? null;
                        @endphp

                        <li class="relative pb-7 pl-9 last:pb-0">
                            @unless ($loop->last)
                                <span
                                    class="absolute left-[9px] top-5 h-full w-px {{ $done ? 'bg-[#17665E]' : 'bg-[#cfd8d6]' }}"></span>
                            @endunless

                            <span
                                class="absolute left-0 top-0.5 flex h-5 w-5 items-center justify-center rounded-full
                                                    {{ $done ? 'bg-[#17665E] text-white' : ($act ? 'border-2 border-[#17665E] bg-white' : 'border-2 border-[#c3cecb] bg-white') }}">
                                @if ($done)
                                    <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12l5 5 9-10" />
                                    </svg>
                                @elseif ($act)
                                    <span class="h-2 w-2 rounded-full bg-[#17665E]"></span>
                                @endif
                            </span>

                            <p
                                class="text-[14px] {{ $done || $act ? 'font-semibold text-[#17665E]' : 'font-medium text-[#4b5d5a]' }}">
                                {{ $l['judul'] }}
                            </p>

                            <p class="mt-0.5 text-[12px] leading-5 text-[#6b7a77]">
                                @if ($laporan->status === 'perlu_dilengkapi' && $no === 2)
                                    Petugas membutuhkan informasi tambahan. Lihat kotak Informasi Petugas.
                                @elseif ($act)
                                    Sedang diproses oleh petugas.
                                @else
                                    {{ $l['desk'] }}
                                @endif
                            </p>

                            @if ($waktu)
                                <p class="mt-0.5 text-[10px] text-[#9aa9a6]">{{ $waktu->translatedFormat('d F Y, H:i') }} WIB
                                </p>
                            @endif
                            @if ($catatan)
                                <p class="mt-2 rounded-md bg-[#F3F6F5] px-3 py-2 text-[12px] leading-5 text-[#4b5d5a]">
                                    {{ $catatan }}
                                </p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="space-y-5">
                <div class="rounded-xl border border-[#e6ecea] bg-white p-6">
                    <h2 class="text-[18px] font-semibold text-[#12282A]">Informasi Petugas</h2>

                    <div class="mt-4 flex items-start gap-3">
                        <span
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#E4F1EE] text-[#17665E]">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.6" stroke-linecap="round">
                                <circle cx="12" cy="8" r="3.5" />
                                <path d="M5 20c0-3.9 3.1-7 7-7s7 3.1 7 7" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-[13px] text-[#12282A]">Informasi petugas</p>
                            @if ($infoPetugas)
                                <p class="mt-0.5 whitespace-pre-line text-[12px] leading-5 text-[#4b5d5a]">
                                    {{ $infoPetugas->isi }}
                                </p>
                                <p class="mt-1 text-[10px] text-[#9aa9a6]">
                                    {{ $infoPetugas->created_at->translatedFormat('d F Y, H:i') }} WIB
                                </p>
                            @else
                                <p class="mt-0.5 text-[12px] text-[#6b7a77]">Belum ada informasi tambahan.</p>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 border-t border-[#e6ecea] pt-4">
                        <p class="text-[12px] font-medium text-[#12282A]">Perlu bantuan?</p>
                        <p class="mt-0.5 text-[12px] text-[#6b7a77]">Hubungi layanan resmi Satgas PPKS kampus.</p>
                        <a href="{{ route('home') }}#faq"
                            class="mt-1 inline-block text-[12px] text-[#17665E] hover:underline">Informasi Kontak Satgas
                            →</a>
                    </div>
                </div>

                <div class="rounded-xl bg-[#E4F1EE] p-5">
                    <div class="flex items-center gap-2">
                        <span
                            class="flex h-4 w-4 items-center justify-center rounded-full bg-[#17665E] text-[10px] font-bold text-white">i</span>
                        <p class="text-[13px] font-semibold text-[#12282A]">Jaga kerahasiaan laporan</p>
                    </div>
                    <p class="mt-2 text-[12px] leading-5 text-[#4b5d5a]">
                        Jangan bagikan Ticket ID dan PIN kepada pihak yang tidak berwenang.
                    </p>
                </div>

                <a href="{{ route('home') }}"
                    class="flex h-[42px] w-full items-center justify-center rounded-md border border-[#17665E] bg-white text-[13px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
</x-publik-layout>