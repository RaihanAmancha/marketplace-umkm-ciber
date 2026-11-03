<x-layouts.app title="Penjualan">
    <div class="mb-6 grid gap-4 sm:grid-cols-2">
        <x-stat-card title="Total Produk Terjual" :value="$totalQuantity.' item'" icon="shopping-bag" color="sky" />
        <x-stat-card title="Total Nilai Penjualan" :value="rupiah($totalAmount)" icon="banknotes" color="sky" />
    </div>

    <div class="card overflow-hidden">
        @if ($sales->isEmpty())
            <x-empty-state icon="shopping-bag" title="Belum ada penjualan" description="Penjualan produk Anda yang sudah dibayar akan tampil di sini." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">Produk</th>
                            <th class="table-th">No. Pesanan</th>
                            <th class="table-th">Tanggal</th>
                            <th class="table-th">Qty</th>
                            <th class="table-th text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($sales as $sale)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td font-medium">{{ $sale->product_name }}</td>
                                <td class="table-td">{{ $sale->order->order_number }}</td>
                                <td class="table-td">{{ $sale->order->paid_at?->translatedFormat('d M Y') ?? '-' }}</td>
                                <td class="table-td">{{ $sale->quantity }}</td>
                                <td class="table-td text-right font-semibold">{{ rupiah($sale->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $sales->links() }}</div>
        @endif
    </div>
</x-layouts.app>
