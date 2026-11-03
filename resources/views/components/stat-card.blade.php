@props(['title', 'value', 'icon' => 'chart-bar', 'color' => 'sky', 'href' => null, 'trend' => null])

@php
    $iconClasses = match ($color) {
        'emerald' => 'from-emerald-400 to-teal-500 shadow-emerald-500/30',
        'amber' => 'from-amber-400 to-orange-500 shadow-amber-500/30',
        'red' => 'from-red-400 to-rose-500 shadow-red-500/30',
        'sky' => 'from-sky-400 to-blue-500 shadow-sky-500/30',
        'violet' => 'from-violet-400 to-purple-500 shadow-violet-500/30',
        'indigo' => 'from-indigo-400 to-blue-600 shadow-indigo-500/30',
        default => 'from-zinc-400 to-zinc-500 shadow-zinc-500/30',
    };

    $accentClasses = match ($color) {
        'emerald' => 'from-emerald-400/15',
        'amber' => 'from-amber-400/15',
        'red' => 'from-red-400/15',
        'sky' => 'from-sky-400/15',
        'violet' => 'from-violet-400/15',
        'indigo' => 'from-indigo-400/15',
        default => 'from-zinc-400/15',
    };
@endphp

<div {{ $attributes->merge(['class' => 'card card-hover group relative overflow-hidden p-5']) }}>
    {{-- Soft corner accent --}}
    <div class="pointer-events-none absolute -top-8 -right-8 h-28 w-28 rounded-full bg-gradient-to-br {{ $accentClasses }} to-transparent transition-transform duration-500 group-hover:scale-150"></div>

    <div class="relative flex items-center gap-4">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br text-white shadow-lg transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3 {{ $iconClasses }}">
            <x-icon :name="$icon" class="h-6 w-6" />
        </div>
        <div class="min-w-0">
            <p class="truncate text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ $title }}</p>
            <p x-data="countUp" class="truncate text-2xl font-bold tracking-tight text-zinc-900 dark:text-white">{{ $value }}</p>
            @if ($trend)
                <p class="mt-0.5 text-xs text-zinc-400 dark:text-zinc-500">{{ $trend }}</p>
            @endif
        </div>
    </div>

    @if ($href)
        <a href="{{ $href }}" class="relative mt-3 inline-flex items-center gap-1 text-xs font-semibold text-sky-600 transition-colors hover:text-blue-700 dark:text-sky-400">
            Lihat detail
            <x-icon name="chevron-right" class="h-3 w-3 transition-transform duration-200 group-hover:translate-x-0.5" />
        </a>
    @endif
</div>
