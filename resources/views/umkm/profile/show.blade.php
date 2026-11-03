<x-layouts.app title="Profil Usaha">
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="card p-6">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-16 w-16 items-center justify-center overflow-hidden rounded-xl bg-sky-100 text-sky-600 dark:bg-sky-950 dark:text-sky-400">
                        @if ($profile->logo_path)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->logo_path) }}" alt="{{ $profile->business_name }}" class="h-full w-full object-cover">
                        @else
                            <x-icon name="building-storefront" class="h-8 w-8" />
                        @endif
                    </span>
                    <div>
                        <h1 class="text-xl font-bold text-zinc-900 dark:text-white">{{ $profile->business_name }}</h1>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $profile->business_type }}</p>
                        <x-badge :color="$profile->status->color()" class="mt-1.5">{{ $profile->status->label() }}</x-badge>
                    </div>
                </div>
                <a href="{{ route('umkm.profile.edit') }}" class="btn-secondary">
                    <x-icon name="pencil-square" class="h-4 w-4" />
                    Edit Profil
                </a>
            </div>

            @if ($profile->approval_notes && in_array($profile->status, [\App\Enums\UmkmStatus::Rejected, \App\Enums\UmkmStatus::Revision], true))
                <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-900 dark:bg-amber-950 dark:text-amber-200">
                    <span class="font-semibold">Catatan admin:</span> {{ $profile->approval_notes }}
                </div>
            @endif

            <dl class="mt-6 grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-zinc-400">Deskripsi</dt>
                    <dd class="mt-0.5 text-zinc-800 dark:text-zinc-200">{{ $profile->description ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-zinc-400">Nomor NIB</dt>
                    <dd class="mt-0.5 text-zinc-800 dark:text-zinc-200">{{ $profile->nib_number ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-zinc-400">Alamat</dt>
                    <dd class="mt-0.5 text-zinc-800 dark:text-zinc-200">{{ $profile->address }}, {{ $profile->city }}, {{ $profile->province }} {{ $profile->postal_code }}</dd>
                </div>
                <div>
                    <dt class="text-zinc-400">Kontak</dt>
                    <dd class="mt-0.5 text-zinc-800 dark:text-zinc-200">{{ $profile->phone }} @if($profile->email) · {{ $profile->email }} @endif</dd>
                </div>
                @if ($profile->approved_at)
                    <div>
                        <dt class="text-zinc-400">Disetujui Pada</dt>
                        <dd class="mt-0.5 text-zinc-800 dark:text-zinc-200">{{ $profile->approved_at->translatedFormat('d F Y') }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        {{-- Documents --}}
        <div class="card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Dokumen Legalitas</h2>
                    <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">Unggah dokumen untuk mempercepat proses persetujuan.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('umkm.documents.store') }}" enctype="multipart/form-data" class="mt-4 grid gap-3 rounded-lg border border-dashed border-zinc-300 p-4 sm:grid-cols-[1fr_1fr_auto] dark:border-zinc-700">
                @csrf
                <x-select label="Jenis Dokumen" name="type" required>
                    <option value="">Pilih jenis</option>
                    @foreach (\App\Enums\UmkmDocumentType::cases() as $type)
                        <option value="{{ $type->value }}">{{ $type->label() }}</option>
                    @endforeach
                </x-select>
                <x-input label="Berkas" name="file" type="file" accept=".pdf,.jpg,.jpeg,.png" required hint="PDF/JPG/PNG maks 4MB" />
                <div class="flex items-end">
                    <button type="submit" class="btn-primary w-full sm:w-auto">
                        <x-icon name="arrow-up-tray" class="h-4 w-4" /> Unggah
                    </button>
                </div>
            </form>

            @if ($profile->documents->isEmpty())
                <x-empty-state icon="paper-clip" title="Belum ada dokumen" description="Unggah NIB, KTP, NPWP, atau sertifikat lainnya." />
            @else
                <ul class="mt-4 divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($profile->documents as $document)
                        <li class="flex flex-wrap items-center gap-3 py-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                                <x-icon name="document-text" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-zinc-900 dark:text-white">{{ $document->type->label() }}</p>
                                <p class="truncate text-xs text-zinc-400">{{ $document->name }} · {{ number_format($document->size / 1024, 0) }} KB</p>
                                @if ($document->notes)
                                    <p class="mt-0.5 text-xs text-amber-600 dark:text-amber-400">Catatan: {{ $document->notes }}</p>
                                @endif
                            </div>
                            <x-badge :color="$document->status->color()">{{ $document->status->label() }}</x-badge>
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($document->file_path) }}" target="_blank" class="btn-secondary !px-2.5 !py-1.5" aria-label="Lihat dokumen">
                                <x-icon name="eye" class="h-4 w-4" />
                            </a>
                            <form method="POST" action="{{ route('umkm.documents.destroy', $document) }}" onsubmit="return confirm('Hapus dokumen ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger !px-2.5 !py-1.5" aria-label="Hapus dokumen">
                                    <x-icon name="trash" class="h-4 w-4" />
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-layouts.app>
