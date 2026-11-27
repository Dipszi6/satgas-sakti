<x-dashboard-layout title="Statistik Laporan" active="statistik" subjudul="Statistik Laporan">

    <h1 class="text-[28px] font-semibold leading-tight text-[#12282A]">Statistik Laporan</h1>
    <p class="mt-1 text-[13px] text-[#6b7a77]">Rekapitulasi tren jumlah laporan dan distribusi status penanganan.</p>

    <div class="mt-5 grid gap-5 xl:grid-cols-[1.5fr_1fr]">

        {{-- Tren harian --}}
        <section class="rounded-xl border border-[#e6ecea] bg-white p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-[18px] font-semibold text-[#12282A]">Tren Laporan Harian</h2>
                    <p class="text-[12px] text-[#6b7a77]">{{ $totalSeri }} laporan dalam {{ $hari }} hari
                        terakhir</p>
                </div>
                <select aria-label="Rentang hari"
                    class="h-[36px] rounded-md border border-[#dfe7e5] bg-white px-3 text-[12px] text-[#4b5d5a]"
                    onchange="location.href = '{{ route('ketua.statistik') }}?hari=' + this.value">
                    @foreach ([7, 14, 30] as $h)
                        <option value="{{ $h }}" @selected($hari === $h)>{{ $h }} hari
                            terakhir</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-5 overflow-x-auto">
                <div class="flex h-[220px] items-end gap-1.5" style="min-width: {{ $hari * 26 }}px" role="img"
                    aria-label="Grafik batang jumlah laporan per hari">
                    @foreach ($seri as $s)
                        <div class="flex h-full min-w-0 flex-1 flex-col justify-end"
                            title="{{ $s['tanggal'] }}: {{ $s['jumlah'] }} laporan">
                            <span class="mb-1 text-center text-[10px] text-[#4b5d5a]">{{ $s['jumlah'] ?: '' }}</span>
                            <div class="w-full rounded-t-sm {{ $s['jumlah'] ? 'bg-[#17665E]' : 'bg-[#E4F1EE]' }}"
                                style="height: {{ $s['jumlah'] ? max(4, round(($s['jumlah'] / $maks) * 170)) : 3 }}px">
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-1 flex gap-1.5" style="min-width: {{ $hari * 26 }}px">
                    @foreach ($seri as $i => $s)
                        <span
                            class="min-w-0 flex-1 text-center text-[9px] text-[#6b7a77]">{{ $hari <= 14 || $i % 2 === 0 ? $s['label'] : '' }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Distribusi status --}}
        <section class="rounded-xl border border-[#e6ecea] bg-white p-5">
            <h2 class="text-[18px] font-semibold text-[#12282A]">Distribusi Status</h2>
            <p class="text-[12px] text-[#6b7a77]">Seluruh laporan yang masuk</p>

            <div class="mt-5 flex justify-center">
                <div class="relative h-[170px] w-[170px] rounded-full" style="background: {{ $gradien }}"
                    role="img" aria-label="Grafik donat distribusi status laporan">
                    <div class="absolute inset-[28px] flex flex-col items-center justify-center rounded-full bg-white">
                        <span class="text-[26px] font-bold leading-none text-[#12282A]">{{ $total }}</span>
                        <span class="mt-1 text-[10px] text-[#6b7a77]">laporan</span>
                    </div>
                </div>
            </div>

            <ul class="mt-5 space-y-2">
                @foreach ($legenda as $l)
                    <li class="flex items-center justify-between text-[12px]">
                        <span class="flex items-center gap-2 text-[#12282A]">
                            <span class="h-3 w-3 rounded-sm"
                                style="background: {{ $l['warna'] }}"></span>{{ $l['label'] }}
                        </span>
                        <span class="text-[#4b5d5a]">{{ $l['jumlah'] }} ({{ $l['persen'] }}%)</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</x-dashboard-layout>
