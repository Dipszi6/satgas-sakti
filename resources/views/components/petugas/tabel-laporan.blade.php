@props(['laporan', 'dashboard' => false])

<div class="mt-4 overflow-x-auto rounded-lg border border-[#e6ecea] bg-white">
    <table class="w-full min-w-[760px] text-left text-[12px]">
        <thead class="bg-[#F3F6F5] font-semibold text-[#12282A]">
            <tr>
                <th class="px-4 py-3.5">{{ $dashboard ? 'ID Laporan' : 'ID' }}</th>
                <th class="px-4 py-3.5">{{ $dashboard ? 'Tanggal Masuk' : 'Tanggal' }}</th>
                <th class="px-4 py-3.5">Kategori</th>
                <th class="px-4 py-3.5">Subjek</th>
                <th class="px-4 py-3.5 text-center">Status</th>
                <th class="px-4 py-3.5 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan as $l)
                <tr class="border-t border-[#eef2f1]">
                    <td class="whitespace-nowrap px-4 py-4">{{ $l->kode }}</td>
                    <td class="whitespace-nowrap px-4 py-4">{{ $l->created_at->translatedFormat('d M Y') }}</td>
                    <td class="px-4 py-4">{{ $l->kategori }}</td>
                    <td class="px-4 py-4">{{ $l->subjek }}</td>
                    <td class="px-4 py-4 text-center"><x-petugas.status :status="$l->status" /></td>
                    <td class="px-4 py-4 text-center">
                        <a href="{{ Route::has('petugas.laporan.show') ? route('petugas.laporan.show', $l) : '#' }}"
                            class="inline-block w-[126px] rounded-md border border-[#d5dcda] bg-white py-1.5 text-[12px] text-[#12282A] transition hover:bg-[#F3F6F5]">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-12 text-center text-[13px] text-[#6b7a77]">
                        Tidak ada laporan yang sesuai.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>