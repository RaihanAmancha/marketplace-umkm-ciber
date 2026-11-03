<x-layouts.app :title="'Jadwal '.$schedule->code">
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('dc.schedules.index') }}" class="inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-sky-600 dark:text-zinc-400">
                <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar jadwal
            </a>
            <div class="flex flex-wrap gap-2">
                @can('update', $schedule)
                    <a href="{{ route('dc.schedules.edit', $schedule) }}" class="btn-secondary">
                        <x-icon name="pencil-square" class="h-4 w-4" /> Edit
                    </a>
                @endcan
                @can('delete', $schedule)
                    <form method="POST" action="{{ route('dc.schedules.destroy', $schedule) }}" onsubmit="return confirm('Hapus jadwal ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">
                            <x-icon name="trash" class="h-4 w-4" /> Hapus
                        </button>
                    </form>
                @endcan
            </div>
        </div>

        <div class="card p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-xl font-bold text-zinc-900 dark:text-white">{{ $schedule->title }}</h1>
                    <p class="text-sm text-zinc-400">{{ $schedule->code }}</p>
                </div>
                <x-badge :color="$schedule->status->color()" class="!px-3 !py-1 !text-sm">{{ $schedule->status->label() }}</x-badge>
            </div>

            <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-zinc-400">Tanggal</dt>
                    <dd class="mt-0.5 font-medium text-zinc-900 dark:text-white">{{ $schedule->scheduled_date->translatedFormat('l, d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-zinc-400">Gudang</dt>
                    <dd class="mt-0.5 font-medium text-zinc-900 dark:text-white">{{ $schedule->warehouse->name }}</dd>
                </div>
                <div>
                    <dt class="text-zinc-400">Tujuan</dt>
                    <dd class="mt-0.5 font-medium text-zinc-900 dark:text-white">{{ $schedule->destination }}</dd>
                </div>
                <div>
                    <dt class="text-zinc-400">Pengemudi</dt>
                    <dd class="mt-0.5 font-medium text-zinc-900 dark:text-white">{{ $schedule->driver_name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-zinc-400">Kendaraan</dt>
                    <dd class="mt-0.5 font-medium text-zinc-900 dark:text-white">{{ $schedule->vehicle_number ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-zinc-400">Dibuat oleh</dt>
                    <dd class="mt-0.5 font-medium text-zinc-900 dark:text-white">{{ $schedule->creator->name }}</dd>
                </div>
                @if ($schedule->notes)
                    <div class="sm:col-span-2 lg:col-span-3">
                        <dt class="text-zinc-400">Catatan</dt>
                        <dd class="mt-0.5 text-zinc-800 dark:text-zinc-200">{{ $schedule->notes }}</dd>
                    </div>
                @endif
            </dl>

            @can('update', $schedule)
                <form method="POST" action="{{ route('dc.schedules.status', $schedule) }}" class="mt-6 flex flex-wrap items-end gap-2 border-t border-zinc-100 pt-4 dark:border-zinc-800">
                    @csrf
                    <div>
                        <label for="status" class="form-label">Ubah Status</label>
                        <select id="status" name="status" class="form-input !w-auto">
                            @foreach (\App\Enums\ScheduleStatus::cases() as $status)
                                <option value="{{ $status->value }}" @selected($schedule->status === $status)>{{ $status->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">Perbarui Status</button>
                </form>
            @endcan
        </div>

        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Pesanan dalam Jadwal ({{ $schedule->orders->count() }})</h2>
            @if ($schedule->orders->isEmpty())
                <x-empty-state icon="shopping-bag" title="Belum ada pesanan" description="Tambahkan pesanan melalui halaman edit jadwal." />
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-800">
                        <thead class="bg-zinc-50 dark:bg-zinc-800/50">
                            <tr>
                                <th class="table-th">No. Pesanan</th>
                                <th class="table-th">Penerima</th>
                                <th class="table-th">Alamat</th>
                                <th class="table-th text-right">Total</th>
                                <th class="table-th">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @foreach ($schedule->orders as $order)
                                <tr>
                                    <td class="table-td">
                                        <a href="{{ route('dc.orders.show', $order) }}" class="font-medium text-sky-600 hover:underline dark:text-sky-400">{{ $order->order_number }}</a>
                                    </td>
                                    <td class="table-td">{{ $order->recipient_name }} · {{ $order->recipient_phone }}</td>
                                    <td class="table-td max-w-56"><p class="line-clamp-1">{{ $order->shipping_address }}</p></td>
                                    <td class="table-td text-right font-semibold">{{ rupiah($order->total) }}</td>
                                    <td class="table-td"><x-badge :color="$order->status->color()">{{ $order->status->label() }}</x-badge></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
