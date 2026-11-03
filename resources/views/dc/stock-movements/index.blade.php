<x-layouts.app title="Pergerakan Stok">
    <form method="GET" action="{{ route('dc.stock-movements.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="relative min-w-56 flex-1 sm:max-w-sm">
            <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-zinc-400" />
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari produk atau SKU..." class="form-input pl-9">
        </div>
        <select name="type" onchange="this.form.submit()" class="form-input !w-auto">
            <option value="">Semua Jenis</option>
            @foreach ($types as $type)
                <option value="{{ $type->value }}" @selected($activeType === $type)>{{ $type->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-secondary">Cari</button>
    </form>

    <div class="card overflow-hidden">
        @if ($movements->isEmpty())
            <x-empty-state icon="arrow-path" title="Belum ada pergerakan stok" description="Setiap perubahan stok tercatat otomatis di buku besar ini." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">Waktu</th>
                            <th class="table-th">Produk</th>
                            <th class="table-th">Gudang</th>
                            <th class="table-th">Jenis</th>
                            <th class="table-th text-right">Perubahan</th>
                            <th class="table-th text-right">Sebelum → Sesudah</th>
                            <th class="table-th">Alasan</th>
                            <th class="table-th">Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($movements as $movement)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td whitespace-nowrap">{{ $movement->created_at->translatedFormat('d M Y H:i') }}</td>
                                <td class="table-td">{{ $movement->inventory->product->name }}</td>
                                <td class="table-td">{{ $movement->inventory->warehouse->name }}</td>
                                <td class="table-td"><x-badge :color="$movement->type->color()">{{ $movement->type->label() }}</x-badge></td>
                                <td class="table-td text-right font-semibold {{ $movement->quantity >= 0 ? 'text-sky-600 dark:text-sky-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $movement->quantity >= 0 ? '+' : '' }}{{ $movement->quantity }}
                                </td>
                                <td class="table-td text-right">{{ $movement->quantity_before }} → {{ $movement->quantity_after }}</td>
                                <td class="table-td max-w-56"><p class="line-clamp-1">{{ $movement->reason }}</p></td>
                                <td class="table-td">{{ $movement->creator->name ?? 'Sistem' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $movements->links() }}</div>
        @endif
    </div>
</x-layouts.app>
