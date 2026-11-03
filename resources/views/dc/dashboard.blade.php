<x-layouts.app title="Dashboard Distribution Center">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" data-stagger>
        <x-stat-card title="Total Stok Gudang" :value="number_format($totalInventory, 0, ',', '.')" icon="archive-box" color="sky" :href="route('dc.inventories.index')" />
        <x-stat-card title="Produk Menunggu Diterima" :value="$awaitingDelivery" icon="inbox-arrow-down" color="amber" :href="route('dc.incoming.create')" />
        <x-stat-card title="Pesanan Perlu Diproses" :value="$ordersProcessing" icon="shopping-bag" color="sky" :href="route('dc.orders.index')" />
        <x-stat-card title="Barang Masuk / Keluar Hari Ini" :value="$incomingToday.' / '.$outgoingToday" icon="arrow-path" color="violet" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2" data-reveal>
        <div class="card p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Stok Menipis</h2>
                <a href="{{ route('dc.inventories.index', ['low_stock' => 1]) }}" class="text-sm font-medium text-sky-600 hover:text-sky-700 dark:text-sky-400">Lihat semua</a>
            </div>
            @if ($lowStock->isEmpty())
                <x-empty-state icon="check-badge" title="Stok aman" description="Tidak ada item di bawah batas stok aman." />
            @else
                <ul class="mt-4 divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($lowStock as $inventory)
                        <li class="flex items-center justify-between gap-3 py-2.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-zinc-900 dark:text-white">{{ $inventory->product->name }}</p>
                                <p class="text-xs text-zinc-400">{{ $inventory->warehouse->name }}</p>
                            </div>
                            <x-badge color="red">{{ $inventory->quantity }} tersisa</x-badge>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Jadwal Distribusi Terdekat</h2>
                <a href="{{ route('dc.schedules.index') }}" class="text-sm font-medium text-sky-600 hover:text-sky-700 dark:text-sky-400">Lihat semua</a>
            </div>
            @if ($upcomingSchedules->isEmpty())
                <x-empty-state icon="calendar-days" title="Tidak ada jadwal" description="Buat jadwal distribusi untuk pengiriman pesanan.">
                    <a href="{{ route('dc.schedules.create') }}" class="btn-primary">Buat Jadwal</a>
                </x-empty-state>
            @else
                <ul class="mt-4 divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($upcomingSchedules as $schedule)
                        <li>
                            <a href="{{ route('dc.schedules.show', $schedule) }}" class="flex items-center justify-between gap-3 py-2.5 transition hover:opacity-80">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-zinc-900 dark:text-white">{{ $schedule->title }}</p>
                                    <p class="truncate text-xs text-zinc-400">{{ $schedule->destination }}</p>
                                </div>
                                <span class="shrink-0 text-sm text-zinc-500 dark:text-zinc-400">{{ $schedule->scheduled_date->translatedFormat('d M Y') }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <a href="{{ route('dc.incoming.create') }}" class="card card-hover flex items-center gap-3 p-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-100 text-sky-600 dark:bg-sky-950 dark:text-sky-400">
                <x-icon name="inbox-arrow-down" class="h-5 w-5" />
            </span>
            <span class="text-sm font-semibold text-zinc-900 dark:text-white">Terima Barang Masuk</span>
        </a>
        <a href="{{ route('dc.outgoing.create') }}" class="card card-hover flex items-center gap-3 p-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-sky-100 text-sky-600 dark:bg-sky-950 dark:text-sky-400">
                <x-icon name="arrow-up-tray" class="h-5 w-5" />
            </span>
            <span class="text-sm font-semibold text-zinc-900 dark:text-white">Rilis Barang Keluar</span>
        </a>
        <a href="{{ route('dc.schedules.create') }}" class="card card-hover flex items-center gap-3 p-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-violet-100 text-violet-600 dark:bg-violet-950 dark:text-violet-400">
                <x-icon name="calendar-days" class="h-5 w-5" />
            </span>
            <span class="text-sm font-semibold text-zinc-900 dark:text-white">Buat Jadwal Distribusi</span>
        </a>
    </div>
</x-layouts.app>
