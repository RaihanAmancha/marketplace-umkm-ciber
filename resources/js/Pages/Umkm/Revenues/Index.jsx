import { Banknote } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatCard } from '@/components/StatCard';
import { StatusBadge } from '@/components/StatusBadge';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

export default function UmkmRevenuesIndex({
    title = 'Pendapatan',
    revenues,
    pendingTotal = 0,
    settledTotal = 0,
}) {
    const items = revenues?.data ?? [];

    return (
        <AppLayout title={title}>
            <PageHeader
                title="Pendapatan & Pencairan"
                subtitle="Rincian pendapatan kotor, potongan biaya platform, dan saldo bersih yang siap dicairkan."
                breadcrumbs={[
                    { label: 'Toko UMKM', href: route('umkm.dashboard') },
                    { label: 'Pendapatan' },
                ]}
            />

            <div className="mb-6 grid gap-4 sm:grid-cols-2">
                <StatCard title="Belum Dicairkan" value={rupiah(pendingTotal)} icon="clock" color="amber" />
                <StatCard
                    title="Sudah Dicairkan"
                    value={rupiah(settledTotal)}
                    icon="check-badge"
                    color="emerald"
                />
            </div>

            <div className="card overflow-hidden">
                {items.length === 0 ? (
                    <EmptyState
                        icon={Banknote}
                        title="Belum ada pendapatan"
                        description="Pendapatan dari penjualan terverifikasi akan tercatat otomatis di sini."
                    />
                ) : (
                    <>
                        <div className="overflow-x-auto">
                            <table className="min-w-full divide-y divide-border">
                                <thead className="bg-muted/60">
                                    <tr>
                                        <th className="table-th">No. Pesanan</th>
                                        <th className="table-th">Tanggal</th>
                                        <th className="table-th text-right">Penjualan Kotor</th>
                                        <th className="table-th text-right">Biaya Platform</th>
                                        <th className="table-th text-right">Pendapatan Bersih</th>
                                        <th className="table-th">Status</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((revenue) => (
                                        <tr
                                            key={revenue.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td font-mono text-xs font-semibold text-foreground">
                                                {revenue.order_number}
                                            </td>
                                            <td className="table-td text-muted-foreground tabular-nums">
                                                {revenue.created_at_formatted}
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
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {revenues?.links && revenues.links.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={revenues.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
