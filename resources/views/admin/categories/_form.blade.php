@php
    /** @var \App\Models\Category|null $category */
    $category ??= null;
@endphp

<div class="grid gap-4 sm:grid-cols-2">
    <x-input label="Nama Kategori" name="name" required :value="$category?->name" placeholder="Contoh: Makanan & Minuman" />

    <x-select label="Kategori Induk" name="parent_id">
        <option value="">— Tanpa induk —</option>
        @foreach ($parents as $parent)
            <option value="{{ $parent->id }}" @selected((int) old('parent_id', $category?->parent_id) === $parent->id)>{{ $parent->name }}</option>
        @endforeach
    </x-select>

    <div class="sm:col-span-2">
        <x-input label="Deskripsi" name="description" :value="$category?->description" placeholder="Deskripsi singkat kategori" />
    </div>

    <x-select label="Ikon" name="icon">
        @foreach (['squares-2x2', 'cake', 'shopping-bag', 'sparkles', 'heart', 'leaf', 'home', 'cube', 'star'] as $icon)
            <option value="{{ $icon }}" @selected(old('icon', $category?->icon ?? 'squares-2x2') === $icon)>{{ $icon }}</option>
        @endforeach
    </x-select>

    <x-input label="Urutan" name="sort_order" type="number" min="0" :value="$category?->sort_order ?? 0" />

    <label class="flex items-center gap-2 text-sm text-zinc-600 sm:col-span-2 dark:text-zinc-300">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category?->is_active ?? true)) class="h-4 w-4 rounded border-zinc-300 text-sky-600 focus:ring-sky-500 dark:border-zinc-600 dark:bg-zinc-800">
        Kategori aktif (tampil di marketplace)
    </label>
</div>
