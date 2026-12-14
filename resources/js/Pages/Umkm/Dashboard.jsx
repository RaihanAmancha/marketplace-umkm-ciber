import { Link } from '@inertiajs/react';
import { motion, useReducedMotion } from 'motion/react';
import { AlertTriangle, ChevronRight, Package, ShoppingBag, Store } from 'lucide-react';
import { AppIcon } from '@/components/AppIcon';
import { DonutChart } from '@/components/DonutChart';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { StatCard } from '@/components/StatCard';
import { StatusBadge } from '@/components/StatusBadge';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

const EASE_OUT = [0.22, 1, 0.36, 1];

function revealProps(shouldReduceMotion, index = 0) {
    if (shouldReduceMotion) {
        return {
            initial: false,
            animate: { opacity: 1, y: 0 },
            transition: { duration: 0 },
        };
    }

    return {
        initial: { opacity: 0, y: 8 },
        animate: { opacity: 1, y: 0 },
        transition: {
            duration: 0.22,
            delay: Math.min(index * 0.04, 0.16),
            ease: EASE_OUT,
        },
    };
}

export default function UmkmDashboard({
    title = 'Dashboard UMKM',
    profile = null,
    productsTotal = 0,
    productsPublished = 0,
    salesTotal = 0,
    revenuePending = 0,
    productStatusSegments = [],
    recentSales = [],
}) {
    const shouldReduceMotion = useReducedMotion();

    if (!profile) {
        return (
            <AppLayout title={title}>
                <motion.div {...revealProps(shouldReduceMotion, 0)} className="card">
                    <EmptyState
                        icon={Store}
                        title="Profil UMKM belum ada"
                        description="Lengkapi profil usaha Anda terlebih dahulu."
                    />
                </motion.div>
            </AppLayout>
        );
    }

    const stats = [
        {
            title: 'Total Produk',
            value: Number(productsTotal).toLocaleString('id-ID'),
            icon: 'cube',
            color: 'cobalt',
            href: profile.is_approved ? route('umkm.products.index') : null,
        },
        {
            title: 'Produk Dipublikasikan',
            value: Number(productsPublished).toLocaleString('id-ID'),
            icon: 'check-badge',
            color: 'emerald',
            href: null,
        },
        {
            title: 'Total Penjualan',
            value: rupiah(salesTotal),
            icon: 'shopping-bag',
            color: 'craft',
            href: profile.is_approved ? route('umkm.sales.index') : null,
        },
        {
            title: 'Pendapatan Belum Cair',
            value: rupiah(revenuePending),
            icon: 'banknotes',
            color: 'amber',
            href: profile.is_approved ? route('umkm.revenues.index') : null,
        },
    ];

    return (
        <AppLayout title={title}>
            <motion.div {...revealProps(shouldReduceMotion, 0)}>
                <PageHeader
                    title={profile.business_name}
                    badge={<StatusBadge color={profile.status.color}>{profile.status.label}</StatusBadge>}
                    subtitle={`${profile.business_type} · ${profile.city}, ${profile.province}`}
                    actions={
                        <>
                            {profile.is_approved && (
                                <Link href={route('umkm.products.create')} className="btn-primary">
                                    <AppIcon name="plus" className="size-4" />
                                    Tambah Produk
                                </Link>
                            )}
                            <Link href={route('umkm.profile.show')} className="btn-secondary">
                                <AppIcon name="building-storefront" className="size-4" />
                                Profil Usaha
                            </Link>
                        </>
                    }
                />
            </motion.div>

            {!profile.is_approved && (
                <motion.div {...revealProps(shouldReduceMotion, 1)} className="mb-6">
                    <Alert className="rounded-xl border-[var(--status-warning-border)] bg-[var(--status-warning-bg)] p-5 text-[var(--status-warning)]">
                        <AlertTriangle aria-hidden="true" />
                        <AlertTitle className="font-bold text-[var(--status-warning)]">
                            Status UMKM: {profile.status.label}
                        </AlertTitle>
                        <AlertDescription className="mt-1 flex flex-col gap-2 text-[var(--status-warning)]">
                            <p>
                                {profile.status.value === 'pending'
                                    ? 'Profil usaha Anda sedang menunggu persetujuan admin. Pastikan dokumen legalitas sudah lengkap.'
                                    : profile.approval_notes
                                      ? `Catatan admin: ${profile.approval_notes}`
                                      : 'Silakan periksa kelengkapan profil usaha Anda.'}
                            </p>
                            <div>
                                <Link
                                    href={route('umkm.profile.show')}
                                    className="inline-flex items-center gap-1 rounded text-xs font-semibold text-[var(--status-warning)] underline underline-offset-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                >
                                    Lihat profil &amp; dokumen
                                </Link>
                            </div>
                        </AlertDescription>
                    </Alert>
                </motion.div>
            )}

            {/* UMKM KPI Grid */}
            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                {stats.map((stat, index) => (
                    <motion.div key={stat.title} {...revealProps(shouldReduceMotion, index + 1)}>
                        <StatCard
                            title={stat.title}
                            value={stat.value}
                            icon={stat.icon}
                            color={stat.color}
                            href={stat.href}
                            className="h-full"
                        />
                    </motion.div>
                ))}
            </div>

            {/* Product Distribution & Recent Sales */}
            <div className="mt-6 grid gap-6 lg:grid-cols-2">
                <motion.section {...revealProps(shouldReduceMotion, 2)} className="card p-5">
                    <div className="flex items-center justify-between gap-2">
                        <h3 className="text-sm font-bold text-foreground">Status Produk</h3>
                        {productsTotal > 0 && (
                            <StatusBadge color="zinc">
                                {Number(productsTotal).toLocaleString('id-ID')} produk
                            </StatusBadge>
                        )}
                    </div>

                    {productsTotal === 0 ? (
                        <EmptyState
                            icon={Package}
                            title="Belum ada produk"
                            description="Mulai tambahkan produk pertama Anda untuk dijual melalui Distribution Center."
                        >
                            {profile.is_approved && (
                                <Link href={route('umkm.products.create')} className="btn-primary">
                                    <AppIcon name="plus" className="size-4" />
                                    Tambah Produk
                                </Link>
                            )}
                        </EmptyState>
                    ) : (
                        <div className="mt-5">
                            <DonutChart segments={productStatusSegments} centerLabel="Produk" size={156} />
                        </div>
                    )}
                </motion.section>

                <motion.section {...revealProps(shouldReduceMotion, 3)} className="card overflow-hidden">
                    <div className="flex items-center justify-between gap-3 border-b border-border px-5 py-4">
                        <h3 className="text-sm font-bold text-foreground">Penjualan Terbaru</h3>
                        {profile.is_approved && (
                            <Link
                                href={route('umkm.sales.index')}
                                className="group inline-flex items-center gap-1 rounded text-xs font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                Lihat semua
                                <ChevronRight className="m-arrow size-3.5" aria-hidden="true" />
                            </Link>
                        )}
                    </div>

                    {recentSales.length === 0 ? (
                        <EmptyState
                            icon={ShoppingBag}
                            title="Belum ada penjualan"
                            description="Penjualan produk Anda akan tampil di sini setelah transaksi lunas."
                        />
                    ) : (
                        <ul className="divide-y divide-border">
                            {recentSales.map((sale) => (
                                <li
                                    key={sale.id}
                                    className="flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-muted/50"
                                >
                                    <div className="flex min-w-0 flex-col gap-0.5">
                                        <p className="truncate text-sm font-semibold text-foreground">
                                            {sale.product_name}
                                        </p>
                                        <p className="truncate text-xs text-muted-foreground">
                                            <span className="font-mono">{sale.order_number}</span> ·{' '}
                                            <span className="tabular-nums">{sale.date_formatted}</span>
                                        </p>
                                    </div>
                                    <div className="flex shrink-0 flex-col items-end gap-0.5 text-right">
                                        <p className="text-sm font-bold text-foreground tabular-nums">
                                            {rupiah(sale.subtotal)}
                                        </p>
                                        <p className="text-xs text-muted-foreground tabular-nums">
                                            {Number(sale.quantity).toLocaleString('id-ID')} item
                                        </p>
                                    </div>
                                </li>
                            ))}
                        </ul>
                    )}
                </motion.section>
            </div>
        </AppLayout>
    );
}
