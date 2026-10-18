@php
    $kolom = 'h-[40px] w-full rounded-md border border-[#dfe7e5] bg-white px-3 text-[12px] text-[#4b5d5a] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $kartu = [
        ['Total Laporan', $stat['total'], 'text-[#12282A]'],
        ['Laporan Baru', $stat['baru'], 'text-[#17665E]'],
        ['Sedang Diproses', $stat['diproses'], 'text-[#12282A]'],
        ['Laporan Selesai', $stat['selesai'], 'text-[#12282A]'],
    ];
@endphp

<x-petugas-layout title="Dashboard Petugas" active="dashboard">

    <h1 class="text-[28px] font-semibold leading-tight text-[#12282A]">Dashboard Petugas</h1>
    <p class="mt-1 text-[13px] text-[#6b7a77]">Ringkasan laporan dan aktivitas penanganan Satgas Sakti.</p>

    <div class="mt-5 grid grid-cols-2 gap-4 xl:grid-cols-4">
        @foreach ($kartu as [$judul, $angka, $warna])
            <div class="rounded-lg border border-[#e6ecea] bg-white px-5 py-4">
                <p class="text-[12px] text-[#6b7a77]">{{ $judul }}</p>
                <p class="mt-1 text-[30px] font-bold leading-tight {{ $warna }}">{{ number_format($angka, 0, ',', '.') }}
                </p>
            </div>
        @endforeach
    </div>

    <h2 class="mt-8 text-[22px] font-semibold text-[#12282A]">Daftar Laporan Masuk</h2>

    <form method="GET" action="{{ route('petugas.dashboard') }}"
        class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-[1fr_170px_190px_240px]">
        <input type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Cari ID atau subjek laporan"
            class="{{ $kolom }}">

        <select name="status" onchange="this.form.submit()" class="{{ $kolom }}">
            <option value="">Status</option>
            @foreach (\App\Models\Laporan::LABEL_PETUGAS as $nilai => $label)
                <option value="{{ $nilai }}" @selected(($filter['status'] ?? '') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="tanggal" onchange="this.form.submit()" class="{{ $kolom }}">
            <option value="">Tanggal Masuk</option>
            <option value="hari_ini" @selected(($filter['tanggal'] ?? '') === 'hari_ini')>Hari ini</option>
            <option value="7_hari" @selected(($filter['tanggal'] ?? '') === '7_hari')>7 hari terakhir</option>
            <option value="30_hari" @selected(($filter['tanggal'] ?? '') === '30_hari')>30 hari terakhir</option>
        </select>

        <select name="kategori" onchange="this.form.submit()" class="{{ $kolom }}">
            <option value="">Kategori</option>
            @foreach (config('satgas.kategori') as $k)
                <option value="{{ $k }}" @selected(($filter['kategori'] ?? '') === $k)>{{ $k }}</option>
            @endforeach
        </select>
    </form>

    <x-petugas.tabel-laporan :laporan="$laporan" :dashboard="true" />
    <x-petugas.pager :paginator="$laporan" />
</x-petugas-layout>