import { Link, router } from '@inertiajs/react';
import { AnimatePresence, motion, useReducedMotion } from 'motion/react';
import { ArrowRight, ChevronRight, Image as ImageIcon, ShoppingCart, Trash2 } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { ShopLayout } from '@/layouts/ShopLayout';
import { route, rupiah } from '@/lib/utils';

const SPRING_TRANSITION = {
    type: 'spring',
    stiffness: 420,
    damping: 32,
};

export default function Cart({ title = 'Keranjang Belanja', cart }) {
    const shouldReduceMotion = useReducedMotion();
    const items = cart?.items ?? [];

    const updateQuantity = (itemId, nextQuantity) => {
        router.patch(route('cart.items.update', itemId), { quantity: nextQuantity }, { preserveScroll: true });
    };

    const removeItem = (itemId) => {
        router.delete(route('cart.items.destroy', itemId), { preserveScroll: true });
    };

    return (
        <ShopLayout title={title}>
            <div className="mb-6 flex flex-col gap-3 border-b border-border pb-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 className="font-display text-3xl tracking-[-0.02em] text-foreground sm:text-4xl">
                        Keranjang Belanja
                    </h1>
                    <p className="mt-1 text-sm text-muted-foreground">
                        Periksa kembali jumlah produk sebelum melanjutkan ke checkout.
                    </p>
                </div>

                <ol className="flex items-center gap-2 text-xs font-medium text-muted-foreground" aria-label="Tahap belanja">
                    <li className="flex items-center gap-1.5 font-semibold text-primary" aria-current="step">
                        <span className="flex size-5 items-center justify-center rounded-full bg-primary text-[11px] text-primary-foreground tabular-nums">
                            1
                        </span>
                        Keranjang
                    </li>
                    <ChevronRight className="size-3.5" aria-hidden="true" />
                    <li className="flex items-center gap-1.5">
                        <span className="flex size-5 items-center justify-center rounded-full border border-border text-[11px] tabular-nums">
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

            {items.length === 0 ? (
                <div className="card">
                    <EmptyState
                        icon={ShoppingCart}
                        title="Keranjang masih kosong"
                        description="Jelajahi produk UMKM Kota Depok terverifikasi dan temukan kebutuhan Anda."
                    >
                        <Link href={route('shop.catalog')} className="btn-primary">
                            Jelajahi Katalog
                        </Link>
                    </EmptyState>
                </div>
            ) : (
                <div className="grid gap-6 lg:grid-cols-12">
                    <div className="flex flex-col gap-3 lg:col-span-8">
                        <AnimatePresence initial={false}>
                            {items.map((item) => (
                                <motion.div
                                    key={item.id}
                                    initial={shouldReduceMotion ? false : { opacity: 0, y: 10 }}
                                    animate={{ opacity: 1, y: 0 }}
                                    exit={shouldReduceMotion ? { opacity: 0 } : { opacity: 0, x: -16 }}
                                    transition={shouldReduceMotion ? { duration: 0.01 } : SPRING_TRANSITION}
                                    className="card flex gap-4 p-4 sm:p-5"
                                >
                                    <Link
                                        href={route('shop.products.show', item.product.slug)}
                                        className="size-20 shrink-0 overflow-hidden rounded-lg border border-border bg-muted sm:size-24"
                                    >
                                        {item.product.primary_image_url ? (
                                            <img
                                                src={item.product.primary_image_url}
                                                alt={item.product.name}
                                                width={96}
                                                height={96}
                                                loading="lazy"
                                                className="size-full object-cover"
                                            />
                                        ) : (
                                            <div className="flex size-full items-center justify-center text-muted-foreground/40">
                                                <ImageIcon className="size-8" aria-hidden="true" />
                                            </div>
                                        )}
                                    </Link>

                                    <div className="flex min-w-0 flex-1 flex-col justify-between">
                                        <div className="flex items-start justify-between gap-3">
                                            <div className="min-w-0">
                                                <Link
                                                    href={route('shop.products.show', item.product.slug)}
                                                    className="line-clamp-1 text-sm font-semibold text-foreground transition-colors hover:text-primary sm:text-base"
                                                >
                                                    {item.product.name}
                                                </Link>
                                                <p className="mt-0.5 text-xs text-muted-foreground">
                                                    {item.product.umkm?.business_name ?? ''}
                                                </p>
                                            </div>
                                            <button
                                                type="button"
                                                onClick={() => removeItem(item.id)}
                                                className="icon-btn !size-8 hover:!bg-[var(--status-danger-bg)] hover:!text-[var(--status-danger)]"
                                                aria-label={`Hapus ${item.product.name}`}
                                            >
                                                <Trash2 className="size-4" aria-hidden="true" />
                                            </button>
                                        </div>

                                        <div className="mt-3 flex flex-wrap items-center justify-between gap-3">
                                            <div className="flex items-center gap-2.5">
                                                <div className="inline-flex h-9 items-center rounded-lg border border-input bg-card">
                                                    <button
                                                        type="button"
                                                        disabled={item.quantity <= 1}
                                                        onClick={() => updateQuantity(item.id, Math.max(1, item.quantity - 1))}
                                                        className="flex h-full w-9 cursor-pointer items-center justify-center text-muted-foreground transition-colors hover:text-foreground disabled:cursor-not-allowed disabled:opacity-40"
                                                        aria-label="Kurangi jumlah"
                                                    >
                                                        −
                                                    </button>
                                                    <AnimatePresence mode="popLayout" initial={false}>
                                                        <motion.span
                                                            key={item.quantity}
                                                            initial={shouldReduceMotion ? false : { scale: 0.8, opacity: 0 }}
                                                            animate={{ scale: 1, opacity: 1 }}
                                                            exit={shouldReduceMotion ? { opacity: 0 } : { scale: 0.8, opacity: 0 }}
                                                            transition={shouldReduceMotion ? { duration: 0.01 } : SPRING_TRANSITION}
                                                            className="w-9 text-center text-sm font-semibold text-foreground tabular-nums"
                                                        >
                                                            {item.quantity}
                                                        </motion.span>
                                                    </AnimatePresence>
                                                    <button
                                                        type="button"
                                                        disabled={item.quantity >= item.product.stock}
                                                        onClick={() =>
                                                            updateQuantity(
                                                                item.id,
                                                                Math.min(item.product.stock, item.quantity + 1)
                                                            )
                                                        }
                                                        className="flex h-full w-9 cursor-pointer items-center justify-center text-muted-foreground transition-colors hover:text-foreground disabled:cursor-not-allowed disabled:opacity-40"
                                                        aria-label="Tambah jumlah"
                                                    >
                                                        +
                                                    </button>
                                                </div>
                                                <span className="text-xs text-muted-foreground tabular-nums">
                                                    Stok: {item.product.stock}
                                                </span>
                                            </div>

                                            <div className="text-right">
                                                <p className="text-xs text-muted-foreground tabular-nums">
                                                    {rupiah(item.product.price)} / {item.product.unit}
                                                </p>
                                                <p className="text-base font-bold text-primary tabular-nums">
                                                    {rupiah(item.subtotal)}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </motion.div>
                            ))}
                        </AnimatePresence>
                    </div>

                    <div className="lg:col-span-4">
                        <div className="card sticky top-24 p-5 sm:p-6">
                            <h2 className="text-base font-bold text-foreground">Ringkasan Belanja</h2>
                            <dl className="mt-4 flex flex-col gap-2.5 text-sm">
                                <div className="flex justify-between text-muted-foreground">
                                    <dt>Total Item</dt>
                                    <dd className="font-medium text-foreground tabular-nums">
                                        {cart.total_quantity} item
                                    </dd>
                                </div>
                                <div className="flex justify-between border-t border-border pt-3 text-base font-bold text-foreground">
                                    <dt>Subtotal</dt>
                                    <dd className="text-primary tabular-nums">
                                        {rupiah(cart.subtotal)}
                                    </dd>
                                </div>
                            </dl>
                            <Link href={route('checkout.show')} className="btn-primary mt-5 w-full py-2.5">
                                Lanjut ke Checkout
                                <ArrowRight className="m-arrow size-4" aria-hidden="true" />
                            </Link>
                            <Link href={route('shop.catalog')} className="btn-secondary mt-2.5 w-full">
                                Belanja Lagi
                            </Link>
                        </div>
                    </div>
                </div>
            )}
        </ShopLayout>
    );
}
