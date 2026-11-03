<x-layouts.app :title="'Pesanan '.$order->order_number">
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('dc.orders.index') }}" class="inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-sky-600 dark:text-zinc-400">
                <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar pesanan
            </a>
            <x-badge :color="$order->status->color()" class="!px-3 !py-1 !text-sm">{{ $order->status->label() }}</x-badge>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-2">
                <div class="card p-6">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Barang yang Disiapkan</h2>
                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                            <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                                <tr>
                                    <th class="table-th">Produk</th>
                                    <th class="table-th">UMKM</th>
                                    <th class="table-th text-right">Qty</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td class="table-td">
                                            <p class="font-medium text-zinc-900 dark:text-white">{{ $item->product_name }}</p>
                                            <p class="text-xs text-zinc-400">{{ $item->product_sku }}</p>
                                        </td>
                                        <td class="table-td">{{ $item->umkmProfile->business_name }}</td>
                                        <td class="table-td text-right font-semibold">{{ $item->quantity }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card p-6">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Barang Keluar Terkait</h2>
                    @if ($order->outgoingGoods->isEmpty())
                        <x-empty-state icon="arrow-up-tray" title="Belum ada barang keluar" description="Barang keluar dibuat otomatis setelah pembayaran diverifikasi." />
                    @else
                        <ul class="mt-3 divide-y divide-zinc-100 dark:divide-zinc-800">
                            @foreach ($order->outgoingGoods as $outgoing)
                                <li class="flex items-center justify-between gap-3 py-2.5 text-sm">
                                    <div>
                                        <p class="font-medium text-zinc-900 dark:text-white">{{ $outgoing->code }}</p>
                                        <p class="text-xs text-zinc-400">{{ $outgoing->product->name }} · {{ $outgoing->warehouse->name }}</p>
                                    </div>
                                    <span class="font-semibold text-zinc-900 dark:text-white">{{ $outgoing->quantity }} pcs</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>

            <div class="space-y-4">
                <div class="card p-6">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Aksi</h2>

                    @can('ship', $order)
                        <form method="POST" action="{{ route('dc.orders.ship', $order) }}" class="mt-4 space-y-3">
                            @csrf
                            @if ($order->shipping_method === 'delivery' && $schedules->isNotEmpty())
                                <x-select label="Jadwal Distribusi (opsional)" name="distribution_schedule_id">
                                    <option value="">— Tanpa jadwal —</option>
                                    @foreach ($schedules as $schedule)
                                        <option value="{{ $schedule->id }}" @selected($order->distribution_schedule_id === $schedule->id)>
                                            {{ $schedule->code }} · {{ $schedule->scheduled_date->translatedFormat('d M Y') }}
                                        </option>
                                    @endforeach
                                </x-select>
                            @endif
                            <button type="submit" class="btn-primary w-full">
                                <x-icon name="truck" class="h-4 w-4" />
                                {{ $order->shipping_method === 'delivery' ? 'Tandai Dikirim' : 'Tandai Siap Diambil' }}
                            </button>
                        </form>
                    @endcan

                    @can('complete', $order)
                        <form method="POST" action="{{ route('dc.orders.complete', $order) }}" class="mt-3">
                            @csrf
                            <button type="submit" class="btn-primary w-full">
                                <x-icon name="check" class="h-4 w-4" /> Tandai Selesai
                            </button>
                        </form>
                    @endcan

                    @if (! auth()->user()->can('ship', $order) && ! auth()->user()->can('complete', $order))
                        <p class="mt-3 text-sm text-zinc-400">Tidak ada aksi yang tersedia untuk status pesanan ini.</p>
                    @endif
                </div>

                <div class="card p-6">
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Info Pesanan</h2>
                    <dl class="mt-3 space-y-2.5 text-sm">
                        <div class="flex justify-between"><dt class="text-zinc-400">Pelanggan</dt><dd class="font-medium text-zinc-900 dark:text-white">{{ $order->user->name }}</dd></div>
                        <div class="flex justify-between"><dt class="text-zinc-400">Penerima</dt><dd class="text-zinc-700 dark:text-zinc-300">{{ $order->recipient_name }}</dd></div>
                        <div class="flex justify-between"><dt class="text-zinc-400">Telepon</dt><dd class="text-zinc-700 dark:text-zinc-300">{{ $order->recipient_phone }}</dd></div>
                        <div class="flex justify-between"><dt class="text-zinc-400">Metode</dt><dd class="text-zinc-700 dark:text-zinc-300">{{ $order->shipping_method === 'delivery' ? 'Diantar' : 'Ambil di DC' }}</dd></div>
                        @if ($order->shipping_address)
                            <div><dt class="text-zinc-400">Alamat</dt><dd class="mt-0.5 text-zinc-700 dark:text-zinc-300">{{ $order->shipping_address }}</dd></div>
                        @endif
                        <div class="flex justify-between border-t border-zinc-100 pt-2.5 dark:border-zinc-800">
                            <dt class="font-semibold text-zinc-900 dark:text-white">Total</dt>
                            <dd class="font-bold text-sky-600 dark:text-sky-400">{{ rupiah($order->total) }}</dd>
                        </div>
                        @if ($order->distributionSchedule)
                            <div class="flex justify-between"><dt class="text-zinc-400">Jadwal</dt><dd class="text-zinc-700 dark:text-zinc-300">{{ $order->distributionSchedule->code }}</dd></div>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
