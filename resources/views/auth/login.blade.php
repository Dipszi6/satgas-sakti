<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk - Satgas Sakti</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="antialiased">

    <div class="relative flex min-h-screen flex-col overflow-hidden bg-[#F4F7F6] text-[#1f2d2b]">

        <span aria-hidden="true"
            class="pointer-events-none absolute -left-10 -top-16 h-[340px] w-[340px] rounded-full bg-[#DDF0EC]"></span>
        <span aria-hidden="true"
            class="pointer-events-none absolute right-[8%] top-10 h-[160px] w-[160px] rounded-full bg-[#DAEFEB]"></span>
        <span aria-hidden="true"
            class="pointer-events-none absolute bottom-[14%] left-[10%] h-[120px] w-[120px] rounded-full bg-[#DAEFEB]"></span>
        <span aria-hidden="true"
            class="pointer-events-none absolute -bottom-40 -right-20 h-[440px] w-[440px] rounded-full bg-[#E1F2EE]"></span>

        <div class="relative z-10 px-6 pt-8 sm:px-[88px]">
            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-2 text-[14px] font-semibold text-[#17665E] hover:underline">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M11 6l-6 6 6 6" />
                </svg>
                Kembali
            </a>
        </div>

        <main class="relative z-10 flex flex-1 items-center justify-center px-5 py-10">
            <div class="w-full max-w-[450px] rounded-2xl border border-[#e4ebe9] bg-white px-7 py-9 sm:px-9">

                <div class="text-center">
                    <p class="text-[14px] font-semibold tracking-wide text-[#17665E]">SATGAS SAKTI</p>
                    <span class="mx-auto mt-2 block h-[3px] w-[60px] rounded-full bg-[#DDEFEA]"></span>
                    <h1 class="mt-5 text-[28px] font-bold leading-tight text-[#12282A]">Masuk ke Satgas Sakti</h1>
                    <p class="mx-auto mt-2 max-w-[280px] text-[12px] leading-5 text-[#6b7a77]">
                        Silakan masuk menggunakan akun resmi Anda untuk mengakses dashboard.
                    </p>
                </div>

                @if (session('status'))
                    <p class="mt-5 rounded-md bg-[#E4F1EE] px-3 py-2 text-[12px] text-[#17665E]" role="status">
                        {{ session('status') }}</p>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-7" x-data="{ lihat: false }">
                    @csrf

                    <div>
                        <label for="email" class="block text-[14px] text-[#12282A]">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                            autofocus autocomplete="username" placeholder="nama@email.com"
                            class="mt-1.5 h-[44px] w-full rounded-md border border-[#dfe7e5] bg-white px-4 text-[13px] placeholder:text-[#a3b0ad] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]">
                    </div>

                    <div class="mt-4">
                        <label for="password" class="block text-[14px] text-[#12282A]">Kata Sandi</label>
                        <div class="relative">
                            <input id="password" name="password" required autocomplete="current-password"
                                :type="lihat ? 'text' : 'password'" placeholder="Masukkan kata sandi"
                                class="mt-1.5 h-[44px] w-full rounded-md border border-[#dfe7e5] bg-white px-4 pr-12 text-[13px] placeholder:text-[#a3b0ad] focus:border-[#17665E] focus:outline-none focus:ring-1 focus:ring-[#17665E]">
                            <button type="button" @click="lihat = !lihat"
                                aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute right-3 top-1/2 mt-[3px] -translate-y-1/2 text-[#6b7a77] hover:text-[#17665E]">
                                <svg x-show="!lihat" class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg x-show="lihat" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M3 3l18 18M10.6 10.6a3 3 0 004.2 4.2M9.9 5.2A9.8 9.8 0 0112 5c6.5 0 10 7 10 7a17 17 0 01-3.2 4M6.2 6.3A17 17 0 002 12s3.5 7 10 7a9.7 9.7 0 004-.8" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    @if (Route::has('password.request'))
                        <div class="mt-2 text-right">
                            <a href="{{ route('password.request') }}"
                                class="text-[11px] text-[#17665E] hover:underline">Lupa Kata Sandi?</a>
                        </div>
                    @endif

                    @if ($errors->any())
                        <p class="mt-3 rounded-md bg-[#fdeceb] px-3 py-2 text-[12px] text-[#b42318]" role="alert">
                            {{ $errors->first() }}</p>
                    @endif

                    <button type="submit"
                        class="mt-4 h-[46px] w-full rounded-md bg-[#17665E] text-[14px] font-bold text-white transition hover:bg-[#0f4f49]">
                        Masuk
                    </button>

                    <p class="mt-5 flex items-center gap-2 text-[11px] text-[#6b7a77]">
                        <span class="flex h-3.5 w-3.5 items-center justify-center rounded-full bg-[#17665E] text-white">
                            <svg class="h-2.5 w-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12l5 5 9-10" />
                            </svg>
                        </span>
                        Akses khusus petugas dan ketua Satgas.
                    </p>
                </form>
            </div>
        </main>

        <footer class="relative z-10 pb-6 text-center text-[11px] text-[#9aa9a6]">
            Satgas Sakti · Portal Pelaporan dan Pendampingan PPKS
        </footer>
    </div>
</body>

</html>
