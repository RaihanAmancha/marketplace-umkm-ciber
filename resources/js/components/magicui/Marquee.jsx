import { useReducedMotion } from 'motion/react';
import { cn } from '@/lib/utils';

export function Marquee({
    className,
    reverse = false,
    pauseOnHover = true,
    vertical = false,
    repeat = 3,
    duration = '32s',
    gap = '1rem',
    children,
    ...props
}) {
    const shouldReduceMotion = useReducedMotion();

    if (shouldReduceMotion) {
        return (
            <div
                {...props}
                className={cn(
                    'flex gap-4 overflow-x-auto py-1',
                    vertical ? 'flex-col' : 'flex-row',
                    className
                )}
            >
                <div className={cn('flex shrink-0 gap-4', vertical ? 'flex-col' : 'flex-row')}>
                    {children}
                </div>
            </div>
        );
    }

    return (
        <div
            {...props}
            style={{
                '--marquee-duration': duration,
                '--marquee-gap': gap,
                ...props.style,
            }}
            className={cn(
                'flex overflow-hidden p-1 [gap:var(--marquee-gap)]',
                pauseOnHover && 'marquee-group',
                vertical ? 'flex-col' : 'flex-row',
                className
            )}
        >
            {Array.from({ length: repeat }).map((_, index) => (
                <div
                    key={index}
                    aria-hidden={index > 0 ? 'true' : undefined}
                    style={{
                        animationDirection: reverse ? 'reverse' : 'normal',
                    }}
                    className={cn(
                        'flex shrink-0 justify-around [gap:var(--marquee-gap)]',
                        vertical ? 'animate-marquee-vertical flex-col' : 'animate-marquee flex-row'
                    )}
                >
                    {children}
                </div>
            ))}
        </div>
    );
}
