<x-layouts.shop title="Katalog Produk">
    <div class="flex flex-col gap-6 lg:flex-row">
        {{-- Filters --}}
        <aside class="w-full shrink-0 lg:w-60">
            <div class="card p-4">
                <h2 class="mb-3 flex items-center gap-2 text-sm font-semibold text-zinc-900 dark:text-white">
                    <x-icon name="funnel" class="h-4 w-4" /> Kategori
                </h2>
                <nav class="space-y-1">
                    <a href="{{ route('shop.catalog', array_filter(['q' => $search])) }}"
                       class="block rounded-lg px-3 py-1.5 text-sm {{ $activeCategory === null ? 'bg-sky-600 font-medium text-white' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800' }}">
                        Semua Kategori
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('shop.catalog', array_filter(['kategori' => $category->slug, 'q' => $search])) }}"
                           class="flex items-center justify-between rounded-lg px-3 py-1.5 text-sm {{ $activeCategory?->id === $category->id ? 'bg-sky-600 font-medium text-white' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800' }}">
                            <span class="truncate">{{ $category->name }}</span>
                            <span class="text-xs opacity-70">{{ $category->products_count }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </aside>

        {{-- Products --}}
        <div class="min-w-0 flex-1">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">
                    Menampilkan <span class="font-semibold text-zinc-900 dark:text-white">{{ $products->total() }}</span> produk
                    @if ($search) untuk "<span class="font-medium">{{ $search }}</span>" @endif
                    @if ($activeCategory) pada kategori <span class="font-medium">{{ $activeCategory->name }}</span> @endif
                </p>

                <form method="GET" action="{{ route('shop.catalog') }}" class="flex items-center gap-2">
                    @if ($search)<input type="hidden" name="q" value="{{ $search }}">@endif
                    @if ($activeCategory)<input type="hidden" name="kategori" value="{{ $activeCategory->slug }}">@endif
                    <label for="urutkan" class="text-sm text-zinc-500 dark:text-zinc-400">Urutkan:</label>
                    <select id="urutkan" name="urutkan" onchange="this.form.submit()" class="form-input !w-auto py-1.5">
                        <option value="" @selected($sort === '')>Terbaru</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Harga Terendah</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Harga Tertinggi</option>
                        <option value="popular" @selected($sort === 'popular')>Terpopuler</option>
                    </select>
                </form>
            </div>

            @if ($products->isEmpty())
                <div class="card">
                    <x-empty-state icon="magnifying-glass" title="Produk tidak ditemukan" description="Coba gunakan kata kunci lain atau pilih kategori berbeda." />
                </div>
            @else
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-4">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-6">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</x-layouts.shop>
