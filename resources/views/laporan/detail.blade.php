@php
    $input = 'mt-1.5 w-full rounded-md border border-[#dfe7e5] bg-white px-4 py-2.5 text-[13px] placeholder:text-[#a3b0ad] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $label = 'block text-[14px] text-[#12282A]';
    $hint = 'mt-1 text-[11px] text-[#6b7a77]';
    $error = 'mt-1 text-[12px] text-[#b42318]';
    $kembali = $metode === 'kontak' ? route('laporan.kontak') : route('laporan.create');
@endphp

<x-publik-layout title="Detail Laporan" :crumbs="['Beranda' => route('home'), 'Buat Laporan' => route('laporan.create'), 'Detail Laporan' => null]">

    <h1 class="mt-4 text-[30px] font-semibold leading-tight text-[#12282A]">Detail Laporan</h1>
    <p class="mt-1 max-w-[400px] text-[14px] leading-6 text-[#6b7a77]">
        Ceritakan kejadian yang ingin kamu laporkan agar petugas dapat memahami situasi dan menentukan tindak lanjut
        yang sesuai.
    </p>

    <form method="POST" action="{{ route('laporan.store') }}" enctype="multipart/form-data"
        class="mt-6 rounded-2xl bg-[#F3F6F5] p-6 sm:p-8">
        @csrf

        <div class="rounded-xl border border-[#e6ecea] bg-white p-6 sm:p-8">
            <h2 class="text-[22px] font-semibold text-[#12282A]">Informasi Kejadian</h2>
            <p class="mt-1 text-[12px] text-[#6b7a77]">Isi informasi berikut dengan jelas. Kolom bertanda <span
                    class="text-[#b42318]">*</span> wajib diisi.</p>

            <div class="mt-6 grid gap-8 lg:grid-cols-2">

                {{-- Kolom kiri --}}
                <div class="space-y-5">
                    <div>
                        <label for="kategori" class="{{ $label }}">1. Kategori Kejadian <span
                                class="text-[#b42318]">*</span></label>
                        <select id="kategori" name="kategori" class="{{ $input }}">
                            <option value="">Pilih kategori kejadian</option>
                            @foreach (config('satgas.kategori') as $k)
                                <option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $k }}</option>
                            @endforeach
                        </select>
                        <p class="{{ $hint }}">Contoh: kekerasan seksual, perundungan, diskriminasi, dan lainnya.</p>
                        @error('kategori')
                        <p class="{{ $error }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="subjek" class="{{ $label }}">2. Subjek Laporan <span
                                class="text-[#b42318]">*</span></label>
                        <input id="subjek" name="subjek" type="text" maxlength="150"
                            placeholder="Ringkasan singkat kejadian" value="{{ old('subjek') }}" class="{{ $input }}">
                        <p class="{{ $hint }}">Buat judul singkat yang menggambarkan laporan.</p>
                        @error('subjek')
                        <p class="{{ $error }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="tanggal_kejadian" class="{{ $label }}">3. Waktu Kejadian <span
                                class="text-[#6b7a77]">(opsional)</span></label>
                        <input id="tanggal_kejadian" name="tanggal_kejadian" type="date"
                            max="{{ now()->toDateString() }}" value="{{ old('tanggal_kejadian') }}"
                            class="{{ $input }}">
                        <p class="{{ $hint }}">Jika tidak ingat tanggal pastinya, kolom ini boleh dikosongkan.</p>
                        @error('tanggal_kejadian')
                        <p class="{{ $error }}">{{ $message }}</p> @enderror
                    </div>

                    <div x-data="{ n: {{ mb_strlen(old('kronologi', '')) }} }">
                        <label for="kronologi" class="{{ $label }}">4. Kronologi Kejadian <span
                                class="text-[#b42318]">*</span></label>
                        <textarea id="kronologi" name="kronologi" rows="5" @input="n = $event.target.value.length"
                            placeholder="Ceritakan kejadian secara jelas dan berurutan..."
                            class="{{ $input }}">{{ old('kronologi') }}</textarea>
                        <p class="mt-1 text-right text-[11px] text-[#6b7a77]"
                            x-text="n < 20 ? 'Minimal 20 karakter (' + n + ')' : n + ' karakter'">Minimal 20 karakter
                        </p>
                        @error('kronologi')
                        <p class="{{ $error }}">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Kolom kanan: unggah bukti --}}
                <div x-data="{
                        files: [], dragging: false, error: '',
                        add(list) {
                            this.error = '';
                            for (const f of list) {
                                if (this.files.length >= 5) { this.error = 'Maksimal 5 berkas.'; break; }
                                if (f.size > 5 * 1024 * 1024) { this.error = f.name + ' melebihi 5 MB.'; continue; }
                                if (!['image/jpeg', 'image/png', 'application/pdf'].includes(f.type)) { this.error = f.name + ' bukan JPG, PNG, atau PDF.'; continue; }
                                this.files.push(f);
                            }
                            this.sync();
                        },
                        remove(i) { this.files.splice(i, 1); this.sync(); },
                        sync() {
                            const dt = new DataTransfer();
                            this.files.forEach(f => dt.items.add(f));
                            this.$refs.input.files = dt.files;
                        }
                    }">
                    <p class="{{ $label }}">5. Bukti Pendukung <span class="text-[#6b7a77]">(opsional)</span></p>

                    <input type="file" name="bukti[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="sr-only"
                        x-ref="input" @change="add($event.target.files)">

                    <div class="mt-1.5 flex min-h-[250px] flex-col items-center justify-center rounded-lg border-2 border-dashed px-6 py-8 text-center transition"
                        :class="dragging ? 'border-[#17665E] bg-[#E4F1EE]' : 'border-[#9fcbc4] bg-[#F7FBFA]'"
                        @dragover.prevent="dragging = true" @dragleave.prevent="dragging = false"
                        @drop.prevent="dragging = false; add($event.dataTransfer.files)">
                        <svg class="h-10 w-10 text-[#17665E]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 16V4M7 9l5-5 5 5M4 14v5h16v-5" />
                        </svg>
                        <p class="mt-3 text-[16px] font-semibold text-[#17665E]">Unggah bukti pendukung</p>
                        <p class="mt-1 text-[12px] text-[#6b7a77]">Klik untuk memilih berkas atau seret berkas ke sini.
                        </p>
                        <p class="mt-1 text-[11px] text-[#6b7a77]">Foto atau dokumen yang relevan (opsional)</p>
                        <button type="button" @click="$refs.input.click()"
                            class="mt-4 rounded-md border border-[#17665E] bg-white px-6 py-2 text-[13px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
                            Pilih Berkas
                        </button>
                    </div>

                    <ul x-show="files.length" x-cloak class="mt-3 space-y-2">
                        <template x-for="(f, i) in files" :key="i">
                            <li class="flex items-center justify-between rounded-md bg-[#F3F6F5] px-3 py-2 text-[12px]">
                                <span class="truncate" x-text="f.name"></span>
                                <button type="button" @click="remove(i)"
                                    class="ml-3 shrink-0 text-[#b42318] hover:underline">Hapus</button>
                            </li>
                        </template>
                    </ul>
                    <p x-show="error" x-cloak x-text="error" class="mt-2 text-[12px] text-[#b42318]"></p>
                    @error('bukti')
                    <p class="{{ $error }}">{{ $message }}</p> @enderror
                    @error('bukti.*')
                    <p class="{{ $error }}">{{ $message }}</p> @enderror

                    <div class="mt-4 text-[12px] text-[#12282A]">
                        <p class="font-medium">Ketentuan berkas</p>
                        <ul class="mt-1 space-y-0.5 text-[#4b5d5a]">
                            <li>• Format yang diizinkan: JPG, PNG, PDF</li>
                            <li>• Ukuran maksimum: 5 MB per berkas</li>
                            <li>• Pastikan berkas relevan dan tidak membahayakan privasi.</li>
                        </ul>
                    </div>
                    <div class="mt-3">
                        <x-publik.info>Hindari mencantumkan data pribadi yang tidak diperlukan.</x-publik.info>
                    </div>
                </div>
            </div>

            {{-- Persetujuan --}}
            <div class="mt-6 border-t border-[#e6ecea] pt-5">
                <label class="flex items-start gap-3 text-[12px] leading-5 text-[#4b5d5a]">
                    <input type="checkbox" name="consent" value="1" @checked(old('consent'))
                        class="mt-0.5 rounded border-[#9aa9a6] text-[#17665E] focus:ring-[#17665E]">
                    <span>Saya menyetujui data pada laporan ini diproses oleh Tim Satgas PPKS untuk keperluan penanganan
                        laporan.</span>
                </label>
                @error('consent')
                <p class="{{ $error }}">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-5 flex items-center justify-between">
            <a href="{{ $kembali }}"
                class="flex h-[44px] items-center rounded-md border border-[#17665E] bg-white px-10 text-[14px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
                Kembali
            </a>
            <button type="submit"
                class="h-[44px] rounded-md bg-[#17665E] px-12 text-[14px] font-semibold text-white transition hover:bg-[#0f4f49]">
                Kirim Laporan
            </button>
        </div>
    </form>
</x-publik-layout>