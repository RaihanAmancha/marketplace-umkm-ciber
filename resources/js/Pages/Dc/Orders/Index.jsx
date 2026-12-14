import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { RotateCcw, Search, ShoppingBag } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { cn, route, rupiah } from '@/lib/utils';

export default function DcOrdersIndex({
    title = 'Pesanan (DC)',
    orders,
    statuses = [],
    activeStatus = 'processing',
    search = '',
}) {
    const [q, setQ] = useState(search);
    const items = orders?.data ?? [];
    const hasActiveSearch = Boolean(q.trim() || search);

    const applySearch = (nextQ) => {
        const params = { status: activeStatus };
        if (nextQ.trim()) params.q = nextQ.trim();

        router.get(route('dc.orders.index'), params, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const handleSearch = (event) => {
        event.preventDefault();
        applySearch(q);
    };

    const handleReset = () => {
        setQ('');
        applySearch('');
    };

    return (
        <AppLayout title={title}>
            <PageHeader
                title="Pemenuhan Pesanan"
                subtitle="Siapkan kemasan, atur jadwal distribusi, dan selesaikan pengiriman pesanan pelanggan."
                breadcrumbs={[
                    { label: 'Distribution Center', href: route('dc.dashboard') },
                    { label: 'Pesanan' },
                ]}
            />

            <div className="mb-4 flex gap-2 overflow-x-auto pb-1">
                {statuses.map((status) => (
                    <Link
                        key={status.value}
                        href={route('dc.orders.index', { status: status.value })}
                        className={cn(
                            'shrink-0 rounded-lg border px-3.5 py-2 text-xs font-semibold transition-colors',
                            activeStatus === status.value
                                ? 'border-primary bg-primary text-primary-foreground'
                                : 'border-border bg-card text-muted-foreground hover:bg-muted hover:text-foreground'
                        )}
                    >
                        {status.label}
                    </Link>
                ))}
            </div>

            <form
                onSubmit={handleSearch}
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
                        value={q}
                        onChange={(e) => setQ(e.target.value)}
                        placeholder="Cari no. pesanan atau penerima..."
                        className="form-input !min-h-10 !py-2 !pl-10"
                    />
                </div>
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
                        icon={ShoppingBag}
                        title="Tidak ada pesanan"
                        description="Pesanan dengan status ini tidak ditemukan."
                    >
                        {hasActiveSearch && (
                            <Button type="button" variant="outline" onClick={handleReset}>
                                Reset Pencarian
                            </Button>
                        )}
                    </EmptyState>
                ) : (
                    <>
                        <div className="overflow-x-auto">
                            <table className="min-w-full divide-y divide-border">
                                <thead className="bg-muted/60">
                                    <tr>
                                        <th className="table-th">No. Pesanan</th>
                                        <th className="table-th">Penerima</th>
                                        <th className="table-th">Metode</th>
                                        <th className="table-th text-right">Item</th>
                                        <th className="table-th text-right">Total</th>
                                        <th className="table-th">Dibayar</th>
                                        <th className="table-th text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((order) => (
                                        <tr
                                            key={order.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td font-mono text-xs font-semibold text-foreground">
                                                {order.order_number}
                                            </td>
                                            <td className="table-td font-medium text-foreground">
                                                {order.recipient_name}
                                            </td>
                                            <td className="table-td text-muted-foreground">
                                                {order.shipping_method === 'delivery' ? 'Diantar' : 'Ambil di DC'}
                                            </td>
                                            <td className="table-td text-right text-foreground tabular-nums">
                                                {order.total_quantity}
                                            </td>
                                            <td className="table-td text-right font-semibold text-foreground tabular-nums">
                                                {rupiah(order.total)}
                                            </td>
                                            <td className="table-td text-muted-foreground tabular-nums">
                                                {order.paid_at_formatted}
                                            </td>
                                            <td className="table-td text-right">
                                                <Link
                                                    href={route('dc.orders.show', order.uuid)}
                                                    className="btn-primary !px-3 !py-1.5 text-xs"
                                                >
                                                    Proses
                                                </Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {orders.links?.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={orders.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
