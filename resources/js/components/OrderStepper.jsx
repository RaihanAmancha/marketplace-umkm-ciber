import { Check, XCircle } from 'lucide-react';
import { cn } from '@/lib/utils';

const STEPS = [
    { key: 'pending_payment', label: 'Pembayaran' },
    { key: 'waiting_verification', label: 'Verifikasi' },
    { key: 'processing', label: 'Diproses DC' },
    { key: 'shipped', label: 'Dikirim' },
    { key: 'completed', label: 'Selesai' },
];

export function OrderStepper({ status }) {
    const statusValue = typeof status === 'string' ? status : status?.value;
    const statusLabel = typeof status === 'object' ? status?.label : statusValue;

    if (statusValue === 'cancelled' || statusValue === 'expired') {
        return (
            <div
                role="status"
                className="mb-6 flex items-center gap-3 rounded-xl border border-[var(--status-danger-border)] bg-[var(--status-danger-bg)] px-4 py-3.5 text-sm text-[var(--status-danger)]"
            >
                <span className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-destructive text-destructive-foreground">
                    <XCircle className="size-4" aria-hidden="true" />
                </span>
                <div className="flex flex-col gap-0.5">
                    <p className="font-semibold">Pesanan {statusLabel}</p>
                    <p className="text-xs opacity-90">
                        Pesanan ini tidak dilanjutkan dan stok produk telah dikembalikan ke inventori DC.
                    </p>
                </div>
            </div>
        );
    }

    const currentIndex = STEPS.findIndex((step) => step.key === statusValue);

    return (
        <div className="card mb-6 p-4 sm:p-5">
            <ol className="grid grid-cols-5 gap-2" aria-label="Progres pesanan">
                {STEPS.map((step, idx) => {
                    const isDone = idx < currentIndex || (idx === 4 && currentIndex === 4);
                    const isActive = idx === currentIndex && currentIndex < 4;

                    return (
                        <li
                            key={step.key}
                            aria-current={isActive ? 'step' : undefined}
                            className="relative flex flex-col items-center gap-2 text-center"
                        >
                            {idx < STEPS.length - 1 && (
                                <span
                                    aria-hidden="true"
                                    className={cn(
                                        'absolute top-3.5 left-1/2 hidden h-0.5 w-full sm:block',
                                        idx < currentIndex ? 'bg-primary' : 'bg-border'
                                    )}
                                />
                            )}

                            <span
                                className={cn(
                                    'relative z-10 flex size-7 items-center justify-center rounded-full text-xs font-bold tabular-nums transition-colors duration-150',
                                    isDone
                                        ? 'bg-primary text-primary-foreground'
                                        : isActive
                                          ? 'border-2 border-primary bg-accent text-accent-foreground'
                                          : 'border border-border bg-card text-muted-foreground'
                                )}
                            >
                                {isDone ? <Check className="size-3.5" aria-hidden="true" /> : idx + 1}
                            </span>

                            <span
                                className={cn(
                                    'text-[11px] leading-tight sm:text-xs',
                                    isDone || isActive
                                        ? 'font-semibold text-foreground'
                                        : 'font-medium text-muted-foreground'
                                )}
                            >
                                {step.label}
                            </span>
                        </li>
                    );
                })}
            </ol>
        </div>
    );
}
