@php
    $layout = auth()->user()->isCustomer() ? 'layouts.shop' : 'layouts.app';
@endphp

<x-dynamic-component :component="$layout" title="Notifikasi">
    <div class="mx-auto max-w-3xl">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-xl font-bold text-zinc-900 dark:text-white">Notifikasi</h1>
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn-secondary">Tandai semua dibaca</button>
            </form>
        </div>

        @if ($notifications->isEmpty())
            <div class="card">
                <x-empty-state icon="bell" title="Belum ada notifikasi" description="Notifikasi terkait aktivitas akun Anda akan tampil di sini." />
            </div>
        @else
            <div class="card divide-y divide-zinc-100 dark:divide-zinc-800">
                @foreach ($notifications as $notification)
                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                        @csrf
                        <button type="submit" class="flex w-full items-start gap-3 px-5 py-4 text-left transition hover:bg-zinc-50 dark:hover:bg-zinc-800 {{ $notification->read_at === null ? 'bg-sky-50/60 dark:bg-sky-950/30' : '' }}">
                            <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-sky-100 text-sky-600 dark:bg-sky-950 dark:text-sky-400">
                                <x-icon :name="data_get($notification->data, 'icon', 'bell')" class="h-4 w-4" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center gap-2">
                                    <span class="truncate text-sm font-semibold text-zinc-900 dark:text-white">{{ data_get($notification->data, 'title') }}</span>
                                    @if ($notification->read_at === null)
                                        <span class="h-2 w-2 shrink-0 rounded-full bg-sky-500"></span>
                                    @endif
                                </span>
                                <span class="mt-0.5 block text-sm text-zinc-500 dark:text-zinc-400">{{ data_get($notification->data, 'message') }}</span>
                                <span class="mt-1 block text-xs text-zinc-400 dark:text-zinc-500">{{ $notification->created_at->diffForHumans() }}</span>
                            </span>
                            <x-icon name="chevron-right" class="mt-1 h-4 w-4 shrink-0 text-zinc-300 dark:text-zinc-600" />
                        </button>
                    </form>
                @endforeach
            </div>

            <div class="mt-6">{{ $notifications->links() }}</div>
        @endif
    </div>
</x-dynamic-component>
