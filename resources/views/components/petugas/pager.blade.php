@props(['paginator', 'satuan' => 'laporan'])

@php
    $tombol = 'rounded-md border border-[#d5dcda] bg-white px-5 py-2 text-[12px] text-[#12282A] transition hover:bg-[#F3F6F5]';
    $mati = 'rounded-md border border-[#e6ecea] bg-white px-5 py-2 text-[12px] text-[#b5c0bd] cursor-not-allowed';
@endphp

<div class="mt-4 flex flex-wrap items-center justify-between gap-3">
    <p class="text-[12px] text-[#6b7a77]">
        @if ($paginator->total())
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}
            {{ $satuan }}
        @else
            Belum ada {{ $satuan }}.
        @endif
    </p>

    <div class="flex gap-2">
        @if ($paginator->onFirstPage())
            <span class="{{ $mati }}">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="{{ $tombol }}">Sebelumnya</a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="{{ $tombol }}">Berikutnya</a>
        @else
            <span class="{{ $mati }}">Berikutnya</span>
        @endif
    </div>
</div>