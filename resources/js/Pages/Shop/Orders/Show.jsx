import { useState } from 'react';
import { Link, router, useForm, usePage } from '@inertiajs/react';
import {
    ArrowLeft,
    Check,
    Clock,
    FileDown,
    FileText,
    Image as ImageIcon,
    MapPin,
    Percent,
    QrCode,
    Store,
    Truck,
    Upload,
    User,
} from 'lucide-react';
import { FormField } from '@/components/FormField';
import { OrderStepper } from '@/components/OrderStepper';
import { StatusBadge } from '@/components/StatusBadge';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { ShopLayout } from '@/layouts/ShopLayout';
import { route, rupiah } from '@/lib/utils';

export default function OrderShow({ title, order, payment = null }) {
    const { site = {} } = usePage().props;
    const [cancelModalOpen, setCancelModalOpen] = useState(false);

    const { data, setData, post, processing, errors } = useForm({
        proof: null,
    });

    const handleUploadProof = (event) => {
        event.preventDefault();
        post(route('orders.payment-proof.store', order.id), {
            forceFormData: true,
        });
    };

    const handleCancelOrder = () => {
        router.post(
            route('orders.cancel', order.id),
            {},
            {
                onFinish: () => setCancelModalOpen(false),
            }
        );
    };

    const handleCompleteOrder = () => {
        router.post(route('orders.complete', order.id));
    };

    const statusValue = order.status.value;

    return (
        <ShopLayout title={title || `Pesanan ${order.order_number}`}>
            <div className="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-border pb-5">
                <div>
                    <Link
                        href={route('orders.index')}
                        className="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-foreground transition-colors hover:text-primary"
                    >
                        <ArrowLeft className="size-3.5" aria-hidden="true" /> Kembali ke daftar pesanan
                    </Link>
                    <h1 className="mt-2 font-mono text-xl font-bold tracking-tight text-foreground sm:text-2xl">
                        {order.order_number}
                    </h1>
                    <p className="mt-0.5 text-xs text-muted-foreground">
                        Dibuat {order.created_at_formatted}
                    </p>
                </div>
                <StatusBadge color={order.status.color} className="!px-3 !py-1 !text-xs">
                    {order.status.label}
                </StatusBadge>
            </div>

            <OrderStepper status={order.status} />

            <div className="grid gap-6 lg:grid-cols-12">
                <div className="flex flex-col gap-6 lg:col-span-8">
                    {statusValue === 'pending_payment' && payment !== null && (
                        <section className="card border-[var(--status-info-border)] p-5 sm:p-6">
                            <h2 className="flex items-center gap-2 text-base font-bold text-foreground">
                                <QrCode className="size-5 text-primary" aria-hidden="true" />
                                Pembayaran QRIS
                            </h2>

                            {order.invoice && (
                                <p className="mt-1 text-sm text-muted-foreground">
                                    Selesaikan pembayaran sebelum{' '}
                                    <span className="font-semibold text-foreground">
                                        {order.invoice.due_at_formatted}
                                    </span>
                                    .
                                </p>
                            )}

                            <div className="mt-5 grid gap-6 sm:grid-cols-2">
                                <div className="surface-muted flex flex-col items-center p-5">
                                    {payment.qris_image_url ? (
                                        <img
                                            src={payment.qris_image_url}
                                            alt="Kode QRIS"
                                            className="w-full max-w-52 rounded-lg border border-border bg-white p-2"
                                        />
                                    ) : (
                                        <div className="flex aspect-square w-full max-w-52 items-center justify-center rounded-lg border border-border bg-card text-muted-foreground/40">
                                            <QrCode className="size-20" aria-hidden="true" />
                                        </div>
                                    )}
                                    <p className="mt-3 text-sm font-bold text-foreground">
                                        {site.qris_merchant_name || 'CIBER Kota Depok'}
                                    </p>
                                    <p className="text-center text-xs text-muted-foreground">
                                        Scan dengan aplikasi e-wallet atau m-banking apa pun
                                    </p>
                                </div>

                                <div className="flex flex-col justify-between">
                                    <div className="surface-muted p-4 text-center">
                                        <p className="text-xs font-medium text-muted-foreground">
                                            Total yang harus dibayar
                                        </p>
                                        <p className="mt-1 text-2xl font-bold text-primary tabular-nums">
                                            {rupiah(order.total)}
                                        </p>
                                    </div>

                                    {payment.rejection_reason && (
                                        <div className="mt-3 rounded-lg border border-[var(--status-danger-border)] bg-[var(--status-danger-bg)] p-3 text-xs text-[var(--status-danger)]">
                                            Bukti sebelumnya ditolak: {payment.rejection_reason}
                                        </div>
                                    )}

                                    <form onSubmit={handleUploadProof} className="mt-4 flex flex-col gap-3">
                                        <FormField
                                            label="Unggah Bukti Pembayaran"
                                            name="proof"
                                            type="file"
                                            accept=".jpg,.jpeg,.png,.pdf"
                                            required
                                            hint="Format: JPG, PNG, atau PDF. Maks 4MB."
                                            error={errors.proof}
                                            onChange={(e) => setData('proof', e.target.files?.[0] ?? null)}
                                        />
                                        <button type="submit" disabled={processing} className="btn-primary w-full">
                                            <Upload className="size-4" aria-hidden="true" />
                                            Kirim Bukti Pembayaran
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </section>
                    )}

                    {statusValue === 'waiting_verification' && (
                        <div className="card flex items-start gap-3.5 border-[var(--status-info-border)] p-5">
                            <span className="flex size-9 shrink-0 items-center justify-center rounded-lg bg-accent text-primary">
                                <Clock className="size-5" aria-hidden="true" />
                            </span>
                            <div>
                                <h2 className="text-sm font-bold text-foreground">
                                    Bukti pembayaran sedang diverifikasi
                                </h2>
                                <p className="mt-1 text-sm text-muted-foreground">
                                    Tim keuangan sedang memeriksa bukti pembayaran Anda. Anda akan mendapat notifikasi
                                    setelah verifikasi selesai.
                                </p>
                            </div>
                        </div>
                    )}

                    {/* Line Items */}
                    <section className="card overflow-hidden">
                        <div className="border-b border-border px-5 py-4">
                            <h2 className="text-sm font-bold text-foreground">Rincian Produk</h2>
                        </div>
                        <ul className="divide-y divide-border">
                            {order.items.map((item) => (
                                <li key={item.id} className="flex items-center gap-4 px-5 py-3.5">
                                    <div className="size-14 shrink-0 overflow-hidden rounded-lg border border-border bg-muted">
                                        {item.image_url ? (
                                            <img
                                                src={item.image_url}
                                                alt={item.product_name}
                                                width={56}
                                                height={56}
                                                loading="lazy"
                                                className="size-full object-cover"
                                            />
                                        ) : (
                                            <div className="flex size-full items-center justify-center text-muted-foreground/40">
                                                <ImageIcon className="size-6" aria-hidden="true" />
                                            </div>
                                        )}
                                    </div>
                                    <div className="min-w-0 flex-1">
                                        <p className="line-clamp-1 text-sm font-semibold text-foreground">
                                            {item.product_name}
                                        </p>
                                        <p className="mt-0.5 text-xs text-muted-foreground tabular-nums">
                                            {item.quantity} × {rupiah(item.price)}
                                        </p>
                                    </div>
                                    <p className="shrink-0 text-sm font-bold text-foreground tabular-nums">
                                        {rupiah(item.subtotal)}
                                    </p>
                                </li>
                            ))}
                        </ul>
                    </section>
                </div>

                {/* Sidebar */}
                <div className="flex flex-col gap-4 lg:col-span-4">
                    <section className="card p-5">
                        <h2 className="text-sm font-bold text-foreground">Ringkasan Pembayaran</h2>
                        <dl className="mt-3.5 flex flex-col gap-2 text-sm">
                            <div className="flex justify-between text-muted-foreground">
                                <dt>Subtotal</dt>
                                <dd className="tabular-nums">{rupiah(order.subtotal)}</dd>
                            </div>
                            <div className="flex justify-between text-muted-foreground">
                                <dt>Ongkos Kirim</dt>
                                <dd className="tabular-nums">
                                    {order.shipping_cost > 0 ? rupiah(order.shipping_cost) : 'Gratis'}
                                </dd>
                            </div>
                            <div className="flex justify-between border-t border-border pt-2.5 text-base font-bold text-foreground">
                                <dt>Total</dt>
                                <dd className="text-primary tabular-nums">
                                    {rupiah(order.total)}
                                </dd>
                            </div>
                        </dl>

                        {order.invoice && (
                            <a href={route('orders.invoice', order.id)} className="btn-secondary mt-4 w-full">
                                <FileDown className="size-4" aria-hidden="true" />
                                Unduh Invoice
                            </a>
                        )}

                        {order.receipt && (
                            <a href={route('orders.receipt', order.id)} className="btn-secondary mt-2 w-full">
                                <Percent className="size-4" aria-hidden="true" />
                                Unduh Kwitansi
                            </a>
                        )}

                        {order.can_cancel && (
                            <button
                                type="button"
                                onClick={() => setCancelModalOpen(true)}
                                className="btn-danger mt-2 w-full"
                            >
                                Batalkan Pesanan
                            </button>
                        )}

                        {order.can_complete && (
                            <button type="button" onClick={handleCompleteOrder} className="btn-primary mt-2 w-full">
                                <Check className="size-4" aria-hidden="true" />
                                Pesanan Diterima
                            </button>
                        )}
                    </section>

                    <section className="card p-5">
                        <h2 className="text-sm font-bold text-foreground">Informasi Pengambilan</h2>
                        <dl className="mt-3.5 flex flex-col gap-2.5 text-sm text-muted-foreground">
                            <div className="flex items-start gap-2.5">
                                {order.shipping_method === 'delivery' ? (
                                    <Truck className="mt-0.5 size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                                ) : (
                                    <Store className="mt-0.5 size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                                )}
                                <span className="text-foreground">
                                    {order.shipping_method === 'delivery' ? 'Diantar' : 'Ambil di Distribution Center'}
                                </span>
                            </div>
                            <div className="flex items-start gap-2.5">
                                <User className="mt-0.5 size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                                <span className="text-foreground">
                                    {order.recipient_name} — <span className="tabular-nums">{order.recipient_phone}</span>
                                </span>
                            </div>
                            {order.shipping_address && (
                                <div className="flex items-start gap-2.5">
                                    <MapPin className="mt-0.5 size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                                    <span>{order.shipping_address}</span>
                                </div>
                            )}
                            {order.notes && (
                                <div className="flex items-start gap-2.5">
                                    <FileText className="mt-0.5 size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                                    <span>{order.notes}</span>
                                </div>
                            )}
                        </dl>
                    </section>
                </div>
            </div>

            {order.can_cancel && (
                <Dialog open={cancelModalOpen} onOpenChange={setCancelModalOpen}>
                    <DialogContent className="sm:max-w-md">
                        <DialogHeader>
                            <DialogTitle>Batalkan Pesanan</DialogTitle>
                            <DialogDescription>
                                Yakin ingin membatalkan pesanan{' '}
                                <span className="font-mono font-semibold text-foreground">
                                    {order.order_number}
                                </span>
                                ? Stok produk akan dikembalikan otomatis.
                            </DialogDescription>
                        </DialogHeader>
                        <DialogFooter className="mt-2">
                            <button
                                type="button"
                                onClick={() => setCancelModalOpen(false)}
                                className="btn-secondary"
                            >
                                Tidak
                            </button>
                            <button type="button" onClick={handleCancelOrder} className="btn-danger">
                                Ya, Batalkan
                            </button>
                        </DialogFooter>
                    </DialogContent>
                </Dialog>
            )}
        </ShopLayout>
    );
}
