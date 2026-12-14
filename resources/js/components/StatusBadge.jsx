import { cn } from '@/lib/utils';

const COLOR_STYLES = {
    emerald: {
        badge: 'bg-emerald-50 text-emerald-800 ring-emerald-200 dark:bg-emerald-950/60 dark:text-emerald-300 dark:ring-emerald-800/80',
        dot: 'bg-emerald-600 dark:bg-emerald-400',
    },
    amber: {
        badge: 'bg-amber-50 text-amber-900 ring-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:ring-amber-800/80',
        dot: 'bg-amber-600 dark:bg-amber-400',
    },
    craft: {
        badge: 'bg-[var(--craft-subtle)] text-[var(--craft-subtle-foreground)] ring-amber-300/70 dark:ring-amber-700/70',
        dot: 'bg-[var(--craft)]',
    },
    red: {
        badge: 'bg-red-50 text-red-800 ring-red-200 dark:bg-red-950/60 dark:text-red-300 dark:ring-red-800/80',
        dot: 'bg-red-600 dark:bg-red-400',
    },
    cobalt: {
        badge: 'bg-accent text-accent-foreground ring-blue-200 dark:ring-blue-800/80',
        dot: 'bg-primary',
    },
    sky: {
        badge: 'bg-accent text-accent-foreground ring-blue-200 dark:ring-blue-800/80',
        dot: 'bg-primary',
    },
    blue: {
        badge: 'bg-accent text-accent-foreground ring-blue-200 dark:ring-blue-800/80',
        dot: 'bg-primary',
    },
    indigo: {
        badge: 'bg-indigo-50 text-indigo-800 ring-indigo-200 dark:bg-indigo-950/60 dark:text-indigo-300 dark:ring-indigo-800/80',
        dot: 'bg-indigo-600 dark:bg-indigo-400',
    },
    violet: {
        badge: 'bg-indigo-50 text-indigo-800 ring-indigo-200 dark:bg-indigo-950/60 dark:text-indigo-300 dark:ring-indigo-800/80',
        dot: 'bg-indigo-600 dark:bg-indigo-400',
    },
    zinc: {
        badge: 'bg-muted text-foreground ring-border',
        dot: 'bg-muted-foreground',
    },
};

export function StatusBadge({ color = 'zinc', pulse = false, className = '', children }) {
    const style = COLOR_STYLES[color] ?? COLOR_STYLES.zinc;

    return (
        <span
            className={cn(
                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium whitespace-nowrap ring-1 ring-inset tabular-nums',
                style.badge,
                className
            )}
        >
            {pulse && (
                <span className="relative flex size-1.5 shrink-0" aria-hidden="true">
                    <span className={cn('absolute inline-flex size-full animate-ping rounded-full opacity-60 motion-reduce:animate-none', style.dot)} />
                    <span className={cn('relative inline-flex size-1.5 rounded-full', style.dot)} />
                </span>
            )}
            {children}
        </span>
    );
}
