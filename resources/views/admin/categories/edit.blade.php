<x-layouts.app title="Edit Kategori">
    <div class="mx-auto max-w-2xl">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Edit Kategori: {{ $category->name }}</h2>

            <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="mt-6">
                @csrf
                @method('PUT')

                @include('admin.categories._form', ['category' => $category])

                <div class="mt-6 flex justify-end gap-2">
                    <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
