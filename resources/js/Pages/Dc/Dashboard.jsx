import { Link } from '@inertiajs/react';
import { motion, useReducedMotion } from 'motion/react';
import { CalendarDays, CheckCircle2, ChevronRight } from 'lucide-react';
import { AppIcon } from '@/components/AppIcon';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { StatCard } from '@/components/StatCard';
import { StatusBadge } from '@/components/StatusBadge';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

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

export default function DcDashboard({
    title = 'Dashboard Distribution Center',
    todayLabel,
    totalInventory = 0,
    awaitingDelivery = 0,
    ordersProcessing = 0,
    incomingToday = 0,
    outgoingToday = 0,
    lowStock = [],
    upcomingSchedules = [],
}) {
    const shouldReduceMotion = useReducedMotion();
    const hasActiveQueue = awaitingDelivery > 0 || ordersProcessing > 0;

    const stats = [
        {
            title: 'Total Stok Gudang',
            value: Number(totalInventory).toLocaleString('id-ID'),
            icon: 'archive-box',
            color: 'cobalt',
            href: route('dc.inventories.index'),
        },
        {
            title: 'Produk Menunggu Diterima',
            value: Number(awaitingDelivery).toLocaleString('id-ID'),
            icon: 'inbox-arrow-down',
            color: 'amber',
            href: route('dc.incoming.create'),
        },
        {
            title: 'Pesanan Perlu Diproses',
            value: Number(ordersProcessing).toLocaleString('id-ID'),
            icon: 'shopping-bag',
            color: 'craft',
            href: route('dc.orders.index'),
        },
        {
            title: 'Aktivitas Hari Ini',
            value: `${Number(incomingToday).toLocaleString('id-ID')} / ${Number(outgoingToday).toLocaleString('id-ID')}`,
            trend: 'Barang masuk / barang keluar',
            icon: 'arrow-path',
            color: 'emerald',
            href: route('dc.stock-movements.index'),
        },
    ];

    const shortcuts = [
        {
            href: route('dc.incoming.create'),
            icon: 'inbox-arrow-down',
            title: 'Terima Barang Masuk',
            desc: 'Catat barang titipan UMKM ke gudang DC',
        },
        {
            href: route('dc.outgoing.create'),
            icon: 'arrow-up-tray',
            title: 'Rilis Barang Keluar',
            desc: 'Keluarkan stok pesanan atau retur',
        },
        {
            href: route('dc.schedules.create'),
            icon: 'calendar-days',
            title: 'Buat Jadwal Distribusi',
            desc: 'Atur armada & rute pengiriman pesanan',
        },
    ];

    return (
        <AppLayout title={title}>
            <motion.div {...revealProps(shouldReduceMotion, 0)}>
                <PageHeader
                    title="Operasional Distribution Center"
                    badge={
                        <div className="flex flex-wrap items-center gap-2">
                            {todayLabel && (
                                <span className="inline-flex items-center gap-1.5 rounded-full border border-border bg-muted/60 px-2.5 py-0.5 text-xs font-medium text-muted-foreground tabular-nums">
                                    <AppIcon name="calendar-days" className="size-3.5" />
                                    {todayLabel}
                                </span>
                            )}
                            <StatusBadge color={hasActiveQueue ? 'amber' : 'emerald'} pulse={hasActiveQueue}>
                                {hasActiveQueue ? 'Antrean Aktif' : 'Terkendali'}
                            </StatusBadge>
                        </div>
                    }
                    subtitle={
                        hasActiveQueue ? (
                            <>
                                Terdapat{' '}
                                <span className="font-semibold text-foreground tabular-nums">
                                    {Number(awaitingDelivery).toLocaleString('id-ID')} produk
                                </span>{' '}
                                menunggu diterima dan{' '}
                                <span className="font-semibold text-foreground tabular-nums">
                                    {Number(ordersProcessing).toLocaleString('id-ID')} pesanan
                                </span>{' '}
                                perlu diproses.
                            </>
                        ) : (
                            'Seluruh antrean penerimaan dan pengiriman DC saat ini dalam kondisi terkendali.'
                        )
                    }
                    actions={
                        <>
                            <Link href={route('dc.incoming.create')} className="btn-primary">
                                <AppIcon name="inbox-arrow-down" className="size-4" />
                                Terima Barang Masuk
                            </Link>
                            <Link href={route('dc.outgoing.create')} className="btn-secondary">
                                <AppIcon name="arrow-up-tray" className="size-4" />
                                Rilis Barang Keluar
                            </Link>
                        </>
                    }
                />
            </motion.div>

            {/* KPI Strip */}
            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                {stats.map((stat, index) => (
                    <motion.div key={stat.title} {...revealProps(shouldReduceMotion, index + 1)}>
                        <StatCard
                            title={stat.title}
                            value={stat.value}
                            trend={stat.trend}
                            icon={stat.icon}
                            color={stat.color}
                            href={stat.href}
                            className="h-full"
                        />
                    </motion.div>
                ))}
            </div>

            {/* Operational Queues */}
            <div className="mt-6 grid gap-6 lg:grid-cols-12">
                {/* Low stock alert panel */}
                <motion.section {...revealProps(shouldReduceMotion, 2)} className="card overflow-hidden lg:col-span-6">
                    <div className="flex items-center justify-between gap-3 border-b border-border px-5 py-4">
                        <div className="flex items-center gap-2.5">
                            <span className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[var(--status-danger-bg)] text-[var(--status-danger)]">
                                <AppIcon name="exclamation-triangle" className="size-4" />
                            </span>
                            <div className="flex flex-col gap-0.5">
                                <h3 className="text-sm font-bold text-foreground">Peringatan Stok Menipis</h3>
                                <p className="text-xs text-muted-foreground">Item di bawah batas aman gudang</p>
                            </div>
                        </div>
                        <Link
                            href={route('dc.inventories.index', { low_stock: 1 })}
                            className="group inline-flex shrink-0 items-center gap-1 rounded text-xs font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            Lihat semua
                            <ChevronRight className="m-arrow size-3.5" aria-hidden="true" />
                        </Link>
                    </div>

                    {lowStock.length === 0 ? (
                        <EmptyState
                            icon={CheckCircle2}
                            title="Stok aman"
                            description="Tidak ada item di bawah batas stok minimum saat ini."
                        />
                    ) : (
                        <ul className="divide-y divide-border">
                            {lowStock.map((inventory) => (
                                <li
                                    key={inventory.id}
                                    className="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-muted/50"
                                >
                                    <div className="flex min-w-0 flex-1 flex-col gap-0.5">
                                        <p className="truncate text-sm font-semibold text-foreground">
                                            {inventory.product_name}
                                        </p>
                                        <p className="truncate text-xs text-muted-foreground">
                                            {inventory.warehouse_name}
                                            {inventory.product_sku && (
                                                <>
                                                    <span className="mx-1">·</span>
                                                    <span className="font-mono">{inventory.product_sku}</span>
                                                </>
                                            )}
                                        </p>
                                    </div>
                                    <div className="flex shrink-0 items-center gap-2.5">
                                        <StatusBadge color="red">
                                            {Number(inventory.quantity).toLocaleString('id-ID')} tersisa
                                        </StatusBadge>
                                        <Link
                                            href={inventory.adjust_url}
                                            className="btn-secondary min-h-9 px-2.5 py-1 text-xs"
                                        >
                                            Sesuaikan
                                        </Link>
                                    </div>
                                </li>
                            ))}
                        </ul>
                    )}
                </motion.section>

                {/* Upcoming distribution schedules */}
                <motion.section {...revealProps(shouldReduceMotion, 3)} className="card overflow-hidden lg:col-span-6">
                    <div className="flex items-center justify-between gap-3 border-b border-border px-5 py-4">
                        <div className="flex items-center gap-2.5">
                            <span className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-accent text-accent-foreground">
                                <AppIcon name="calendar-days" className="size-4" />
                            </span>
                            <div className="flex flex-col gap-0.5">
                                <h3 className="text-sm font-bold text-foreground">Jadwal Distribusi Terdekat</h3>
                                <p className="text-xs text-muted-foreground">Rencana pengiriman terjadwal dari DC</p>
                            </div>
                        </div>
                        <Link
                            href={route('dc.schedules.index')}
                            className="group inline-flex shrink-0 items-center gap-1 rounded text-xs font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            Lihat semua
                            <ChevronRight className="m-arrow size-3.5" aria-hidden="true" />
                        </Link>
                    </div>

                    {upcomingSchedules.length === 0 ? (
                        <EmptyState
                            icon={CalendarDays}
                            title="Belum ada jadwal distribusi"
                            description="Buat jadwal pengiriman untuk mengatur armada distribusi."
                        >
                            <Link href={route('dc.schedules.create')} className="btn-primary">
                                Buat Jadwal
                            </Link>
                        </EmptyState>
                    ) : (
                        <ul className="divide-y divide-border">
                            {upcomingSchedules.map((schedule) => (
                                <li key={schedule.id}>
                                    <Link
                                        href={schedule.show_url}
                                        className="group flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-muted/50 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset"
                                    >
                                        <div className="flex min-w-0 flex-1 flex-col gap-0.5">
                                            <p className="truncate text-sm font-semibold text-foreground transition-colors group-hover:text-primary">
                                                {schedule.title}
                                            </p>
                                            <p className="truncate text-xs text-muted-foreground">
                                                {schedule.destination}
                                                {schedule.warehouse_name && (
                                                    <>
                                                        <span className="mx-1">·</span>
                                                        {schedule.warehouse_name}
                                                    </>
                                                )}
                                            </p>
                                        </div>
                                        <div className="flex shrink-0 items-center gap-2 text-right">
                                            <span className="rounded-md border border-border bg-muted/60 px-2.5 py-1 text-xs font-medium text-foreground tabular-nums">
                                                {schedule.scheduled_date_formatted}
                                            </span>
                                            <ChevronRight
                                                className="m-arrow size-4 text-muted-foreground"
                                                aria-hidden="true"
                                            />
                                        </div>
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    )}
                </motion.section>
            </div>

            {/* Quick workflow shortcuts */}
            <motion.section
                aria-label="Pintasan alur kerja gudang"
                {...revealProps(shouldReduceMotion, 4)}
                className="mt-6 grid gap-4 sm:grid-cols-3"
            >
                {shortcuts.map((shortcut) => (
                    <Link
                        key={shortcut.title}
                        href={shortcut.href}
                        className="card card-hover group flex min-h-14 items-center gap-3.5 p-4 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    >
                        <span className="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent text-accent-foreground transition-colors duration-150 group-hover:bg-primary group-hover:text-primary-foreground">
                            <AppIcon name={shortcut.icon} className="size-5" />
                        </span>
                        <div className="flex min-w-0 flex-1 flex-col gap-0.5">
                            <p className="truncate text-sm font-semibold text-foreground">{shortcut.title}</p>
                            <p className="truncate text-xs text-muted-foreground">{shortcut.desc}</p>
                        </div>
                        <ChevronRight className="m-arrow size-4 shrink-0 text-muted-foreground" aria-hidden="true" />
                    </Link>
                ))}
            </motion.section>
        </AppLayout>
    );
}
