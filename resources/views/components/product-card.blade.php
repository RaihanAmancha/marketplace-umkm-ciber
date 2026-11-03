@props(['product'])

<a href="{{ route('shop.products.show', $product) }}" class="card card-hover group block overflow-hidden">
    <div class="relative aspect-square overflow-hidden bg-sky-50 dark:bg-zinc-800">
        @if ($product->primaryImageUrl())
            <div class="skeleton absolute inset-0"></div>
            <img
                src="{{ $product->primaryImageUrl() }}"
                alt="{{ $product->name }}"
                loading="lazy"
                class="relative h-full w-full object-cover opacity-0 transition-all duration-500 group-hover:scale-110"
                onload="this.classList.remove('opacity-0'); this.previousElementSibling?.remove();"
            >
        @else
            <div class="flex h-full w-full items-center justify-center text-sky-200 dark:text-zinc-600">
                <x-icon name="photo" class="h-12 w-12" />
            </div>
        @endif

        @if ($product->hasDiscount())
            <span class="absolute top-2 left-2 rounded-full bg-gradient-to-r from-red-500 to-rose-500 px-2 py-0.5 text-xs font-bold text-white shadow-lg shadow-red-500/30">-{{ $product->discountPercentage() }}%</span>
        @endif

        @if ($product->is_featured)
            <span class="absolute top-2 right-2 flex h-6 w-6 items-center justify-center rounded-full bg-amber-400/95 text-white shadow-lg shadow-amber-400/40">
                <x-icon name="star" class="h-3.5 w-3.5" />
            </span>
        @endif

        @if ($product->stock < 1)
            <div class="absolute inset-0 flex items-center justify-center bg-zinc-950/50 backdrop-blur-[2px]">
                <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-zinc-900">Stok Habis</span>
            </div>
        @endif

        {{-- Hover overlay CTA --}}
        <div class="absolute inset-x-3 bottom-3 translate-y-14 opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
            <span class="btn-primary w-full !py-1.5 text-xs">Lihat Produk</span>
        </div>
    </div>

    <div class="p-3.5">
        <p class="text-xs font-medium text-sky-500/80 dark:text-sky-400/80">{{ $product->category->name ?? '' }}</p>
        <h3 class="mt-0.5 line-clamp-2 text-sm font-semibold text-zinc-900 transition-colors group-hover:text-sky-600 dark:text-white">{{ $product->name }}</h3>
        <div class="mt-1.5 flex items-baseline gap-2">
            <p class="text-base font-bold text-sky-600 dark:text-sky-400">{{ rupiah($product->price) }}</p>
            @if ($product->hasDiscount())
                <p class="text-xs text-zinc-400 line-through">{{ rupiah($product->compare_at_price) }}</p>
            @endif
        </div>
        <p class="mt-1.5 flex items-center gap-1 text-xs text-zinc-500 dark:text-zinc-400">
            <x-icon name="building-storefront" class="h-3.5 w-3.5 text-sky-400" />
            <span class="truncate">{{ $product->umkmProfile->business_name ?? '' }}</span>
        </p>
    </div>
</a>
