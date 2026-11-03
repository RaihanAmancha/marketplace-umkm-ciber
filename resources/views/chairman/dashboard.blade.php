<x-layouts.app title="Dashboard Ketua">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" data-stagger>
        <x-stat-card title="UMKM Aktif" :value="$umkmTotal" icon="building-storefront" color="sky" />
        <x-stat-card title="Produk Dipublikasikan" :value="$productsPublished" icon="cube" color="sky" />
        <x-stat-card title="Penjualan Bulan Ini" :value="rupiah($salesThisMonth)" icon="shopping-bag" color="violet" />
        <x-stat-card title="Pesanan Selesai" :value="$ordersCompleted" icon="check-badge" color="indigo" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2" data-reveal>
        <div class="card p-5">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Pemasukan 30 Hari Terakhir</h2>
            @php $maxIncome = max(1, (float) $dailyIncome->max('total')); @endphp
            @if ($dailyIncome->isEmpty())
                <x-empty-state icon="chart-bar" title="Belum ada data pemasukan" />
            @else
                <div class="mt-4 flex h-40 items-end gap-1">
                    @foreach ($dailyIncome as $day)
                        <div class="group relative flex-1">
                            <div class="w-full origin-bottom rounded-t-md bg-gradient-to-t from-sky-500 to-sky-300 transition-colors hover:from-blue-600 hover:to-sky-400" style="animation: grow-bar 0.9s cubic-bezier(0.22, 1, 0.36, 1) both; height: {{ max(4, (float) $day->total / $maxIncome * 150) }}px"></div>
                            <div class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-1 -translate-x-1/2 rounded bg-zinc-900 px-2 py-1 text-[10px] whitespace-nowrap text-white opacity-0 transition group-hover:opacity-100 dark:bg-zinc-700">
                                {{ \Illuminate\Support\Carbon::parse($day->date)->translatedFormat('d M') }}: {{ rupiah($day->total) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            <p class="mt-4 text-sm text-zinc-500 dark:text-zinc-400">
                Total pemasukan keseluruhan: <span class="font-bold text-zinc-900 dark:text-white">{{ rupiah($incomeTotal) }}</span>
            </p>
        </div>

        <div class="card p-5">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">UMKM dengan Pendapatan Tertinggi</h2>
            @if ($topUmkm->isEmpty())
                <x-empty-state icon="star" title="Belum ada data" />
            @else
                <ul class="mt-4 space-y-3">
                    @foreach ($topUmkm as $index => $row)
                        <li class="flex items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-sky-100 text-sm font-bold text-sky-700 dark:bg-sky-950 dark:text-sky-300">
                                {{ $index + 1 }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-zinc-900 dark:text-white">{{ $row->umkmProfile->business_name ?? '-' }}</p>
                            </div>
                            <span class="shrink-0 text-sm font-semibold text-zinc-900 dark:text-white">{{ rupiah($row->total_net) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <div class="card mt-6 p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Laporan Lengkap</h2>
                <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">Akses seluruh laporan penjualan, keuangan, gudang, distribusi, verifikasi, dan UMKM.</p>
            </div>
            <a href="{{ route('reports.index') }}" class="btn-primary">
                <x-icon name="chart-bar" class="h-4 w-4" /> Buka Laporan
            </a>
        </div>
    </div>
</x-layouts.app>
