import { cloneElement, isValidElement } from 'react';
import { cn } from '@/lib/utils';

export function ShimmerButton({
    children,
    className,
    render,
    type = 'button',
    disabled = false,
    ...props
}) {
    const baseClasses = cn(
        'group relative inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 overflow-hidden rounded-lg bg-primary px-6 py-3 text-sm font-semibold text-primary-foreground shadow-[var(--shadow-sm)] transition-[background-color,box-shadow,transform] duration-150 ease-[var(--ease-out)] hover:bg-[var(--brand-primary-hover)] hover:shadow-[var(--shadow-md)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:ring-offset-background active:translate-y-px active:scale-[0.985] disabled:cursor-not-allowed disabled:opacity-55',
        className
    );

    const shimmerLayer = (
        <span
            aria-hidden="true"
            className="pointer-events-none absolute inset-0 overflow-hidden rounded-[inherit] motion-reduce:hidden"
        >
            <span className="animate-shimmer-slide absolute inset-y-0 left-0 w-1/2 bg-gradient-to-r from-transparent via-white/22 to-transparent" />
        </span>
    );

    if (render && isValidElement(render)) {
        return cloneElement(
            render,
            {
                ...props,
                className: cn(baseClasses, render.props.className),
            },
            <>
                {shimmerLayer}
                <span className="relative z-10 inline-flex items-center gap-2">{children}</span>
            </>
        );
    }

    return (
        <button type={type} disabled={disabled} className={baseClasses} {...props}>
            {shimmerLayer}
            <span className="relative z-10 inline-flex items-center gap-2">{children}</span>
        </button>
    );
}
