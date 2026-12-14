import { Link } from '@inertiajs/react';
import { ArrowLeft, ChevronRight } from 'lucide-react';
import { cn } from '@/lib/utils';

export function PageHeader({
    title,
    subtitle = null,
    backHref = null,
    backLabel = 'Kembali',
    breadcrumbs = [],
    badge = null,
    actions = null,
    className = '',
}) {
    return (
        <div
            className={cn(
                'mb-6 flex flex-col gap-4 border-b border-border pb-5 sm:flex-row sm:items-end sm:justify-between',
                className
            )}
        >
            <div className="flex min-w-0 flex-col gap-1.5">
                {backHref ? (
                    <div>
                        <Link
                            href={backHref}
                            className="inline-flex items-center gap-1.5 rounded-md text-xs font-semibold text-muted-foreground transition-colors duration-150 hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            <ArrowLeft className="size-3.5 shrink-0" aria-hidden="true" />
                            <span>{backLabel}</span>
                        </Link>
                    </div>
                ) : breadcrumbs.length > 0 ? (
                    <nav
                        className="flex flex-wrap items-center gap-1.5 text-xs font-medium text-muted-foreground"
                        aria-label="Breadcrumb"
                    >
                        {breadcrumbs.map((crumb, index) => {
                            const isLast = index === breadcrumbs.length - 1;
                            return (
                                <span key={crumb.label} className="inline-flex items-center gap-1.5">
                                    {index > 0 && (
                                        <ChevronRight className="size-3.5 shrink-0 text-muted-foreground/70" aria-hidden="true" />
                                    )}
                                    {crumb.href && !isLast ? (
                                        <Link
                                            href={crumb.href}
                                            className="rounded transition-colors hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                        >
                                            {crumb.label}
                                        </Link>
                                    ) : (
                                        <span
                                            aria-current={isLast ? 'page' : undefined}
                                            className="font-semibold text-foreground"
                                        >
                                            {crumb.label}
                                        </span>
                                    )}
                                </span>
                            );
                        })}
                    </nav>
                ) : null}

                <div className="flex flex-wrap items-center gap-2.5">
                    <h2 className="text-xl font-bold tracking-tight text-foreground sm:text-2xl">
                        {title}
                    </h2>
                    {badge}
                </div>

                {subtitle && (
                    <p className="prose-measure text-sm text-muted-foreground">{subtitle}</p>
                )}
            </div>

            {actions && <div className="flex shrink-0 flex-wrap items-center gap-2.5">{actions}</div>}
        </div>
    );
}
