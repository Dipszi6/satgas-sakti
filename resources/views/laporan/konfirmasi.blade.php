<x-publik-layout title="Konfirmasi Laporan" :crumbs="['Beranda' => route('home'), 'Buat Laporan' => route('laporan.create'), 'Konfirmasi Laporan' => null]">


    <script>
        function tiketKonfirmasi() {
            return {
                tampil: false,
                tersalin: false,
                terunduh: false,

                unduh() {
                    const isi = [
                        'TIKET PELACAKAN LAPORAN - SATGAS SAKTI',
                        '',
                        'Ticket ID : ' + @json($tiket['ticket_id']),
                        'PIN       : ' + @json($tiket['pin']),
                        '',
                        'Dibuat    : ' + new Date().toLocaleString('id-ID'),
                        'Lacak di  : ' + @json(route('laporan.lacak')),
                        '',
                        'PENTING',
                        '- Jangan bagikan PIN kepada siapa pun.',
                        '- PIN tidak dapat dilihat kembali jika hilang.',
                        '- Hapus berkas ini setelah disimpan di tempat yang aman, terutama jika perangkat dipakai bersama.',
                    ].join('\r\n');

                    const url = URL.createObjectURL(new Blob([isi], {
                        type: 'text/plain;charset=utf-8'
                    }));
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'tiket-pelacakan.txt';
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    setTimeout(() => URL.revokeObjectURL(url), 1000);

                    this.terunduh = true;
                    setTimeout(() => this.terunduh = false, 3000);
                },
            };
        }
    </script>
    <section class="mt-5 rounded-2xl bg-[#F3F6F5] px-6 py-10">
        <div class="mx-auto max-w-[508px]" x-data="tiketKonfirmasi()">

            <div class="text-center">
                <span class="mx-auto flex h-[54px] w-[54px] items-center justify-center rounded-full bg-[#D5EFE2]">
                    <span
                        class="flex h-[40px] w-[40px] items-center justify-center rounded-full bg-[#27A468] text-white">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12l5 5 9-10" />
                        </svg>
                    </span>
                </span>
                <h1 class="mt-4 text-[28px] font-semibold text-[#12282A]">Laporan Berhasil Dikirim!</h1>
                <p class="mx-auto mt-2 max-w-[330px] text-[13px] leading-5 text-[#6b7a77]">
                    Terima kasih telah melapor. Laporan kamu telah diterima dan akan ditinjau petugas Satgas PPKS.
                </p>
            </div>

            <div class="mt-6 rounded-xl border border-[#e6ecea] bg-white p-6">
                <h2 class="text-[18px] font-semibold text-[#12282A]">Informasi Pelacakan Laporan</h2>
                <p class="mt-1 text-[12px] text-[#6b7a77]">Simpan kedua informasi ini untuk memeriksa status laporanmu.
                </p>

                <div class="mt-4 flex items-center justify-between rounded-lg bg-[#F1F6F5] px-4 py-3">
                    <div>
                        <p class="text-[11px] text-[#6b7a77]">Nomor Tiket (Ticket ID)</p>
                        <p class="mt-0.5 font-mono text-[18px] font-bold tracking-wide text-[#17665E]">
                            {{ $tiket['ticket_id'] }}</p>
                    </div>
                    <button type="button" class="text-[12px] font-medium text-[#17665E] hover:underline"
                        @click="navigator.clipboard.writeText('{{ $tiket['ticket_id'] }}'); tersalin = true; setTimeout(() => tersalin = false, 2000)">
                        <span x-show="!tersalin">Salin</span>
                        <span x-show="tersalin" x-cloak>Tersalin</span>
                    </button>
                </div>

                <div class="mt-3 flex items-center justify-between rounded-lg bg-[#F1F6F5] px-4 py-3">
                    <div>
                        <p class="text-[11px] text-[#6b7a77]">PIN Pelacakan</p>
                        <p class="mt-0.5 font-mono text-[18px] font-bold tracking-[0.25em] text-[#17665E]"
                            x-text="tampil ? '{{ $tiket['pin'] }}' : '••••••'">••••••</p>
                    </div>
                    <button type="button" class="text-[12px] font-medium text-[#17665E] hover:underline"
                        @click="tampil = !tampil">
                        <span x-text="tampil ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</span>
                    </button>
                </div>
                <button type="button" @click="unduh()"
                    class="mt-3 flex h-[40px] w-full items-center justify-center gap-2 rounded-md border border-[#17665E] bg-white text-[13px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 4v11M7 11l5 5 5-5M5 20h14" />
                    </svg>
                    <span x-show="!terunduh">Unduh Ticket ID dan PIN (.txt)</span>
                    <span x-show="terunduh" x-cloak>Berkas diunduh</span>
                </button>
            </div>

            <div class="mt-4 flex items-start gap-3 rounded-lg border border-[#f3d9a8] bg-[#FDF3E3] px-4 py-3">
                <span
                    class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#F0A83A] text-[12px] font-bold text-white">!</span>
                <p>Jangan bagikan PIN kepada orang lain. Simpan di tempat yang aman. Jika kamu mengunduh berkasnya, hapus dari perangkat yang dipakai bersama setelah dicatat.</p>
            </div>

            <a href="{{ route('laporan.lacak') }}"
                class="mt-5 flex h-[44px] w-full items-center justify-center rounded-md bg-[#17665E] text-[14px] font-semibold text-white transition hover:bg-[#0f4f49]">
                Lacak Laporan
            </a>
            <a href="{{ route('home') }}"
                class="mt-3 flex h-[40px] w-full items-center justify-center rounded-md border border-[#17665E] bg-white text-[13px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
                Kembali ke Beranda
            </a>
        </div>
    </section>
</x-publik-layout>
