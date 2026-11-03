<x-layouts.app title="Barang Keluar">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('dc.outgoing.index') }}" class="flex flex-1 items-center gap-2 sm:max-w-sm">
            <div class="relative flex-1">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-zinc-400" />
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari kode, produk, atau pesanan..." class="form-input pl-9">
            </div>
            <button type="submit" class="btn-secondary">Cari</button>
        </form>
        <a href="{{ route('dc.outgoing.create') }}" class="btn-primary">
            <x-icon name="plus" class="h-4 w-4" /> Rilis Barang
        </a>
    </div>

    <div class="card overflow-hidden">
        @if ($outgoingGoods->isEmpty())
            <x-empty-state icon="arrow-up-tray" title="Belum ada barang keluar" description="Barang keluar untuk pesanan dibuat otomatis saat pembayaran diverifikasi." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">Kode</th>
                            <th class="table-th">Produk</th>
                            <th class="table-th">Gudang</th>
                            <th class="table-th">Jumlah</th>
                            <th class="table-th">Pesanan</th>
                            <th class="table-th">Tujuan</th>
                            <th class="table-th">Dirilis</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($outgoingGoods as $outgoing)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td font-medium">{{ $outgoing->code }}</td>
                                <td class="table-td">{{ $outgoing->product->name }}</td>
                                <td class="table-td">{{ $outgoing->warehouse->name }}</td>
                                <td class="table-td font-semibold">{{ $outgoing->quantity }}</td>
                                <td class="table-td">{{ $outgoing->order->order_number ?? '—' }}</td>
                                <td class="table-td max-w-48"><p class="line-clamp-1">{{ $outgoing->destination ?? '-' }}</p></td>
                                <td class="table-td">{{ $outgoing->released_at->translatedFormat('d M Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $outgoingGoods->links() }}</div>
        @endif
    </div>
</x-layouts.app>
