<x-layouts.app title="Dashboard Admin">
    {{-- Greeting hero --}}
    <section class="relative mb-6 overflow-hidden rounded-3xl bg-gradient-to-br from-sky-500 via-sky-600 to-blue-700 p-6 shadow-xl shadow-sky-500/25 sm:p-8">
        <div class="pointer-events-none absolute -top-16 -right-10 h-48 w-48 animate-[float_8s_ease-in-out_infinite] rounded-full bg-white/10 blur-2xl"></div>
        <div class="pointer-events-none absolute -bottom-20 left-1/3 h-56 w-56 animate-[float_10s_ease-in-out_1s_infinite] rounded-full bg-blue-300/20 blur-3xl"></div>

        <div class="relative flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-sky-100">{{ now()->translatedFormat('l, d F Y') }}</p>
                <h2 class="mt-1 text-2xl font-bold text-white">Halo, {{ str(auth()->user()->name)->before(' ') }} 👋</h2>
                <p class="mt-1 max-w-lg text-sm text-sky-100/90">
                    @if ($productsWaiting > 0 || $umkmPending > 0)
                        Ada <span class="font-bold text-white">{{ $productsWaiting }} produk</span> dan
                        <span class="font-bold text-white">{{ $umkmPending }} UMKM</span> menunggu tindakan Anda hari ini.
                    @else
                        Semua antrean bersih — tidak ada persetujuan yang tertunda. Kerja bagus! ✨
                    @endif
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.verifications.index') }}" class="btn bg-white/95 !text-sky-700 shadow-lg hover:bg-white hover:-translate-y-px focus:ring-white">
                    <x-icon name="clipboard-document-check" class="h-4 w-4" /> Antrean Verifikasi
                </a>
            </div>
        </div>
    </section>

    {{-- KPI --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" data-stagger>
        <x-stat-card title="UMKM Menunggu Persetujuan" :value="$umkmPending" icon="building-storefront" color="amber" :href="route('admin.umkm.index', ['status' => 'pending'])" />
        <x-stat-card title="Produk Menunggu Verifikasi" :value="$productsWaiting" icon="clipboard-document-check" color="sky" :href="route('admin.verifications.index')" />
        <x-stat-card title="Produk Dipublikasikan" :value="$productsPublished" icon="check-badge" color="indigo" :href="route('admin.products.index', ['status' => 'published'])" />
        <x-stat-card title="UMKM Aktif" :value="$umkmApproved" icon="users" color="violet" :href="route('admin.umkm.index', ['status' => 'approved'])" />
    </div>

    @if (isset($paymentsWaiting))
        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" data-stagger>
            <x-stat-card title="Pembayaran Menunggu Verifikasi" :value="$paymentsWaiting" icon="banknotes" color="amber" :href="route('finance.payments.index')" />
            <x-stat-card title="Pesanan Belum Dibayar" :value="$ordersPendingPayment" icon="clock" color="zinc" />
            <x-stat-card title="Pesanan Diproses" :value="$ordersProcessing" icon="archive-box" color="sky" :href="route('dc.orders.index')" />
            <x-stat-card title="Pemasukan Bulan Ini" :value="rupiah($incomeThisMonth)" icon="chart-bar" color="emerald" :href="route('reports.financial')" />
        </div>
    @endif

    {{-- Quick actions --}}
    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4" data-reveal>
        @foreach ([
            ['route' => route('admin.verifications.index'), 'icon' => 'clipboard-document-check', 'label' => 'Verifikasi Produk'],
            ['route' => route('admin.umkm.index', ['status' => 'pending']), 'icon' => 'building-storefront', 'label' => 'Persetujuan UMKM'],
            ['route' => route('admin.categories.create'), 'icon' => 'plus', 'label' => 'Tambah Kategori'],
            ['route' => route('reports.index'), 'icon' => 'document-arrow-down', 'label' => 'Ekspor Laporan'],
        ] as $action)
            <a href="{{ $action['route'] }}" class="card card-hover group flex items-center gap-3 p-4">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-sky-100 to-blue-100 text-sky-600 transition-all duration-300 group-hover:from-sky-500 group-hover:to-blue-600 group-hover:text-white group-hover:shadow-lg group-hover:shadow-sky-500/30 dark:from-zinc-800 dark:to-zinc-800 dark:text-sky-400">
                    <x-icon :name="$action['icon']" class="h-5 w-5" />
                </span>
                <span class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">{{ $action['label'] }}</span>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            {{-- Verification queue --}}
            <div class="card p-5" data-reveal>
                <div class="flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-base font-bold text-zinc-900 dark:text-white">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-sky-100 text-sky-600 dark:bg-sky-950 dark:text-sky-400"><x-icon name="clipboard-document-check" class="h-4 w-4" /></span>
                        Antrean Verifikasi Produk
                    </h2>
                    <a href="{{ route('admin.verifications.index') }}" class="text-sm font-semibold text-sky-600 transition hover:text-blue-700 dark:text-sky-400">Lihat semua</a>
                </div>
                @if ($recentProducts->isEmpty())
                    <x-empty-state icon="check-badge" title="Tidak ada antrean" description="Semua produk yang diajukan sudah diproses." />
                @else
                    <ul class="mt-4 divide-y divide-sky-50 dark:divide-zinc-800">
                        @foreach ($recentProducts as $product)
                            <li>
                                <a href="{{ route('admin.verifications.show', $product) }}" class="group flex items-center justify-between gap-3 rounded-xl px-2 py-2.5 transition-colors hover:bg-sky-50/70 dark:hover:bg-zinc-800/70">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-zinc-900 group-hover:text-sky-700 dark:text-white">{{ $product->name }}</p>
                                        <p class="truncate text-xs text-zinc-400">{{ $product->umkmProfile->business_name }} · {{ $product->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-3">
                                        <span class="text-sm font-bold text-zinc-700 dark:text-zinc-300">{{ rupiah($product->price) }}</span>
                                        <span class="btn-primary !rounded-lg !px-3 !py-1 text-xs opacity-0 transition-opacity duration-200 group-hover:opacity-100">Periksa</span>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- UMKM registrations --}}
            <div class="card p-5" data-reveal>
                <div class="flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-base font-bold text-zinc-900 dark:text-white">
                        <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-violet-100 text-violet-600 dark:bg-violet-950 dark:text-violet-400"><x-icon name="building-storefront" class="h-4 w-4" /></span>
                        Pendaftaran UMKM Terbaru
                    </h2>
                    <a href="{{ route('admin.umkm.index') }}" class="text-sm font-semibold text-sky-600 transition hover:text-blue-700 dark:text-sky-400">Lihat semua</a>
                </div>
                @if ($recentUmkm->isEmpty())
                    <x-empty-state icon="building-storefront" title="Belum ada pendaftaran" />
                @else
                    <ul class="mt-4 divide-y divide-sky-50 dark:divide-zinc-800">
                        @foreach ($recentUmkm as $profile)
                            <li>
                                <a href="{{ route('admin.umkm.show', $profile) }}" class="group flex items-center justify-between gap-3 rounded-xl px-2 py-2.5 transition-colors hover:bg-sky-50/70 dark:hover:bg-zinc-800/70">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-400 to-purple-500 text-sm font-bold text-white shadow-md shadow-violet-500/25">
                                            {{ str($profile->business_name)->substr(0, 1)->upper() }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-zinc-900 group-hover:text-sky-700 dark:text-white">{{ $profile->business_name }}</p>
                                            <p class="truncate text-xs text-zinc-400">{{ $profile->user->name }} · {{ $profile->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <x-badge :color="$profile->status->color()">{{ $profile->status->label() }}</x-badge>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            {{-- Product status distribution --}}
            @if (isset($productStatusCounts) && $productStatusCounts->isNotEmpty())
                <div class="card p-5" data-reveal>
                    <h2 class="text-base font-bold text-zinc-900 dark:text-white">Distribusi Status Produk</h2>
                    @php
                        $segments = collect($productStatusCounts)
                            ->map(function ($total, $status) {
                                $enum = \App\Enums\ProductStatus::from($status);
                                return ['label' => $enum->label(), 'value' => (int) $total, 'color' => $enum->color()];
                            })
                            ->values()
                            ->all();
                    @endphp
                    <div class="mt-4">
                        <x-donut :segments="$segments" centerLabel="Produk" :size="150" class="flex-col" />
                    </div>
                </div>
            @endif

            {{-- Activity timeline --}}
            <div class="card p-5" data-reveal>
                <h2 class="flex items-center gap-2 text-base font-bold text-zinc-900 dark:text-white">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-sky-400 opacity-60"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-sky-500"></span>
                    </span>
                    Aktivitas Terkini
                </h2>
                @if (($recentActivity ?? collect())->isEmpty())
                    <x-empty-state icon="clock" title="Belum ada aktivitas" />
                @else
                    <ol class="mt-4 space-y-0" data-stagger>
                        @foreach ($recentActivity as $log)
                            <li class="relative flex gap-3 pb-4 last:pb-0">
                                @unless ($loop->last)
                                    <span class="absolute top-8 left-[13px] h-[calc(100%-1.75rem)] w-px bg-gradient-to-b from-sky-200 to-transparent dark:from-zinc-700"></span>
                                @endunless
                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full border-2 border-sky-100 bg-white text-sky-500 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                                    <x-icon name="clock" class="h-3.5 w-3.5" />
                                </span>
                                <div class="min-w-0 pt-0.5">
                                    <p class="line-clamp-2 text-xs font-medium text-zinc-700 dark:text-zinc-300">{{ $log->description }}</p>
                                    <p class="mt-0.5 text-[11px] text-zinc-400">{{ $log->user->name ?? 'Sistem' }} · {{ $log->created_at->diffForHumans() }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
