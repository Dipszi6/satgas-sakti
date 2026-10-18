@props(['status'])

@php
    $label = \App\Models\Laporan::LABEL_PETUGAS[$status] ?? $status;
    $hijau = in_array($status, ['diterima', 'terverifikasi', 'selesai'], true);
@endphp

<span class="inline-flex min-w-[112px] justify-center rounded-full border px-3 py-1 text-[11px]
    {{ $hijau ? 'border-[#CFE7E1] bg-[#E4F1EE] text-[#17665E]' : 'border-[#d5dcda] bg-[#F3F6F5] text-[#4b5d5a]' }}">
    {{ $label }}
</span>