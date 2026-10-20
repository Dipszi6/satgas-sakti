@props(['status'])

@php
    $peta = [
        'published' => ['Terbit', 'bg-[#E4F1EE] text-[#17665E]', 'bg-[#17665E]'],
        'draft' => ['Draf', 'border border-[#e1e7e5] bg-[#F3F6F5] text-[#4b5d5a]', 'bg-[#6b7a77]'],
        'archived' => ['Diarsipkan', 'border border-[#e1e7e5] bg-white text-[#8a9794]', 'bg-[#c3cecb]'],
    ];
    [$label, $kelas, $titik] = $peta[$status] ?? [$status, 'bg-[#F3F6F5] text-[#4b5d5a]', 'bg-[#6b7a77]'];
@endphp

<span
    class="inline-flex min-w-[96px] items-center justify-center gap-2 rounded-full px-3 py-1 text-[11px] {{ $kelas }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $titik }}"></span>{{ $label }}
</span>