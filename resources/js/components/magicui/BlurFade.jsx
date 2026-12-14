import { motion, useReducedMotion } from 'motion/react';

export function BlurFade({
    children,
    className = '',
    delay = 0,
    duration = 0.42,
    yOffset = 10,
    inView = true,
    blur = '4px',
}) {
    const shouldReduceMotion = useReducedMotion();

    if (shouldReduceMotion) {
        return <div className={className}>{children}</div>;
    }

    const variants = {
        hidden: {
            opacity: 0,
            y: yOffset,
            filter: blur ? `blur(${blur})` : 'none',
        },
        visible: {
            opacity: 1,
            y: 0,
            filter: 'blur(0px)',
        },
    };

    return (
        <motion.div
            initial="hidden"
            animate={inView ? undefined : 'visible'}
            whileInView={inView ? 'visible' : undefined}
            viewport={inView ? { once: true, amount: 0.12 } : undefined}
            variants={variants}
            transition={{
                delay,
                duration,
                ease: [0.22, 1, 0.36, 1],
            }}
            className={className}
        >
            {children}
        </motion.div>
    );
}
