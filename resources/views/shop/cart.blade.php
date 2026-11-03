<x-layouts.shop title="Keranjang Belanja">
    <h1 class="mb-6 text-xl font-bold text-zinc-900 dark:text-white">Keranjang Belanja</h1>

    @if ($cart->items->isEmpty())
        <div class="card">
            <x-empty-state icon="shopping-cart" title="Keranjang masih kosong" description="Yuk, jelajahi produk UMKM Kota Depok dan temukan favoritmu.">
                <a href="{{ route('shop.catalog') }}" class="btn-primary">Jelajahi Katalog</a>
            </x-empty-state>
        </div>
    @else
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-3 lg:col-span-2">
                @foreach ($cart->items as $item)
                    <div class="card flex gap-4 p-4">
                        <a href="{{ route('shop.products.show', $item->product) }}" class="h-20 w-20 shrink-0 overflow-hidden rounded-lg bg-zinc-100 dark:bg-zinc-800">
                            @if ($item->product->primaryImageUrl())
                                <img src="{{ $item->product->primaryImageUrl() }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-zinc-300 dark:text-zinc-600">
                                    <x-icon name="photo" class="h-8 w-8" />
                                </div>
                            @endif
                        </a>

                        <div class="min-w-0 flex-1">
                            <a href="{{ route('shop.products.show', $item->product) }}" class="line-clamp-1 text-sm font-medium text-zinc-900 hover:text-sky-600 dark:text-white">{{ $item->product->name }}</a>
                            <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">{{ $item->product->umkmProfile->business_name }}</p>
                            <p class="mt-1 text-sm font-bold text-sky-600 dark:text-sky-400">{{ rupiah($item->product->price) }}</p>

                            <div class="mt-2 flex items-center justify-between gap-3">
                                <form method="POST" action="{{ route('cart.items.update', $item) }}" class="flex items-center gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <div class="flex items-center rounded-lg border border-zinc-300 dark:border-zinc-700">
                                        <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}" class="px-2.5 py-1 text-zinc-500 hover:text-zinc-900 dark:hover:text-white" @disabled($item->quantity <= 1)>−</button>
                                        <span class="w-10 text-center text-sm">{{ $item->quantity }}</span>
                                        <button type="submit" name="quantity" value="{{ min($item->product->stock, $item->quantity + 1) }}" class="px-2.5 py-1 text-zinc-500 hover:text-zinc-900 dark:hover:text-white" @disabled($item->quantity >= $item->product->stock)>+</button>
                                    </div>
                                    <span class="ml-1 text-xs text-zinc-400">Stok: {{ $item->product->stock }}</span>
                                </form>

                                <div class="flex items-center gap-3">
                                    <p class="text-sm font-semibold text-zinc-900 dark:text-white">{{ rupiah($item->subtotal()) }}</p>
                                    <form method="POST" action="{{ route('cart.items.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-zinc-400 transition hover:text-red-500" aria-label="Hapus">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>
                <div class="card sticky top-20 p-5">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Ringkasan Belanja</h2>
                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between text-zinc-500 dark:text-zinc-400">
                            <dt>Total Item</dt>
                            <dd>{{ $cart->totalQuantity() }} item</dd>
                        </div>
                        <div class="flex justify-between border-t border-zinc-100 pt-2 text-base font-bold text-zinc-900 dark:border-zinc-800 dark:text-white">
                            <dt>Subtotal</dt>
                            <dd>{{ rupiah($cart->subtotal()) }}</dd>
                        </div>
                    </dl>
                    <a href="{{ route('checkout.show') }}" class="btn-primary mt-5 w-full py-2.5">Lanjut ke Checkout</a>
                    <a href="{{ route('shop.catalog') }}" class="btn-secondary mt-2 w-full">Belanja Lagi</a>
                </div>
            </div>
        </div>
    @endif
</x-layouts.shop>
