@php
    $unreadCount = auth()->user()->unreadNotifications()->count();
    $latestNotifications = auth()->user()->notifications()->latest()->limit(5)->get();
@endphp

<div x-data="{ open: false }" class="relative">
    <button
        type="button"
        @click="open = !open"
        class="icon-btn relative"
        :class="open && 'bg-sky-100/80 text-sky-700 dark:bg-zinc-800 dark:text-sky-300'"
        aria-label="Notifikasi"
    >
        <span :class="open && 'animate-wiggle'" class="inline-flex"><x-icon name="bell" class="h-5 w-5" /></span>
        @if ($unreadCount > 0)
            <span class="absolute -top-0.5 -right-0.5 flex h-4 min-w-4 items-center justify-center">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-60"></span>
                <span class="relative flex h-4 min-w-4 items-center justify-center rounded-full bg-gradient-to-br from-red-500 to-rose-600 px-1 text-[10px] font-bold text-white shadow">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
            </span>
        @endif
    </button>

    <div
        x-show="open"
        x-cloak
        @click.outside="open = false"
        x-transition:enter="transition ease-[cubic-bezier(0.34,1.56,0.64,1)] duration-250"
        x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-end="opacity-0 scale-95"
        class="glass absolute right-0 z-40 mt-2 w-80 origin-top-right overflow-hidden rounded-2xl shadow-2xl shadow-sky-900/10"
    >
        <div class="flex items-center justify-between border-b border-sky-100/80 bg-gradient-to-r from-sky-50/80 to-blue-50/50 px-4 py-3 dark:border-zinc-800 dark:from-zinc-900 dark:to-zinc-900">
            <p class="text-sm font-bold text-zinc-900 dark:text-white">Notifikasi</p>
            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-sky-600 transition hover:text-blue-700 dark:text-sky-400">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-80 divide-y divide-sky-50 overflow-y-auto dark:divide-zinc-800" data-stagger>
            @forelse ($latestNotifications as $notification)
                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                    @csrf
                    <button type="submit" class="group/item flex w-full items-start gap-3 px-4 py-3 text-left transition-colors hover:bg-sky-50/80 dark:hover:bg-zinc-800 {{ $notification->read_at === null ? 'bg-sky-50/50 dark:bg-sky-950/30' : '' }}">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-sky-400 to-blue-500 text-white shadow-md shadow-sky-500/25 transition-transform duration-200 group-hover/item:scale-110">
                            <x-icon :name="data_get($notification->data, 'icon', 'bell')" class="h-4 w-4" />
                        </span>
                        <span class="min-w-0">
                            <span class="flex items-center gap-1.5">
                                <span class="block truncate text-sm font-semibold text-zinc-900 dark:text-white">{{ data_get($notification->data, 'title') }}</span>
                                @if ($notification->read_at === null)
                                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-sky-500"></span>
                                @endif
                            </span>
                            <span class="mt-0.5 line-clamp-2 block text-xs text-zinc-500 dark:text-zinc-400">{{ data_get($notification->data, 'message') }}</span>
                            <span class="mt-1 block text-[11px] text-zinc-400 dark:text-zinc-500">{{ $notification->created_at->diffForHumans() }}</span>
                        </span>
                    </button>
                </form>
            @empty
                <div class="px-4 py-8 text-center">
                    <x-icon name="bell" class="mx-auto h-8 w-8 text-sky-200 dark:text-zinc-700" />
                    <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">Belum ada notifikasi.</p>
                </div>
            @endforelse
        </div>

        <a href="{{ route('notifications.index') }}" class="block border-t border-sky-100/80 bg-gradient-to-r from-sky-50/50 to-transparent px-4 py-2.5 text-center text-sm font-semibold text-sky-600 transition hover:text-blue-700 dark:border-zinc-800 dark:from-zinc-900 dark:text-sky-400">
            Lihat semua notifikasi
        </a>
    </div>
</div>
