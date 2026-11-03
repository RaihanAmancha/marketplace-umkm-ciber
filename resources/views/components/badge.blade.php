@props(['color' => 'zinc', 'pulse' => false])

@php
    $classes = match ($color) {
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-200/70 dark:bg-emerald-950 dark:text-emerald-300 dark:ring-emerald-900',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-200/70 dark:bg-amber-950 dark:text-amber-300 dark:ring-amber-900',
        'red' => 'bg-red-50 text-red-700 ring-red-200/70 dark:bg-red-950 dark:text-red-300 dark:ring-red-900',
        'sky' => 'bg-sky-50 text-sky-700 ring-sky-200/70 dark:bg-sky-950 dark:text-sky-300 dark:ring-sky-900',
        'violet' => 'bg-violet-50 text-violet-700 ring-violet-200/70 dark:bg-violet-950 dark:text-violet-300 dark:ring-violet-900',
        'indigo' => 'bg-indigo-50 text-indigo-700 ring-indigo-200/70 dark:bg-indigo-950 dark:text-indigo-300 dark:ring-indigo-900',
        default => 'bg-zinc-100 text-zinc-600 ring-zinc-200/70 dark:bg-zinc-800 dark:text-zinc-300 dark:ring-zinc-700',
    };

    $dotClasses = match ($color) {
        'emerald' => 'bg-emerald-500',
        'amber' => 'bg-amber-500',
        'red' => 'bg-red-500',
        'sky' => 'bg-sky-500',
        'violet' => 'bg-violet-500',
        'indigo' => 'bg-indigo-500',
        default => 'bg-zinc-400',
    };

    // Waiting states get a live-feeling pulsing dot automatically.
    $shouldPulse = $pulse || in_array($color, ['amber'], true);
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset transition-transform duration-200 hover:scale-105 '.$classes]) }}>
    <span class="relative flex h-1.5 w-1.5 shrink-0">
        @if ($shouldPulse)
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full opacity-60 {{ $dotClasses }}"></span>
        @endif
        <span class="relative inline-flex h-1.5 w-1.5 rounded-full {{ $dotClasses }}"></span>
    </span>
    {{ $slot }}
</span>
