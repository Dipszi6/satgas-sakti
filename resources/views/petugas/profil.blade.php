@php
    $kartu = 'rounded-xl border border-[#e6ecea] bg-white p-5 sm:p-6';
    $judul = 'text-[20px] font-semibold text-[#12282A]';
    $garis = 'mt-3 border-t border-[#e6ecea] pt-4';
    $label = 'block text-[13px] text-[#12282A]';
    $isian =
        'mt-1.5 w-full rounded-md border border-[#dfe7e5] bg-white px-3 py-2.5 text-[13px] placeholder:text-[#a3b0ad] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $galat = 'mt-1 text-[12px] text-[#b42318]';
    $sukses = 'mt-3 rounded-lg border border-[#CFE7E1] bg-[#E4F1EE] px-4 py-2.5 text-[13px] text-[#17665E]';
    $bagProfil = $errors->getBag('profil');
    $bagFoto = $errors->getBag('foto');
    $bagSandi = $errors->getBag('updatePassword');
@endphp

<x-petugas-layout title="Profil Petugas" active="profil">

    <h1 class="text-[28px] font-semibold leading-tight text-[#12282A]">Profil Petugas</h1>
    <p class="mt-1 text-[13px] text-[#6b7a77]">Kelola informasi akun dan keamanan akun petugas Satgas Sakti.</p>

    <div class="mt-5 max-w-[1000px] space-y-5">

        {{-- Informasi Profil --}}
        <section class="{{ $kartu }}">
            <h2 class="{{ $judul }}">Informasi Profil</h2>
            <p class="text-[12px] text-[#6b7a77]">Informasi dasar akun petugas.</p>

            <div class="{{ $garis }} flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    @if ($user->foto)
                        <img src="{{ route('petugas.profil.foto') }}?v={{ $user->updated_at->timestamp }}"
                            alt="Foto profil" class="h-[72px] w-[72px] rounded-full object-cover">
                    @else
                        <span
                            class="flex h-[72px] w-[72px] items-center justify-center rounded-full bg-[#E4F1EE] text-[#17665E]">
                            <svg class="h-9 w-9" viewBox="0 0 24 24" fill="currentColor">
                                <circle cx="12" cy="8" r="4.5" />
                                <path d="M3.5 21c0-4.7 3.8-8 8.5-8s8.5 3.3 8.5 8z" />
                            </svg>
                        </span>
                    @endif

                    <div>
                        <p class="text-[16px] font-semibold text-[#12282A]">{{ $user->name }}</p>
                        <p class="text-[12px] text-[#6b7a77]">Petugas pengelola laporan</p>
                        <span
                            class="mt-1.5 inline-flex items-center gap-2 rounded-full px-3 py-0.5 text-[11px]
                            {{ $user->is_active ? 'bg-[#E4F1EE] text-[#17665E]' : 'bg-[#fdeceb] text-[#b42318]' }}">
                            <span
                                class="h-1.5 w-1.5 rounded-full {{ $user->is_active ? 'bg-[#17665E]' : 'bg-[#b42318]' }}"></span>
                            {{ $user->is_active ? 'Akun Aktif' : 'Akun Nonaktif' }}
                        </span>
                    </div>
                </div>

                <form method="POST" action="{{ route('petugas.profil.foto.ubah') }}" enctype="multipart/form-data"
                    x-data>
                    @csrf
                    <input type="file" name="foto" accept=".jpg,.jpeg,.png" class="sr-only" x-ref="berkas"
                        @change="$el.form.submit()">
                    <button type="button" @click="$refs.berkas.click()"
                        class="h-[42px] rounded-md border border-[#17665E] bg-white px-8 text-[13px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
                        Ubah Foto Profil
                    </button>
                </form>
            </div>

            @if ($bagFoto->any())
                <p class="{{ $galat }}" role="alert">{{ $bagFoto->first('foto') }}</p>
            @endif
            @if (session('sukses_foto'))
                <div class="{{ $sukses }}" role="status">{{ session('sukses_foto') }}</div>
            @endif
        </section>

        {{-- Data Akun --}}
        <section class="{{ $kartu }}">
            <h2 class="{{ $judul }}">Data Akun</h2>
            <p class="text-[12px] text-[#6b7a77]">Periksa dan perbarui informasi akun petugas.</p>

            <form method="POST" action="{{ route('petugas.profil.update') }}" class="{{ $garis }}">
                @csrf @method('PATCH')

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="name" class="{{ $label }}">Nama Lengkap</label>
                        <input id="name" name="name" type="text" maxlength="100" autocomplete="name"
                            value="{{ old('name', $user->name) }}" class="{{ $isian }}">
                        @if ($bagProfil->has('name'))
                            <p class="{{ $galat }}">{{ $bagProfil->first('name') }}</p>
                        @endif
                    </div>

                    <div>
                        <label for="email" class="{{ $label }}">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email"
                            value="{{ old('email', $user->email) }}" class="{{ $isian }}">
                        @if ($bagProfil->has('email'))
                            <p class="{{ $galat }}">{{ $bagProfil->first('email') }}</p>
                        @endif
                    </div>

                    <div>
                        <label for="peran" class="{{ $label }}">Peran</label>
                        <div class="relative">
                            <input id="peran" type="text" value="Petugas Satgas" disabled
                                class="{{ $isian }} cursor-not-allowed border-[#e6ecea] bg-[#F3F6F5] text-[#6b7a77]">
                            <span
                                class="absolute right-3 top-1/2 mt-[3px] -translate-y-1/2 rounded-full bg-[#E4F1EE] px-2.5 py-0.5 text-[10px] text-[#17665E]">Tidak
                                dapat diubah</span>
                        </div>
                    </div>

                    <div>
                        <label for="telepon" class="{{ $label }}">Nomor Telepon</label>
                        <input id="telepon" name="telepon" type="tel" inputmode="tel" autocomplete="tel"
                            placeholder="Masukkan nomor telepon" value="{{ old('telepon', $user->telepon) }}"
                            class="{{ $isian }}">
                        @if ($bagProfil->has('telepon'))
                            <p class="{{ $galat }}">{{ $bagProfil->first('telepon') }}</p>
                        @endif
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-[12px] text-[#6b7a77]">Perubahan email dan peran mengikuti kebijakan pengelolaan akun
                        sistem.</p>
                    <button type="submit"
                        class="h-[42px] rounded-md bg-[#17665E] px-10 text-[13px] font-semibold text-white transition hover:bg-[#0f4f49]">
                        Simpan Perubahan
                    </button>
                </div>

                @if (session('sukses_profil'))
                    <div class="{{ $sukses }}" role="status">{{ session('sukses_profil') }}</div>
                @endif
            </form>
        </section>

        {{-- Keamanan --}}
        <section class="{{ $kartu }}">
            <h2 class="{{ $judul }}">Keamanan Akun</h2>
            <p class="text-[12px] text-[#6b7a77]">Perbarui kata sandi untuk menjaga keamanan akun Anda.</p>

            <form method="POST" action="{{ route('password.update') }}" class="{{ $garis }}">
                @csrf @method('PUT')

                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label for="current_password" class="{{ $label }}">Kata Sandi Saat Ini</label>
                        <input id="current_password" name="current_password" type="password"
                            autocomplete="current-password" placeholder="Masukkan kata sandi saat ini"
                            class="{{ $isian }}">
                        @if ($bagSandi->has('current_password'))
                            <p class="{{ $galat }}">{{ $bagSandi->first('current_password') }}</p>
                        @endif
                    </div>
                    <div>
                        <label for="password" class="{{ $label }}">Kata Sandi Baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password"
                            placeholder="Masukkan kata sandi baru" class="{{ $isian }}">
                        @if ($bagSandi->has('password'))
                            <p class="{{ $galat }}">{{ $bagSandi->first('password') }}</p>
                        @endif
                    </div>
                    <div>
                        <label for="password_confirmation" class="{{ $label }}">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                            autocomplete="new-password" placeholder="Ulangi kata sandi baru"
                            class="{{ $isian }}">
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                    <p class="flex items-center gap-2 text-[12px] text-[#6b7a77]">
                        <span
                            class="flex h-4 w-4 items-center justify-center rounded-full bg-[#6b7a77] text-[10px] font-bold text-white">i</span>
                        Gunakan kata sandi yang kuat dan jangan membagikannya kepada orang lain.
                    </p>
                    <button type="submit"
                        class="h-[42px] rounded-md border border-[#17665E] bg-white px-10 text-[13px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
                        Ubah Kata Sandi
                    </button>
                </div>

                @if (session('status') === 'password-updated')
                    <div class="{{ $sukses }}" role="status">Kata sandi berhasil diubah.</div>
                @endif
            </form>
        </section>
    </div>
</x-petugas-layout>
