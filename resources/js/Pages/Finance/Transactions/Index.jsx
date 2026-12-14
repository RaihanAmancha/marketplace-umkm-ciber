import { useState } from 'react';
import { router } from '@inertiajs/react';
import { RotateCcw, Wallet } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { FormField } from '@/components/FormField';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatCard } from '@/components/StatCard';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { cn, route, rupiah } from '@/lib/utils';

function buildTransactionParams(dari, sampai, type) {
    const params = {};
    if (dari) params.dari = dari;
    if (sampai) params.sampai = sampai;
    if (type) params.type = type;
    return params;
}

export default function TransactionsIndex({
    title = 'Transaksi Keuangan',
    transactions,
    totalIncome = 0,
    totalExpense = 0,
    types = [],
    activeType = '',
    from = '',
    until = '',
}) {
    const [dari, setDari] = useState(from);
    const [sampai, setSampai] = useState(until);
    const [type, setType] = useState(activeType);
    const items = transactions?.data ?? [];
    const hasActiveFilters = Boolean(dari || sampai || type || from || until || activeType);

    const applyFilters = (nextDari, nextSampai, nextType) => {
        router.get(
            route('finance.transactions.index'),
            buildTransactionParams(nextDari, nextSampai, nextType),
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            }
        );
    };

    const handleSubmit = (event) => {
        event.preventDefault();
        applyFilters(dari, sampai, type);
    };

    const handleReset = () => {
        setDari('');
        setSampai('');
        setType('');
        applyFilters('', '', '');
    };

    return (
        <AppLayout title={title}>
            <PageHeader
                title="Buku Besar Transaksi"
                subtitle="Arus pemasukan penjualan dan pengeluaran operasional yang tercatat otomatis oleh sistem."
                breadcrumbs={[
                    { label: 'Keuangan', href: route('finance.dashboard') },
                    { label: 'Transaksi' },
                ]}
            />

            <div className="mb-6 grid gap-4 sm:grid-cols-2">
                <StatCard
                    title="Total Pemasukan (periode)"
                    value={rupiah(totalIncome)}
                    icon="arrow-down-tray"
                    color="emerald"
                />
                <StatCard
                    title="Total Pengeluaran (periode)"
                    value={rupiah(totalExpense)}
                    icon="arrow-up-tray"
                    color="red"
                />
            </div>

            <form
                onSubmit={handleSubmit}
                className="card mb-5 flex flex-wrap items-end gap-2.5 p-3.5"
            >
                <FormField
                    label="Dari Tanggal"
                    name="dari"
                    type="date"
                    value={dari}
                    onChange={(e) => setDari(e.target.value)}
                    className="!w-auto !py-2"
                />
                <FormField
                    label="Sampai Tanggal"
                    name="sampai"
                    type="date"
                    value={sampai}
                    onChange={(e) => setSampai(e.target.value)}
                    className="!w-auto !py-2"
                />
                <FormField label="Jenis" name="type">
                    <select
                        id="type"
                        name="type"
                        value={type}
                        onChange={(e) => setType(e.target.value)}
                        className="form-input !min-h-10 !w-auto !py-2"
                    >
                        <option value="">Semua Jenis</option>
                        {types.map((item) => (
                            <option key={item.value} value={item.value}>
                                {item.label}
                            </option>
                        ))}
                    </select>
                </FormField>
                <Button type="submit" variant="secondary" size="lg">
                    Terapkan
                </Button>
                {hasActiveFilters && (
                    <Button type="button" variant="ghost" size="lg" onClick={handleReset}>
                        <RotateCcw data-icon="inline-start" aria-hidden="true" />
                        Reset
                    </Button>
                )}
            </form>

            <div className="card overflow-hidden">
                {items.length === 0 ? (
                    <EmptyState
                        icon={Wallet}
                        title="Belum ada transaksi"
                        description={
                            hasActiveFilters
                                ? 'Tidak ditemukan transaksi pada rentang filter ini.'
                                : 'Transaksi dibuat otomatis oleh sistem saat pembayaran diverifikasi.'
                        }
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
                                        <th className="table-th">No. Transaksi</th>
                                        <th className="table-th">Tanggal</th>
                                        <th className="table-th">Jenis</th>
                                        <th className="table-th">Deskripsi</th>
                                        <th className="table-th text-right">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((transaction) => {
                                        const isIncome = transaction.type.value === 'income';

                                        return (
                                            <tr
                                                key={transaction.id}
                                                className="transition-colors duration-150 hover:bg-muted/45"
                                            >
                                                <td className="table-td font-mono text-xs font-semibold text-foreground">
                                                    {transaction.transaction_number}
                                                </td>
                                                <td className="table-td text-muted-foreground tabular-nums">
                                                    {transaction.transaction_date_formatted}
                                                </td>
                                                <td className="table-td">
                                                    <StatusBadge color={transaction.type.color}>
                                                        {transaction.type.label}
                                                    </StatusBadge>
                                                </td>
                                                <td className="table-td max-w-sm">
                                                    <p className="line-clamp-1 text-foreground/85">
                                                        {transaction.description}
                                                    </p>
                                                </td>
                                                <td
                                                    className={cn(
                                                        'table-td text-right font-bold tabular-nums',
                                                        isIncome
                                                            ? 'text-[var(--status-success)]'
                                                            : 'text-[var(--status-danger)]'
                                                    )}
                                                >
                                                    {isIncome ? '+' : '-'}
                                                    {rupiah(transaction.amount)}
                                                </td>
                                            </tr>
                                        );
                                    })}
                                </tbody>
                            </table>
                        </div>
                        {transactions?.links?.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={transactions.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
