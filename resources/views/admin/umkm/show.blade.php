<x-layouts.app :title="$profile->business_name">
    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('admin.umkm.index') }}" class="inline-flex items-center gap-1 text-sm text-zinc-500 hover:text-sky-600 dark:text-zinc-400">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke daftar UMKM
        </a>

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
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $profile->business_type }} · {{ $profile->products_count }} produk</p>
                        <x-badge :color="$profile->status->color()" class="mt-1.5">{{ $profile->status->label() }}</x-badge>
                    </div>
                </div>

                @can('approve', $profile)
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="$dispatch('open-modal', 'approve-umkm')" class="btn-primary">
                            <x-icon name="check" class="h-4 w-4" /> Setujui
                        </button>
                        <button type="button" @click="$dispatch('open-modal', 'revise-umkm')" class="btn-secondary">
                            <x-icon name="pencil-square" class="h-4 w-4" /> Minta Revisi
                        </button>
                        <button type="button" @click="$dispatch('open-modal', 'reject-umkm')" class="btn-danger">
                            <x-icon name="x-mark" class="h-4 w-4" /> Tolak
                        </button>
                    </div>
                @endcan
            </div>

            <dl class="mt-6 grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-zinc-400">Pemilik</dt>
                    <dd class="mt-0.5 text-zinc-800 dark:text-zinc-200">{{ $profile->user->name }} ({{ $profile->user->email }})</dd>
                </div>
                <div>
                    <dt class="text-zinc-400">Kontak Usaha</dt>
                    <dd class="mt-0.5 text-zinc-800 dark:text-zinc-200">{{ $profile->phone }} @if($profile->email) · {{ $profile->email }} @endif</dd>
                </div>
                <div>
                    <dt class="text-zinc-400">Alamat</dt>
                    <dd class="mt-0.5 text-zinc-800 dark:text-zinc-200">{{ $profile->address }}, {{ $profile->city }}, {{ $profile->province }} {{ $profile->postal_code }}</dd>
                </div>
                <div>
                    <dt class="text-zinc-400">Nomor NIB</dt>
                    <dd class="mt-0.5 text-zinc-800 dark:text-zinc-200">{{ $profile->nib_number ?: '-' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-zinc-400">Deskripsi</dt>
                    <dd class="mt-0.5 text-zinc-800 dark:text-zinc-200">{{ $profile->description ?: '-' }}</dd>
                </div>
                @if ($profile->approval_notes)
                    <div class="sm:col-span-2">
                        <dt class="text-zinc-400">Catatan Persetujuan Terakhir</dt>
                        <dd class="mt-0.5 text-zinc-800 dark:text-zinc-200">{{ $profile->approval_notes }} @if($profile->approver) — {{ $profile->approver->name }} @endif</dd>
                    </div>
                @endif
            </dl>
        </div>

        {{-- Documents --}}
        <div class="card p-6">
            <h2 class="text-base font-semibold text-zinc-900 dark:text-white">Dokumen Legalitas</h2>
            @if ($profile->documents->isEmpty())
                <x-empty-state icon="paper-clip" title="Belum ada dokumen" description="UMKM belum mengunggah dokumen legalitas." />
            @else
                <ul class="mt-4 divide-y divide-zinc-100 dark:divide-zinc-800">
                    @foreach ($profile->documents as $document)
                        <li class="flex flex-wrap items-center gap-3 py-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                                <x-icon name="document-text" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-zinc-900 dark:text-white">{{ $document->type->label() }}</p>
                                <p class="truncate text-xs text-zinc-400">{{ $document->name }}</p>
                            </div>
                            <x-badge :color="$document->status->color()">{{ $document->status->label() }}</x-badge>
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($document->file_path) }}" target="_blank" class="btn-secondary !px-2.5 !py-1.5">
                                <x-icon name="eye" class="h-4 w-4" />
                            </a>
                            @if ($document->status === \App\Enums\DocumentStatus::Pending)
                                <form method="POST" action="{{ route('admin.umkm.documents.verify', $document) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn-primary !px-2.5 !py-1.5" aria-label="Setujui dokumen">
                                        <x-icon name="check" class="h-4 w-4" />
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.umkm.documents.verify', $document) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="btn-danger !px-2.5 !py-1.5" aria-label="Tolak dokumen">
                                        <x-icon name="x-mark" class="h-4 w-4" />
                                    </button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- Decision modals --}}
    <x-modal name="approve-umkm" title="Setujui UMKM">
        <form method="POST" action="{{ route('admin.umkm.approve', $profile) }}" class="space-y-4">
            @csrf
            <p class="text-sm text-zinc-600 dark:text-zinc-300">Setujui pendaftaran <span class="font-semibold">{{ $profile->business_name }}</span>? UMKM dapat langsung menambahkan produk setelah disetujui.</p>
            <x-textarea label="Catatan (opsional)" name="notes" rows="2" />
            <div class="flex justify-end gap-2">
                <button type="button" @click="$dispatch('close-modal', 'approve-umkm')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Setujui</button>
            </div>
        </form>
    </x-modal>

    <x-modal name="revise-umkm" title="Minta Revisi">
        <form method="POST" action="{{ route('admin.umkm.revision', $profile) }}" class="space-y-4">
            @csrf
            <x-textarea label="Catatan Revisi" name="notes" rows="3" required placeholder="Jelaskan apa yang perlu diperbaiki oleh UMKM" />
            <div class="flex justify-end gap-2">
                <button type="button" @click="$dispatch('close-modal', 'revise-umkm')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Kirim Permintaan Revisi</button>
            </div>
        </form>
    </x-modal>

    <x-modal name="reject-umkm" title="Tolak UMKM">
        <form method="POST" action="{{ route('admin.umkm.reject', $profile) }}" class="space-y-4">
            @csrf
            <x-textarea label="Alasan Penolakan" name="notes" rows="3" required placeholder="Jelaskan alasan penolakan" />
            <div class="flex justify-end gap-2">
                <button type="button" @click="$dispatch('close-modal', 'reject-umkm')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-danger">Tolak Pendaftaran</button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
