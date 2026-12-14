import { Link } from '@inertiajs/react';
import { motion, useReducedMotion } from 'motion/react';
import { Image as ImageIcon, ShoppingBag } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { ShopLayout } from '@/layouts/ShopLayout';
import { route, rupiah } from '@/lib/utils';

const SPRING_TRANSITION = {
    type: 'spring',
    stiffness: 400,
    damping: 32,
};

export default function OrdersIndex({ title = 'Pesanan Saya', orders, statuses = [], activeStatus = null }) {
    const shouldReduceMotion = useReducedMotion();
    const items = orders?.data ?? [];

    return (
        <ShopLayout title={title}>
            <div className="mb-6 border-b border-border pb-5">
                <h1 className="font-display text-3xl tracking-[-0.02em] text-foreground sm:text-4xl">
                    Pesanan Saya
                </h1>
                <p className="mt-1 text-sm text-muted-foreground">
                    Pantau status pembayaran, pengemasan, dan pengiriman pesanan Anda.
                </p>
            </div>

            <div className="mb-5 flex gap-2 overflow-x-auto pb-1">
                <Link
                    href={route('orders.index')}
                    className={`shrink-0 rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors ${
                        activeStatus === null
                            ? 'border-primary bg-primary text-primary-foreground'
                            : 'border-border bg-card text-muted-foreground hover:bg-muted hover:text-foreground'
                    }`}
                >
                    Semua
                </Link>
                {statuses.map((status) => (
                    <Link
                        key={status.value}
                        href={route('orders.index', { status: status.value })}
                        className={`shrink-0 rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors ${
                            activeStatus === status.value
                                ? 'border-primary bg-primary text-primary-foreground'
                                : 'border-border bg-card text-muted-foreground hover:bg-muted hover:text-foreground'
                        }`}
                    >
                        {status.label}
                    </Link>
                ))}
            </div>

            {items.length === 0 ? (
                <div className="card">
                    <EmptyState
                        icon={ShoppingBag}
                        title="Belum ada pesanan"
                        description="Pesanan yang Anda buat akan tampil di halaman ini."
                    >
                        <Link href={route('shop.catalog')} className="btn-primary">
                            Mulai Belanja
                        </Link>
                    </EmptyState>
                </div>
            ) : (
                <>
                    <div className="flex flex-col gap-3.5">
                        {items.map((order, idx) => (
                            <motion.div
                                key={order.id}
                                initial={shouldReduceMotion ? false : { opacity: 0, y: 10 }}
                                animate={{ opacity: 1, y: 0 }}
                                transition={
                                    shouldReduceMotion
                                        ? { duration: 0.01 }
                                        : { ...SPRING_TRANSITION, delay: Math.min(idx * 0.04, 0.24) }
                                }
                            >
                                <Link href={route('orders.show', order.id)} className="card card-hover block p-5">
                                    <div className="flex flex-wrap items-center justify-between gap-3 border-b border-border pb-3.5">
                                        <div>
                                            <p className="font-mono text-sm font-bold text-foreground">
                                                {order.order_number}
                                            </p>
                                            <p className="mt-0.5 text-xs text-muted-foreground">
                                                {order.created_at_formatted}
                                            </p>
                                        </div>
                                        <StatusBadge color={order.status.color}>{order.status.label}</StatusBadge>
                                    </div>

                                    <div className="mt-4 flex items-center gap-3.5">
                                        <div className="flex -space-x-2.5">
                                            {order.thumbnails.map((src, thumbIdx) => (
                                                <div
                                                    key={thumbIdx}
                                                    className="size-12 overflow-hidden rounded-lg border-2 border-card bg-muted"
                                                >
                                                    {src ? (
                                                        <img
                                                            src={src}
                                                            alt="Produk pesanan"
                                                            width={48}
                                                            height={48}
                                                            loading="lazy"
                                                            className="size-full object-cover"
                                                        />
                                                    ) : (
                                                        <div className="flex size-full items-center justify-center text-muted-foreground/40">
                                                            <ImageIcon className="size-5" aria-hidden="true" />
                                                        </div>
                                                    )}
                                                </div>
                                            ))}
                                        </div>
                                        <p className="text-sm font-medium text-muted-foreground tabular-nums">
                                            {order.total_quantity} item
                                        </p>
                                        <p className="ml-auto text-base font-bold text-primary tabular-nums">
                                            {rupiah(order.total)}
                                        </p>
                                    </div>
                                </Link>
                            </motion.div>
                        ))}
                    </div>

                    <div className="mt-8">
                        <Pagination links={orders.links} />
                    </div>
                </>
            )}
        </ShopLayout>
    );
}
