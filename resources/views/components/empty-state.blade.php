@props(['icon' => 'archive-box', 'title' => 'Belum ada data', 'description' => null])

<div {{ $attributes->merge(['class' => 'animate-fade-in flex flex-col items-center justify-center px-6 py-16 text-center']) }}>
    <div class="relative mb-5">
        <div class="absolute inset-0 -m-3 animate-pulse rounded-full bg-gradient-to-br from-sky-200/60 to-blue-100/40 blur-lg dark:from-sky-900/40 dark:to-blue-950/30"></div>
        <div class="animate-float relative flex h-16 w-16 items-center justify-center rounded-2xl border border-sky-100 bg-gradient-to-br from-white to-sky-50 text-sky-400 shadow-lg shadow-sky-100 dark:border-zinc-700 dark:from-zinc-800 dark:to-zinc-900 dark:text-sky-600 dark:shadow-none">
            <x-icon :name="$icon" class="h-8 w-8" />
        </div>
    </div>
    <h3 class="text-sm font-semibold text-zinc-900 dark:text-white">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1.5 max-w-sm text-sm leading-relaxed text-zinc-500 dark:text-zinc-400">{{ $description }}</p>
    @endif
    @if (trim($slot ?? '') !== '')
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
