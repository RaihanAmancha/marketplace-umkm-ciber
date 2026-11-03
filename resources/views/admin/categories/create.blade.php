<x-layouts.app title="Tambah Kategori">
    <div class="mx-auto max-w-2xl">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Tambah Kategori</h2>

            <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-6">
                @csrf

                @include('admin.categories._form', ['category' => null])

                <div class="mt-6 flex justify-end gap-2">
                    <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
