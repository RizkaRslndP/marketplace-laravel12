@php($title = $product->name)

<x-app-layout>
    <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[0.95fr_1.05fr]">
            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="h-[420px] w-full rounded-[2rem] border border-white/10 object-cover shadow-2xl shadow-black/20">
            <div class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-xl shadow-black/20">
                <p class="mb-4 inline-flex rounded-full border border-cyan-400/30 bg-cyan-400/10 px-3 py-1 text-sm text-cyan-300">{{ $product->category }}</p>
                <h1 class="text-3xl font-semibold text-white sm:text-4xl">{{ $product->name }}</h1>
                <p class="mt-4 text-lg leading-8 text-slate-400">{{ $product->description }}</p>
                <div class="mt-8 flex items-end justify-between border-t border-white/10 pt-6">
                    <div>
                        <p class="text-sm text-slate-400">Harga</p>
                        <p class="text-3xl font-semibold text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-slate-400">Stok</p>
                        <p class="text-xl font-semibold text-white">{{ $product->stock }} unit</p>
                    </div>
                </div>
                <div class="mt-8 flex gap-4">
                    <a href="{{ route('products') }}" class="rounded-full border border-white/10 px-6 py-3 text-sm text-slate-300 transition hover:border-cyan-400/40 hover:text-cyan-300">
                        Kembali ke katalog
                    </a>
                    <a href="{{ route('products') }}" class="rounded-full bg-cyan-400 px-6 py-3 text-sm font-medium text-slate-950 transition hover:bg-cyan-300">
                        Tambah ke keranjang
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-14">
            <h2 class="mb-6 text-2xl font-semibold text-white">Produk serupa</h2>
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @foreach($relatedProducts as $related)
                    <article class="overflow-hidden rounded-[1.25rem] border border-white/10 bg-slate-900/80">
                        <img src="{{ $related->image }}" alt="{{ $related->name }}" class="h-40 w-full object-cover">
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-white">{{ $related->name }}</h3>
                            <p class="mt-2 text-sm text-slate-400">{{ Str::limit($related->description, 70) }}</p>
                            <a href="{{ route('products.show', $related) }}" class="mt-4 inline-flex text-sm text-cyan-300">Lihat detail →</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</x-app-layout>
