@php
    $kartu = 'rounded-xl border border-[#e6ecea] bg-white p-5 sm:p-6';
    $label = 'block text-[12px] text-[#6b7a77]';
    $isian =
        'mt-1.5 w-full rounded-md border border-[#dfe7e5] bg-white px-3 py-2.5 text-[13px] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]';
    $galat = 'mt-1 text-[12px] text-[#b42318]';
    $sukses = 'mt-3 rounded-lg border border-[#CFE7E1] bg-[#E4F1EE] px-4 py-2.5 text-[13px] text-[#17665E]';
    $bagProfil = $errors->getBag('profil');
    $bagSandi = $errors->getBag('updatePassword');
    $bukaSandi = $bagSandi->any() || session('status') === 'password-updated';
@endphp

<x-dashboard-layout title="Profil Ketua Satgas" active="profil" subjudul="Profil">

    <h1 class="text-[28px] font-semibold leading-tight text-[#12282A]">Profil Ketua Satgas</h1>
    <p class="mt-1 text-[13px] text-[#6b7a77]">Kelola informasi akun dan keamanan Anda.</p>

    <div class="mt-5 max-w-[880px] space-y-5">

        <section class="{{ $kartu }} flex items-center gap-6">
            <span
                class="flex h-[96px] w-[96px] shrink-0 items-center justify-center rounded-full bg-[#E4F1EE] text-[#9ABFB8]">
                <svg class="h-12 w-12" viewBox="0 0 24 24" fill="currentColor">
                    <circle cx="12" cy="8" r="4.5" />
                    <path d="M3.5 21c0-4.7 3.8-8 8.5-8s8.5 3.3 8.5 8z" />
                </svg>
            </span>
            <div>
                <p class="text-[18px] font-semibold text-[#12282A]">{{ $user->name }}</p>
                <p class="text-[12px] text-[#6b7a77]">{{ $user->email }}</p>
                <span
                    class="mt-2 inline-flex rounded-full bg-[#E4F1EE] px-3 py-1 text-[11px] font-semibold text-[#17665E]">Ketua
                    Satgas</span>
            </div>
        </section>

        <section class="{{ $kartu }}">
            <h2 class="text-[18px] font-semibold text-[#12282A]">Pengaturan Akun</h2>

            <form method="POST" action="{{ route('ketua.profil.update') }}" class="mt-4">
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
                </div>

                <button type="submit"
                    class="mt-4 h-[42px] rounded-md bg-[#17665E] px-8 text-[13px] font-semibold text-white transition hover:bg-[#0f4f49]">
                    Simpan Perubahan
                </button>

                @if (session('sukses_profil'))
                    <div class="{{ $sukses }}" role="status">{{ session('sukses_profil') }}</div>
                @endif
            </form>
        </section>

        <section class="{{ $kartu }}" x-data="{ buka: {{ $bukaSandi ? 'true' : 'false' }} }">
            <h2 class="text-[18px] font-semibold text-[#12282A]">Keamanan Akun</h2>
            <p class="mt-1 text-[12px] text-[#6b7a77]">Ubah kata sandi secara berkala untuk menjaga keamanan akun.</p>

            <button type="button" x-show="!buka" @click="buka = true"
                class="mt-4 h-[42px] rounded-md border border-[#17665E] bg-white px-8 text-[13px] font-medium text-[#17665E] transition hover:bg-[#E4F1EE]">
                Ubah Kata Sandi
            </button>

            <form x-show="buka" x-cloak method="POST" action="{{ route('password.update') }}" class="mt-4">
                @csrf @method('PUT')

                <div class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label for="current_password" class="{{ $label }}">Kata Sandi Saat Ini</label>
                        <input id="current_password" name="current_password" type="password"
                            autocomplete="current-password" class="{{ $isian }}">
                        @if ($bagSandi->has('current_password'))
                            <p class="{{ $galat }}">{{ $bagSandi->first('current_password') }}</p>
                        @endif
                    </div>
                    <div>
                        <label for="password" class="{{ $label }}">Kata Sandi Baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password"
                            class="{{ $isian }}">
                        @if ($bagSandi->has('password'))
                            <p class="{{ $galat }}">{{ $bagSandi->first('password') }}</p>
                        @endif
                    </div>
                    <div>
                        <label for="password_confirmation" class="{{ $label }}">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                            autocomplete="new-password" class="{{ $isian }}">
                    </div>
                </div>

                <div class="mt-4 flex gap-3">
                    <button type="submit"
                        class="h-[42px] rounded-md bg-[#17665E] px-8 text-[13px] font-semibold text-white transition hover:bg-[#0f4f49]">Simpan
                        Kata Sandi</button>
                    <button type="button" @click="buka = false"
                        class="h-[42px] rounded-md border border-[#d5dcda] bg-white px-6 text-[13px] text-[#12282A] transition hover:bg-[#F3F6F5]">Batal</button>
                </div>
            </form>

            @if (session('status') === 'password-updated')
                <div class="{{ $sukses }}" role="status">Kata sandi berhasil diubah.</div>
            @endif
        </section>
    </div>
</x-dashboard-layout>
