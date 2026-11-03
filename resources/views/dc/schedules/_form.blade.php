@php
    /** @var \App\Models\DistributionSchedule|null $schedule */
    $schedule ??= null;
    $attachedOrderIds = $schedule?->orders->pluck('id')->all() ?? [];
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <x-input label="Judul Jadwal" name="title" required :value="$schedule?->title" placeholder="Contoh: Pengiriman Area Beji" />
    </div>

    <x-select label="Gudang" name="warehouse_id" required>
        @foreach ($warehouses as $warehouse)
            <option value="{{ $warehouse->id }}" @selected((int) old('warehouse_id', $schedule?->warehouse_id) === $warehouse->id)>{{ $warehouse->name }}</option>
        @endforeach
    </x-select>

    <x-input label="Tanggal Distribusi" name="scheduled_date" type="date" required :value="$schedule?->scheduled_date?->toDateString()" />
    <x-input label="Nama Pengemudi" name="driver_name" :value="$schedule?->driver_name" />
    <x-input label="Nomor Kendaraan" name="vehicle_number" :value="$schedule?->vehicle_number" placeholder="B 1234 ABC" />

    <div class="sm:col-span-2">
        <x-input label="Tujuan" name="destination" required :value="$schedule?->destination" placeholder="Area atau alamat tujuan" />
    </div>
    <div class="sm:col-span-2">
        <x-textarea label="Catatan" name="notes" rows="2" :value="$schedule?->notes" />
    </div>
</div>

<div class="mt-6">
    <p class="form-label">Pesanan yang Diangkut</p>
    <p class="mb-2 text-xs text-zinc-500 dark:text-zinc-400">Pesanan berbayar dengan metode pengiriman "diantar" yang belum masuk jadwal lain.</p>

    @if ($assignableOrders->isEmpty())
        <p class="rounded-lg border border-dashed border-zinc-300 p-4 text-sm text-zinc-400 dark:border-zinc-700">Tidak ada pesanan yang dapat dijadwalkan saat ini.</p>
    @else
        <div class="max-h-56 space-y-2 overflow-y-auto rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
            @foreach ($assignableOrders as $order)
                <label class="flex items-center gap-3 text-sm text-zinc-700 dark:text-zinc-300">
                    <input type="checkbox" name="order_ids[]" value="{{ $order->id }}"
                        @checked(in_array($order->id, old('order_ids', $attachedOrderIds)))
                        class="h-4 w-4 rounded border-zinc-300 text-sky-600 focus:ring-sky-500 dark:border-zinc-600 dark:bg-zinc-800">
                    <span class="font-medium">{{ $order->order_number }}</span>
                    <span class="text-zinc-400">— {{ $order->recipient_name }} · {{ rupiah($order->total) }}</span>
                </label>
            @endforeach
        </div>
    @endif
</div>
