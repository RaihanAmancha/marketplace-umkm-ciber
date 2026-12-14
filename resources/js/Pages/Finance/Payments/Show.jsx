import { useState } from 'react';
import { router, useForm } from '@inertiajs/react';
import { CheckCircle2, FileText, Image as ImageIcon, X } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { FormField } from '@/components/FormField';
import { MotionModal } from '@/components/MotionModal';
import { PageHeader } from '@/components/PageHeader';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

export default function PaymentsShow({ title, payment }) {
    const [verifyModalOpen, setVerifyModalOpen] = useState(false);
    const [verifying, setVerifying] = useState(false);
    const [rejectModalOpen, setRejectModalOpen] = useState(false);

    const { data, setData, post, processing, errors, reset } = useForm({
        reason: '',
    });

    const handleVerify = () => {
        setVerifying(true);
        router.post(
            route('finance.payments.verify', payment.id),
            {},
            {
                onFinish: () => {
                    setVerifying(false);
                    setVerifyModalOpen(false);
                },
            }
        );
    };

    const handleReject = (event) => {
        event.preventDefault();
        post(route('finance.payments.reject', payment.id), {
            preserveScroll: true,
            onSuccess: () => {
                reset();
                setRejectModalOpen(false);
            },
        });
    };

    return (
        <AppLayout title={title || `Pembayaran ${payment.payment_number}`}>
            <div className="mx-auto flex max-w-5xl flex-col gap-6">
                <PageHeader
                    title={payment.payment_number}
                    subtitle={`Pembayaran pesanan ${payment.order_number} · ${payment.customer_name}`}
                    backHref={route('finance.payments.index')}
                    backLabel="Kembali ke daftar pembayaran"
                    badge={<StatusBadge color={payment.status.color}>{payment.status.label}</StatusBadge>}
                    className="mb-0"
                />

                <div className="grid gap-6 lg:grid-cols-2">
                    <section className="card flex flex-col gap-4 p-6">
                        <h2 className="text-sm font-bold text-foreground">Bukti Pembayaran</h2>
                        {payment.proof_url ? (
                            <div className="flex flex-col gap-2">
                                {payment.proof_is_pdf ? (
                                    <a
                                        href={payment.proof_url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="btn-secondary w-full"
                                    >
                                        <FileText className="size-4" aria-hidden="true" /> Buka Bukti (PDF)
                                    </a>
                                ) : (
                                    <a
                                        href={payment.proof_url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="block overflow-hidden rounded-lg border border-border transition-colors hover:border-primary"
                                    >
                                        <img
                                            src={payment.proof_url}
                                            alt="Bukti pembayaran"
                                            className="w-full object-contain"
                                        />
                                    </a>
                                )}
                                {payment.proof_uploaded_at_formatted && (
                                    <p className="text-xs text-muted-foreground tabular-nums">
                                        Diunggah {payment.proof_uploaded_at_formatted}
                                    </p>
                                )}
                            </div>
                        ) : (
                            <EmptyState
                                icon={ImageIcon}
                                title="Belum ada bukti"
                                description="Pelanggan belum mengunggah bukti pembayaran."
                            />
                        )}

                        {payment.can_verify && (
                            <div className="flex flex-wrap gap-2.5 border-t border-border pt-4">
                                <button
                                    type="button"
                                    onClick={() => setVerifyModalOpen(true)}
                                    className="btn-primary flex-1"
                                >
                                    <CheckCircle2 className="size-4" aria-hidden="true" /> Verifikasi Pembayaran
                                </button>
                                <button
                                    type="button"
                                    onClick={() => setRejectModalOpen(true)}
                                    className="btn-danger flex-1"
                                >
                                    <X className="size-4" aria-hidden="true" /> Tolak
                                </button>
                            </div>
                        )}
                    </section>

                    <div className="flex flex-col gap-4">
                        <section className="card flex flex-col gap-4 p-6">
                            <div className="flex items-start justify-between gap-3">
                                <h2 className="text-sm font-bold text-foreground">Detail Pembayaran</h2>
                                <StatusBadge color={payment.status.color}>{payment.status.label}</StatusBadge>
                            </div>
                            <dl className="flex flex-col gap-2.5 text-sm">
                                <div className="flex justify-between gap-2">
                                    <dt className="text-muted-foreground">No. Pembayaran</dt>
                                    <dd className="font-mono text-xs font-semibold text-foreground">
                                        {payment.payment_number}
                                    </dd>
                                </div>
                                <div className="flex justify-between gap-2">
                                    <dt className="text-muted-foreground">No. Invoice</dt>
                                    <dd className="font-mono text-xs font-semibold text-foreground">
                                        {payment.invoice_number}
                                    </dd>
                                </div>
                                <div className="flex justify-between gap-2">
                                    <dt className="text-muted-foreground">No. Pesanan</dt>
                                    <dd className="font-mono text-xs font-semibold text-foreground">
                                        {payment.order_number}
                                    </dd>
                                </div>
                                <div className="flex justify-between gap-2">
                                    <dt className="text-muted-foreground">Pelanggan</dt>
                                    <dd className="font-semibold text-foreground">{payment.customer_name}</dd>
                                </div>
                                <div className="flex justify-between gap-2">
                                    <dt className="text-muted-foreground">Metode</dt>
                                    <dd className="font-medium text-foreground">{payment.method.label}</dd>
                                </div>
                                <div className="flex justify-between border-t border-border pt-3">
                                    <dt className="font-semibold text-foreground">Nominal</dt>
                                    <dd className="text-lg font-bold text-primary tabular-nums">
                                        {rupiah(payment.amount)}
                                    </dd>
                                </div>
                                {payment.verifier_name && (
                                    <div className="flex justify-between gap-2">
                                        <dt className="text-muted-foreground">Diproses oleh</dt>
                                        <dd className="text-foreground/85 tabular-nums">
                                            {payment.verifier_name}
                                            {payment.verified_at_formatted
                                                ? ` · ${payment.verified_at_formatted}`
                                                : ''}
                                        </dd>
                                    </div>
                                )}
                                {payment.rejection_reason && (
                                    <div className="flex flex-col gap-1">
                                        <dt className="text-muted-foreground">Alasan Penolakan</dt>
                                        <dd className="rounded-lg bg-[var(--status-danger-bg)] p-2.5 text-xs text-[var(--status-danger)]">
                                            {payment.rejection_reason}
                                        </dd>
                                    </div>
                                )}
                            </dl>
                        </section>

                        <section className="card overflow-hidden">
                            <div className="border-b border-border px-6 py-4">
                                <h2 className="text-sm font-bold text-foreground">Item Pesanan</h2>
                            </div>
                            <ul className="divide-y divide-border">
                                {payment.items.map((item) => (
                                    <li key={item.id} className="flex justify-between gap-3 px-6 py-3 text-sm">
                                        <span className="min-w-0">
                                            <span className="line-clamp-1 font-medium text-foreground">
                                                {item.product_name}
                                            </span>
                                            <span className="text-xs text-muted-foreground tabular-nums">
                                                {item.quantity} × {rupiah(item.price)}
                                            </span>
                                        </span>
                                        <span className="shrink-0 font-semibold text-foreground tabular-nums">
                                            {rupiah(item.subtotal)}
                                        </span>
                                    </li>
                                ))}
                            </ul>
                        </section>
                    </div>
                </div>
            </div>

            {payment.can_verify && (
                <>
                    <MotionModal
                        open={verifyModalOpen}
                        onOpenChange={setVerifyModalOpen}
                        title="Verifikasi Pembayaran"
                        description="Verifikasi pembayaran ini? Sistem akan otomatis membuat transaksi, kwitansi, pendapatan UMKM, dan mengeluarkan stok."
                        footer={
                            <>
                                <Button
                                    type="button"
                                    variant="outline"
                                    onClick={() => setVerifyModalOpen(false)}
                                    disabled={verifying}
                                >
                                    Batal
                                </Button>
                                <button
                                    type="button"
                                    onClick={handleVerify}
                                    disabled={verifying}
                                    className="btn-primary"
                                >
                                    Ya, Verifikasi
                                </button>
                            </>
                        }
                    />

                    <MotionModal
                        open={rejectModalOpen}
                        onOpenChange={setRejectModalOpen}
                        title="Tolak Pembayaran"
                        description="Pelanggan akan diminta mengunggah ulang bukti pembayaran yang valid."
                    >
                        <form onSubmit={handleReject} className="flex flex-col gap-4">
                            <FormField
                                label="Alasan Penolakan"
                                name="reason"
                                multiline
                                rows={3}
                                required
                                placeholder="Contoh: nominal transfer tidak sesuai"
                                value={data.reason}
                                onChange={(e) => setData('reason', e.target.value)}
                                error={errors.reason}
                            />
                            <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                                <Button
                                    type="button"
                                    variant="outline"
                                    onClick={() => setRejectModalOpen(false)}
                                    disabled={processing}
                                >
                                    Batal
                                </Button>
                                <button type="submit" disabled={processing} className="btn-danger">
                                    Tolak Pembayaran
                                </button>
                            </div>
                        </form>
                    </MotionModal>
                </>
            )}
        </AppLayout>
    );
}
