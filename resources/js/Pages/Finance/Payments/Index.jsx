import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { Banknote, RotateCcw, Search } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

function buildPaymentParams(q, status) {
    const params = {};
    if (q) params.q = q;
    if (status) params.status = status;
    return params;
}

export default function PaymentsIndex({
    title = 'Verifikasi Pembayaran',
    payments,
    statuses = [],
    activeStatus = 'waiting_verification',
    search = '',
}) {
    const [searchInput, setSearchInput] = useState(search);
    const items = payments?.data ?? [];
    const hasActiveSearch = Boolean(searchInput.trim() || search);

    const applyFilters = (nextSearch, nextStatus) => {
        router.get(route('finance.payments.index'), buildPaymentParams(nextSearch, nextStatus), {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const handleSubmit = (event) => {
        event.preventDefault();
        applyFilters(searchInput.trim(), activeStatus);
    };

    const handleStatusChange = (event) => {
        applyFilters(searchInput.trim(), event.target.value);
    };

    const handleReset = () => {
        setSearchInput('');
        applyFilters('', 'waiting_verification');
    };

    return (
        <AppLayout title={title}>
            <PageHeader
                title="Verifikasi Pembayaran QRIS"
                subtitle="Periksa bukti transfer pelanggan untuk menerbitkan kwitansi dan meneruskan pesanan ke Distribution Center."
                breadcrumbs={[
                    { label: 'Keuangan', href: route('finance.dashboard') },
                    { label: 'Verifikasi Pembayaran' },
                ]}
            />

            <form
                onSubmit={handleSubmit}
                className="card mb-5 flex flex-wrap items-center gap-2.5 p-3.5"
            >
                <div className="relative min-w-56 flex-1 sm:max-w-sm">
                    <Search
                        className="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted-foreground"
                        aria-hidden="true"
                    />
                    <input
                        type="search"
                        name="q"
                        value={searchInput}
                        onChange={(e) => setSearchInput(e.target.value)}
                        placeholder="Cari no. pembayaran, pesanan, atau pelanggan..."
                        aria-label="Cari pembayaran"
                        className="form-input !min-h-10 !py-2 !pl-10"
                    />
                </div>
                <select
                    id="status"
                    name="status"
                    value={activeStatus}
                    onChange={handleStatusChange}
                    aria-label="Filter status pembayaran"
                    className="form-input !min-h-10 !w-auto !py-2"
                >
                    {statuses.map((status) => (
                        <option key={status.value} value={status.value}>
                            {status.label}
                        </option>
                    ))}
                </select>
                <Button type="submit" variant="secondary" size="lg">
                    Cari
                </Button>
                {hasActiveSearch && (
                    <Button type="button" variant="ghost" size="lg" onClick={handleReset}>
                        <RotateCcw data-icon="inline-start" aria-hidden="true" />
                        Reset
                    </Button>
                )}
            </form>

            <div className="card overflow-hidden">
                {items.length === 0 ? (
                    <EmptyState
                        icon={Banknote}
                        title="Tidak ada pembayaran"
                        description="Pembayaran dengan status ini tidak ditemukan."
                    >
                        {hasActiveSearch && (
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
                                        <th className="table-th">No. Pembayaran</th>
                                        <th className="table-th">Pesanan</th>
                                        <th className="table-th">Pelanggan</th>
                                        <th className="table-th">Metode</th>
                                        <th className="table-th text-right">Nominal</th>
                                        <th className="table-th">Status</th>
                                        <th className="table-th text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((payment) => (
                                        <tr
                                            key={payment.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td font-mono text-xs font-semibold text-foreground">
                                                {payment.payment_number}
                                            </td>
                                            <td className="table-td font-mono text-xs text-muted-foreground">
                                                {payment.order_number}
                                            </td>
                                            <td className="table-td font-medium text-foreground">
                                                {payment.customer_name}
                                            </td>
                                            <td className="table-td text-muted-foreground">
                                                {payment.method.label}
                                            </td>
                                            <td className="table-td text-right font-bold text-foreground tabular-nums">
                                                {rupiah(payment.amount)}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color={payment.status.color}>
                                                    {payment.status.label}
                                                </StatusBadge>
                                            </td>
                                            <td className="table-td text-right">
                                                <Link
                                                    href={route('finance.payments.show', payment.id)}
                                                    className="btn-primary !px-3 !py-1.5 text-xs"
                                                >
                                                    Periksa
                                                </Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {payments?.links?.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={payments.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
