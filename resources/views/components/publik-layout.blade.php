@props(['title' => null, 'active' => 'layanan', 'crumbs' => []])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' - ' : '' }}Satgas Sakti</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Poppins', ui-sans-serif, system-ui, sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-white text-[#1f2d2b] antialiased">

    <x-publik.navbar :active="$active" />

    <main class="flex-1">
        <div class="mx-auto max-w-[1262px] px-6 pb-14 pt-5">
            @if ($crumbs)
                <nav aria-label="Breadcrumb" class="text-[11px] text-[#6b7a77]">
                    @foreach ($crumbs as $label => $url)
                        @if ($url)
                            <a href="{{ $url }}" class="hover:text-[#17665E]">{{ $label }}</a>
                        @else
                            <span>{{ $label }}</span>
                        @endif
                        @unless ($loop->last) <span class="mx-1">/</span> @endunless
                    @endforeach
                </nav>
            @endif

            {{ $slot }}
        </div>
    </main>

    <x-publik.footer />

    <button type="button"
            onclick="window.location.replace('{{ config('satgas.quick_exit_url') }}')"
            class="fixed bottom-5 right-5 z-50 rounded-full border border-[#b42318] bg-white px-4 py-2 text-[12px] font-medium text-[#b42318] shadow-md transition hover:bg-[#b42318] hover:text-white">
        Quick Exit
    </button>

</body>
</html>