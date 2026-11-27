@php
    $kartu = 'rounded-xl border border-[#e6ecea] bg-white p-5';
    $judul = 'text-[16px] font-semibold text-[#12282A]';
    $label = 'text-[11px] text-[#6b7a77]';
    $nilai = 'mt-0.5 text-[13px] text-[#12282A]';
@endphp

<x-dashboard-layout title="Tinjau {{ $laporan->kode }}" active="pemantauan" subjudul="Pemantauan Laporan">

    <a href="{{ route('ketua.pemantauan') }}" class="text-[12px] text-[#17665E] hover:underline">← Pemantauan Laporan</a>

    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="text-[28px] font-semibold leading-tight text-[#12282A]">Tinjau Laporan {{ $laporan->kode }}</h1>
        <x-petugas.status :status="$laporan->status" />
    </div>
    <p class="mt-1 text-[13px] text-[#6b7a77]">Dikirim {{ $laporan->created_at->translatedFormat('d F Y, H:i') }} WIB</p>

    <div class="mt-5 max-w-[860px] space-y-5">

        <section class="{{ $kartu }}">
            <h2 class="{{ $judul }}">Ringkasan</h2>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="{{ $label }}">Kategori</dt>
                    <dd class="{{ $nilai }}">{{ $laporan->kategori }}</dd>
                </div>
                <div>
                    <dt class="{{ $label }}">Metode Pelaporan</dt>
                    <dd class="{{ $nilai }}">{{ $laporan->is_anonim ? 'Anonim' : 'Dengan Kontak' }}</dd>
                </div>
                <div>
                    <dt class="{{ $label }}">Tingkat Urgensi</dt>
                    <dd class="{{ $nilai }}">
                        {{ $laporan->urgensi ? ucfirst($laporan->urgensi) : 'Belum ditentukan' }}</dd>
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <dt class="{{ $label }}">Subjek</dt>
                    <dd class="{{ $nilai }}">{{ $laporan->subjek }}</dd>
                </div>
                <div>
                    <dt class="{{ $label }}">Penanggung Jawab</dt>
                    <dd class="{{ $nilai }}">{{ $laporan->petugas?->name ?? 'Belum ada' }}</dd>
                </div>
                <div>
                    <dt class="{{ $label }}">Terakhir Diperbarui</dt>
                    <dd class="{{ $nilai }}">{{ $laporan->updated_at->translatedFormat('d F Y, H:i') }} WIB
                    </dd>
                </div>
                <div>
                    <dt class="{{ $label }}">Aktivitas Penanganan</dt>
                    <dd class="{{ $nilai }}">{{ $laporan->bukti_count }} bukti ·
                        {{ $laporan->case_notes_count }} catatan · {{ $laporan->pesan_count }} pesan</dd>
                </div>
            </dl>
            <p class="mt-4 rounded-md bg-[#F3F6F5] px-3 py-2 text-[11px] leading-5 text-[#6b7a77]">
                Kronologi, kontak pelapor, bukti, dan isi catatan internal hanya dapat diakses petugas penanganan.
            </p>
        </section>

        <section class="{{ $kartu }}">
            <h2 class="{{ $judul }}">Riwayat Status</h2>
            <ol class="mt-4 space-y-4">
                @forelse ($laporan->riwayat->reverse() as $r)
                    <li class="border-l-2 border-[#CFE7E1] pl-4">
                        <p class="text-[13px] font-medium text-[#12282A]">
                            {{ \App\Models\Laporan::LABEL_PETUGAS[$r->status_ke] ?? $r->status_ke }}</p>
                        <p class="text-[11px] text-[#6b7a77]">
                            {{ $r->created_at->translatedFormat('d F Y, H:i') }} WIB · oleh
                            {{ $r->user?->name ?? ($r->status_dari === 'perlu_dilengkapi' ? 'Pelapor' : 'Sistem') }}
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
</x-dashboard-layout>
