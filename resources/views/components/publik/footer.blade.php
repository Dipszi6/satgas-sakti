@props(['variant' => 'bantuan'])

@if ($variant === 'informasi')
    <footer class="bg-[#EEF4F2]">
        <div class="mx-auto grid max-w-[1262px] gap-8 px-6 py-9 sm:grid-cols-[1fr_auto_auto] sm:gap-20">
            <div>
                <h3 class="text-[20px] font-semibold text-[#17665E]">Satgas Sakti</h3>
                <p class="mt-1 text-[12px] text-[#4b5d5a]">Portal Pelaporan dan Pendampingan PPKS</p>
                <p class="mt-3 text-[11px] text-[#6b7a77]">Menjadikan lingkungan kampus yang aman dan suportif.</p>
            </div>
            <div>
                <h4 class="text-[13px] font-semibold text-[#12282A]">Navigasi</h4>
                <ul class="mt-2 space-y-1 text-[12px] text-[#6b7a77]">
                    <li><a href="{{ route('home') }}" class="hover:text-[#17665E]">Beranda</a></li>
                    <li>
                        <a href="{{ route('home') }}#layanan" class="hover:text-[#17665E]">Layanan</a> ·
                        <a href="{{ route('informasi.index') }}" class="hover:text-[#17665E]">Informasi</a> ·
                        <a href="{{ route('home') }}#faq" class="hover:text-[#17665E]">FAQ</a>
                    </li>
                </ul>
            </div>
            <div>
                <h4 class="text-[13px] font-semibold text-[#12282A]">Hubungi Kami</h4>
                <p class="mt-2 text-[12px] text-[#6b7a77]">Layanan resmi Satgas PPKS kampus.</p>
                <a href="{{ route('home') }}#faq"
                    class="mt-1 inline-block text-[12px] text-[#17665E] hover:underline">Informasi Kontak →</a>
            </div>
        </div>
    </footer>
@else
    <footer class="bg-[#F3F6F5]">
        <div class="mx-auto flex max-w-[1262px] flex-col justify-between gap-6 px-6 py-8 sm:flex-row">
            <div>
                <h3 class="text-[20px] font-semibold text-[#17665E]">Satgas Sakti</h3>
                <p class="mt-1 text-[12px] text-[#6b7a77]">Portal Pelaporan dan Pendampingan PPKS</p>
            </div>
            <div>
                <h4 class="text-[14px] font-semibold text-[#12282A]">Butuh Bantuan?</h4>
                <p class="mt-1 text-[12px] text-[#6b7a77]">Hubungi layanan Satgas PPKS kampus.</p>
                <a href="{{ route('home') }}#faq" class="mt-1 inline-block text-[12px] text-[#17665E] hover:underline">
                    Informasi Kontak Satgas
                </a>
            </div>
        </div>
    </footer>
@endif
