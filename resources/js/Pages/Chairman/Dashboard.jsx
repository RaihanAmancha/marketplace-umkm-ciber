import { Link } from '@inertiajs/react';
import { motion, useReducedMotion } from 'motion/react';
import { ChevronRight, Star } from 'lucide-react';
import { AppIcon } from '@/components/AppIcon';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { RevenueChart } from '@/components/RevenueChart';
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

export default function ChairmanDashboard({
    title = 'Dashboard Ketua',
    todayLabel,
    umkmTotal = 0,
    productsPublished = 0,
    salesThisMonth = 0,
    ordersCompleted = 0,
    incomeTotal = 0,
    dailyIncome = [],
    topUmkm = [],
}) {
    const shouldReduceMotion = useReducedMotion();
    const maxTop = Math.max(1, ...topUmkm.map((row) => Number(row.total_net || 0)));

    const stats = [
        {
            title: 'UMKM Aktif',
            value: Number(umkmTotal).toLocaleString('id-ID'),
            icon: 'building-storefront',
            color: 'craft',
        },
        {
            title: 'Produk Dipublikasikan',
            value: Number(productsPublished).toLocaleString('id-ID'),
            icon: 'cube',
            color: 'cobalt',
        },
        {
            title: 'Penjualan Bulan Ini',
            value: rupiah(salesThisMonth),
            icon: 'shopping-bag',
            color: 'emerald',
        },
        {
            title: 'Pesanan Selesai',
            value: Number(ordersCompleted).toLocaleString('id-ID'),
            icon: 'check-badge',
            color: 'emerald',
        },
    ];

    return (
        <AppLayout title={title}>
            <motion.div {...revealProps(shouldReduceMotion, 0)}>
                <PageHeader
                    title="Ringkasan Eksekutif CIBER"
                    badge={
                        <div className="flex flex-wrap items-center gap-2">
                            {todayLabel && (
                                <span className="inline-flex items-center gap-1.5 rounded-full border border-border bg-muted/60 px-2.5 py-0.5 text-xs font-medium text-muted-foreground tabular-nums">
                                    <AppIcon name="calendar-days" className="size-3.5" />
                                    {todayLabel}
                                </span>
                            )}
                            <StatusBadge color="cobalt">Ketua Pengurus</StatusBadge>
                        </div>
                    }
                    subtitle={
                        <>
                            Total pemasukan kumulatif tercatat sebesar{' '}
                            <span className="font-semibold text-foreground tabular-nums">
                                {rupiah(incomeTotal)}
                            </span>
                            .
                        </>
                    }
                    actions={
                        <Link href={route('reports.index')} className="btn-primary">
                            <AppIcon name="chart-bar" className="size-4" />
                            Buka Pusat Laporan
                        </Link>
                    }
                />
            </motion.div>

            {/* Executive KPI Strip */}
            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                {stats.map((stat, index) => (
                    <motion.div key={stat.title} {...revealProps(shouldReduceMotion, index + 1)}>
                        <StatCard
                            title={stat.title}
                            value={stat.value}
                            icon={stat.icon}
                            color={stat.color}
                            className="h-full"
                        />
                    </motion.div>
                ))}
            </div>

            {/* Revenue & Top UMKM Leaderboard */}
            <div className="mt-6 grid gap-6 lg:grid-cols-2">
                <motion.div {...revealProps(shouldReduceMotion, 2)}>
                    <RevenueChart points={dailyIncome} reportHref={route('reports.financial')} />
                </motion.div>

                <motion.section {...revealProps(shouldReduceMotion, 3)} className="card overflow-hidden">
                    <div className="flex items-center justify-between gap-3 border-b border-border px-5 py-4">
                        <div className="flex flex-col gap-0.5">
                            <h2 className="text-base font-bold text-foreground">
                                UMKM dengan Pendapatan Tertinggi
                            </h2>
                            <p className="text-xs text-muted-foreground">
                                Peringkat kontribusi penjualan bersih terverifikasi
                            </p>
                        </div>
                        <Link
                            href={route('reports.umkm')}
                            className="group inline-flex shrink-0 items-center gap-1 rounded text-xs font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            Laporan UMKM
                            <ChevronRight className="m-arrow size-3.5" aria-hidden="true" />
                        </Link>
                    </div>

                    {topUmkm.length === 0 ? (
                        <EmptyState
                            icon={Star}
                            title="Belum ada data"
                            description="Peringkat UMKM akan tampil setelah terdapat pendapatan penjualan."
                        />
                    ) : (
                        <ul className="divide-y divide-border">
                            {topUmkm.map((row, index) => {
                                const widthPct = Math.min(
                                    100,
                                    Math.round((Number(row.total_net || 0) / maxTop) * 100)
                                );
                                const rankBadgeClass =
                                    index === 0
                                        ? 'bg-primary text-primary-foreground'
                                        : index < 3
                                          ? 'bg-[var(--craft-subtle)] text-[var(--craft-subtle-foreground)]'
                                          : 'bg-muted text-muted-foreground';

                                return (
                                    <li key={row.umkm_profile_id ?? index} className="px-5 py-3.5">
                                        <div className="flex items-center gap-3">
                                            <span
                                                className={cn(
                                                    'flex size-7 shrink-0 items-center justify-center rounded-md text-xs font-bold tabular-nums',
                                                    rankBadgeClass
                                                )}
                                            >
                                                {index + 1}
                                            </span>
                                            <div className="flex min-w-0 flex-1 flex-col gap-2">
                                                <div className="flex items-center justify-between gap-2">
                                                    <p className="truncate text-sm font-semibold text-foreground">
                                                        {row.business_name}
                                                    </p>
                                                    <span className="shrink-0 text-sm font-bold text-foreground tabular-nums">
                                                        {rupiah(row.total_net)}
                                                    </span>
                                                </div>
                                                <div className="h-1.5 w-full overflow-hidden rounded-full bg-muted">
                                                    <motion.div
                                                        initial={shouldReduceMotion ? false : { scaleX: 0 }}
                                                        animate={{ scaleX: 1 }}
                                                        transition={
                                                            shouldReduceMotion
                                                                ? { duration: 0 }
                                                                : {
                                                                      duration: 0.35,
                                                                      delay: Math.min(index * 0.04, 0.16),
                                                                      ease: EASE_OUT,
                                                                  }
                                                        }
                                                        className={cn(
                                                            'h-full rounded-full',
                                                            index === 0 ? 'bg-primary' : 'bg-primary/70'
                                                        )}
                                                        style={{
                                                            width: `${widthPct}%`,
                                                            transformOrigin: 'left',
                                                        }}
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                );
                            })}
                        </ul>
                    )}
                </motion.section>
            </div>

            {/* Report Center Callout */}
            <motion.section {...revealProps(shouldReduceMotion, 4)} className="card m-cta-banner mt-6 p-5 sm:p-6">
                <div className="flex flex-wrap items-center justify-between gap-4">
                    <div className="flex flex-col gap-1">
                        <h2 className="text-base font-bold text-foreground">Laporan Lengkap</h2>
                        <p className="prose-measure text-sm text-muted-foreground">
                            Akses seluruh laporan penjualan, keuangan, gudang, distribusi, verifikasi, dan UMKM dengan
                            ekspor Excel &amp; PDF.
                        </p>
                    </div>
                    <Link href={route('reports.index')} className="btn-secondary">
                        <AppIcon name="document-arrow-down" className="size-4" />
                        Buka Laporan
                    </Link>
                </div>
            </motion.section>
        </AppLayout>
    );
}
