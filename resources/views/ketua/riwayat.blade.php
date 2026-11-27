@php
    $kolom =
        'h-[40px] w-full rounded-md border border-[#dfe7e5] bg-white px-3 text-[12px] text-[#4b5d5a] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
@endphp

<x-dashboard-layout title="Riwayat Aktivitas" active="riwayat" subjudul="Riwayat Aktivitas">

    <h1 class="text-[28px] font-semibold leading-tight text-[#12282A]">Riwayat Aktivitas</h1>
    <p class="mt-1 text-[13px] text-[#6b7a77]">Lihat catatan perubahan status dan aktivitas penanganan laporan dalam
        sistem.</p>

    <form method="GET" action="{{ route('ketua.riwayat') }}"
        class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-[1.4fr_1fr_1fr_1.2fr]">
        <input type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Cari ID laporan atau aktivitas"
            class="{{ $kolom }}">

        <select name="tanggal" onchange="this.form.submit()" class="{{ $kolom }}">
            <option value="">Tanggal</option>
            <option value="hari_ini" @selected(($filter['tanggal'] ?? '') === 'hari_ini')>Hari ini</option>
            <option value="7_hari" @selected(($filter['tanggal'] ?? '') === '7_hari')>7 hari terakhir</option>
            <option value="30_hari" @selected(($filter['tanggal'] ?? '') === '30_hari')>30 hari terakhir</option>
        </select>

        <select name="jenis" onchange="this.form.submit()" class="{{ $kolom }}">
            <option value="">Jenis Aktivitas</option>
            @foreach (\App\Models\AuditLog::KELOMPOK as $kunci => $k)
                <option value="{{ $kunci }}" @selected(($filter['jenis'] ?? '') === $kunci)>{{ $k['label'] }}</option>
            @endforeach
        </select>

        <select name="pengguna" onchange="this.form.submit()" class="{{ $kolom }}">
            <option value="">Pengguna / Petugas</option>
            @foreach ($pengguna as $u)
                <option value="{{ $u->id }}" @selected((string) ($filter['pengguna'] ?? '') === (string) $u->id)>{{ $u->name }}</option>
            @endforeach
        </select>
    </form>

    <div class="mt-4 overflow-x-auto rounded-lg border border-[#e6ecea] bg-white">
        <table class="w-full min-w-[760px] text-left text-[12px]">
            <thead class="bg-[#F3F6F5] font-semibold text-[#12282A]">
                <tr>
                    <th class="px-4 py-3.5">Waktu</th>
                    <th class="px-4 py-3.5">Pengguna</th>
                    <th class="px-4 py-3.5">ID Laporan</th>
                    <th class="px-4 py-3.5">Aktivitas</th>
                    <th class="px-4 py-3.5">Perubahan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($log as $a)
                    <tr class="border-t border-[#eef2f1]">
                        <td class="whitespace-nowrap px-4 py-3.5">{{ $a->created_at->translatedFormat('d M Y, H.i') }}
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5">{{ $a->pelaku() }}</td>
                        <td class="whitespace-nowrap px-4 py-3.5">
                            @if ($a->laporan)
                                <a href="{{ route('ketua.laporan.show', $a->laporan) }}"
                                    class="font-semibold text-[#17665E] hover:underline">{{ $a->laporan->kode }}</a>
                            @else
                                <span class="text-[#9aa9a6]">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">{{ $a->label() }}</td>
                        <td class="whitespace-nowrap px-4 py-3.5 text-[#4b5d5a]">{{ $a->perubahan() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-12 text-center text-[13px] text-[#6b7a77]">Belum ada aktivitas
                            yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-petugas.pager :paginator="$log" satuan="aktivitas" />

    <p class="mt-4 text-[11px] italic text-[#6b7a77]">Riwayat dicatat otomatis oleh sistem saat aktivitas terjadi dan
        tidak dapat diubah.</p>
</x-dashboard-layout>
