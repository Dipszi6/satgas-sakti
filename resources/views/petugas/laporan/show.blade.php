@php
    $kartu = 'rounded-xl border border-[#e6ecea] bg-white p-5';
    $judul = 'text-[16px] font-semibold text-[#12282A]';
    $label = 'text-[11px] text-[#6b7a77]';
    $nilai = 'mt-0.5 text-[13px] text-[#12282A]';
    $input =
        'mt-1.5 w-full rounded-md border border-[#dfe7e5] bg-white px-3 py-2 text-[13px] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $tombol =
        'mt-3 h-[40px] w-full rounded-md bg-[#17665E] text-[13px] font-medium text-white transition hover:bg-[#0f4f49]';
    $galat = 'mt-1 text-[12px] text-[#b42318]';
    $berikut = \App\Models\Laporan::TRANSISI[$laporan->status];
    $warnaUrgensi = [
        'tinggi' => 'border-[#f1c3be] bg-[#fdeceb] text-[#b42318]',
        'sedang' => 'border-[#f3d9a8] bg-[#FDF3E3] text-[#8a4b00]',
        'rendah' => 'border-[#CFE7E1] bg-[#E4F1EE] text-[#17665E]',
    ];
@endphp

<x-petugas-layout title="Detail Laporan {{ $laporan->kode }}" active="laporan">

    <a href="{{ route('petugas.laporan.index') }}" class="text-[12px] text-[#17665E] hover:underline">← Daftar
        Laporan</a>

    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="text-[28px] font-semibold leading-tight text-[#12282A]">Detail Laporan {{ $laporan->kode }}</h1>
        <x-petugas.status :status="$laporan->status" />
    </div>
    <p class="mt-1 text-[13px] text-[#6b7a77]">Dikirim {{ $laporan->created_at->translatedFormat('d F Y, H:i') }} WIB
    </p>

    @if (session('sukses'))
        <div class="mt-4 rounded-lg border border-[#CFE7E1] bg-[#E4F1EE] px-4 py-3 text-[13px] text-[#17665E]"
            role="status">
            {{ session('sukses') }}
        </div>
    @endif

    @if ($laporan->dianonimkan_at)
        <div class="mt-4 rounded-lg border border-[#e1e7e5] bg-[#F3F6F5] px-4 py-3 text-[13px] text-[#4b5d5a]"
            role="status">
            Data pribadi pada laporan ini telah dianonimkan pada
            {{ $laporan->dianonimkan_at->translatedFormat('d F Y') }}
            sesuai kebijakan retensi. Bukti, pesan, dan catatan sudah dihapus.
        </div>
    @endif

    @if (session('pin_baru'))
        <div class="mt-4 rounded-xl border border-[#f3d9a8] bg-[#FDF3E3] p-5" role="status" x-data="{
            tersalin: false,
            salin() {
                navigator.clipboard.writeText(@js(session('pin_baru')));
                this.tersalin = true;
                setTimeout(() => this.tersalin = false, 2000);
            }
        }">
            <p class="text-[14px] font-semibold text-[#7a4a00]">PIN baru berhasil dibuat.</p>
            <p class="mt-1 text-[12px] leading-5 text-[#7a4a00]">
                Sampaikan PIN ini kepada pelapor lewat kontak yang ia berikan, bersama Ticket ID
                <b>{{ $laporan->ticket_id }}</b>.
                PIN lama tidak berlaku lagi, dan halaman ini hanya menampilkan PIN baru sekali.
            </p>
            <p class="mt-3 font-mono text-[28px] font-bold tracking-[0.3em] text-[#12282A]">{{ session('pin_baru') }}
            </p>
            <button type="button" @click="salin()"
                class="mt-2 rounded-md border border-[#7a4a00] bg-white px-5 py-1.5 text-[12px] font-medium text-[#7a4a00] transition hover:bg-[#FDF3E3]">
                <span x-show="!tersalin">Salin PIN</span>
                <span x-show="tersalin" x-cloak>Tersalin</span>
            </button>
        </div>
    @endif

    <div class="mt-5 grid gap-5 xl:grid-cols-[1fr_360px]">
        <div class="min-w-0 space-y-5">

            <section class="{{ $kartu }}">
                <h2 class="{{ $judul }}">Ringkasan Laporan</h2>
                <dl class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <dt class="{{ $label }}">Kode Laporan</dt>
                        <dd class="{{ $nilai }}">{{ $laporan->kode }}</dd>
                    </div>
                    <div>
                        <dt class="{{ $label }}">Ticket ID</dt>
                        <dd class="{{ $nilai }} break-all">{{ $laporan->ticket_id }}</dd>
                    </div>
                    <div>
                        <dt class="{{ $label }}">Metode Pelaporan</dt>
                        <dd class="{{ $nilai }}">{{ $laporan->is_anonim ? 'Anonim' : 'Dengan Kontak' }}</dd>
                    </div>
                    <div>
                        <dt class="{{ $label }}">Kategori</dt>
                        <dd class="{{ $nilai }}">{{ $laporan->kategori }}</dd>
                    </div>
                    <div>
                        <dt class="{{ $label }}">Waktu Kejadian</dt>
                        <dd class="{{ $nilai }}">
                            {{ $laporan->tanggal_kejadian?->translatedFormat('d F Y') ?? 'Tidak disebutkan' }}</dd>
                    </div>
                    <div>
                        <dt class="{{ $label }}">Tingkat Urgensi</dt>
                        <dd class="mt-1">
                            @if ($laporan->urgensi)
                                <span
                                    class="inline-flex rounded-full border px-3 py-0.5 text-[11px] font-medium {{ $warnaUrgensi[$laporan->urgensi] }}">{{ ucfirst($laporan->urgensi) }}</span>
                            @else
                                <span class="text-[13px] text-[#6b7a77]">Belum ditentukan</span>
                            @endif
                        </dd>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-3">
                        <dt class="{{ $label }}">Subjek</dt>
                        <dd class="{{ $nilai }}">{{ $laporan->subjek }}</dd>
                    </div>
                    <div>
                        <dt class="{{ $label }}">Penanggung Jawab</dt>
                        <dd class="{{ $nilai }}">{{ $laporan->petugas?->name ?? 'Belum ada' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="{{ $kartu }}">
                <h2 class="{{ $judul }}">Kronologi Kejadian</h2>
                <p class="mt-3 whitespace-pre-line text-[13px] leading-6 text-[#12282A]">{{ $laporan->kronologi }}</p>
            </section>

            @unless ($laporan->is_anonim)
                <section class="{{ $kartu }}">
                    <h2 class="{{ $judul }}">Kontak Pelapor</h2>
                    <p class="mt-1 text-[12px] text-[#6b7a77]">Bersifat rahasia. Gunakan hanya untuk keperluan penanganan
                        laporan.</p>
                    <dl class="mt-4 grid gap-4 sm:grid-cols-3">
                        <div>
                            <dt class="{{ $label }}">Nama</dt>
                            <dd class="{{ $nilai }}">{{ $laporan->kontak_nama ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="{{ $label }}">WhatsApp / Telepon</dt>
                            <dd class="{{ $nilai }}">{{ $laporan->kontak_telepon ?? '-' }}</dd>
                        </div>
                        <div>
                            <dt class="{{ $label }}">Email</dt>
                            <dd class="{{ $nilai }} break-all">{{ $laporan->kontak_email ?? '-' }}</dd>
                        </div>
                    </dl>
                    @if ($laporan->bisaResetPin())
                        <div class="mt-4 border-t border-[#e6ecea] pt-4">
                            <p class="text-[12px] font-medium text-[#12282A]">Pelapor lupa PIN pelacakan?</p>
                            <p class="mt-0.5 text-[11px] leading-4 text-[#6b7a77]">
                                Pastikan identitasnya sudah diverifikasi lewat kontak di atas sebelum membuat PIN baru.
                            </p>
                            <form method="POST" action="{{ route('petugas.laporan.reset-pin', $laporan) }}"
                                onsubmit="return confirm('Buat PIN baru untuk laporan ini? PIN lama langsung tidak berlaku. Lanjutkan hanya jika identitas pelapor sudah diverifikasi.')">
                                @csrf
                                <button type="submit"
                                    class="mt-2 h-[38px] rounded-md border border-[#17665E] bg-white px-6 text-[12px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
                                    Reset PIN
                                </button>
                            </form>
                        </div>
                    @endif
                </section>
            @endunless

            <section class="{{ $kartu }}" x-data="{ pratinjau: null }" @keydown.escape.window="pratinjau = null">
                <h2 class="{{ $judul }}">Bukti Pendukung</h2>

                <div class="mt-3 space-y-3">
                    @forelse ($laporan->bukti as $b)
                        @php
                            $gambar = in_array($b->mime, ['image/jpeg', 'image/png'], true);
                            $pdf = $b->mime === 'application/pdf';
                            $lihat = route('petugas.laporan.bukti.lihat', [$laporan, $b]);
                            $data = ['url' => $lihat, 'nama' => $b->nama_asli, 'tipe' => $gambar ? 'gambar' : 'pdf'];
                        @endphp

                        <div class="flex flex-wrap items-center gap-4 rounded-lg bg-[#F3F6F5] p-3">

                            {{-- Thumbnail --}}
                            @if ($gambar || $pdf)
                                <button type="button" @click="pratinjau = @js($data)"
                                    aria-label="Pratinjau {{ $b->nama_asli }}"
                                    class="h-[72px] w-[96px] shrink-0 overflow-hidden rounded-md bg-white ring-1 ring-[#e1e9e7] transition hover:ring-[#17665E]">
                                    @if ($gambar)
                                        <img src="{{ $lihat }}" alt="" loading="lazy"
                                            class="h-full w-full object-cover">
                                    @else
                                        <span
                                            class="flex h-full flex-col items-center justify-center gap-1 text-[#b42318]">
                                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M6 3h8l4 4v14H6z" />
                                                <path d="M14 3v4h4" />
                                            </svg>
                                            <span class="text-[10px] font-semibold">PDF</span>
                                        </span>
                                    @endif
                                </button>
                            @endif

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[13px] text-[#12282A]">{{ $b->nama_asli }}</p>
                                <p class="text-[11px] text-[#6b7a77]">
                                    {{ strtoupper(pathinfo($b->nama_asli, PATHINFO_EXTENSION)) }} ·
                                    {{ number_format($b->ukuran / 1024, 0, ',', '.') }} KB · diunggah
                                    {{ $b->created_at->translatedFormat('d M Y, H:i') }}
                                </p>
                            </div>

                            <div class="flex shrink-0 gap-2">
                                @if ($gambar || $pdf)
                                    <button type="button" @click="pratinjau = @js($data)"
                                        class="rounded-md bg-[#17665E] px-4 py-1.5 text-[12px] font-medium text-white transition hover:bg-[#0f4f49]">
                                        Pratinjau
                                    </button>
                                @endif
                                <a href="{{ route('petugas.laporan.bukti', [$laporan, $b]) }}"
                                    class="rounded-md border border-[#17665E] bg-white px-4 py-1.5 text-[12px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
                                    Unduh
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-[13px] text-[#6b7a77]">Pelapor tidak melampirkan bukti.</p>
                    @endforelse
                </div>

                {{-- Jendela pratinjau --}}
                <div x-show="pratinjau" x-cloak
                    class="fixed inset-0 z-[70] flex items-center justify-center bg-black/60 p-4" role="dialog"
                    aria-modal="true" aria-label="Pratinjau bukti" @click.self="pratinjau = null">
                    <div
                        class="flex max-h-full w-full max-w-[960px] flex-col overflow-hidden rounded-xl bg-white shadow-xl">
                        <div class="flex items-center justify-between gap-3 border-b border-[#e6ecea] px-4 py-3">
                            <p class="truncate text-[13px] font-semibold text-[#12282A]"
                                x-text="pratinjau ? pratinjau.nama : ''"></p>
                            <button type="button" @click="pratinjau = null" aria-label="Tutup pratinjau"
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[#4b5d5a] hover:bg-[#F3F6F5]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round">
                                    <path d="M6 6l12 12M18 6L6 18" />
                                </svg>
                            </button>
                        </div>

                        <div class="min-h-0 flex-1 overflow-auto bg-[#F3F6F5]">
                            <template x-if="pratinjau && pratinjau.tipe === 'gambar'">
                                <img :src="pratinjau.url" alt="Pratinjau bukti"
                                    class="mx-auto max-h-[75vh] w-auto object-contain">
                            </template>
                            <template x-if="pratinjau && pratinjau.tipe === 'pdf'">
                                <iframe :src="pratinjau.url" title="Pratinjau PDF" class="h-[75vh] w-full"></iframe>
                            </template>
                        </div>

                        <p class="border-t border-[#e6ecea] px-4 py-2 text-[11px] text-[#6b7a77]">
                            Berkas tidak tampil? Tutup jendela ini dan gunakan tombol Unduh.
                        </p>
                    </div>
                </div>
            </section>

            <section class="{{ $kartu }}">
                <h2 class="{{ $judul }}">Riwayat Status</h2>
                <ol class="mt-4 space-y-4">
                    @forelse ($laporan->riwayat->reverse() as $r)
                        <li class="border-l-2 border-[#CFE7E1] pl-4">
                            <p class="text-[13px] font-medium text-[#12282A]">
                                {{ \App\Models\Laporan::LABEL_PETUGAS[$r->status_ke] ?? $r->status_ke }}
                            </p>
                            <p class="text-[11px] text-[#6b7a77]">
                                {{ $r->created_at->translatedFormat('d F Y, H:i') }} WIB · oleh
                                {{ $r->user?->name ?? ($r->status_dari === 'perlu_dilengkapi' && $r->status_ke === 'diterima' ? 'Pelapor' : 'Sistem') }}
                            </p>
                            @if ($r->keterangan)
                                <p class="mt-1 text-[12px] text-[#4b5d5a]">{{ $r->keterangan }}</p>
                            @endif
                        </li>
                    @empty
                        <li class="text-[13px] text-[#6b7a77]">Belum ada riwayat.</li>
                    @endforelse
                </ol>
            </section>
        </div>

        <div class="min-w-0 space-y-5">

            {{-- status --}}
            <section class="{{ $kartu }}">
                <h2 class="{{ $judul }}">Ubah Status</h2>

                @if ($berikut)
                    <form method="POST" action="{{ route('petugas.laporan.status', $laporan) }}" class="mt-3">
                        @csrf @method('PATCH')

                        <label for="status" class="text-[12px] text-[#12282A]">Status berikutnya</label>
                        <select id="status" name="status" class="{{ $input }}">
                            @foreach ($berikut as $s)
                                <option value="{{ $s }}" @selected(old('status') === $s)>
                                    {{ \App\Models\Laporan::LABEL_PETUGAS[$s] }}</option>
                            @endforeach
                        </select>
                        @if ($errors->getBag('status')->has('status'))
                            <p class="{{ $galat }}">{{ $errors->getBag('status')->first('status') }}</p>
                        @endif

                        <label for="keterangan" class="mt-3 block text-[12px] text-[#12282A]">Keterangan untuk pelapor
                            <span class="text-[#6b7a77]">(opsional)</span></label>
                        <textarea id="keterangan" name="keterangan" rows="2" maxlength="200" class="{{ $input }}"
                            placeholder="Tampil di riwayat penanganan pelapor.">{{ old('keterangan') }}</textarea>
                        <p class="mt-1 text-[11px] text-[#6b7a77]">Jangan cantumkan data pribadi. Teks ini dapat
                            dilihat
                            siapa pun yang memegang Ticket ID dan PIN.</p>
                        @if ($errors->getBag('status')->has('keterangan'))
                            <p class="{{ $galat }}">{{ $errors->getBag('status')->first('keterangan') }}</p>
                        @endif

                        <button type="submit" class="{{ $tombol }}">Simpan Status</button>
                    </form>
                @else
                    <p class="mt-3 text-[13px] text-[#6b7a77]">Laporan sudah selesai. Tidak ada perubahan status lagi.
                    </p>
                @endif
            </section>

            {{-- Urgensi --}}
            <section class="{{ $kartu }}">
                <h2 class="{{ $judul }}">Tingkat Urgensi</h2>
                <form method="POST" action="{{ route('petugas.laporan.urgensi', $laporan) }}" class="mt-3">
                    @csrf @method('PATCH')
                    <select name="urgensi" class="{{ $input }}" aria-label="Tingkat urgensi">
                        <option value="">Pilih tingkat urgensi</option>
                        @foreach (\App\Models\Laporan::URGENSI as $u)
                            <option value="{{ $u }}" @selected(old('urgensi', $laporan->urgensi) === $u)>{{ ucfirst($u) }}
                            </option>
                        @endforeach
                    </select>
                    @if ($errors->getBag('urgensi')->has('urgensi'))
                        <p class="{{ $galat }}">{{ $errors->getBag('urgensi')->first('urgensi') }}</p>
                    @endif
                    <button type="submit" class="{{ $tombol }}">Simpan Urgensi</button>
                </form>
            </section>

            {{-- Informasi  --}}
            <section class="{{ $kartu }}">
                <h2 class="{{ $judul }}">Percakapan dengan Pelapor</h2>
                <p class="mt-1 text-[11px] leading-4 text-[#6b7a77]">
                    Pesan terbaru dari petugas tampil di kotak "Informasi Petugas" pada halaman status pelapor.
                    Pelapor hanya dapat membalas saat status Perlu Dilengkapi.
                </p>

                <form method="POST" action="{{ route('petugas.laporan.pesan', $laporan) }}" class="mt-3">
                    @csrf
                    <textarea name="pesan" rows="3" maxlength="2000" class="{{ $input }}"
                        placeholder="Tulis informasi untuk pelapor..." aria-label="Informasi untuk pelapor">{{ old('pesan') }}</textarea>
                    @if ($errors->getBag('pesan')->has('pesan'))
                        <p class="{{ $galat }}">{{ $errors->getBag('pesan')->first('pesan') }}</p>
                    @endif
                    <button type="submit" class="{{ $tombol }}">Kirim ke Pelapor</button>
                </form>

                @if ($laporan->pesan->isNotEmpty())
                    <ul class="mt-4 space-y-3 border-t border-[#e6ecea] pt-4">
                        @foreach ($laporan->pesan->reverse() as $p)
                            <li
                                class="rounded-lg px-3 py-2 {{ $p->pengirim === 'pelapor' ? 'bg-[#FDF3E3]' : 'bg-[#F3F6F5]' }}">
                                <p
                                    class="text-[10px] font-semibold {{ $p->pengirim === 'pelapor' ? 'text-[#8a4b00]' : 'text-[#17665E]' }}">
                                    {{ $p->pengirim === 'pelapor' ? 'Pelapor' : $p->user?->name ?? 'Petugas' }}
                                </p>
                                <p class="mt-0.5 whitespace-pre-line text-[12px] leading-5 text-[#12282A]">
                                    {{ $p->isi }}</p>
                                <p class="mt-0.5 text-[10px] text-[#9aa9a6]">
                                    {{ $p->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Catatan --}}
            <section class="{{ $kartu }}">
                <h2 class="{{ $judul }}">Catatan Internal</h2>
                <p class="mt-1 text-[11px] text-[#6b7a77]">Hanya terlihat oleh petugas. Tidak tampil ke pelapor.</p>

                <form method="POST" action="{{ route('petugas.laporan.catatan', $laporan) }}" class="mt-3">
                    @csrf
                    <textarea name="catatan" rows="3" maxlength="5000" class="{{ $input }}"
                        placeholder="Tulis catatan penanganan..." aria-label="Catatan internal">{{ old('catatan') }}</textarea>
                    @if ($errors->getBag('catatan')->has('catatan'))
                        <p class="{{ $galat }}">{{ $errors->getBag('catatan')->first('catatan') }}</p>
                    @endif
                    <button type="submit" class="{{ $tombol }}">Simpan Catatan</button>
                </form>

                @if ($laporan->caseNotes->isNotEmpty())
                    <ul class="mt-4 space-y-3 border-t border-[#e6ecea] pt-4">
                        @foreach ($laporan->caseNotes as $c)
                            <li>
                                <p class="whitespace-pre-line text-[12px] leading-5 text-[#12282A]">
                                    {{ $c->isi }}</p>
                                <p class="text-[10px] text-[#9aa9a6]">
                                    {{ $c->created_at->translatedFormat('d F Y, H:i') }} WIB ·
                                    {{ $c->user?->name ?? 'Petugas' }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
</x-petugas-layout>
