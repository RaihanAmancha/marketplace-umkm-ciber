import { useId } from 'react';
import { motion, useReducedMotion } from 'motion/react';
import { cn } from '@/lib/utils';

const DEFAULT_CELLS = [
    [2, 1],
    [5, 2],
    [8, 1],
    [11, 3],
    [4, 4],
    [9, 5],
    [13, 2],
    [7, 6],
];

export function AnimatedGridPattern({
    width = 44,
    height = 44,
    className,
    cells = DEFAULT_CELLS,
    maxOpacity = 0.08,
    duration = 4.2,
}) {
    const id = useId();
    const shouldReduceMotion = useReducedMotion();

    return (
        <svg
            aria-hidden="true"
            className={cn(
                'pointer-events-none absolute inset-0 size-full fill-current stroke-current',
                className
            )}
        >
            <defs>
                <pattern
                    id={id}
                    width={width}
                    height={height}
                    patternUnits="userSpaceOnUse"
                    x={-1}
                    y={-1}
                >
                    <path
                        d={`M.5 ${height}V.5H${width}`}
                        fill="none"
                        strokeDasharray="0"
                    />
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill={`url(#${id})`} strokeWidth={0} />
            <svg x={-1} y={-1} className="overflow-visible">
                {cells.map(([col, row], index) =>
                    shouldReduceMotion ? (
                        <rect
                            key={`${col}-${row}-${index}`}
                            strokeWidth="0"
                            width={width - 1}
                            height={height - 1}
                            x={col * width + 1}
                            y={row * height + 1}
                            fillOpacity={maxOpacity * 0.6}
                        />
                    ) : (
                        <motion.rect
                            key={`${col}-${row}-${index}`}
                            strokeWidth="0"
                            width={width - 1}
                            height={height - 1}
                            x={col * width + 1}
                            y={row * height + 1}
                            initial={{ opacity: 0 }}
                            animate={{ opacity: [0, maxOpacity, 0] }}
                            transition={{
                                duration,
                                repeat: Infinity,
                                repeatType: 'reverse',
                                delay: index * 0.55,
                                ease: 'easeInOut',
                            }}
                        />
                    )
                )}
            </svg>
        </svg>
    );
}
