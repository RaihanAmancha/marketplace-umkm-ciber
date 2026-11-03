<x-layouts.app :title="'Verifikasi: '.$product->name">
    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('admin.verifications.index') }}" class="inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-sky-600 dark:text-zinc-400">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke antrean verifikasi
        </a>

        <div class="card p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-xl font-bold text-zinc-900 dark:text-white">{{ $product->name }}</h1>
                    <p class="text-sm text-zinc-400">{{ $product->sku }} · {{ $product->category->name }}</p>
                    <x-badge :color="$product->status->color()" class="mt-1.5">{{ $product->status->label() }}</x-badge>
                </div>

                @can('verify', $product)
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="$dispatch('open-modal', 'approve-product')" class="btn-primary">
                            <x-icon name="check" class="h-4 w-4" /> Setujui
                        </button>
                        <button type="button" @click="$dispatch('open-modal', 'revise-product')" class="btn-secondary">
                            <x-icon name="pencil-square" class="h-4 w-4" /> Minta Revisi
                        </button>
                        <button type="button" @click="$dispatch('open-modal', 'reject-product')" class="btn-danger">
                            <x-icon name="x-mark" class="h-4 w-4" /> Tolak
                        </button>
                    </div>
                @endcan
            </div>

            @if ($product->images->isNotEmpty())
                <div class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-6">
                    @foreach ($product->images as $image)
                        <a href="{{ $image->url() }}" target="_blank" class="relative aspect-square overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
                            <img src="{{ $image->url() }}" alt="Gambar produk" class="h-full w-full object-cover">
                        </a>
                    @endforeach
                </div>
            @endif

            <dl class="mt-6 grid grid-cols-2 gap-4 text-sm sm:grid-cols-4">
                <div class="rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800">
                    <dt class="text-xs text-zinc-400">Harga</dt>
                    <dd class="mt-0.5 font-bold text-sky-600 dark:text-sky-400">{{ rupiah($product->price) }}</dd>
                </div>
                <div class="rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800">
                    <dt class="text-xs text-zinc-400">Berat</dt>
                    <dd class="mt-0.5 font-semibold text-zinc-900 dark:text-white">{{ (int) $product->weight }} gr</dd>
                </div>
                <div class="rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800">
                    <dt class="text-xs text-zinc-400">Satuan</dt>
                    <dd class="mt-0.5 font-semibold text-zinc-900 dark:text-white">{{ $product->unit }}</dd>
                </div>
                <div class="rounded-lg bg-zinc-50 p-3 dark:bg-zinc-800">
                    <dt class="text-xs text-zinc-400">UMKM</dt>
                    <dd class="mt-0.5 truncate font-semibold text-zinc-900 dark:text-white">{{ $product->umkmProfile->business_name }}</dd>
                </div>
            </dl>

            <div class="mt-6">
                <h2 class="text-sm font-semibold text-zinc-900 dark:text-white">Deskripsi</h2>
                <p class="mt-2 text-sm whitespace-pre-line text-zinc-600 dark:text-zinc-300">{{ $product->description }}</p>
            </div>

            <div class="mt-6 grid gap-6 sm:grid-cols-2">
                <div>
                    <h2 class="text-sm font-semibold text-zinc-900 dark:text-white">Dokumen Produk</h2>
                    @if ($product->documents->isEmpty())
                        <p class="mt-2 text-sm text-zinc-400">Tidak ada dokumen dilampirkan.</p>
                    @else
                        <ul class="mt-2 space-y-2">
                            @foreach ($product->documents as $document)
                                <li>
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($document->file_path) }}" target="_blank" class="flex items-center gap-2 rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-700 transition hover:border-sky-300 dark:border-zinc-700 dark:text-zinc-300">
                                        <x-icon name="paper-clip" class="h-4 w-4 text-zinc-400" />
                                        {{ $document->type->label() }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-zinc-900 dark:text-white">Legalitas UMKM</h2>
                    @if ($product->umkmProfile->documents->isEmpty())
                        <p class="mt-2 text-sm text-zinc-400">UMKM belum mengunggah dokumen.</p>
                    @else
                        <ul class="mt-2 space-y-2">
                            @foreach ($product->umkmProfile->documents as $document)
                                <li class="flex items-center gap-2">
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($document->file_path) }}" target="_blank" class="flex flex-1 items-center gap-2 rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-700 transition hover:border-sky-300 dark:border-zinc-700 dark:text-zinc-300">
                                        <x-icon name="paper-clip" class="h-4 w-4 text-zinc-400" />
                                        {{ $document->type->label() }}
                                    </a>
                                    <x-badge :color="$document->status->color()">{{ $document->status->label() }}</x-badge>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        {{-- History --}}
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Riwayat Verifikasi</h2>
            @if ($product->verifications->isEmpty())
                <x-empty-state icon="clock" title="Belum ada riwayat" />
            @else
                <ol class="mt-4 space-y-4 border-l-2 border-zinc-100 pl-4 dark:border-zinc-800">
                    @foreach ($product->verifications as $verification)
                        <li class="relative">
                            <span class="absolute top-1 -left-[23px] h-3 w-3 rounded-full border-2 border-white bg-sky-500 dark:border-zinc-900"></span>
                            <div class="flex flex-wrap items-center gap-2">
                                <x-badge :color="$verification->action->color()">{{ $verification->action->label() }}</x-badge>
                                <span class="text-xs text-zinc-400">{{ $verification->created_at->translatedFormat('d M Y H:i') }} · {{ $verification->actor?->name ?? 'Sistem' }}</span>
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

    <x-modal name="approve-product" title="Setujui Produk">
        <form method="POST" action="{{ route('admin.verifications.approve', $product) }}" class="space-y-4">
            @csrf
            <p class="text-sm text-zinc-600 dark:text-zinc-300">
                Setujui produk <span class="font-semibold">{{ $product->name }}</span>?
                Status akan berubah menjadi <span class="font-semibold">Menunggu Pengiriman ke DC</span> dan petugas DC akan diberi tahu.
            </p>
            <x-textarea label="Catatan (opsional)" name="notes" rows="2" />
            <div class="flex justify-end gap-2">
                <button type="button" @click="$dispatch('close-modal', 'approve-product')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Setujui Produk</button>
            </div>
        </form>
    </x-modal>

    <x-modal name="revise-product" title="Minta Revisi Produk">
        <form method="POST" action="{{ route('admin.verifications.revision', $product) }}" class="space-y-4">
            @csrf
            <x-textarea label="Catatan Revisi" name="notes" rows="3" required placeholder="Jelaskan apa yang perlu diperbaiki" />
            <div class="flex justify-end gap-2">
                <button type="button" @click="$dispatch('close-modal', 'revise-product')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Kirim Permintaan Revisi</button>
            </div>
        </form>
    </x-modal>

    <x-modal name="reject-product" title="Tolak Produk">
        <form method="POST" action="{{ route('admin.verifications.reject', $product) }}" class="space-y-4">
            @csrf
            <x-textarea label="Alasan Penolakan" name="notes" rows="3" required placeholder="Jelaskan alasan penolakan" />
            <div class="flex justify-end gap-2">
                <button type="button" @click="$dispatch('close-modal', 'reject-product')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-danger">Tolak Produk</button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
