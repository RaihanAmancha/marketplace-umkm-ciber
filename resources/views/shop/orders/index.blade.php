<x-layouts.shop title="Pesanan Saya">
    <h1 class="mb-6 text-xl font-bold text-zinc-900 dark:text-white">Pesanan Saya</h1>

    <div class="mb-4 flex gap-2 overflow-x-auto pb-1">
        <a href="{{ route('orders.index') }}" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ $activeStatus === null ? 'bg-sky-600 text-white' : 'bg-white text-zinc-600 hover:bg-zinc-100 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800' }}">
            Semua
        </a>
        @foreach ($statuses as $status)
            <a href="{{ route('orders.index', ['status' => $status->value]) }}" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ $activeStatus === $status ? 'bg-sky-600 text-white' : 'bg-white text-zinc-600 hover:bg-zinc-100 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800' }}">
                {{ $status->label() }}
            </a>
        @endforeach
    </div>

    @if ($orders->isEmpty())
        <div class="card">
            <x-empty-state icon="shopping-bag" title="Belum ada pesanan" description="Pesanan Anda akan tampil di sini.">
                <a href="{{ route('shop.catalog') }}" class="btn-primary">Mulai Belanja</a>
            </x-empty-state>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($orders as $order)
                <a href="{{ route('orders.show', $order) }}" class="card block p-5 transition hover:shadow-md">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-zinc-900 dark:text-white">{{ $order->order_number }}</p>
                            <p class="text-xs text-zinc-400">{{ $order->created_at->translatedFormat('d F Y H:i') }}</p>
                        </div>
                        <x-badge :color="$order->status->color()">{{ $order->status->label() }}</x-badge>
                    </div>

                    <div class="mt-4 flex items-center gap-3">
                        <div class="flex -space-x-3">
                            @foreach ($order->items->take(3) as $item)
                                <div class="h-12 w-12 overflow-hidden rounded-lg border-2 border-white bg-zinc-100 dark:border-zinc-900 dark:bg-zinc-800">
                                    @if ($item->product?->primaryImageUrl())
                                        <img src="{{ $item->product->primaryImageUrl() }}" alt="{{ $item->product_name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center text-zinc-300 dark:text-zinc-600">
                                            <x-icon name="photo" class="h-5 w-5" />
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $order->totalQuantity() }} item</p>
                        <p class="ml-auto text-base font-bold text-zinc-900 dark:text-white">{{ rupiah($order->total) }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">{{ $orders->links() }}</div>
    @endif
</x-layouts.shop>
