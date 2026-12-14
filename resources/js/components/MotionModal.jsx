import { Dialog as DialogPrimitive } from '@base-ui/react/dialog';
import { AnimatePresence, motion, useReducedMotion } from 'motion/react';
import { XIcon } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';

const EASE_OUT = [0.23, 1, 0.32, 1];
const EASE_ENTER = [0.22, 1, 0.36, 1];

/**
 * Reusable Base UI Dialog + Motion wrapper with accessible title,
 * reduced-motion support, and smooth enter/exit transitions.
 */
export function MotionModal({
    open,
    onOpenChange,
    title,
    description = null,
    children = null,
    footer = null,
    maxWidth = 'sm:max-w-md',
    showCloseButton = true,
    className = '',
}) {
    const prefersReducedMotion = useReducedMotion();

    return (
        <DialogPrimitive.Root open={open} onOpenChange={onOpenChange}>
            <DialogPrimitive.Portal keepMounted>
                <AnimatePresence>
                    {open && (
                        <DialogPrimitive.Backdrop
                            key="motion-modal-backdrop"
                            hidden={false}
                            render={
                                <motion.div
                                    initial={prefersReducedMotion ? { opacity: 1 } : { opacity: 0 }}
                                    animate={{ opacity: 1 }}
                                    exit={{ opacity: 0 }}
                                    transition={{
                                        duration: prefersReducedMotion ? 0.01 : 0.16,
                                        ease: EASE_OUT,
                                    }}
                                />
                            }
                            className="fixed inset-0 isolate z-50 bg-slate-950/45 supports-backdrop-filter:backdrop-blur-xs"
                        />
                    )}
                    {open && (
                        <DialogPrimitive.Popup
                            key="motion-modal-popup"
                            hidden={false}
                            render={
                                <motion.div
                                    initial={
                                        prefersReducedMotion
                                            ? { opacity: 1 }
                                            : { opacity: 0, scale: 0.96, y: 8 }
                                    }
                                    animate={{ opacity: 1, scale: 1, y: 0 }}
                                    exit={
                                        prefersReducedMotion
                                            ? { opacity: 0 }
                                            : { opacity: 0, scale: 0.97, y: 6 }
                                    }
                                    transition={{
                                        duration: prefersReducedMotion ? 0.01 : 0.2,
                                        ease: EASE_ENTER,
                                    }}
                                />
                            }
                            className={cn(
                                'fixed top-1/2 left-1/2 z-50 grid w-full max-w-[calc(100%-2rem)] -translate-x-1/2 -translate-y-1/2 gap-4 rounded-xl bg-popover p-5 text-sm text-popover-foreground shadow-[var(--shadow-lg)] ring-1 ring-border outline-none',
                                maxWidth,
                                className
                            )}
                        >
                            <div className="flex flex-col gap-1.5 pr-8">
                                <DialogPrimitive.Title className="font-heading text-base leading-snug font-semibold text-foreground">
                                    {title}
                                </DialogPrimitive.Title>
                                {description && (
                                    <DialogPrimitive.Description className="text-sm leading-relaxed text-muted-foreground">
                                        {description}
                                    </DialogPrimitive.Description>
                                )}
                            </div>

                            {children && <div className="flex flex-col gap-4">{children}</div>}

                            {footer && (
                                <div className="-mx-5 -mb-5 flex flex-col-reverse gap-2 rounded-b-xl border-t border-border bg-muted/50 px-5 py-3.5 sm:flex-row sm:justify-end">
                                    {footer}
                                </div>
                            )}

                            {showCloseButton && (
                                <DialogPrimitive.Close
                                    render={
                                        <Button
                                            type="button"
                                            variant="ghost"
                                            size="icon-sm"
                                            className="absolute top-3.5 right-3.5"
                                        />
                                    }
                                >
                                    <XIcon />
                                    <span className="sr-only">Tutup</span>
                                </DialogPrimitive.Close>
                            )}
                        </DialogPrimitive.Popup>
                    )}
                </AnimatePresence>
            </DialogPrimitive.Portal>
        </DialogPrimitive.Root>
    );
}
