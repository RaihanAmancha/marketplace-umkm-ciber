<x-layouts.app title="Pesanan (DC)">
    <div class="mb-4 flex gap-2 overflow-x-auto pb-1">
        @foreach ($statuses as $status)
            <a href="{{ route('dc.orders.index', ['status' => $status->value]) }}" class="shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ $activeStatus === $status ? 'bg-sky-600 text-white' : 'bg-white text-zinc-600 hover:bg-zinc-100 dark:bg-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800' }}">
                {{ $status->label() }}
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('dc.orders.index') }}" class="mb-4 flex items-center gap-2">
        <input type="hidden" name="status" value="{{ $activeStatus->value }}">
        <div class="relative min-w-56 flex-1 sm:max-w-sm">
            <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-zinc-400" />
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari no. pesanan atau penerima..." class="form-input pl-9">
        </div>
        <button type="submit" class="btn-secondary">Cari</button>
    </form>

    <div class="card overflow-hidden">
        @if ($orders->isEmpty())
            <x-empty-state icon="shopping-bag" title="Tidak ada pesanan" description="Pesanan dengan status ini tidak ditemukan." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">No. Pesanan</th>
                            <th class="table-th">Penerima</th>
                            <th class="table-th">Metode</th>
                            <th class="table-th">Item</th>
                            <th class="table-th text-right">Total</th>
                            <th class="table-th">Dibayar</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($orders as $order)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td font-medium">{{ $order->order_number }}</td>
                                <td class="table-td">{{ $order->recipient_name }}</td>
                                <td class="table-td">{{ $order->shipping_method === 'delivery' ? 'Diantar' : 'Ambil di DC' }}</td>
                                <td class="table-td">{{ $order->totalQuantity() }}</td>
                                <td class="table-td text-right font-semibold">{{ rupiah($order->total) }}</td>
                                <td class="table-td">{{ $order->paid_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                                <td class="table-td text-right">
                                    <a href="{{ route('dc.orders.show', $order) }}" class="btn-primary !px-3 !py-1.5">Proses</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $orders->links() }}</div>
        @endif
    </div>
</x-layouts.app>
