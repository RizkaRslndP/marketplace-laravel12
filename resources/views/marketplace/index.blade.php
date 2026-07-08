@php($title = 'Marketplace')

<x-app-layout>
    <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
        <div class="grid items-center gap-10 rounded-[2rem] border border-white/10 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-8 shadow-2xl shadow-cyan-950/40 lg:grid-cols-[1.1fr_0.9fr] lg:p-12">
            <div>
                <p class="mb-4 inline-flex rounded-full border border-cyan-400/30 bg-cyan-400/10 px-3 py-1 text-sm text-cyan-300">
                    Marketplace modern • Gratis ongkir untuk pemesanan pertama
                </p>
                <h1 class="text-4xl font-semibold tracking-tight text-white sm:text-5xl">
                    Temukan produk terbaik untuk gaya hidup digital Anda.
                </h1>
                <p class="mt-5 max-w-2xl text-lg text-slate-300">
                    ShopWave menghadirkan pengalaman belanja yang cepat, nyaman, dan penuh inspirasi dengan katalog produk curated setiap hari.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('products') }}" class="rounded-full bg-cyan-400 px-6 py-3 font-medium text-slate-950 transition hover:bg-cyan-300">
                        Jelajahi Produk
                    </a>
                    <a href="#featured" class="rounded-full border border-white/20 px-6 py-3 font-medium text-white transition hover:border-cyan-400/50 hover:text-cyan-300">
                        Lihat Pilihan Spesial
                    </a>
                </div>
            </div>
            <div class="rounded-[1.5rem] border border-white/10 bg-slate-900/70 p-6 shadow-xl shadow-black/20">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-emerald-400/20 bg-emerald-400/10 p-4">
                        <p class="text-sm text-emerald-300">Pengiriman</p>
                        <p class="mt-2 text-2xl font-semibold text-white">24 Jam</p>
                    </div>
                    <div class="rounded-2xl border border-cyan-400/20 bg-cyan-400/10 p-4">
                        <p class="text-sm text-cyan-300">Ulasan</p>
                        <p class="mt-2 text-2xl font-semibold text-white">4.9/5</p>
                    </div>
                    <div class="rounded-2xl border border-fuchsia-400/20 bg-fuchsia-400/10 p-4 sm:col-span-2">
                        <p class="text-sm text-fuchsia-300">Produk unggulan</p>
                        <p class="mt-2 text-2xl font-semibold text-white">100+ item curated</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="featured" class="mx-auto max-w-7xl px-6 pb-8 lg:px-8">
        <div class="mb-6 flex items-end justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.3em] text-cyan-300">Featured</p>
                <h2 class="text-2xl font-semibold text-white">Pilihan terbaik minggu ini</h2>
            </div>
            <a href="{{ route('products') }}" class="text-sm text-slate-400 transition hover:text-cyan-300">Lihat semua</a>
        </div>
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach($featuredProducts ?? [] as $product)
                <article class="overflow-hidden rounded-[1.5rem] border border-white/10 bg-slate-900/80 shadow-lg shadow-black/20">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="h-48 w-full object-cover">
                    <div class="p-5">
                        <div class="mb-3 flex items-center justify-between">
                            <span class="rounded-full bg-cyan-400/10 px-3 py-1 text-xs font-medium uppercase tracking-[0.2em] text-cyan-300">{{ $product->category }}</span>
                            <span class="text-sm text-slate-400">Stok {{ $product->stock }}</span>
                        </div>
                        <h3 class="text-xl font-semibold text-white">{{ $product->name }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">{{ Str::limit($product->description, 100) }}</p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-lg font-semibold text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <a href="{{ route('products.show', $product) }}" class="rounded-full border border-white/10 px-4 py-2 text-sm text-slate-300 transition hover:border-cyan-400/40 hover:text-cyan-300">
                                Detail
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 py-10 lg:px-8">
        <div class="mb-6 flex items-end justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.3em] text-cyan-300">Catalog</p>
                <h2 class="text-2xl font-semibold text-white">Produk terbaru</h2>
            </div>
        </div>
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach($products as $product)
                <article class="overflow-hidden rounded-[1.5rem] border border-white/10 bg-slate-900/80 shadow-lg shadow-black/20">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="h-48 w-full object-cover">
                    <div class="p-5">
                        <div class="mb-3 flex items-center justify-between">
                            <span class="rounded-full bg-fuchsia-400/10 px-3 py-1 text-xs font-medium uppercase tracking-[0.2em] text-fuchsia-300">{{ $product->category }}</span>
                            <span class="text-sm text-slate-400">{{ $product->stock }} tersedia</span>
                        </div>
                        <h3 class="text-xl font-semibold text-white">{{ $product->name }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">{{ Str::limit($product->description, 100) }}</p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-lg font-semibold text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <a href="{{ route('products.show', $product) }}" class="rounded-full border border-white/10 px-4 py-2 text-sm text-slate-300 transition hover:border-cyan-400/40 hover:text-cyan-300">
                                Beli
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if(isset($products) && method_exists($products, 'links'))
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </section>
</x-app-layout>
