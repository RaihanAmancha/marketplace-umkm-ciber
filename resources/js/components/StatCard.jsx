import { Link } from '@inertiajs/react';
import { ChevronRight } from 'lucide-react';
import { AppIcon } from '@/components/AppIcon';
import { cn } from '@/lib/utils';

const TONE_MAP = {
    emerald: 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300',
    amber: 'bg-amber-50 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300',
    craft: 'bg-[var(--craft-subtle)] text-[var(--craft-subtle-foreground)]',
    red: 'bg-red-50 text-red-700 dark:bg-red-950/60 dark:text-red-300',
    cobalt: 'bg-accent text-accent-foreground',
    sky: 'bg-accent text-accent-foreground',
    indigo: 'bg-accent text-accent-foreground',
    violet: 'bg-muted text-foreground',
    zinc: 'bg-muted text-muted-foreground',
};

export function StatCard({
    title,
    value,
    icon = 'chart-bar',
    color = 'cobalt',
    href = null,
    external = false,
    trend = null,
    className = '',
}) {
    const iconTone = TONE_MAP[color] ?? TONE_MAP.zinc;

    return (
        <div className={cn('card flex flex-col justify-between p-5', href && 'card-hover group', className)}>
            <div className="flex items-start justify-between gap-3">
                <div className="flex min-w-0 flex-1 flex-col gap-1">
                    <p className="truncate text-xs font-medium text-muted-foreground">{title}</p>
                    <p className="mt-1 truncate text-2xl font-bold tracking-tight text-foreground tabular-nums">
                        {value}
                    </p>
                    {trend && <p className="text-xs text-muted-foreground tabular-nums">{trend}</p>}
                </div>
                <div className={cn('flex size-10 shrink-0 items-center justify-center rounded-lg', iconTone)}>
                    <AppIcon name={icon} className="size-5" />
                </div>
            </div>

            {href && (
                <div className="mt-4 border-t border-border pt-3">
                    {external ? (
                        <a
                            href={href}
                            className="inline-flex items-center gap-1 rounded text-xs font-semibold text-primary transition-colors duration-150 hover:text-[var(--brand-primary-hover)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            Lihat detail
                            <ChevronRight className="m-arrow size-3.5" aria-hidden="true" />
                        </a>
                    ) : (
                        <Link
                            href={href}
                            className="inline-flex items-center gap-1 rounded text-xs font-semibold text-primary transition-colors duration-150 hover:text-[var(--brand-primary-hover)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            Lihat detail
                            <ChevronRight className="m-arrow size-3.5" aria-hidden="true" />
                        </Link>
                    )}
                </div>
            )}
        </div>
    );
}
