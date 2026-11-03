<x-layouts.app title="Laporan">
    @php
        $reports = [
            ['route' => 'reports.sales', 'icon' => 'shopping-bag', 'color' => 'sky', 'title' => 'Laporan Penjualan', 'description' => 'Pesanan terbayar, jumlah produk terjual, dan total penjualan per periode.'],
            ['route' => 'reports.financial', 'icon' => 'wallet', 'color' => 'sky', 'title' => 'Laporan Keuangan', 'description' => 'Pemasukan, pengeluaran, dan saldo bersih dari seluruh transaksi otomatis.'],
            ['route' => 'reports.warehouse', 'icon' => 'archive-box', 'color' => 'violet', 'title' => 'Laporan Gudang', 'description' => 'Posisi stok tiap produk per gudang beserta pergerakan pada periode.'],
            ['route' => 'reports.distribution', 'icon' => 'truck', 'color' => 'indigo', 'title' => 'Laporan Distribusi', 'description' => 'Barang keluar, barang masuk, dan jadwal distribusi pada periode.'],
            ['route' => 'reports.verification', 'icon' => 'clipboard-document-check', 'color' => 'amber', 'title' => 'Laporan Verifikasi', 'description' => 'Aktivitas verifikasi produk: disetujui, ditolak, dan revisi.'],
            ['route' => 'reports.umkm', 'icon' => 'building-storefront', 'color' => 'red', 'title' => 'Laporan UMKM', 'description' => 'Ringkasan UMKM terdaftar beserta performa penjualan per periode.'],
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($reports as $report)
            <a href="{{ route($report['route']) }}" class="card group p-5 transition hover:shadow-md">
                <x-stat-card :title="$report['title']" value="" :icon="$report['icon']" :color="$report['color']" class="!border-0 !p-0 !shadow-none" />
                <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">{{ $report['description'] }}</p>
                <span class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-sky-600 dark:text-sky-400">
                    Buka laporan <x-icon name="chevron-right" class="h-3.5 w-3.5 transition group-hover:translate-x-0.5" />
                </span>
            </a>
        @endforeach
    </div>
</x-layouts.app>
