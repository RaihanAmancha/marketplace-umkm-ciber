<x-layouts.app title="Edit Produk">
    <div class="mx-auto max-w-3xl">
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Edit Produk</h2>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $product->name }} · {{ $product->sku }}</p>

            <form method="POST" action="{{ route('umkm.products.update', $product) }}" enctype="multipart/form-data" class="mt-6">
                @csrf
                @method('PUT')

                @include('umkm.products._form', ['product' => $product])

                <div class="mt-6 flex justify-end gap-2">
                    <a href="{{ route('umkm.products.show', $product) }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Auxiliary forms for image/document management (outside the main form) --}}
    @foreach ($product->images as $image)
        <form id="set-primary-{{ $image->id }}" method="POST" action="{{ route('umkm.products.images.primary', $image) }}">@csrf</form>
        <form id="delete-image-{{ $image->id }}" method="POST" action="{{ route('umkm.products.images.destroy', $image) }}" onsubmit="return confirm('Hapus gambar ini?')">@csrf @method('DELETE')</form>
    @endforeach
    @foreach ($product->documents as $document)
        <form id="delete-document-{{ $document->id }}" method="POST" action="{{ route('umkm.products.documents.destroy', $document) }}" onsubmit="return confirm('Hapus dokumen ini?')">@csrf @method('DELETE')</form>
    @endforeach
</x-layouts.app>
