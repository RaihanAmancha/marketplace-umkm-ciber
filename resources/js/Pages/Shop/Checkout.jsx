import { Link, useForm, usePage } from '@inertiajs/react';
import { AnimatePresence, motion, useReducedMotion } from 'motion/react';
import { ArrowRight, Check, ChevronRight, QrCode, Store, Truck } from 'lucide-react';
import { FormField } from '@/components/FormField';
import { ShopLayout } from '@/layouts/ShopLayout';
import { route, rupiah } from '@/lib/utils';

const SPRING_TRANSITION = {
    type: 'spring',
    stiffness: 400,
    damping: 32,
};

export default function Checkout({ title = 'Checkout', cart }) {
    const { auth, site = {} } = usePage().props;
    const user = auth?.user;
    const shouldReduceMotion = useReducedMotion();
    const items = cart?.items ?? [];

    const { data, setData, post, processing, errors } = useForm({
        shipping_method: 'pickup',
        recipient_name: user?.name ?? '',
        recipient_phone: user?.phone ?? '',
        shipping_address: '',
        notes: '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('checkout.store'));
    };

    return (
        <ShopLayout title={title}>
            <div className="mb-6 flex flex-col gap-3 border-b border-border pb-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 className="font-display text-3xl tracking-[-0.02em] text-foreground sm:text-4xl">
                        Checkout Pesanan
                    </h1>
                    <p className="mt-1 text-sm text-muted-foreground">
                        Lengkapi metode pengambilan dan data penerima pesanan.
                    </p>
                </div>

                <ol className="flex items-center gap-2 text-xs font-medium text-muted-foreground" aria-label="Tahap checkout">
                    <li className="flex items-center gap-1.5 text-[var(--status-success)]">
                        <Link href={route('cart.index')} className="flex items-center gap-1.5 hover:underline">
                            <span className="flex size-5 items-center justify-center rounded-full bg-success text-[11px] text-success-foreground">
                                <Check className="size-3" aria-hidden="true" />
                            </span>
                            Keranjang
                        </Link>
                    </li>
                    <ChevronRight className="size-3.5" aria-hidden="true" />
                    <li className="flex items-center gap-1.5 font-semibold text-primary" aria-current="step">
                        <span className="flex size-5 items-center justify-center rounded-full bg-primary text-[11px] text-primary-foreground tabular-nums">
                            2
                        </span>
                        Checkout
                    </li>
                    <ChevronRight className="size-3.5" aria-hidden="true" />
                    <li className="flex items-center gap-1.5">
                        <span className="flex size-5 items-center justify-center rounded-full border border-border text-[11px] tabular-nums">
                            3
                        </span>
                        Pembayaran
                    </li>
                </ol>
            </div>

            <form onSubmit={handleSubmit}>
                <div className="grid gap-6 lg:grid-cols-12">
                    <div className="flex flex-col gap-6 lg:col-span-8">
                        <section className="card p-5 sm:p-6">
                            <h2 className="text-base font-bold text-foreground">
                                Metode Pengambilan
                            </h2>
                            <div className="mt-4 grid gap-3 sm:grid-cols-2">
                                <motion.label
                                    whileTap={shouldReduceMotion ? undefined : { scale: 0.99 }}
                                    transition={SPRING_TRANSITION}
                                    className={`flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition-colors duration-150 ${
                                        data.shipping_method === 'pickup'
                                            ? 'border-primary bg-accent/80 ring-1 ring-ring/20'
                                            : 'border-border hover:border-slate-300 dark:hover:border-slate-600'
                                    }`}
                                >
                                    <input
                                        type="radio"
                                        name="shipping_method"
                                        value="pickup"
                                        checked={data.shipping_method === 'pickup'}
                                        onChange={() => setData('shipping_method', 'pickup')}
                                        className="mt-0.5 size-4 border-input text-primary focus:ring-ring"
                                    />
                                    <span>
                                        <span className="flex items-center gap-2 text-sm font-semibold text-foreground">
                                            <Store className="size-4 text-primary" aria-hidden="true" />
                                            Ambil di DC
                                        </span>
                                        <span className="mt-1 block text-xs leading-relaxed text-muted-foreground">
                                            Ambil pesanan langsung di Distribution Center CIBER Depok. Gratis.
                                        </span>
                                    </span>
                                </motion.label>

                                <motion.label
                                    whileTap={shouldReduceMotion ? undefined : { scale: 0.99 }}
                                    transition={SPRING_TRANSITION}
                                    className={`flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition-colors duration-150 ${
                                        data.shipping_method === 'delivery'
                                            ? 'border-primary bg-accent/80 ring-1 ring-ring/20'
                                            : 'border-border hover:border-slate-300 dark:hover:border-slate-600'
                                    }`}
                                >
                                    <input
                                        type="radio"
                                        name="shipping_method"
                                        value="delivery"
                                        checked={data.shipping_method === 'delivery'}
                                        onChange={() => setData('shipping_method', 'delivery')}
                                        className="mt-0.5 size-4 border-input text-primary focus:ring-ring"
                                    />
                                    <span>
                                        <span className="flex items-center gap-2 text-sm font-semibold text-foreground">
                                            <Truck className="size-4 text-primary" aria-hidden="true" />
                                            Diantar
                                        </span>
                                        <span className="mt-1 block text-xs leading-relaxed text-muted-foreground">
                                            Pesanan diantar sesuai jadwal distribusi DC (area Kota Depok).
                                        </span>
                                    </span>
                                </motion.label>
                            </div>
                        </section>

                        <section className="card p-5 sm:p-6">
                            <h2 className="text-base font-bold text-foreground">Data Penerima</h2>
                            <div className="mt-4 grid gap-4 sm:grid-cols-2">
                                <FormField
                                    label="Nama Penerima"
                                    name="recipient_name"
                                    required
                                    value={data.recipient_name}
                                    onChange={(e) => setData('recipient_name', e.target.value)}
                                    error={errors.recipient_name}
                                />
                                <FormField
                                    label="Telepon Penerima"
                                    name="recipient_phone"
                                    type="tel"
                                    required
                                    value={data.recipient_phone}
                                    onChange={(e) => setData('recipient_phone', e.target.value)}
                                    error={errors.recipient_phone}
                                />
                                <AnimatePresence initial={false}>
                                    {data.shipping_method === 'delivery' && (
                                        <motion.div
                                            key="shipping_address_field"
                                            initial={shouldReduceMotion ? false : { opacity: 0, y: 8 }}
                                            animate={{ opacity: 1, y: 0 }}
                                            exit={shouldReduceMotion ? { opacity: 0 } : { opacity: 0, y: -6 }}
                                            transition={shouldReduceMotion ? { duration: 0.01 } : SPRING_TRANSITION}
                                            className="sm:col-span-2"
                                        >
                                            <FormField
                                                label="Alamat Pengiriman"
                                                name="shipping_address"
                                                multiline
                                                rows={3}
                                                placeholder="Alamat lengkap tujuan pengiriman"
                                                value={data.shipping_address}
                                                onChange={(e) => setData('shipping_address', e.target.value)}
                                                error={errors.shipping_address}
                                            />
                                        </motion.div>
                                    )}
                                </AnimatePresence>
                                <div className="sm:col-span-2">
                                    <FormField
                                        label="Catatan (opsional)"
                                        name="notes"
                                        multiline
                                        rows={2}
                                        placeholder="Catatan untuk pesanan Anda"
                                        value={data.notes}
                                        onChange={(e) => setData('notes', e.target.value)}
                                        error={errors.notes}
                                    />
                                </div>
                            </div>
                        </section>

                        <section className="card p-5 sm:p-6">
                            <h2 className="text-base font-bold text-foreground">
                                Metode Pembayaran
                            </h2>
                            <div className="mt-4 flex items-center gap-3.5 rounded-xl border border-[var(--status-info-border)] bg-[var(--status-info-bg)] p-4">
                                <span className="flex size-10 shrink-0 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                                    <QrCode className="size-5" aria-hidden="true" />
                                </span>
                                <div>
                                    <p className="text-sm font-semibold text-foreground">
                                        Pembayaran QRIS Terpadu
                                    </p>
                                    <p className="mt-0.5 text-xs text-muted-foreground">
                                        Scan kode QRIS setelah pesanan dibuat, lalu unggah bukti pembayaran untuk
                                        verifikasi.
                                    </p>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div className="lg:col-span-4">
                        <div className="card sticky top-24 p-5 sm:p-6">
                            <h2 className="text-base font-bold text-foreground">
                                Ringkasan Pesanan
                            </h2>
                            <ul className="mt-4 divide-y divide-border">
                                {items.map((item) => (
                                    <li key={item.id} className="flex justify-between gap-3 py-2.5 text-sm first:pt-0">
                                        <span className="min-w-0">
                                            <span className="line-clamp-1 block font-medium text-foreground">
                                                {item.product.name}
                                            </span>
                                            <span className="text-xs text-muted-foreground tabular-nums">
                                                {item.quantity} × {rupiah(item.product.price)}
                                            </span>
                                        </span>
                                        <span className="shrink-0 font-semibold text-foreground tabular-nums">
                                            {rupiah(item.subtotal)}
                                        </span>
                                    </li>
                                ))}
                            </ul>
                            <dl className="mt-3 flex flex-col gap-2 border-t border-border pt-4 text-sm">
                                <div className="flex justify-between text-muted-foreground">
                                    <dt>Ongkos Kirim</dt>
                                    <dd className="font-medium text-[var(--status-success)]">Gratis</dd>
                                </div>
                                <div className="flex justify-between text-base font-bold text-foreground">
                                    <dt>Total</dt>
                                    <dd className="text-primary tabular-nums">
                                        {rupiah(cart?.subtotal ?? 0)}
                                    </dd>
                                </div>
                            </dl>
                            <button type="submit" disabled={processing} className="btn-primary mt-5 w-full py-2.5">
                                Buat Pesanan
                                <ArrowRight className="m-arrow size-4" aria-hidden="true" />
                            </button>
                            <p className="mt-3 text-center text-xs text-muted-foreground">
                                Invoice dibuat otomatis dan berlaku {site.invoice_ttl_hours ?? 24} jam.
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </ShopLayout>
    );
}
