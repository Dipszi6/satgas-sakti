@props(['artikel', 'besar' => false])

@php
    $w = $artikel->warna();
    $latar = ['mint' => 'bg-[#DDEFEA]', 'amber' => 'bg-[#F6E8C8]', 'lavender' => 'bg-[#E3E7F6]'][$w];
    $bulat = ['mint' => 'bg-[#B5DBD2]', 'amber' => 'bg-[#E9D29C]', 'lavender' => 'bg-[#C5CCEC]'][$w];
    $ikon = ['mint' => 'text-[#17665E]', 'amber' => 'text-[#9a6b00]', 'lavender' => 'text-[#3b4a9a]'][$w];
@endphp

@if ($besar)
    <div {{ $attributes->class(['flex h-[150px] items-center justify-center overflow-hidden', $latar]) }}>
        @if ($artikel->gambar)
            <img src="{{ $artikel->sampulUrl() }}" alt="" loading="lazy" class="h-full w-full object-cover">
        @else
            <span class="flex h-[64px] w-[64px] items-center justify-center rounded-full {{ $bulat }}">
                <svg class="h-7 w-7 {{ $ikon }}" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="6" y="3" width="12" height="18" rx="2" />
                    <path d="M9 8h6M9 12h6M9 16h3" />
                </svg>
            </span>
        @endif
    </div>
@else
    <div
        {{ $attributes->class(['flex h-[46px] w-[64px] shrink-0 items-center justify-center overflow-hidden rounded-md', $latar]) }}>
        @if ($artikel->gambar)
            <img src="{{ $artikel->sampulUrl() }}" alt="" loading="lazy" class="h-full w-full object-cover">
        @else
            <span class="flex h-7 w-7 items-center justify-center rounded-full {{ $bulat }}">
                <svg class="h-4 w-4 {{ $ikon }}" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="6" y="3" width="12" height="18" rx="2" />
                    <path d="M9 8h6M9 12h6M9 16h3" />
                </svg>
            </span>
        @endif
    </div>
@endif
