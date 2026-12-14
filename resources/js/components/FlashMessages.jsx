import { useEffect, useRef, useState } from 'react';
import { usePage } from '@inertiajs/react';
import { AlertTriangle, CheckCircle2, X, XCircle } from 'lucide-react';
import { cn } from '@/lib/utils';

function ToastItem({ type, message }) {
    const [visible, setVisible] = useState(true);
    const [progress, setProgress] = useState(100);

    useEffect(() => {
        const started = Date.now();
        const interval = setInterval(() => {
            const remaining = Math.max(0, 100 - ((Date.now() - started) / 6000) * 100);
            setProgress(remaining);
            if (remaining === 0) {
                clearInterval(interval);
                setVisible(false);
            }
        }, 50);

        return () => clearInterval(interval);
    }, [message]);

    if (!visible || !message) {
        return null;
    }

    const styles = {
        success: {
            card: 'border-border bg-card text-card-foreground',
            iconWrap: 'bg-primary text-primary-foreground',
            bar: 'bg-primary',
            Icon: CheckCircle2,
            role: 'status',
        },
        warning: {
            card: 'border-[var(--status-warning-border)] bg-card text-card-foreground',
            iconWrap: 'bg-[var(--warning)] text-[var(--warning-foreground)]',
            bar: 'bg-[var(--warning)]',
            Icon: AlertTriangle,
            role: 'status',
        },
        error: {
            card: 'border-[var(--status-danger-border)] bg-card text-card-foreground',
            iconWrap: 'bg-destructive text-destructive-foreground',
            bar: 'bg-destructive',
            Icon: XCircle,
            role: 'alert',
        },
    }[type];

    const Icon = styles.Icon;

    return (
        <div
            role={styles.role}
            className={cn(
                'pointer-events-auto relative overflow-hidden rounded-xl border shadow-[var(--shadow-lg)]',
                styles.card
            )}
        >
            <div className="flex items-start gap-3 p-3.5">
                <span className={cn('flex size-8 shrink-0 items-center justify-center rounded-lg', styles.iconWrap)}>
                    <Icon className="size-4" aria-hidden="true" />
                </span>
                <p className="flex-1 pt-0.5 text-sm leading-snug font-medium">{message}</p>
                <button
                    type="button"
                    onClick={() => setVisible(false)}
                    className="shrink-0 cursor-pointer rounded-lg p-1.5 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    aria-label="Tutup notifikasi"
                >
                    <X className="size-4" aria-hidden="true" />
                </button>
            </div>
            <div
                className={cn('absolute inset-x-0 bottom-0 h-0.5 origin-left', styles.bar)}
                style={{ transform: `scaleX(${progress / 100})` }}
                aria-hidden="true"
            />
        </div>
    );
}

export function FlashMessages({ inline = true }) {
    const { flash = {}, errors = {} } = usePage().props;
    const errorEntries = Object.entries(errors).filter(([, value]) => Boolean(value));
    const [dismissedErrors, setDismissedErrors] = useState(false);
    const errorBoxRef = useRef(null);

    useEffect(() => {
        if (errorEntries.length > 0) {
            setDismissedErrors(false);
            errorBoxRef.current?.focus();
        }
    }, [JSON.stringify(errors)]);

    const hasToast = Boolean(flash?.success || flash?.warning || flash?.error);

    return (
        <>
            {hasToast && (
                <div
                    className="pointer-events-none fixed top-20 right-4 z-[60] flex w-full max-w-sm flex-col gap-2.5"
                    aria-live="polite"
                    aria-atomic="true"
                >
                    {flash?.success && <ToastItem key={`s-${flash.success}`} type="success" message={flash.success} />}
                    {flash?.warning && <ToastItem key={`w-${flash.warning}`} type="warning" message={flash.warning} />}
                    {flash?.error && <ToastItem key={`e-${flash.error}`} type="error" message={flash.error} />}
                </div>
            )}

            {inline && errorEntries.length > 0 && !dismissedErrors && (
                <div
                    ref={errorBoxRef}
                    role="alert"
                    aria-live="assertive"
                    tabIndex={-1}
                    className="mb-6 flex items-start gap-3 rounded-xl border border-[var(--status-danger-border)] bg-[var(--status-danger-bg)] p-4 text-sm text-[var(--status-danger)] focus:outline-none focus-visible:ring-2 focus-visible:ring-destructive"
                >
                    <span className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-destructive text-destructive-foreground">
                        <XCircle className="size-4" aria-hidden="true" />
                    </span>
                    <div className="flex flex-1 flex-col gap-1 pt-0.5">
                        <p className="font-semibold">Periksa kembali isian Anda:</p>
                        <ul className="flex list-inside list-disc flex-col gap-0.5">
                            {errorEntries.map(([field, message]) => (
                                <li key={field}>
                                    <a
                                        href={`#${field}`}
                                        className="underline decoration-current/60 underline-offset-2 hover:opacity-80"
                                    >
                                        {Array.isArray(message) ? message[0] : message}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>
                    <button
                        type="button"
                        onClick={() => setDismissedErrors(true)}
                        className="shrink-0 cursor-pointer rounded-lg p-1.5 text-[var(--status-danger)] transition-colors hover:bg-destructive/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-destructive"
                        aria-label="Tutup ringkasan kesalahan"
                    >
                        <X className="size-4" aria-hidden="true" />
                    </button>
                </div>
            )}
        </>
    );
}
