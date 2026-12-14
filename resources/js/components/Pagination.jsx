import { Link } from '@inertiajs/react';
import { cn } from '@/lib/utils';

function decodeLabel(label) {
    return String(label)
        .replace(/&laquo;\s*/g, '‹ ')
        .replace(/\s*&raquo;/g, ' ›')
        .replace(/&hellip;/g, '…');
}

export function Pagination({ links = [] }) {
    if (!links || links.length <= 3) {
        return null;
    }

    return (
        <nav className="flex flex-wrap items-center justify-center gap-1.5" aria-label="Paginasi">
            {links.map((link, index) => {
                const label = decodeLabel(link.label);

                if (!link.url) {
                    return (
                        <span
                            key={`${index}-${label}`}
                            aria-disabled="true"
                            className="inline-flex min-h-9 min-w-9 items-center justify-center rounded-lg border border-border/60 bg-muted/40 px-3 text-xs font-medium text-muted-foreground/60 tabular-nums select-none"
                        >
                            {label}
                        </span>
                    );
                }

                return (
                    <Link
                        key={`${index}-${label}`}
                        href={link.url}
                        preserveScroll
                        className={cn(
                            'inline-flex min-h-9 min-w-9 items-center justify-center rounded-lg border px-3 text-xs font-semibold tabular-nums transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                            link.active
                                ? 'border-primary bg-primary text-primary-foreground'
                                : 'border-border bg-card text-foreground hover:bg-muted hover:text-primary'
                        )}
                        aria-current={link.active ? 'page' : undefined}
                    >
                        {label}
                    </Link>
                );
            })}
        </nav>
    );
}
