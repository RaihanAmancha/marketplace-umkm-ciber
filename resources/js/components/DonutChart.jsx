import { cn } from '@/lib/utils';

const PALETTE = {
    sky: '#1E3A8A',
    cobalt: '#1E3A8A',
    blue: '#2563EB',
    indigo: '#4338CA',
    violet: '#6366F1',
    amber: '#D97706',
    craft: '#B45309',
    emerald: '#059669',
    red: '#DC2626',
    zinc: '#94A3B8',
};

export function DonutChart({ segments = [], centerLabel = 'Total', size = 168, className = '' }) {
    const sum = segments.reduce((acc, s) => acc + Number(s.value || 0), 0);
    const total = Math.max(1, sum);
    const radius = 40;
    const circumference = 2 * Math.PI * radius;

    let offset = 0;
    const arcs = segments.map((segment) => {
        const value = Number(segment.value || 0);
        const fraction = value / total;
        const arc = {
            label: segment.label,
            value,
            stroke: PALETTE[segment.color] ?? segment.color ?? PALETTE.zinc,
            dash: fraction * circumference,
            gap: circumference - fraction * circumference,
            offset: -offset * circumference,
            percent: Math.round(fraction * 100),
        };
        offset += fraction;
        return arc;
    });

    return (
        <div className={cn('flex flex-wrap items-center justify-center gap-6', className)}>
            <div className="relative shrink-0" style={{ width: `${size}px`, height: `${size}px` }}>
                <svg
                    viewBox="0 0 100 100"
                    className="size-full -rotate-90"
                    role="img"
                    aria-label={`Distribusi ${centerLabel}: total ${sum}`}
                >
                    <circle
                        cx="50"
                        cy="50"
                        r={radius}
                        fill="none"
                        strokeWidth="10"
                        className="stroke-muted"
                    />
                    {arcs.map((arc, index) => (
                        <circle
                            key={`${arc.label}-${index}`}
                            cx="50"
                            cy="50"
                            r={radius}
                            fill="none"
                            stroke={arc.stroke}
                            strokeWidth="10"
                            strokeLinecap="round"
                            strokeDasharray={`${arc.dash} ${arc.gap}`}
                            strokeDashoffset={arc.offset}
                        />
                    ))}
                </svg>
                <div className="absolute inset-0 flex flex-col items-center justify-center">
                    <span className="text-2xl font-bold tracking-tight text-foreground tabular-nums">
                        {sum}
                    </span>
                    <span className="text-xs font-medium text-muted-foreground">
                        {centerLabel}
                    </span>
                </div>
            </div>

            <ul className="flex min-w-44 flex-col gap-2">
                {arcs.map((arc) => (
                    <li key={arc.label} className="flex items-center gap-2.5 text-sm">
                        <span className="size-2.5 shrink-0 rounded-full" style={{ background: arc.stroke }} aria-hidden="true" />
                        <span className="flex-1 truncate text-muted-foreground">{arc.label}</span>
                        <span className="font-semibold text-foreground tabular-nums">{arc.value}</span>
                        <span className="w-10 text-right text-xs text-muted-foreground tabular-nums">
                            {arc.percent}%
                        </span>
                    </li>
                ))}
            </ul>
        </div>
    );
}
