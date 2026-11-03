<x-layouts.app title="Terima Barang Masuk">
    <div class="mx-auto max-w-2xl">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Terima Barang dari UMKM</h2>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                Pilih produk berstatus <span class="font-medium">Menunggu Pengiriman ke DC</span>.
                Setelah dicatat, stok gudang bertambah dan produk siap dipublikasikan oleh admin.
            </p>

            @if ($products->isEmpty())
                <x-empty-state icon="inbox-arrow-down" title="Tidak ada produk menunggu" description="Saat ini tidak ada produk yang menunggu pengiriman ke DC." />
            @else
                <form method="POST" action="{{ route('dc.incoming.store') }}" class="mt-6 space-y-4">
                    @csrf

                    <x-select label="Produk" name="product_id" required>
                        <option value="">Pilih produk</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected((int) old('product_id', $preselected?->id) === $product->id)>
                                {{ $product->name }} — {{ $product->umkmProfile->business_name }}
                            </option>
                        @endforeach
                    </x-select>

                    <x-select label="Gudang Tujuan" name="warehouse_id" required>
                        @foreach ($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" @selected((int) old('warehouse_id') === $warehouse->id)>{{ $warehouse->name }}</option>
                        @endforeach
                    </x-select>

                    <x-input label="Jumlah Diterima" name="quantity" type="number" min="1" required placeholder="0" />

                    <x-textarea label="Catatan Kondisi Barang" name="condition_notes" rows="2" placeholder="Contoh: kemasan utuh, kondisi baik" />

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('dc.incoming.index') }}" class="btn-secondary">Batal</a>
                        <button type="submit" class="btn-primary">
                            <x-icon name="inbox-arrow-down" class="h-4 w-4" /> Catat Penerimaan
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-layouts.app>
