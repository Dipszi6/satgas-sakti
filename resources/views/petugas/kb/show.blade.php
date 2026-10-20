<x-petugas-layout title="{{ $artikel->judul }}" active="kb">

    <a href="{{ route('petugas.kb.index') }}" class="text-[12px] text-[#17665E] hover:underline">← Knowledge Base</a>

    <div class="mt-3 max-w-[760px]">
        <div class="flex flex-wrap items-center gap-3">
            <span
                class="rounded-full bg-[#E4F1EE] px-3 py-1 text-[11px] font-medium text-[#17665E]">{{ $artikel->kategori }}</span>
            <x-petugas.status-artikel :status="$artikel->status" />
        </div>

        <h1 class="mt-3 text-[28px] font-semibold leading-tight text-[#12282A]">{{ $artikel->judul }}</h1>
        <p class="mt-1 text-[12px] text-[#6b7a77]">
            Diperbarui {{ $artikel->updated_at->translatedFormat('d F Y, H:i') }} WIB
            @if ($artikel->penulis) · oleh {{ $artikel->penulis->name }} @endif
        </p>

        @if ($artikel->status !== 'published')
            <p class="mt-4 rounded-md bg-[#FDF3E3] px-4 py-2.5 text-[12px] text-[#7a4a00]">
                Ini pratinjau. Artikel belum tampil di halaman publik.
            </p>
        @endif

        <article
            class="mt-6 whitespace-pre-line rounded-xl border border-[#e6ecea] bg-white p-6 text-[14px] leading-7 text-[#12282A]">
            {{ $artikel->isi }}</article>

        <div class="mt-5">
            <a href="{{ route('petugas.kb.index', ['edit' => $artikel->id]) }}#form-artikel"
                class="inline-flex h-[40px] items-center rounded-md border border-[#17665E] bg-white px-6 text-[13px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
                Edit Artikel
            </a>
        </div>
    </div>
</x-petugas-layout>