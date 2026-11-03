<x-layouts.shop :title="$product->name">
    <nav class="mb-4 flex items-center gap-1.5 text-sm text-zinc-500 dark:text-zinc-400">
        <a href="{{ route('home') }}" class="hover:text-sky-600">Beranda</a>
        <x-icon name="chevron-right" class="h-3.5 w-3.5" />
        <a href="{{ route('shop.catalog') }}" class="hover:text-sky-600">Katalog</a>
        <x-icon name="chevron-right" class="h-3.5 w-3.5" />
        <span class="truncate text-zinc-800 dark:text-zinc-200">{{ $product->name }}</span>
    </nav>

    <div class="grid gap-8 lg:grid-cols-2">
        {{-- Gallery --}}
        <div x-data="{ active: '{{ $product->primaryImageUrl() ?? '' }}' }">
            <div class="card aspect-square overflow-hidden">
                <template x-if="active">
                    <img :src="active" alt="{{ $product->name }}" class="h-full w-full object-cover">
                </template>
                <template x-if="!active">
                    <div class="flex h-full w-full items-center justify-center text-zinc-300 dark:text-zinc-600">
                        <x-icon name="photo" class="h-16 w-16" />
                    </div>
                </template>
            </div>

            @if ($product->images->count() > 1)
                <div class="mt-3 grid grid-cols-5 gap-2">
                    @foreach ($product->images as $image)
                        <button type="button" @click="active = '{{ $image->url() }}'" class="card aspect-square overflow-hidden ring-sky-500 transition focus:ring-2" :class="active === '{{ $image->url() }}' ? 'ring-2' : ''">
                            <img src="{{ $image->url() }}" alt="Galeri {{ $loop->iteration }}" loading="lazy" class="h-full w-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Info --}}
        <div>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm text-zinc-400 dark:text-zinc-500">{{ $product->category->name }}</p>
                    <h1 class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">{{ $product->name }}</h1>
                </div>
                @auth
                    <form method="POST" action="{{ route('wishlist.toggle', $product) }}">
                        @csrf
                        <button type="submit" class="flex h-10 w-10 items-center justify-center rounded-lg border transition {{ $inWishlist ? 'border-red-200 bg-red-50 text-red-500 dark:border-red-900 dark:bg-red-950' : 'border-zinc-200 text-zinc-400 hover:text-red-500 dark:border-zinc-700' }}" aria-label="Wishlist">
                            <x-icon name="heart" class="h-5 w-5 {{ $inWishlist ? 'fill-red-500' : '' }}" />
                        </button>
                    </form>
                @endauth
            </div>

            <div class="mt-4 flex items-baseline gap-3">
                <p class="text-3xl font-bold text-sky-600 dark:text-sky-400">{{ rupiah($product->price) }}</p>
                @if ($product->hasDiscount())
                    <p class="text-lg text-zinc-400 line-through">{{ rupiah($product->compare_at_price) }}</p>
                    <x-badge color="red">-{{ $product->discountPercentage() }}%</x-badge>
                @endif
            </div>

            <dl class="mt-6 grid grid-cols-2 gap-3 text-sm sm:grid-cols-4">
                <div class="card p-3">
                    <dt class="text-xs text-zinc-400">Stok</dt>
                    <dd class="mt-0.5 font-semibold text-zinc-900 dark:text-white">{{ $product->stock }} {{ $product->unit }}</dd>
                </div>
                <div class="card p-3">
                    <dt class="text-xs text-zinc-400">Berat</dt>
                    <dd class="mt-0.5 font-semibold text-zinc-900 dark:text-white">{{ rtrim(rtrim(number_format((float) $product->weight, 2, ',', '.'), '0'), ',') }} gr</dd>
                </div>
                <div class="card p-3">
                    <dt class="text-xs text-zinc-400">SKU</dt>
                    <dd class="mt-0.5 truncate font-semibold text-zinc-900 dark:text-white">{{ $product->sku }}</dd>
                </div>
                <div class="card p-3">
                    <dt class="text-xs text-zinc-400">Dilihat</dt>
                    <dd class="mt-0.5 font-semibold text-zinc-900 dark:text-white">{{ number_format($product->views_count, 0, ',', '.') }}x</dd>
                </div>
            </dl>

            <div class="card mt-4 flex items-center gap-3 p-4">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-sky-100 text-sky-600 dark:bg-sky-950 dark:text-sky-400">
                    <x-icon name="building-storefront" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-zinc-900 dark:text-white">{{ $product->umkmProfile->business_name }}</p>
                    <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $product->umkmProfile->city }}, {{ $product->umkmProfile->province }}</p>
                </div>
                <x-badge color="sky" class="ml-auto shrink-0">
                    <x-icon name="check-badge" class="h-3.5 w-3.5" /> Terverifikasi
                </x-badge>
            </div>

            @if ($product->stock > 0)
                @auth
                    <form method="POST" action="{{ route('cart.items.store') }}" class="mt-6 flex items-end gap-3" x-data="{ qty: 1 }">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div>
                            <label for="quantity" class="form-label">Jumlah</label>
                            <div class="flex items-center rounded-lg border border-zinc-300 dark:border-zinc-700">
                                <button type="button" @click="qty = Math.max(1, qty - 1)" class="px-3 py-2 text-zinc-500 hover:text-zinc-900 dark:hover:text-white">−</button>
                                <input type="number" id="quantity" name="quantity" x-model.number="qty" min="1" max="{{ $product->stock }}" class="w-14 border-0 bg-transparent p-0 text-center text-sm focus:ring-0">
                                <button type="button" @click="qty = Math.min({{ $product->stock }}, qty + 1)" class="px-3 py-2 text-zinc-500 hover:text-zinc-900 dark:hover:text-white">+</button>
                            </div>
                        </div>
                        <button type="submit" class="btn-primary flex-1 py-2.5">
                            <x-icon name="shopping-cart" class="h-5 w-5" />
                            Tambah ke Keranjang
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-primary mt-6 w-full py-2.5">
                        <x-icon name="shopping-cart" class="h-5 w-5" />
                        Masuk untuk Membeli
                    </a>
                @endauth
            @else
                <div class="mt-6 rounded-lg border border-zinc-200 bg-zinc-50 p-4 text-center text-sm text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-400">
                    Stok produk sedang habis.
                </div>
            @endif
        </div>
    </div>

    {{-- Description & documents --}}
    <div class="card mt-8 p-6">
        <h2 class="text-lg font-bold text-zinc-900 dark:text-white">Deskripsi Produk</h2>
        <div class="prose prose-sm mt-3 max-w-none text-zinc-600 dark:text-zinc-300">
            {!! nl2br(e($product->description)) !!}
        </div>

        @if ($product->documents->isNotEmpty())
            <h3 class="mt-6 text-sm font-semibold text-zinc-900 dark:text-white">Sertifikasi & Legalitas</h3>
            <div class="mt-2 flex flex-wrap gap-2">
                @foreach ($product->documents as $document)
                    <x-badge color="sky">
                        <x-icon name="check-badge" class="h-3.5 w-3.5" />
                        {{ $document->type->label() }}
                    </x-badge>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Related --}}
    @if ($relatedProducts->isNotEmpty())
        <section class="mt-10">
            <h2 class="mb-4 text-lg font-bold text-zinc-900 dark:text-white">Produk Serupa</h2>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                @foreach ($relatedProducts as $related)
                    <x-product-card :product="$related" />
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.shop>
