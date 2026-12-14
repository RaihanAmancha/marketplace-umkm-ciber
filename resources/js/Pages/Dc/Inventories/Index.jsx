import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { Archive, Inbox, RotateCcw, Search, SlidersHorizontal } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { cn, route } from '@/lib/utils';

export default function InventoriesIndex({
    title = 'Inventori Gudang',
    inventories,
    warehouses = [],
    filters = { q: '', warehouse: '', low_stock: false },
}) {
    const [q, setQ] = useState(filters.q ?? '');
    const [warehouse, setWarehouse] = useState(filters.warehouse ?? '');
    const [lowStock, setLowStock] = useState(Boolean(filters.low_stock));
    const items = inventories?.data ?? [];
    const hasActiveFilters = Boolean(
        q.trim() || warehouse || lowStock || filters.q || filters.warehouse || filters.low_stock
    );

    const visitFilters = (nextQ, nextWarehouse, nextLowStock) => {
        const params = {};
        if (nextQ.trim()) params.q = nextQ.trim();
        if (nextWarehouse) params.warehouse = nextWarehouse;
        if (nextLowStock) params.low_stock = 1;

        router.get(route('dc.inventories.index'), params, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const handleSubmit = (event) => {
        event.preventDefault();
        visitFilters(q, warehouse, lowStock);
    };

    const handleReset = () => {
        setQ('');
        setWarehouse('');
        setLowStock(false);
        visitFilters('', '', false);
    };

    return (
        <AppLayout title={title}>
            <PageHeader
                title="Inventori Gudang"
                subtitle="Pantau ketersediaan stok per rak gudang dan batas stok aman di Distribution Center."
                breadcrumbs={[
                    { label: 'Distribution Center', href: route('dc.dashboard') },
                    { label: 'Inventori' },
                ]}
                actions={
                    <Link href={route('dc.incoming.create')} className="btn-primary">
                        <Inbox className="size-4" aria-hidden="true" />
                        Terima Barang
                    </Link>
                }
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
                    name="warehouse"
                    aria-label="Filter gudang"
                    value={warehouse}
                    onChange={(e) => {
                        const val = e.target.value;
                        setWarehouse(val);
                        visitFilters(q, val, lowStock);
                    }}
                    className="form-input !min-h-10 !w-auto !py-2"
                >
                    <option value="">Semua Gudang</option>
                    {warehouses.map((item) => (
                        <option key={item.id} value={item.id}>
                            {item.name}
                        </option>
                    ))}
                </select>
                <label className="flex h-10 cursor-pointer items-center gap-2 rounded-lg border border-input bg-card px-3 text-sm font-medium text-foreground/90">
                    <input
                        type="checkbox"
                        name="low_stock"
                        checked={lowStock}
                        onChange={(e) => {
                            const checked = e.target.checked;
                            setLowStock(checked);
                            visitFilters(q, warehouse, checked);
                        }}
                        className="size-4 rounded border-input text-primary focus:ring-ring"
                    />
                    Stok menipis saja
                </label>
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
                        icon={Archive}
                        title="Inventori kosong"
                        description={
                            hasActiveFilters
                                ? 'Tidak ditemukan inventori yang cocok dengan filter.'
                                : 'Stok bertambah otomatis saat barang masuk diterima.'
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
                                        <th className="table-th">Produk</th>
                                        <th className="table-th">UMKM</th>
                                        <th className="table-th">Gudang</th>
                                        <th className="table-th">Rak</th>
                                        <th className="table-th text-right">Stok</th>
                                        <th className="table-th text-right">Stok Aman</th>
                                        <th className="table-th text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((inventory) => (
                                        <tr
                                            key={inventory.id}
                                            className={cn(
                                                'transition-colors duration-150 hover:bg-muted/45',
                                                inventory.is_below_safety_stock &&
                                                    'bg-[var(--status-danger-bg)]/55'
                                            )}
                                        >
                                            <td className="table-td">
                                                <p className="font-semibold text-foreground">
                                                    {inventory.product_name}
                                                </p>
                                                {inventory.product_sku && (
                                                    <p className="font-mono text-xs text-muted-foreground">
                                                        {inventory.product_sku}
                                                    </p>
                                                )}
                                            </td>
                                            <td className="table-td text-foreground/85">{inventory.umkm_name}</td>
                                            <td className="table-td text-muted-foreground">
                                                {inventory.warehouse_name}
                                            </td>
                                            <td className="table-td font-mono text-xs text-muted-foreground">
                                                {inventory.rack_location ?? '—'}
                                            </td>
                                            <td className="table-td text-right tabular-nums">
                                                <span
                                                    className={cn(
                                                        'font-bold',
                                                        inventory.is_below_safety_stock
                                                            ? 'text-[var(--status-danger)]'
                                                            : 'text-foreground'
                                                    )}
                                                >
                                                    {inventory.quantity}
                                                </span>
                                            </td>
                                            <td className="table-td text-right text-muted-foreground tabular-nums">
                                                {inventory.safety_stock}
                                            </td>
                                            <td className="table-td text-right">
                                                <Link
                                                    href={route('dc.inventories.adjust', inventory.id)}
                                                    className="btn-secondary !px-2.5 !py-1.5"
                                                    aria-label={`Sesuaikan stok ${inventory.product_name}`}
                                                >
                                                    <SlidersHorizontal className="size-4" aria-hidden="true" />
                                                </Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {inventories.links?.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={inventories.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
