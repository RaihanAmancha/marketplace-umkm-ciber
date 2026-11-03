<x-layouts.app title="Rilis Barang Keluar">
    <div class="mx-auto max-w-2xl">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Rilis Barang Keluar (Manual)</h2>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                Untuk pengeluaran non-pesanan, misalnya pengembalian ke UMKM, sampel, atau barang rusak.
                Pengeluaran untuk pesanan berjalan otomatis saat pembayaran diverifikasi.
            </p>

            <form method="POST" action="{{ route('dc.outgoing.store') }}" class="mt-6 space-y-4">
                @csrf

                <x-select label="Produk" name="product_id" required>
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected((int) old('product_id') === $product->id)>
                            {{ $product->name }} (stok gudang: {{ $product->inventories->sum('quantity') }})
                        </option>
                    @endforeach
                </x-select>

                <x-select label="Gudang Asal" name="warehouse_id" required>
                    @foreach ($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}" @selected((int) old('warehouse_id') === $warehouse->id)>{{ $warehouse->name }}</option>
                    @endforeach
                </x-select>

                <x-input label="Jumlah" name="quantity" type="number" min="1" required placeholder="0" />
                <x-input label="Tujuan" name="destination" required placeholder="Contoh: dikembalikan ke UMKM Dapur Rahma" />
                <x-textarea label="Catatan" name="notes" rows="2" placeholder="Alasan pengeluaran barang" />

                <div class="flex justify-end gap-2">
                    <a href="{{ route('dc.outgoing.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">
                        <x-icon name="arrow-up-tray" class="h-4 w-4" /> Rilis Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
