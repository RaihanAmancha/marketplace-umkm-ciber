<x-layouts.app title="Penyesuaian Stok">
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Penyesuaian Stok</h2>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                {{ $inventory->product->name }} · {{ $inventory->warehouse->name }} · stok saat ini
                <span class="font-bold text-zinc-900 dark:text-white">{{ $inventory->quantity }}</span>
            </p>

            <form method="POST" action="{{ route('dc.inventories.adjust.store', $inventory) }}" class="mt-6 grid gap-4 sm:grid-cols-2">
                @csrf

                <x-input label="Jumlah Stok Baru" name="quantity" type="number" min="0" required :value="$inventory->quantity" />
                <x-input label="Batas Stok Aman" name="safety_stock" type="number" min="0" :value="$inventory->safety_stock" />
                <x-input label="Lokasi Rak" name="rack_location" :value="$inventory->rack_location" placeholder="Contoh: R3-B" />
                <div class="sm:col-span-2">
                    <x-textarea label="Alasan Penyesuaian" name="reason" rows="2" required placeholder="Contoh: hasil stock opname, barang rusak, koreksi pencatatan" />
                </div>

                <div class="flex justify-end gap-2 sm:col-span-2">
                    <a href="{{ route('dc.inventories.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Penyesuaian</button>
                </div>
            </form>
        </div>

        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">10 Pergerakan Terakhir</h2>
            @if ($inventory->stockMovements->isEmpty())
                <x-empty-state icon="arrow-path" title="Belum ada pergerakan" />
            @else
                <ul class="mt-4 divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($inventory->stockMovements as $movement)
                        <li class="flex items-center justify-between gap-3 py-2.5 text-sm">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <x-badge :color="$movement->type->color()">{{ $movement->type->label() }}</x-badge>
                                    <span class="text-xs text-zinc-400">{{ $movement->created_at->translatedFormat('d M Y H:i') }}</span>
                                </div>
                                <p class="mt-0.5 truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $movement->reason }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="font-semibold {{ $movement->quantity >= 0 ? 'text-sky-600 dark:text-sky-400' : 'text-red-600 dark:text-red-400' }}">
                                    {{ $movement->quantity >= 0 ? '+' : '' }}{{ $movement->quantity }}
                                </p>
                                <p class="text-xs text-zinc-400">{{ $movement->quantity_before }} → {{ $movement->quantity_after }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-layouts.app>
