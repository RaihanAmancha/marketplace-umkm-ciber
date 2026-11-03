<x-layouts.app title="Edit Gudang">
    <div class="mx-auto max-w-2xl">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Edit Gudang: {{ $warehouse->name }}</h2>

            <form method="POST" action="{{ route('dc.warehouses.update', $warehouse) }}" class="mt-6 grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')

                <x-input label="Kode Gudang" name="code" required :value="$warehouse->code" />
                <x-input label="Nama Gudang" name="name" required :value="$warehouse->name" />
                <div class="sm:col-span-2">
                    <x-textarea label="Alamat" name="address" rows="2" :value="$warehouse->address" />
                </div>
                <x-input label="Telepon" name="phone" type="tel" :value="$warehouse->phone" />

                <label class="flex items-center gap-2 text-sm text-zinc-600 sm:col-span-2 dark:text-zinc-300">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $warehouse->is_active)) class="h-4 w-4 rounded border-zinc-300 text-sky-600 focus:ring-sky-500 dark:border-zinc-600 dark:bg-zinc-800">
                    Gudang aktif
                </label>

                <div class="flex justify-end gap-2 sm:col-span-2">
                    <a href="{{ route('dc.warehouses.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
