import { useState } from 'react';
import { router } from '@inertiajs/react';
import { FileDown, FileText, RotateCcw, Search } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

function buildInvoiceParams(q, status) {
    const params = {};
    if (q) params.q = q;
    if (status) params.status = status;
    return params;
}

export default function InvoicesIndex({
    title = 'Invoice',
    invoices,
    statuses = [],
    activeStatus = '',
    search = '',
}) {
    const [searchInput, setSearchInput] = useState(search);
    const items = invoices?.data ?? [];
    const hasActiveFilters = Boolean(searchInput.trim() || activeStatus || search);

    const applyFilters = (nextSearch, nextStatus) => {
        router.get(route('finance.invoices.index'), buildInvoiceParams(nextSearch, nextStatus), {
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
        applyFilters('', '');
    };

    return (
        <AppLayout title={title}>
            <PageHeader
                title="Daftar Invoice"
                subtitle="Pantau status pelunasan dan tenggat waktu seluruh tagihan pesanan pelanggan."
                breadcrumbs={[
                    { label: 'Keuangan', href: route('finance.dashboard') },
                    { label: 'Invoice' },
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
                        placeholder="Cari no. invoice atau pesanan..."
                        aria-label="Cari invoice"
                        className="form-input !min-h-10 !py-2 !pl-10"
                    />
                </div>
                <select
                    id="status"
                    name="status"
                    value={activeStatus}
                    onChange={handleStatusChange}
                    aria-label="Filter status invoice"
                    className="form-input !min-h-10 !w-auto !py-2"
                >
                    <option value="">Semua Status</option>
                    {statuses.map((status) => (
                        <option key={status.value} value={status.value}>
                            {status.label}
                        </option>
                    ))}
                </select>
                <Button type="submit" variant="secondary" size="lg">
                    Cari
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
                        icon={FileText}
                        title="Tidak ada invoice"
                        description={
                            hasActiveFilters
                                ? 'Tidak ditemukan invoice yang sesuai dengan filter.'
                                : 'Invoice dibuat otomatis oleh sistem saat checkout.'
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
                                        <th className="table-th">No. Invoice</th>
                                        <th className="table-th">Pesanan</th>
                                        <th className="table-th">Pelanggan</th>
                                        <th className="table-th">Jatuh Tempo</th>
                                        <th className="table-th text-right">Nominal</th>
                                        <th className="table-th">Status</th>
                                        <th className="table-th text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((invoice) => (
                                        <tr
                                            key={invoice.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td font-mono text-xs font-semibold text-foreground">
                                                {invoice.invoice_number}
                                            </td>
                                            <td className="table-td font-mono text-xs text-muted-foreground">
                                                {invoice.order_number}
                                            </td>
                                            <td className="table-td font-medium text-foreground">
                                                {invoice.customer_name}
                                            </td>
                                            <td className="table-td text-muted-foreground tabular-nums">
                                                {invoice.due_at_formatted}
                                            </td>
                                            <td className="table-td text-right font-bold text-foreground tabular-nums">
                                                {rupiah(invoice.amount)}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color={invoice.status.color}>
                                                    {invoice.status.label}
                                                </StatusBadge>
                                            </td>
                                            <td className="table-td text-right">
                                                {invoice.pdf_url && (
                                                    <a
                                                        href={invoice.pdf_url}
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        className="btn-secondary !px-3 !py-1.5 text-xs"
                                                    >
                                                        <FileDown className="size-3.5" aria-hidden="true" />
                                                        PDF
                                                    </a>
                                                )}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {invoices?.links?.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={invoices.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
