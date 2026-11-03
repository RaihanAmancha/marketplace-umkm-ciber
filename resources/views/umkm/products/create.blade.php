<x-layouts.app title="Tambah Produk">
    <div class="mx-auto max-w-3xl">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Tambah Produk Baru</h2>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                Produk disimpan sebagai draf terlebih dahulu. Setelah siap, ajukan verifikasi ke admin.
            </p>

            <form method="POST" action="{{ route('umkm.products.store') }}" enctype="multipart/form-data" class="mt-6">
                @csrf

                @include('umkm.products._form', ['product' => null])

                <div class="mt-6 flex justify-end gap-2">
                    <a href="{{ route('umkm.products.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan sebagai Draf</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
