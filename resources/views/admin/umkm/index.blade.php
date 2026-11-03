<x-layouts.app title="Manajemen UMKM">
    <form method="GET" action="{{ route('admin.umkm.index') }}" class="mb-4 flex flex-wrap items-center gap-2">
        <div class="relative min-w-56 flex-1 sm:max-w-sm">
            <x-icon name="magnifying-glass" class="pointer-events-none absolute top-2.5 left-3 h-4 w-4 text-zinc-400" />
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama usaha, pemilik, atau NIB..." class="form-input pl-9">
        </div>
        <select name="status" onchange="this.form.submit()" class="form-input !w-auto">
            <option value="">Semua Status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected($activeStatus === $status)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-secondary">Cari</button>
    </form>

    <div class="card overflow-hidden">
        @if ($profiles->isEmpty())
            <x-empty-state icon="building-storefront" title="Tidak ada data UMKM" />
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                        <tr>
                            <th class="table-th">Usaha</th>
                            <th class="table-th">Pemilik</th>
                            <th class="table-th">Jenis</th>
                            <th class="table-th">Produk</th>
                            <th class="table-th">Terdaftar</th>
                            <th class="table-th">Status</th>
                            <th class="table-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($profiles as $profile)
                            <tr class="transition hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                                <td class="table-td">
                                    <p class="font-medium text-zinc-900 dark:text-white">{{ $profile->business_name }}</p>
                                    <p class="text-xs text-zinc-400">{{ $profile->city }}</p>
                                </td>
                                <td class="table-td">{{ $profile->user->name }}</td>
                                <td class="table-td">{{ $profile->business_type }}</td>
                                <td class="table-td">{{ $profile->products_count }}</td>
                                <td class="table-td">{{ $profile->created_at->translatedFormat('d M Y') }}</td>
                                <td class="table-td"><x-badge :color="$profile->status->color()">{{ $profile->status->label() }}</x-badge></td>
                                <td class="table-td text-right">
                                    <a href="{{ route('admin.umkm.show', $profile) }}" class="btn-secondary !px-2.5 !py-1.5" aria-label="Detail">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-100 p-4 dark:border-zinc-800">{{ $profiles->links() }}</div>
        @endif
    </div>
</x-layouts.app>
