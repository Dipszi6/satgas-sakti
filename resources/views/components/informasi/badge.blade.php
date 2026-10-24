@props(['artikel'])

@php
    $kelas = [
        'mint' => 'bg-[#DDEFEA] text-[#17665E]',
        'amber' => 'bg-[#FBEFD3] text-[#8a5a00]',
        'lavender' => 'bg-[#E6E9F8] text-[#3b4a9a]',
    ][$artikel->warna()];
@endphp

<span
    class="inline-flex rounded-full px-2.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide {{ $kelas }}">
    {{ $artikel->kategori }}
</span>
