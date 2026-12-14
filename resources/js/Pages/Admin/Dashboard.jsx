import { Link, usePage } from '@inertiajs/react';
import { motion, useReducedMotion } from 'motion/react';
import { CheckCircle2, ChevronRight, Clock, Store } from 'lucide-react';
import { AppIcon } from '@/components/AppIcon';
import { DonutChart } from '@/components/DonutChart';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { StatCard } from '@/components/StatCard';
import { StatusBadge } from '@/components/StatusBadge';
import { AppLayout } from '@/layouts/AppLayout';
import { cn, route, rupiah } from '@/lib/utils';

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

export default function AdminDashboard({
    title = 'Dashboard Admin',
    todayLabel,
    umkmPending = 0,
    umkmApproved = 0,
    productsWaiting = 0,
    productsPublished = 0,
    ordersPendingPayment = null,
    ordersProcessing = null,
    incomeThisMonth = null,
    paymentsWaiting = null,
    recentProducts = [],
    recentUmkm = [],
    productStatusSegments = [],
    recentActivity = [],
}) {
    const { auth } = usePage().props;
    const firstName = (auth?.user?.name ?? 'Admin').split(' ')[0];
    const shouldReduceMotion = useReducedMotion();
    const hasPendingQueue = productsWaiting > 0 || umkmPending > 0;

    const primaryStats = [
        {
            title: 'UMKM Menunggu Persetujuan',
            value: Number(umkmPending).toLocaleString('id-ID'),
            icon: 'building-storefront',
            color: 'amber',
            href: route('admin.umkm.index', { status: 'pending' }),
        },
        {
            title: 'Produk Menunggu Verifikasi',
            value: Number(productsWaiting).toLocaleString('id-ID'),
            icon: 'clipboard-document-check',
            color: 'cobalt',
            href: route('admin.verifications.index'),
        },
        {
            title: 'Produk Dipublikasikan',
            value: Number(productsPublished).toLocaleString('id-ID'),
            icon: 'check-badge',
            color: 'emerald',
            href: route('admin.products.index', { status: 'published' }),
        },
        {
            title: 'UMKM Aktif',
            value: Number(umkmApproved).toLocaleString('id-ID'),
            icon: 'users',
            color: 'craft',
            href: route('admin.umkm.index', { status: 'approved' }),
        },
    ];

    const secondaryStats =
        paymentsWaiting !== null
            ? [
                  {
                      title: 'Pembayaran Menunggu Verifikasi',
                      value: Number(paymentsWaiting).toLocaleString('id-ID'),
                      icon: 'banknotes',
                      color: 'amber',
                      href: route('finance.payments.index'),
                  },
                  {
                      title: 'Pesanan Belum Dibayar',
                      value: Number(ordersPendingPayment ?? 0).toLocaleString('id-ID'),
                      icon: 'clock',
                      color: 'zinc',
                  },
                  {
                      title: 'Pesanan Diproses',
                      value: Number(ordersProcessing ?? 0).toLocaleString('id-ID'),
                      icon: 'archive-box',
                      color: 'cobalt',
                      href: route('dc.orders.index'),
                  },
                  {
                      title: 'Pemasukan Bulan Ini',
                      value: rupiah(incomeThisMonth),
                      icon: 'chart-bar',
                      color: 'emerald',
                      href: route('reports.financial'),
                  },
              ]
            : [];

    const quickActions = [
        {
            href: route('admin.verifications.index'),
            icon: 'clipboard-document-check',
            label: 'Verifikasi Produk',
            desc: 'Tinjau pengajuan katalog baru',
        },
        {
            href: route('admin.umkm.index', { status: 'pending' }),
            icon: 'building-storefront',
            label: 'Persetujuan UMKM',
            desc: 'Cek profil dan legalitas mitra',
        },
        {
            href: route('admin.categories.create'),
            icon: 'plus',
            label: 'Tambah Kategori',
            desc: 'Kelola klasifikasi produk',
        },
        {
            href: route('reports.index'),
            icon: 'document-arrow-down',
            label: 'Ekspor Laporan',
            desc: 'Unduh ringkasan Excel & PDF',
        },
    ];

    return (
        <AppLayout title={title}>
            <motion.div {...revealProps(shouldReduceMotion, 0)}>
                <PageHeader
                    title={`Halo, ${firstName}`}
                    badge={
                        <div className="flex flex-wrap items-center gap-2">
                            {todayLabel && (
                                <span className="inline-flex items-center gap-1.5 rounded-full border border-border bg-muted/60 px-2.5 py-0.5 text-xs font-medium text-muted-foreground tabular-nums">
                                    <AppIcon name="calendar-days" className="size-3.5" />
                                    {todayLabel}
                                </span>
                            )}
                            <StatusBadge color={hasPendingQueue ? 'amber' : 'emerald'} pulse={hasPendingQueue}>
                                {hasPendingQueue ? 'Perlu Peninjauan' : 'Antrean Bersih'}
                            </StatusBadge>
                        </div>
                    }
                    subtitle={
                        hasPendingQueue ? (
                            <>
                                Ada{' '}
                                <span className="font-semibold text-foreground tabular-nums">
                                    {Number(productsWaiting).toLocaleString('id-ID')} produk
                                </span>{' '}
                                dan{' '}
                                <span className="font-semibold text-foreground tabular-nums">
                                    {Number(umkmPending).toLocaleString('id-ID')} UMKM
                                </span>{' '}
                                menunggu peninjauan Anda hari ini.
                            </>
                        ) : (
                            'Semua antrean bersih — tidak ada persetujuan yang tertunda saat ini.'
                        )
                    }
                    actions={
                        <>
                            <Link href={route('admin.verifications.index')} className="btn-primary">
                                <AppIcon name="clipboard-document-check" className="size-4" />
                                Antrean Verifikasi
                            </Link>
                            <Link href={route('admin.umkm.index', { status: 'pending' })} className="btn-secondary">
                                <AppIcon name="building-storefront" className="size-4" />
                                Tinjau UMKM
                            </Link>
                        </>
                    }
                />
            </motion.div>

            {/* Primary KPIs */}
            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                {primaryStats.map((stat, index) => (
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

            {secondaryStats.length > 0 && (
                <div className="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    {secondaryStats.map((stat, index) => (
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
            )}

            {/* Quick actions */}
            <motion.section aria-label="Tindakan cepat admin" {...revealProps(shouldReduceMotion, 2)} className="mt-6">
                <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    {quickActions.map((action) => (
                        <Link
                            key={action.label}
                            href={action.href}
                            className="card card-hover group flex min-h-14 items-center gap-3.5 p-4 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            <span className="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent text-accent-foreground transition-colors duration-150 group-hover:bg-primary group-hover:text-primary-foreground">
                                <AppIcon name={action.icon} className="size-4.5" />
                            </span>
                            <div className="min-w-0 flex-1">
                                <p className="truncate text-sm font-semibold text-foreground">{action.label}</p>
                                <p className="truncate text-xs text-muted-foreground">{action.desc}</p>
                            </div>
                            <ChevronRight className="m-arrow size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                        </Link>
                    ))}
                </div>
            </motion.section>

            {/* Operational queues & distribution */}
            <div className="mt-6 grid gap-6 xl:grid-cols-3">
                <div className="flex flex-col gap-6 xl:col-span-2">
                    {/* Verification queue */}
                    <motion.section {...revealProps(shouldReduceMotion, 3)} className="card overflow-hidden">
                        <div className="flex items-center justify-between gap-3 border-b border-border px-5 py-4">
                            <div className="flex items-center gap-2.5">
                                <h3 className="text-sm font-bold text-foreground">Antrean Verifikasi Produk</h3>
                                {recentProducts.length > 0 && (
                                    <StatusBadge color="cobalt">{recentProducts.length}</StatusBadge>
                                )}
                            </div>
                            <Link
                                href={route('admin.verifications.index')}
                                className="group inline-flex items-center gap-1 rounded text-xs font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                Lihat semua
                                <ChevronRight className="m-arrow size-3.5" aria-hidden="true" />
                            </Link>
                        </div>

                        {recentProducts.length === 0 ? (
                            <EmptyState
                                icon={CheckCircle2}
                                title="Tidak ada antrean"
                                description="Semua produk yang diajukan sudah diproses."
                            />
                        ) : (
                            <ul className="divide-y divide-border">
                                {recentProducts.map((product) => (
                                    <li
                                        key={product.id}
                                        className="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-muted/50"
                                    >
                                        <div className="flex min-w-0 flex-1 flex-col gap-0.5">
                                            <p className="truncate text-sm font-semibold text-foreground">
                                                {product.name}
                                            </p>
                                            <p className="truncate text-xs text-muted-foreground">
                                                {product.umkm_name} ·{' '}
                                                <span className="tabular-nums">{product.time_ago}</span>
                                            </p>
                                        </div>
                                        <div className="flex shrink-0 items-center gap-3">
                                            <span className="text-sm font-bold text-foreground tabular-nums">
                                                {rupiah(product.price)}
                                            </span>
                                            <Link
                                                href={product.review_url}
                                                className="btn-secondary min-h-9 px-3 py-1.5 text-xs"
                                            >
                                                Periksa
                                            </Link>
                                        </div>
                                    </li>
                                ))}
                            </ul>
                        )}
                    </motion.section>

                    {/* UMKM registrations */}
                    <motion.section {...revealProps(shouldReduceMotion, 4)} className="card overflow-hidden">
                        <div className="flex items-center justify-between gap-3 border-b border-border px-5 py-4">
                            <div className="flex items-center gap-2.5">
                                <h3 className="text-sm font-bold text-foreground">Pendaftaran UMKM Terbaru</h3>
                                {recentUmkm.length > 0 && (
                                    <StatusBadge color="zinc">{recentUmkm.length}</StatusBadge>
                                )}
                            </div>
                            <Link
                                href={route('admin.umkm.index')}
                                className="group inline-flex items-center gap-1 rounded text-xs font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                Lihat semua
                                <ChevronRight className="m-arrow size-3.5" aria-hidden="true" />
                            </Link>
                        </div>

                        {recentUmkm.length === 0 ? (
                            <EmptyState icon={Store} title="Belum ada pendaftaran" />
                        ) : (
                            <ul className="divide-y divide-border">
                                {recentUmkm.map((profile) => (
                                    <li key={profile.id}>
                                        <Link
                                            href={profile.show_url}
                                            className="group flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-muted/50 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset"
                                        >
                                            <div className="flex min-w-0 items-center gap-3">
                                                <span className="flex size-9 shrink-0 items-center justify-center rounded-lg bg-accent text-sm font-bold text-accent-foreground">
                                                    {profile.business_name?.slice(0, 1).toUpperCase()}
                                                </span>
                                                <div className="flex min-w-0 flex-col gap-0.5">
                                                    <p className="truncate text-sm font-semibold text-foreground transition-colors group-hover:text-primary">
                                                        {profile.business_name}
                                                    </p>
                                                    <p className="truncate text-xs text-muted-foreground">
                                                        {profile.owner_name} ·{' '}
                                                        <span className="tabular-nums">{profile.time_ago}</span>
                                                    </p>
                                                </div>
                                            </div>
                                            <StatusBadge color={profile.status.color}>{profile.status.label}</StatusBadge>
                                        </Link>
                                    </li>
                                ))}
                            </ul>
                        )}
                    </motion.section>
                </div>

                <div className="flex flex-col gap-6">
                    {/* Product status distribution */}
                    {productStatusSegments.length > 0 && (
                        <motion.section {...revealProps(shouldReduceMotion, 3)} className="card p-5">
                            <div className="flex items-center justify-between gap-2">
                                <h3 className="text-sm font-bold text-foreground">Distribusi Status Produk</h3>
                                <StatusBadge color="zinc">Katalog</StatusBadge>
                            </div>
                            <div className="mt-5">
                                <DonutChart
                                    segments={productStatusSegments}
                                    centerLabel="Produk"
                                    size={156}
                                    className="flex-col"
                                />
                            </div>
                        </motion.section>
                    )}

                    {/* Activity timeline */}
                    <motion.section {...revealProps(shouldReduceMotion, 4)} className="card p-5">
                        <div className="flex items-center justify-between gap-2">
                            <h3 className="text-sm font-bold text-foreground">Aktivitas Terkini</h3>
                            {recentActivity.length > 0 && (
                                <span className="text-xs font-medium text-muted-foreground tabular-nums">
                                    {recentActivity.length} catatan
                                </span>
                            )}
                        </div>

                        {recentActivity.length === 0 ? (
                            <EmptyState icon={Clock} title="Belum ada aktivitas" />
                        ) : (
                            <ol className="mt-4 flex flex-col">
                                {recentActivity.map((log, index) => (
                                    <li
                                        key={log.id}
                                        className={cn(
                                            'relative flex gap-3',
                                            index < recentActivity.length - 1 && 'pb-4'
                                        )}
                                    >
                                        {index < recentActivity.length - 1 && (
                                            <span
                                                aria-hidden="true"
                                                className="absolute top-7 left-[13px] h-[calc(100%-1.5rem)] w-px bg-border"
                                            />
                                        )}
                                        <span className="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-full border border-border bg-muted text-muted-foreground">
                                            <AppIcon name="clock" className="size-3.5" />
                                        </span>
                                        <div className="flex min-w-0 flex-col gap-0.5 pt-0.5">
                                            <p className="line-clamp-2 text-xs font-medium text-foreground">
                                                {log.description}
                                            </p>
                                            <p className="text-[11px] text-muted-foreground tabular-nums">
                                                {log.actor_name} · {log.time_ago}
                                            </p>
                                        </div>
                                    </li>
                                ))}
                            </ol>
                        )}
                    </motion.section>
                </div>
            </div>
        </AppLayout>
    );
}
