@php
    $kolom = 'h-[42px] w-full rounded-md border border-[#dfe7e5] bg-white px-3 text-[12px] text-[#4b5d5a] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
@endphp

<x-petugas-layout title="Daftar Laporan" active="laporan">

    <h1 class="text-[28px] font-semibold leading-tight text-[#12282A]">Daftar Laporan</h1>

    <form method="GET" action="{{ route('petugas.laporan.index') }}"
        class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-[1fr_170px_190px_160px]">

        <div class="relative">
            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#6b7a77]"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <circle cx="11" cy="11" r="7" />
                <path d="M20 20l-4-4" />
            </svg>
            <input type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Cari ID atau subjek laporan"
                class="{{ $kolom }} pl-9">
        </div>

        <select name="status" class="{{ $kolom }}">
            <option value="">Semua Status</option>
            @foreach (\App\Models\Laporan::LABEL_PETUGAS as $nilai => $label)
                <option value="{{ $nilai }}" @selected(($filter['status'] ?? '') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="kategori" class="{{ $kolom }}">
            <option value="">Semua Kategori</option>
            @foreach (config('satgas.kategori') as $k)
                <option value="{{ $k }}" @selected(($filter['kategori'] ?? '') === $k)>{{ $k }}</option>
            @endforeach
        </select>

        <button type="submit"
            class="h-[42px] rounded-md bg-[#17665E] text-[13px] font-medium text-white transition hover:bg-[#0f4f49]">
            Terapkan
        </button>
    </form>

    <x-petugas.tabel-laporan :laporan="$laporan" />
    <x-petugas.pager :paginator="$laporan" />
</x-petugas-layout>