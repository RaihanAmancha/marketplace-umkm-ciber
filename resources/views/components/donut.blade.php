@props([
    /** array<int, array{label: string, value: int|float, color: string}> */
    'segments' => [],
    'centerLabel' => 'Total',
    'size' => 176,
])

@php
    $total = max(1, collect($segments)->sum('value'));
    $radius = 40;
    $circumference = 2 * M_PI * $radius;

    $palette = [
        'sky' => '#0ea5e9',
        'blue' => '#3b82f6',
        'indigo' => '#6366f1',
        'violet' => '#8b5cf6',
        'amber' => '#f59e0b',
        'emerald' => '#10b981',
        'red' => '#ef4444',
        'zinc' => '#a1a1aa',
    ];

    $offset = 0;
    $arcs = [];

    foreach ($segments as $segment) {
        $fraction = $segment['value'] / $total;
        $arcs[] = [
            'label' => $segment['label'],
            'value' => $segment['value'],
            'stroke' => $palette[$segment['color']] ?? $segment['color'],
            'dash' => $fraction * $circumference,
            'gap' => $circumference - ($fraction * $circumference),
            'offset' => -$offset * $circumference,
            'percent' => round($fraction * 100),
        ];
        $offset += $fraction;
    }
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center justify-center gap-6']) }}>
    <div class="relative shrink-0" style="width: {{ $size }}px; height: {{ $size }}px;">
        <svg viewBox="0 0 100 100" class="h-full w-full -rotate-90">
            <circle cx="50" cy="50" r="{{ $radius }}" fill="none" stroke-width="12" class="stroke-sky-100 dark:stroke-zinc-800" />
            @foreach ($arcs as $index => $arc)
                <circle
                    cx="50" cy="50" r="{{ $radius }}" fill="none"
                    stroke="{{ $arc['stroke'] }}"
                    stroke-width="12"
                    stroke-linecap="round"
                    stroke-dasharray="{{ $arc['dash'] }} {{ $arc['gap'] }}"
                    stroke-dashoffset="{{ $arc['offset'] }}"
                    style="--donut-circumference: {{ $circumference }}; animation: draw-donut 1.1s cubic-bezier(0.22, 1, 0.36, 1) {{ 0.15 + $index * 0.12 }}s both;"
                />
            @endforeach
        </svg>
        <div class="absolute inset-0 flex flex-col items-center justify-center">
            <span x-data="countUp" class="text-2xl font-bold text-zinc-900 dark:text-white">{{ collect($segments)->sum('value') }}</span>
            <span class="text-xs text-zinc-400">{{ $centerLabel }}</span>
        </div>
    </div>

    <ul class="min-w-40 space-y-2">
        @foreach ($arcs as $arc)
            <li class="flex items-center gap-2.5 text-sm">
                <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: {{ $arc['stroke'] }}"></span>
                <span class="flex-1 truncate text-zinc-600 dark:text-zinc-300">{{ $arc['label'] }}</span>
                <span class="font-semibold text-zinc-900 dark:text-white">{{ $arc['value'] }}</span>
                <span class="w-9 text-right text-xs text-zinc-400">{{ $arc['percent'] }}%</span>
            </li>
        @endforeach
    </ul>
</div>
