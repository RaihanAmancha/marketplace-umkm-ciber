import { useState } from 'react';
import { router } from '@inertiajs/react';
import { Percent, RotateCcw } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { MotionModal } from '@/components/MotionModal';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatCard } from '@/components/StatCard';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

export default function RevenuesIndex({
    title = 'Pendapatan UMKM',
    revenues,
    pendingTotal = 0,
    settledTotal = 0,
    statuses = [],
    activeStatus = '',
}) {
    const [settleTarget, setSettleTarget] = useState(null);
    const [settling, setSettling] = useState(false);
    const items = revenues?.data ?? [];
    const hasActiveFilters = Boolean(activeStatus);

    const handleStatusChange = (event) => {
        const value = event.target.value;
        router.get(route('finance.revenues.index'), value ? { status: value } : {}, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const handleReset = () => {
        router.get(
            route('finance.revenues.index'),
            {},
            { preserveState: true, preserveScroll: true, replace: true }
        );
    };

    const handleSettleConfirm = () => {
        if (!settleTarget) return;
        setSettling(true);
        router.post(
            route('finance.revenues.settle', settleTarget.id),
            {},
            {
                preserveScroll: true,
                onFinish: () => {
                    setSettling(false);
                    setSettleTarget(null);
                },
            }
        );
    };

    return (
        <AppLayout title={title}>
            <PageHeader
                title="Pencairan Pendapatan UMKM"
                subtitle="Kelola bagi hasil bersih pelaku UMKM setelah biaya platform dan catat status pencairan."
                breadcrumbs={[
                    { label: 'Keuangan', href: route('finance.dashboard') },
                    { label: 'Pendapatan UMKM' },
                ]}
            />

            <div className="mb-6 grid gap-4 sm:grid-cols-2">
                <StatCard
                    title="Belum Dicairkan"
                    value={rupiah(pendingTotal)}
                    icon="clock"
                    color="amber"
                />
                <StatCard
                    title="Sudah Dicairkan"
                    value={rupiah(settledTotal)}
                    icon="check-badge"
                    color="emerald"
                />
            </div>

            <div className="card mb-5 flex flex-wrap items-center gap-2.5 p-3.5">
                <select
                    id="status"
                    name="status"
                    value={activeStatus}
                    onChange={handleStatusChange}
                    aria-label="Filter status pendapatan"
                    className="form-input !min-h-10 !w-auto !py-2"
                >
                    <option value="">Semua Status</option>
                    {statuses.map((status) => (
                        <option key={status.value} value={status.value}>
                            {status.label}
                        </option>
                    ))}
                </select>
                {hasActiveFilters && (
                    <Button type="button" variant="ghost" size="lg" onClick={handleReset}>
                        <RotateCcw data-icon="inline-start" aria-hidden="true" />
                        Reset
                    </Button>
                )}
            </div>

            <div className="card overflow-hidden">
                {items.length === 0 ? (
                    <EmptyState
                        icon={Percent}
                        title="Belum ada pendapatan UMKM"
                        description="Pendapatan dibuat otomatis saat pembayaran pesanan diverifikasi."
                    >
                        {hasActiveFilters && (
                            <Button type="button" variant="outline" onClick={handleReset}>
                                Reset Filter
                            </Button>
                        )}
                    </EmptyState>
                ) : (
                    <>
                        <div className="overflow-x-auto">
                            <table className="min-w-full divide-y divide-border">
                                <thead className="bg-muted/60">
                                    <tr>
                                        <th className="table-th">UMKM</th>
                                        <th className="table-th">Pesanan</th>
                                        <th className="table-th text-right">Kotor</th>
                                        <th className="table-th text-right">Biaya Platform</th>
                                        <th className="table-th text-right">Bersih</th>
                                        <th className="table-th">Status</th>
                                        <th className="table-th text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((revenue) => (
                                        <tr
                                            key={revenue.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td font-semibold text-foreground">
                                                {revenue.umkm_name}
                                            </td>
                                            <td className="table-td font-mono text-xs text-muted-foreground">
                                                {revenue.order_number}
                                            </td>
                                            <td className="table-td text-right text-foreground/85 tabular-nums">
                                                {rupiah(revenue.gross_amount)}
                                            </td>
                                            <td className="table-td text-right text-[var(--status-danger)] tabular-nums">
                                                -{rupiah(revenue.platform_fee)}
                                            </td>
                                            <td className="table-td text-right font-bold text-foreground tabular-nums">
                                                {rupiah(revenue.net_amount)}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color={revenue.status.color}>
                                                    {revenue.status.label}
                                                </StatusBadge>
                                            </td>
                                            <td className="table-td text-right">
                                                {revenue.is_pending ? (
                                                    <button
                                                        type="button"
                                                        onClick={() => setSettleTarget(revenue)}
                                                        className="btn-primary !px-3 !py-1.5 text-xs"
                                                    >
                                                        Cairkan
                                                    </button>
                                                ) : (
                                                    <span className="text-xs text-muted-foreground tabular-nums">
                                                        {revenue.settled_at_formatted}
                                                    </span>
                                                )}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {revenues?.links?.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={revenues.links} />
                            </div>
                        )}
                    </>
                )}
            </div>

            <MotionModal
                open={settleTarget !== null}
                onOpenChange={(open) => !open && setSettleTarget(null)}
                title="Cairkan Pendapatan UMKM"
                description={
                    <>
                        Tandai pendapatan sebesar{' '}
                        <span className="font-semibold text-foreground tabular-nums">
                            {settleTarget ? rupiah(settleTarget.net_amount) : ''}
                        </span>{' '}
                        untuk <span className="font-semibold text-foreground">{settleTarget?.umkm_name}</span>{' '}
                        sudah dicairkan ke UMKM?
                    </>
                }
                footer={
                    <>
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => setSettleTarget(null)}
                            disabled={settling}
                        >
                            Batal
                        </Button>
                        <button
                            type="button"
                            onClick={handleSettleConfirm}
                            disabled={settling}
                            className="btn-primary"
                        >
                            Ya, Cairkan
                        </button>
                    </>
                }
            />
        </AppLayout>
    );
}
