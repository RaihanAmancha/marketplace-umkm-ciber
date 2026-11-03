<x-layouts.app title="Inventori Gudang">
    <form method="GET" action="{{ route('dc.inventories.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="relative min-w-56 flex-1 sm:max-w-sm">
            <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-zinc-400" />
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari produk atau SKU..." class="form-input pl-9">
        </div>
        <select name="warehouse" onchange="this.form.submit()" class="form-input !w-auto">
            <option value="">Semua Gudang</option>
            @foreach ($warehouses as $warehouse)
                <option value="{{ $warehouse->id }}" @selected(request()->integer('warehouse') === $warehouse->id)>{{ $warehouse->name }}</option>
            @endforeach
        </select>
        <label class="flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-300">
            <input type="checkbox" name="low_stock" value="1" @checked(request()->boolean('low_stock')) onchange="this.form.submit()" class="h-4 w-4 rounded border-zinc-300 text-sky-600 focus:ring-sky-500 dark:border-zinc-600 dark:bg-zinc-800">
            Stok menipis saja
        </label>
        <button type="submit" class="btn-secondary">Cari</button>
    </form>

    <div class="card overflow-hidden">
        @if ($inventories->isEmpty())
            <x-empty-state icon="archive-box" title="Inventori kosong" description="Stok bertambah otomatis saat barang masuk diterima." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">Produk</th>
                            <th class="table-th">UMKM</th>
                            <th class="table-th">Gudang</th>
                            <th class="table-th">Rak</th>
                            <th class="table-th text-right">Stok</th>
                            <th class="table-th text-right">Stok Aman</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($inventories as $inventory)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50 {{ $inventory->isBelowSafetyStock() ? 'bg-red-50/50 dark:bg-red-950/20' : '' }}">
                                <td class="table-td">
                                    <p class="font-medium text-zinc-900 dark:text-white">{{ $inventory->product->name }}</p>
                                    <p class="text-xs text-zinc-400">{{ $inventory->product->sku }}</p>
                                </td>
                                <td class="table-td">{{ $inventory->product->umkmProfile->business_name }}</td>
                                <td class="table-td">{{ $inventory->warehouse->name }}</td>
                                <td class="table-td">{{ $inventory->rack_location ?? '—' }}</td>
                                <td class="table-td text-right">
                                    <span class="font-bold {{ $inventory->isBelowSafetyStock() ? 'text-red-600 dark:text-red-400' : 'text-zinc-900 dark:text-white' }}">{{ $inventory->quantity }}</span>
                                </td>
                                <td class="table-td text-right">{{ $inventory->safety_stock }}</td>
                                <td class="table-td text-right">
                                    <a href="{{ route('dc.inventories.adjust', $inventory) }}" class="btn-secondary !px-2.5 !py-1.5" aria-label="Sesuaikan stok">
                                        <x-icon name="adjustments-horizontal" class="h-4 w-4" />
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $inventories->links() }}</div>
        @endif
    </div>
</x-layouts.app>
