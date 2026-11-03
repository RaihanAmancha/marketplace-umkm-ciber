@props(['href', 'icon', 'active' => false])

<a
    href="{{ $href }}"
    {{ $attributes->merge(['class' => 'group/link relative flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition-all duration-200 '.(
        $active
            ? 'bg-gradient-to-r from-sky-500 to-blue-600 text-white shadow-md shadow-sky-500/30'
            : 'text-zinc-600 hover:translate-x-1 hover:bg-sky-50 hover:text-sky-800 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-sky-300'
    )]) }}
>
    @if ($active)
        <span class="absolute -left-3 h-6 w-1 rounded-r-full bg-sky-400 shadow-[0_0_8px_rgb(56_189_248/0.8)]"></span>
    @endif
    <x-icon :name="$icon" class="h-5 w-5 shrink-0 transition-transform duration-200 group-hover/link:scale-110" />
    <span class="truncate">{{ $slot }}</span>
</a>
