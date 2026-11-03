<x-layouts.app title="Dashboard UMKM">
    @if ($profile === null)
        <div class="card">
            <x-empty-state icon="building-storefront" title="Profil UMKM belum ada" description="Lengkapi profil usaha Anda terlebih dahulu." />
        </div>
    @else
        @if (! $profile->isApproved())
            <div class="mb-6 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-900 dark:bg-amber-950">
                <x-icon name="exclamation-triangle" class="mt-0.5 h-6 w-6 shrink-0 text-amber-500" />
                <div>
                    <p class="font-semibold text-amber-800 dark:text-amber-200">Status UMKM: {{ $profile->status->label() }}</p>
                    <p class="mt-1 text-sm text-amber-700 dark:text-amber-300">
                        @if ($profile->status === \App\Enums\UmkmStatus::Pending)
                            Profil usaha Anda sedang menunggu persetujuan admin. Pastikan dokumen legalitas sudah lengkap.
                        @elseif ($profile->approval_notes)
                            Catatan admin: {{ $profile->approval_notes }}
                        @endif
                    </p>
                    <a href="{{ route('umkm.profile.show') }}" class="mt-2 inline-block text-sm font-semibold text-amber-800 underline dark:text-amber-200">Lihat profil & dokumen</a>
                </div>
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" data-stagger>
            <x-stat-card title="Total Produk" :value="$productsTotal ?? 0" icon="cube" color="sky" :href="route('umkm.products.index')" />
            <x-stat-card title="Produk Dipublikasikan" :value="$productCounts['published'] ?? 0" icon="check-badge" color="indigo" />
            <x-stat-card title="Total Penjualan" :value="rupiah($salesTotal)" icon="shopping-bag" color="violet" :href="route('umkm.sales.index')" />
            <x-stat-card title="Pendapatan Belum Cair" :value="rupiah($revenuePending)" icon="banknotes" color="amber" :href="route('umkm.revenues.index')" />
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div class="card p-5" data-reveal>
                <h2 class="text-base font-bold text-zinc-900 dark:text-white">Status Produk</h2>

                @if (($productsTotal ?? 0) === 0)
                    <x-empty-state icon="cube" title="Belum ada produk" description="Mulai tambahkan produk pertama Anda.">
                        @if ($profile->isApproved())
                            <a href="{{ route('umkm.products.create') }}" class="btn-primary">
                                <x-icon name="plus" class="h-4 w-4" /> Tambah Produk
                            </a>
                        @endif
                    </x-empty-state>
                @else
                    @php
                        $segments = collect(\App\Enums\ProductStatus::cases())
                            ->filter(fn ($status) => ($productCounts[$status->value] ?? 0) > 0)
                            ->map(fn ($status) => [
                                'label' => $status->label(),
                                'value' => (int) $productCounts[$status->value],
                                'color' => $status->color(),
                            ])
                            ->values()
                            ->all();
                    @endphp
                    <div class="mt-4">
                        <x-donut :segments="$segments" centerLabel="Produk" :size="150" />
                    </div>
                @endif
            </div>

            <div class="card p-5">
                <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Penjualan Terbaru</h2>
                @if ($recentSales->isEmpty())
                    <x-empty-state icon="shopping-bag" title="Belum ada penjualan" description="Penjualan produk Anda akan tampil di sini." />
                @else
                    <ul class="mt-4 divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach ($recentSales as $sale)
                            <li class="flex items-center justify-between gap-3 py-2.5">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-zinc-900 dark:text-white">{{ $sale->product_name }}</p>
                                    <p class="text-xs text-zinc-400">{{ $sale->order->order_number }} — {{ $sale->created_at->translatedFormat('d M Y') }}</p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="text-sm font-semibold text-zinc-900 dark:text-white">{{ rupiah($sale->subtotal) }}</p>
                                    <p class="text-xs text-zinc-400">{{ $sale->quantity }} item</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    @endif
</x-layouts.app>
