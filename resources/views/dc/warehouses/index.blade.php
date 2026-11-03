<x-layouts.app title="Gudang">
    <div class="mb-4 flex justify-end">
        <a href="{{ route('dc.warehouses.create') }}" class="btn-primary">
            <x-icon name="plus" class="h-4 w-4" /> Tambah Gudang
        </a>
    </div>

    <div class="card overflow-hidden">
        @if ($warehouses->isEmpty())
            <x-empty-state icon="home" title="Belum ada gudang">
                <a href="{{ route('dc.warehouses.create') }}" class="btn-primary">Tambah Gudang</a>
            </x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">Kode</th>
                            <th class="table-th">Nama</th>
                            <th class="table-th">Alamat</th>
                            <th class="table-th">Item Inventori</th>
                            <th class="table-th">Status</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($warehouses as $warehouse)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td font-medium">{{ $warehouse->code }}</td>
                                <td class="table-td">{{ $warehouse->name }}</td>
                                <td class="table-td max-w-56"><p class="line-clamp-1">{{ $warehouse->address ?? '-' }}</p></td>
                                <td class="table-td">{{ $warehouse->inventories_count }}</td>
                                <td class="table-td">
                                    <x-badge :color="$warehouse->is_active ? 'sky' : 'zinc'">{{ $warehouse->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                                </td>
                                <td class="table-td text-right">
                                    <a href="{{ route('dc.warehouses.edit', $warehouse) }}" class="btn-secondary !px-2.5 !py-1.5" aria-label="Edit">
                                        <x-icon name="pencil-square" class="h-4 w-4" />
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $warehouses->links() }}</div>
        @endif
    </div>
</x-layouts.app>
