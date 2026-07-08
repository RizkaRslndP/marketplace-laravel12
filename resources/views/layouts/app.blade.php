<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'ShopWave Marketplace' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <header class="border-b border-white/10 bg-slate-950/80 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
            <a href="{{ route('home') }}" class="text-lg font-semibold tracking-[0.3em] text-white">
                SHOPWAVE
            </a>
            <div class="flex items-center gap-6 text-sm text-slate-300">
                <a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a>
                <a href="{{ route('products') }}" class="transition hover:text-white">Produk</a>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
