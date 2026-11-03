<x-layouts.shop title="Wishlist">
    <h1 class="mb-6 text-xl font-bold text-zinc-900 dark:text-white">Wishlist Saya</h1>

    @if ($wishlists->isEmpty())
        <div class="card">
            <x-empty-state icon="heart" title="Wishlist kosong" description="Simpan produk favoritmu dengan menekan ikon hati pada halaman produk.">
                <a href="{{ route('shop.catalog') }}" class="btn-primary">Jelajahi Katalog</a>
            </x-empty-state>
        </div>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($wishlists as $wishlist)
                <div class="relative">
                    <x-product-card :product="$wishlist->product" />
                    <form method="POST" action="{{ route('wishlist.toggle', $wishlist->product) }}" class="absolute top-2 right-2">
                        @csrf
                        <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-red-500 shadow transition hover:bg-white dark:bg-zinc-900/90" aria-label="Hapus dari wishlist">
                            <x-icon name="heart" class="h-4 w-4 fill-red-500" />
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="mt-6">{{ $wishlists->links() }}</div>
    @endif
</x-layouts.shop>
