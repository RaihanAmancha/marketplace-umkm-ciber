<x-layouts.app title="Kategori">
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.categories.create') }}" class="btn-primary">
            <x-icon name="plus" class="h-4 w-4" /> Tambah Kategori
        </a>
    </div>

    <div class="card overflow-hidden">
        @if ($categories->isEmpty())
            <x-empty-state icon="squares-2x2" title="Belum ada kategori">
                <a href="{{ route('admin.categories.create') }}" class="btn-primary">Tambah Kategori</a>
            </x-empty-state>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">Kategori</th>
                            <th class="table-th">Induk</th>
                            <th class="table-th">Produk</th>
                            <th class="table-th">Urutan</th>
                            <th class="table-th">Status</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($categories as $category)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-sky-100 text-sky-600 dark:bg-sky-950 dark:text-sky-400">
                                            <x-icon :name="$category->icon ?? 'squares-2x2'" class="h-5 w-5" />
                                        </span>
                                        <div>
                                            <p class="font-medium text-zinc-900 dark:text-white">{{ $category->name }}</p>
                                            <p class="text-xs text-zinc-400">{{ $category->slug }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-td">{{ $category->parent->name ?? '—' }}</td>
                                <td class="table-td">{{ $category->products_count }}</td>
                                <td class="table-td">{{ $category->sort_order }}</td>
                                <td class="table-td">
                                    <x-badge :color="$category->is_active ? 'sky' : 'zinc'">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                                </td>
                                <td class="table-td">
                                    <div class="flex justify-end gap-1.5">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn-secondary !px-2.5 !py-1.5" aria-label="Edit">
                                            <x-icon name="pencil-square" class="h-4 w-4" />
                                        </a>
                                        @if ($category->products_count === 0)
                                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-danger !px-2.5 !py-1.5" aria-label="Hapus">
                                                    <x-icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $categories->links() }}</div>
        @endif
    </div>
</x-layouts.app>
