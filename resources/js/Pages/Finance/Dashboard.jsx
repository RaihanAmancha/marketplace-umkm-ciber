import { Link } from '@inertiajs/react';
import { motion, useReducedMotion } from 'motion/react';
import { CheckCircle2, ChevronRight, Wallet } from 'lucide-react';
import { AppIcon } from '@/components/AppIcon';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { RevenueChart } from '@/components/RevenueChart';
import { StatCard } from '@/components/StatCard';
import { StatusBadge } from '@/components/StatusBadge';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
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

export default function FinanceDashboard({
    title = 'Dashboard Keuangan',
    incomeTotal = 0,
    incomeToday = 0,
    incomeThisMonth = 0,
    paymentsWaiting = 0,
    revenuePendingTotal = 0,
    dailyIncome = [],
    recentPayments = [],
    recentTransactions = [],
}) {
    const shouldReduceMotion = useReducedMotion();
    const hasPendingPayments = paymentsWaiting > 0;

    return (
        <AppLayout title={title}>
            <motion.div {...revealProps(shouldReduceMotion, 0)}>
                <PageHeader
                    title="Ringkasan Keuangan CIBER"
                    badge={
                        <StatusBadge color={hasPendingPayments ? 'amber' : 'emerald'} pulse={hasPendingPayments}>
                            {hasPendingPayments
                                ? `${Number(paymentsWaiting).toLocaleString('id-ID')} Menunggu Verifikasi`
                                : 'Verifikasi Terkini'}
                        </StatusBadge>
                    }
                    subtitle="Seluruh transaksi dicatat otomatis oleh sistem setelah pembayaran diverifikasi."
                    actions={
                        <>
                            <Link href={route('finance.payments.index')} className="btn-primary">
                                <AppIcon name="banknotes" className="size-4" />
                                Verifikasi Pembayaran
                            </Link>
                            <Link href={route('reports.financial')} className="btn-secondary">
                                <AppIcon name="document-arrow-down" className="size-4" />
                                Laporan Keuangan
                            </Link>
                        </>
                    }
                />
            </motion.div>

            {/* Financial overview summary */}
            <motion.section {...revealProps(shouldReduceMotion, 1)} className="card m-cta-banner mb-6 p-5 sm:p-6">
                <div className="flex flex-col justify-between gap-6 lg:flex-row lg:items-center">
                    <div className="flex flex-col gap-1.5">
                        <p className="flex items-center gap-2 text-xs font-semibold text-muted-foreground">
                            <AppIcon name="wallet" className="size-4 text-primary" />
                            <span>Total Pemasukan Keseluruhan</span>
                        </p>
                        <p className="text-3xl font-bold tracking-tight text-foreground tabular-nums sm:text-4xl">
                            {rupiah(incomeTotal)}
                        </p>
                        <p className="text-xs text-muted-foreground">
                            Akumulasi pemasukan bersih yang sudah diverifikasi ke buku kas.
                        </p>
                    </div>

                    <div className="flex flex-wrap items-center gap-6 border-t border-border pt-4 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-8">
                        <div className="flex flex-col gap-1">
                            <p className="text-xs font-medium text-muted-foreground">Hari Ini</p>
                            <p className="text-xl font-bold text-foreground tabular-nums">
                                {rupiah(incomeToday)}
                            </p>
                        </div>
                        <div className="flex flex-col gap-1">
                            <p className="text-xs font-medium text-muted-foreground">Bulan Ini</p>
                            <p className="text-xl font-bold text-primary tabular-nums">
                                {rupiah(incomeThisMonth)}
                            </p>
                        </div>
                        <Link
                            href={route('finance.transactions.index')}
                            className="btn-secondary ml-auto lg:ml-2"
                        >
                            <AppIcon name="document-text" className="size-4" />
                            Buku Transaksi
                        </Link>
                    </div>
                </div>
            </motion.section>

            {/* Key Actionable Finance KPIs */}
            <div className="grid gap-4 sm:grid-cols-2">
                <motion.div {...revealProps(shouldReduceMotion, 2)}>
                    <StatCard
                        title="Pembayaran Menunggu Verifikasi"
                        value={Number(paymentsWaiting).toLocaleString('id-ID')}
                        icon="banknotes"
                        color="amber"
                        href={route('finance.payments.index')}
                        className="h-full"
                    />
                </motion.div>
                <motion.div {...revealProps(shouldReduceMotion, 3)}>
                    <StatCard
                        title="Pendapatan UMKM Belum Cair"
                        value={rupiah(revenuePendingTotal)}
                        icon="receipt-percent"
                        color="craft"
                        href={route('finance.revenues.index')}
                        className="h-full"
                    />
                </motion.div>
            </div>

            {/* Chart & Verification Queue */}
            <div className="mt-6 grid gap-6 xl:grid-cols-3">
                <motion.div {...revealProps(shouldReduceMotion, 2)} className="xl:col-span-2">
                    <RevenueChart points={dailyIncome} reportHref={route('reports.financial')} />
                </motion.div>

                <motion.section {...revealProps(shouldReduceMotion, 3)} className="card overflow-hidden">
                    <div className="flex items-center justify-between gap-3 border-b border-border px-5 py-4">
                        <div className="flex items-center gap-2">
                            <h2 className="text-sm font-bold text-foreground">Antrean Verifikasi</h2>
                            {recentPayments.length > 0 && (
                                <StatusBadge color="amber">{recentPayments.length}</StatusBadge>
                            )}
                        </div>
                        <Link
                            href={route('finance.payments.index')}
                            className="group inline-flex items-center gap-1 rounded text-xs font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            Semua
                            <ChevronRight className="m-arrow size-3.5" aria-hidden="true" />
                        </Link>
                    </div>

                    {recentPayments.length === 0 ? (
                        <EmptyState
                            icon={CheckCircle2}
                            title="Tidak ada antrean"
                            description="Semua pembayaran sudah diverifikasi."
                        />
                    ) : (
                        <ul className="divide-y divide-border">
                            {recentPayments.map((payment) => (
                                <li key={payment.id}>
                                    <Link
                                        href={payment.show_url}
                                        className="group flex items-center justify-between gap-3 px-5 py-3.5 transition-colors hover:bg-muted/50 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset"
                                    >
                                        <div className="flex min-w-0 flex-col gap-0.5">
                                            <p className="truncate font-mono text-xs font-semibold text-foreground transition-colors group-hover:text-primary">
                                                {payment.order_number}
                                            </p>
                                            <p className="truncate text-xs text-muted-foreground">
                                                {payment.user_name} ·{' '}
                                                <span className="tabular-nums">{payment.uploaded_ago}</span>
                                            </p>
                                        </div>
                                        <span className="shrink-0 text-sm font-bold text-foreground tabular-nums">
                                            {rupiah(payment.amount)}
                                        </span>
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    )}
                </motion.section>
            </div>

            {/* Recent transactions ledger */}
            <motion.section {...revealProps(shouldReduceMotion, 4)} className="card mt-6 overflow-hidden">
                <div className="flex items-center justify-between gap-3 border-b border-border px-5 py-4">
                    <h2 className="text-sm font-bold text-foreground">Transaksi Terbaru</h2>
                    <Link
                        href={route('finance.transactions.index')}
                        className="group inline-flex items-center gap-1 rounded text-xs font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    >
                        Lihat semua
                        <ChevronRight className="m-arrow size-3.5" aria-hidden="true" />
                    </Link>
                </div>

                {recentTransactions.length === 0 ? (
                    <EmptyState
                        icon={Wallet}
                        title="Belum ada transaksi"
                        description="Transaksi dibuat otomatis saat pembayaran diverifikasi."
                    />
                ) : (
                    <Table>
                        <TableHeader>
                            <TableRow className="hover:bg-transparent">
                                <TableHead className="table-th pl-5">Keterangan</TableHead>
                                <TableHead className="table-th">No. Transaksi</TableHead>
                                <TableHead className="table-th">Tanggal</TableHead>
                                <TableHead className="table-th pr-5 text-right">Nominal</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {recentTransactions.map((transaction) => {
                                const isIncome = transaction.type === 'income';

                                return (
                                    <TableRow key={transaction.id}>
                                        <TableCell className="table-td pl-5">
                                            <div className="flex items-center gap-3">
                                                <span
                                                    className={cn(
                                                        'flex size-9 shrink-0 items-center justify-center rounded-lg',
                                                        isIncome
                                                            ? 'bg-[var(--status-success-bg)] text-[var(--status-success)]'
                                                            : 'bg-[var(--status-danger-bg)] text-[var(--status-danger)]'
                                                    )}
                                                >
                                                    <AppIcon
                                                        name={isIncome ? 'arrow-down-tray' : 'arrow-up-tray'}
                                                        className="size-4.5"
                                                    />
                                                </span>
                                                <span className="max-w-xs truncate font-semibold text-foreground sm:max-w-md">
                                                    {transaction.description}
                                                </span>
                                            </div>
                                        </TableCell>
                                        <TableCell className="table-td font-mono text-xs text-muted-foreground">
                                            {transaction.transaction_number}
                                        </TableCell>
                                        <TableCell className="table-td text-xs text-muted-foreground tabular-nums">
                                            {transaction.date_formatted}
                                        </TableCell>
                                        <TableCell
                                            className={cn(
                                                'table-td pr-5 text-right font-bold tabular-nums',
                                                isIncome
                                                    ? 'text-[var(--status-success)]'
                                                    : 'text-[var(--status-danger)]'
                                            )}
                                        >
                                            {isIncome ? '+' : '-'}
                                            {rupiah(transaction.amount)}
                                        </TableCell>
                                    </TableRow>
                                );
                            })}
                        </TableBody>
                    </Table>
                )}
            </motion.section>
        </AppLayout>
    );
}
