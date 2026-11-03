@php
    /** @var \App\Models\Product|null $product */
    $product ??= null;
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <x-input label="Nama Produk" name="name" required :value="$product?->name" placeholder="Contoh: Keripik Singkong Balado" />
    </div>

    <x-select label="Kategori" name="category_id" required>
        <option value="">Pilih kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((int) old('category_id', $product?->category_id) === $category->id)>{{ $category->name }}</option>
        @endforeach
    </x-select>

    <x-select label="Satuan" name="unit" required>
        @foreach (['pcs', 'pack', 'box', 'botol', 'kg', 'gram', 'lusin'] as $unit)
            <option value="{{ $unit }}" @selected(old('unit', $product?->unit ?? 'pcs') === $unit)>{{ $unit }}</option>
        @endforeach
    </x-select>

    <div class="sm:col-span-2">
        <x-textarea label="Deskripsi" name="description" rows="5" required :value="$product?->description" placeholder="Jelaskan detail produk, bahan, keunggulan, dan cara penyimpanan." />
    </div>

    <x-input label="Harga (Rp)" name="price" type="number" min="100" step="50" required :value="$product?->price !== null ? (int) $product->price : null" placeholder="15000" />
    <x-input label="Harga Coret (Rp)" name="compare_at_price" type="number" min="100" step="50" :value="$product?->compare_at_price !== null ? (int) $product->compare_at_price : null" hint="Opsional — harga sebelum diskon." />
    <x-input label="Berat (gram)" name="weight" type="number" min="1" required :value="$product?->weight !== null ? (int) $product->weight : null" placeholder="500" />
</div>

<div class="mt-6">
    <p class="form-label">Gambar Produk @if($product === null)<span class="text-red-500">*</span>@endif</p>
    <p class="mb-2 text-xs text-zinc-500 dark:text-zinc-400">JPG/PNG/WEBP maks 2MB per gambar, maksimal 6 gambar. Gambar pertama menjadi gambar utama.</p>
    <input type="file" name="images[]" multiple accept=".jpg,.jpeg,.png,.webp" class="form-input" @if($product === null) required @endif>
    @error('images')<p class="form-error">{{ $message }}</p>@enderror
    @error('images.*')<p class="form-error">{{ $message }}</p>@enderror

    @if ($product !== null && $product->images->isNotEmpty())
        <div class="mt-3 grid grid-cols-3 gap-3 sm:grid-cols-6">
            @foreach ($product->images as $image)
                <div class="group relative aspect-square overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
                    <img src="{{ $image->url() }}" alt="Gambar produk" class="h-full w-full object-cover">
                    @if ($image->is_primary)
                        <span class="absolute top-1 left-1 rounded-full bg-sky-600 px-1.5 py-0.5 text-[10px] font-bold text-white">Utama</span>
                    @endif
                    <div class="absolute inset-x-0 bottom-0 flex justify-center gap-1 bg-zinc-950/60 p-1 opacity-0 transition group-hover:opacity-100">
                        @if (! $image->is_primary)
                            <button type="submit" form="set-primary-{{ $image->id }}" class="rounded bg-white/90 px-1.5 py-0.5 text-[10px] font-semibold text-zinc-800">Jadikan Utama</button>
                        @endif
                        <button type="submit" form="delete-image-{{ $image->id }}" class="rounded bg-red-500 px-1.5 py-0.5 text-[10px] font-semibold text-white">Hapus</button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="mt-6" x-data="{ docs: {{ count(old('documents', [])) ?: 1 }} }">
    <p class="form-label">Dokumen Produk</p>
    <p class="mb-2 text-xs text-zinc-500 dark:text-zinc-400">Opsional — sertifikat halal, PIRT, BPOM, dll. PDF/JPG/PNG maks 4MB.</p>

    <template x-for="i in docs" :key="i">
        <div class="mb-2 grid gap-2 sm:grid-cols-2">
            <select :name="'documents['+(i-1)+'][type]'" class="form-input">
                <option value="">Pilih jenis dokumen</option>
                @foreach (\App\Enums\ProductDocumentType::cases() as $type)
                    <option value="{{ $type->value }}">{{ $type->label() }}</option>
                @endforeach
            </select>
            <input type="file" :name="'documents['+(i-1)+'][file]'" accept=".pdf,.jpg,.jpeg,.png" class="form-input">
        </div>
    </template>

    <button type="button" @click="docs = Math.min(5, docs + 1)" class="btn-secondary !px-3 !py-1.5 text-xs">
        <x-icon name="plus" class="h-3.5 w-3.5" /> Tambah baris dokumen
    </button>

    @if ($product !== null && $product->documents->isNotEmpty())
        <ul class="mt-3 space-y-2">
            @foreach ($product->documents as $document)
                <li class="flex items-center gap-3 rounded-lg border border-zinc-200 px-3 py-2 text-sm dark:border-zinc-700">
                    <x-icon name="paper-clip" class="h-4 w-4 shrink-0 text-zinc-400" />
                    <span class="min-w-0 flex-1 truncate">{{ $document->type->label() }} — {{ $document->name }}</span>
                    <button type="submit" form="delete-document-{{ $document->id }}" class="text-red-500 hover:text-red-600" aria-label="Hapus dokumen">
                        <x-icon name="trash" class="h-4 w-4" />
                    </button>
                </li>
            @endforeach
        </ul>
    @endif
</div>
