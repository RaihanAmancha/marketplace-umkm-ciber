import { Package } from 'lucide-react';
import { cn } from '@/lib/utils';

export function EmptyState({ icon: Icon = Package, title, description = null, className = '', children = null }) {
    return (
        <div className={cn('flex flex-col items-center justify-center gap-3 px-6 py-12 text-center', className)}>
            <span className="flex size-12 items-center justify-center rounded-xl bg-muted text-muted-foreground">
                <Icon className="size-6" aria-hidden="true" />
            </span>
            <div className="flex flex-col items-center gap-1">
                <p className="text-sm font-bold text-foreground">{title}</p>
                {description && (
                    <p className="max-w-sm text-sm leading-relaxed text-muted-foreground">
                        {description}
                    </p>
                )}
            </div>
            {children && <div className="mt-2 flex flex-wrap items-center justify-center gap-2">{children}</div>}
        </div>
    );
}
