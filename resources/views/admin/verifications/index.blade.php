<x-layouts.app title="Verifikasi Produk">
    <form method="GET" action="{{ route('admin.verifications.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="relative min-w-56 flex-1 sm:max-w-sm">
            <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-zinc-400" />
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari produk..." class="form-input pl-9">
        </div>
        <button type="submit" class="btn-secondary">Cari</button>
    </form>

    <div class="card overflow-hidden">
        @if ($products->isEmpty())
            <x-empty-state icon="clipboard-document-check" title="Tidak ada antrean verifikasi" description="Semua produk yang diajukan sudah diproses." />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">Produk</th>
                            <th class="table-th">UMKM</th>
                            <th class="table-th">Kategori</th>
                            <th class="table-th">Harga</th>
                            <th class="table-th">Diajukan</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($products as $product)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 shrink-0 overflow-hidden rounded-lg bg-zinc-100 dark:bg-zinc-800">
                                            @if ($product->primaryImageUrl())
                                                <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="flex h-full w-full items-center justify-center text-zinc-300 dark:text-zinc-600">
                                                    <x-icon name="photo" class="h-5 w-5" />
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="max-w-56 truncate font-medium text-zinc-900 dark:text-white">{{ $product->name }}</p>
                                            <p class="text-xs text-zinc-400">{{ $product->sku }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-td">{{ $product->umkmProfile->business_name }}</td>
                                <td class="table-td">{{ $product->category->name ?? '-' }}</td>
                                <td class="table-td font-medium">{{ rupiah($product->price) }}</td>
                                <td class="table-td">{{ $product->updated_at->diffForHumans() }}</td>
                                <td class="table-td text-right">
                                    <a href="{{ route('admin.verifications.show', $product) }}" class="btn-primary !px-3 !py-1.5">Periksa</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $products->links() }}</div>
        @endif
    </div>
</x-layouts.app>
