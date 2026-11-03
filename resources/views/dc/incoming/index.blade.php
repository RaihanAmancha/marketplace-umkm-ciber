<x-layouts.app title="Barang Masuk">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('dc.incoming.index') }}" class="flex flex-1 items-center gap-2 sm:max-w-sm">
            <div class="relative flex-1">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-zinc-400" />
                <input type="search" name="q" value="{{ $search }}" placeholder="Cari kode atau produk..." class="form-input pl-9">
            </div>
            <button type="submit" class="btn-secondary">Cari</button>
        </form>
        <a href="{{ route('dc.incoming.create') }}" class="btn-primary">
            <x-icon name="plus" class="h-4 w-4" /> Terima Barang
        </a>
    </div>

    <div class="card overflow-hidden">
        @if ($incomingGoods->isEmpty())
            <x-empty-state icon="inbox-arrow-down" title="Belum ada barang masuk" description="Catat penerimaan barang dari UMKM di sini." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">Kode</th>
                            <th class="table-th">Produk</th>
                            <th class="table-th">UMKM</th>
                            <th class="table-th">Gudang</th>
                            <th class="table-th">Jumlah</th>
                            <th class="table-th">Diterima</th>
                            <th class="table-th">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($incomingGoods as $incoming)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td font-medium">{{ $incoming->code }}</td>
                                <td class="table-td">{{ $incoming->product->name }}</td>
                                <td class="table-td">{{ $incoming->umkmProfile->business_name }}</td>
                                <td class="table-td">{{ $incoming->warehouse->name }}</td>
                                <td class="table-td font-semibold">{{ $incoming->quantity }}</td>
                                <td class="table-td">{{ $incoming->received_at->translatedFormat('d M Y H:i') }}</td>
                                <td class="table-td">{{ $incoming->receiver->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $incomingGoods->links() }}</div>
        @endif
    </div>
</x-layouts.app>
