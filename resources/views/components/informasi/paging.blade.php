@props(['paginator'])

@if ($paginator->hasPages())
    @php
        $kini = $paginator->currentPage();
        $akhir = $paginator->lastPage();
        $mulai = max(1, $kini - 2);
        $selesai = min($akhir, $kini + 2);
        $nomor =
            'flex h-7 min-w-7 items-center justify-center rounded px-2 text-[12px] text-[#4b5d5a] hover:bg-[#E4F1EE]';
    @endphp

    <nav aria-label="Halaman" class="mt-8 flex items-center justify-center gap-1">
        @if ($paginator->onFirstPage())
            <span class="{{ $nomor }} text-[#b5c0bd]" aria-hidden="true">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="{{ $nomor }}" aria-label="Halaman sebelumnya">‹</a>
        @endif

        @if ($mulai > 1)
            <a href="{{ $paginator->url(1) }}" class="{{ $nomor }}">1</a>
            @if ($mulai > 2)
                <span class="px-1 text-[12px] text-[#9aa9a6]">…</span>
            @endif
        @endif

        @for ($i = $mulai; $i <= $selesai; $i++)
            @if ($i === $kini)
                <span
                    class="flex h-7 min-w-7 items-center justify-center rounded bg-[#17665E] px-2 text-[12px] font-semibold text-white"
                    aria-current="page">{{ $i }}</span>
            @else
                <a href="{{ $paginator->url($i) }}" class="{{ $nomor }}">{{ $i }}</a>
            @endif
        @endfor

        @if ($selesai < $akhir)
            @if ($selesai < $akhir - 1)
                <span class="px-1 text-[12px] text-[#9aa9a6]">…</span>
            @endif
            <a href="{{ $paginator->url($akhir) }}" class="{{ $nomor }}">{{ $akhir }}</a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="{{ $nomor }}"
                aria-label="Halaman berikutnya">›</a>
        @else
            <span class="{{ $nomor }} text-[#b5c0bd]" aria-hidden="true">›</span>
        @endif
    </nav>
@endif
