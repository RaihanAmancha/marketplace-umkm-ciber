import { useState } from 'react';
import { router } from '@inertiajs/react';
import { RefreshCw, RotateCcw, Search } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { cn, route } from '@/lib/utils';

export default function StockMovementsIndex({
    title = 'Pergerakan Stok',
    movements,
    types = [],
    filters = { q: '', type: '' },
}) {
    const [q, setQ] = useState(filters.q ?? '');
    const [type, setType] = useState(filters.type ?? '');
    const items = movements?.data ?? [];
    const hasActiveFilters = Boolean(q.trim() || type || filters.q || filters.type);

    const visitFilters = (nextQ, nextType) => {
        const params = {};
        if (nextQ.trim()) params.q = nextQ.trim();
        if (nextType) params.type = nextType;

        router.get(route('dc.stock-movements.index'), params, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const handleSubmit = (event) => {
        event.preventDefault();
        visitFilters(q, type);
    };

    const handleReset = () => {
        setQ('');
        setType('');
        visitFilters('', '');
    };

    return (
        <AppLayout title={title}>
            <PageHeader
                title="Buku Besar Pergerakan Stok"
                subtitle="Riwayat audit seluruh transaksi masuk, keluar, dan penyesuaian stok gudang."
                breadcrumbs={[
                    { label: 'Distribution Center', href: route('dc.dashboard') },
                    { label: 'Pergerakan Stok' },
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
                        value={q}
                        onChange={(e) => setQ(e.target.value)}
                        placeholder="Cari produk atau SKU..."
                        className="form-input !min-h-10 !py-2 !pl-10"
                    />
                </div>
                <select
                    name="type"
                    aria-label="Filter jenis pergerakan"
                    value={type}
                    onChange={(e) => {
                        const val = e.target.value;
                        setType(val);
                        visitFilters(q, val);
                    }}
                    className="form-input !min-h-10 !w-auto !py-2"
                >
                    <option value="">Semua Jenis</option>
                    {types.map((item) => (
                        <option key={item.value} value={item.value}>
                            {item.label}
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
                        icon={RefreshCw}
                        title="Belum ada pergerakan stok"
                        description={
                            hasActiveFilters
                                ? 'Tidak ditemukan catatan pergerakan yang cocok dengan filter.'
                                : 'Setiap perubahan stok tercatat otomatis di buku besar ini.'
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
                                        <th className="table-th">Waktu</th>
                                        <th className="table-th">Produk</th>
                                        <th className="table-th">Gudang</th>
                                        <th className="table-th">Jenis</th>
                                        <th className="table-th text-right">Perubahan</th>
                                        <th className="table-th text-right">Sebelum → Sesudah</th>
                                        <th className="table-th">Alasan</th>
                                        <th className="table-th">Petugas</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((movement) => (
                                        <tr
                                            key={movement.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td whitespace-nowrap text-muted-foreground tabular-nums">
                                                {movement.created_at_formatted}
                                            </td>
                                            <td className="table-td font-medium text-foreground">
                                                {movement.product_name}
                                            </td>
                                            <td className="table-td text-muted-foreground">
                                                {movement.warehouse_name}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color={movement.type.color}>
                                                    {movement.type.label}
                                                </StatusBadge>
                                            </td>
                                            <td
                                                className={cn(
                                                    'table-td text-right font-bold tabular-nums',
                                                    movement.quantity >= 0
                                                        ? 'text-[var(--status-success)]'
                                                        : 'text-[var(--status-danger)]'
                                                )}
                                            >
                                                {movement.quantity >= 0 ? '+' : ''}
                                                {movement.quantity}
                                            </td>
                                            <td className="table-td text-right text-muted-foreground tabular-nums">
                                                {movement.quantity_before} → {movement.quantity_after}
                                            </td>
                                            <td className="table-td max-w-56">
                                                <p className="line-clamp-1 text-foreground/85">{movement.reason}</p>
                                            </td>
                                            <td className="table-td text-muted-foreground">
                                                {movement.creator_name}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {movements.links?.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={movements.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
