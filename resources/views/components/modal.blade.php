@props(['name', 'title' => null, 'maxWidth' => 'md'])

@php
    $width = match ($maxWidth) {
        'sm' => 'max-w-sm',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        default => 'max-w-md',
    };
@endphp

<div
    x-data="{ open: false }"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true"
    x-on:close-modal.window="if ($event.detail === '{{ $name }}') open = false"
    x-on:keydown.escape.window="open = false"
    x-cloak
>
    <div x-show="open" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 bg-sky-950/40 backdrop-blur-sm"
            @click="open = false"
        ></div>

        <div class="relative flex min-h-full items-center justify-center p-4">
            <div
                x-show="open"
                x-transition:enter="transition ease-[cubic-bezier(0.34,1.56,0.64,1)] duration-300"
                x-transition:enter-start="opacity-0 translate-y-8 scale-90"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="card relative w-full {{ $width }} p-6 !shadow-2xl"
            >
                <div class="mb-4 flex items-start justify-between gap-4">
                    @if ($title)
                        <h3 class="text-lg font-bold text-zinc-900 dark:text-white">{{ $title }}</h3>
                    @endif
                    <button type="button" @click="open = false" class="icon-btn ml-auto !h-8 !w-8">
                        <x-icon name="x-mark" class="h-5 w-5" />
                    </button>
                </div>

                {{ $slot }}
            </div>
        </div>
    </div>
</div>
