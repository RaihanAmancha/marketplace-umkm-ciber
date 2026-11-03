<x-layouts.app :title="$product->name">
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('umkm.products.index') }}" class="inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-sky-600 dark:text-zinc-400">
                <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar produk
            </a>
            <div class="flex flex-wrap gap-2">
                @can('update', $product)
                    <a href="{{ route('umkm.products.edit', $product) }}" class="btn-secondary">
                        <x-icon name="pencil-square" class="h-4 w-4" /> Edit
                    </a>
                @endcan
                @can('submit', $product)
                    <form method="POST" action="{{ route('umkm.products.submit', $product) }}" onsubmit="return confirm('Ajukan produk ini untuk verifikasi?')">
                        @csrf
                        <button type="submit" class="btn-primary">
                            <x-icon name="clipboard-document-check" class="h-4 w-4" /> Ajukan Verifikasi
                        </button>
                    </form>
                @endcan
                @can('delete', $product)
                    <form method="POST" action="{{ route('umkm.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">
                            <x-icon name="trash" class="h-4 w-4" /> Hapus
                        </button>
                    </form>
                @endcan
            </div>
        </div>

        <div class="card p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="text-xl font-bold text-zinc-900 dark:text-white">{{ $product->name }}</h1>
                    <p class="text-sm text-zinc-400">{{ $product->sku }} · {{ $product->category->name }}</p>
                </div>
                <x-badge :color="$product->status->color()" class="!px-3 !py-1 !text-sm">{{ $product->status->label() }}</x-badge>
            </div>

            @if ($product->images->isNotEmpty())
                <div class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-6">
                    @foreach ($product->images as $image)
                        <div class="relative aspect-square overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
                            <img src="{{ $image->url() }}" alt="Gambar produk" class="h-full w-full object-cover">
                            @if ($image->is_primary)
                                <span class="absolute top-1 left-1 rounded-full bg-sky-600 px-1.5 py-0.5 text-[10px] font-bold text-white">Utama</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <dl class="mt-6 grid grid-cols-2 gap-4 text-sm sm:grid-cols-4">
                <div class="rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800">
                    <dt class="text-xs text-zinc-400">Harga</dt>
                    <dd class="mt-0.5 font-bold text-sky-600 dark:text-sky-400">{{ rupiah($product->price) }}</dd>
                </div>
                <div class="rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800">
                    <dt class="text-xs text-zinc-400">Stok di DC</dt>
                    <dd class="mt-0.5 font-semibold text-zinc-900 dark:text-white">{{ $product->stock }} {{ $product->unit }}</dd>
                </div>
                <div class="rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800">
                    <dt class="text-xs text-zinc-400">Berat</dt>
                    <dd class="mt-0.5 font-semibold text-zinc-900 dark:text-white">{{ (int) $product->weight }} gr</dd>
                </div>
                <div class="rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800">
                    <dt class="text-xs text-zinc-400">Dilihat</dt>
                    <dd class="mt-0.5 font-semibold text-zinc-900 dark:text-white">{{ number_format($product->views_count, 0, ',', '.') }}x</dd>
                </div>
            </dl>

            <div class="mt-6">
                <h2 class="text-sm font-semibold text-zinc-900 dark:text-white">Deskripsi</h2>
                <p class="mt-2 text-sm whitespace-pre-line text-zinc-600 dark:text-zinc-300">{{ $product->description }}</p>
            </div>

            @if ($product->documents->isNotEmpty())
                <div class="mt-6">
                    <h2 class="text-sm font-semibold text-zinc-900 dark:text-white">Dokumen</h2>
                    <ul class="mt-2 space-y-2">
                        @foreach ($product->documents as $document)
                            <li>
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($document->file_path) }}" target="_blank" class="flex items-center gap-2 rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-700 transition hover:border-sky-300 dark:border-zinc-700 dark:text-zinc-300">
                                    <x-icon name="paper-clip" class="h-4 w-4 text-zinc-400" />
                                    {{ $document->type->label() }} — {{ $document->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Verification history --}}
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Riwayat Verifikasi</h2>
            @if ($product->verifications->isEmpty())
                <x-empty-state icon="clock" title="Belum ada riwayat" description="Riwayat verifikasi produk akan tampil di sini." />
            @else
                <ol class="mt-4 space-y-4 border-l-2 border-zinc-100 pl-4 dark:border-zinc-800">
                    @foreach ($product->verifications as $verification)
                        <li class="relative">
                            <span class="absolute top-1 -left-[23px] h-3 w-3 rounded-full border-2 border-white bg-sky-500 dark:border-zinc-900"></span>
                            <div class="flex flex-wrap items-center gap-2">
                                <x-badge :color="$verification->action->color()">{{ $verification->action->label() }}</x-badge>
                                <span class="text-xs text-zinc-400">{{ $verification->created_at->translatedFormat('d M Y H:i') }}</span>
                                <span class="text-xs text-zinc-400">oleh {{ $verification->actor?->name ?? 'Sistem' }}</span>
                            </div>
                            @if ($verification->notes)
                                <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">{{ $verification->notes }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </div>
</x-layouts.app>
