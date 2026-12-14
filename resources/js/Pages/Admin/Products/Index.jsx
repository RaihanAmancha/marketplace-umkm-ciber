import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { Eye, Image as ImageIcon, Package, RotateCcw, Search, Star } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

export default function ProductsIndex({ products, statuses = [], filters = {} }) {
    const [search, setSearch] = useState(filters.q ?? '');
    const [status, setStatus] = useState(filters.status ?? '');

    const items = products?.data ?? [];
    const hasActiveFilters = Boolean(search || status || filters.q || filters.status);

    const applyFilters = (nextSearch, nextStatus) => {
        const params = {};
        if (nextSearch) params.q = nextSearch;
        if (nextStatus) params.status = nextStatus;

        router.get(route('admin.products.index'), params, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const handleSubmit = (event) => {
        event.preventDefault();
        applyFilters(search, status);
    };

    const handleStatusChange = (event) => {
        const nextStatus = event.target.value;
        setStatus(nextStatus);
        applyFilters(search, nextStatus);
    };

    const handleReset = () => {
        setSearch('');
        setStatus('');
        applyFilters('', '');
    };

    return (
        <AppLayout title="Manajemen Produk">
            <PageHeader
                title="Manajemen Produk"
                subtitle="Kelola publikasi katalog, status kurasi, dan penandaan produk unggulan pada storefront."
                breadcrumbs={[
                    { label: 'Admin', href: route('admin.dashboard') },
                    { label: 'Produk' },
                ]}
            />

            <form
                onSubmit={handleSubmit}
                className="card mb-5 flex flex-wrap items-center gap-2.5 p-3.5"
            >
                <div className="relative min-w-52 flex-1 sm:max-w-sm">
                    <Search
                        className="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted-foreground"
                        aria-hidden="true"
                    />
                    <input
                        type="search"
                        name="q"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari produk atau SKU..."
                        className="form-input !min-h-10 !py-2 !pl-10"
                    />
                </div>
                <select
                    name="status"
                    value={status}
                    onChange={handleStatusChange}
                    aria-label="Filter status produk"
                    className="form-input !min-h-10 !w-auto !py-2"
                >
                    <option value="">Semua Status</option>
                    {statuses.map((item) => (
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
                        icon={Package}
                        title="Tidak ada produk"
                        description="Belum ada produk yang sesuai dengan filter pencarian."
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
                                        <th className="table-th text-right">Harga</th>
                                        <th className="table-th text-right">Stok</th>
                                        <th className="table-th">Status</th>
                                        <th className="table-th text-center">Unggulan</th>
                                        <th className="table-th text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((product) => (
                                        <tr
                                            key={product.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td">
                                                <div className="flex items-center gap-3">
                                                    <div className="size-10 shrink-0 overflow-hidden rounded-lg border border-border bg-muted">
                                                        {product.primary_image_url ? (
                                                            <img
                                                                src={product.primary_image_url}
                                                                alt={product.name}
                                                                width={40}
                                                                height={40}
                                                                loading="lazy"
                                                                className="size-full object-cover"
                                                            />
                                                        ) : (
                                                            <div className="flex size-full items-center justify-center text-muted-foreground/50">
                                                                <ImageIcon className="size-5" aria-hidden="true" />
                                                            </div>
                                                        )}
                                                    </div>
                                                    <div className="min-w-0">
                                                        <p className="max-w-52 truncate font-semibold text-foreground">
                                                            {product.name}
                                                        </p>
                                                        <p className="font-mono text-xs text-muted-foreground">
                                                            {product.sku}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td className="table-td font-medium text-foreground/90">
                                                {product.umkm_name}
                                            </td>
                                            <td className="table-td text-right font-semibold text-foreground tabular-nums">
                                                {rupiah(product.price)}
                                            </td>
                                            <td className="table-td text-right text-foreground tabular-nums">
                                                {product.stock}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color={product.status.color}>
                                                    {product.status.label}
                                                </StatusBadge>
                                            </td>
                                            <td className="table-td text-center">
                                                {product.is_featured ? (
                                                    <span className="inline-flex size-6 items-center justify-center rounded-full bg-[var(--craft-subtle)] text-[var(--craft-subtle-foreground)]">
                                                        <Star className="size-3.5" aria-hidden="true" />
                                                    </span>
                                                ) : (
                                                    <span className="text-muted-foreground/50">—</span>
                                                )}
                                            </td>
                                            <td className="table-td text-right">
                                                <Link
                                                    href={product.show_url}
                                                    className="btn-secondary !px-2.5 !py-1.5 text-xs"
                                                    aria-label={`Detail ${product.name}`}
                                                >
                                                    <Eye className="size-4" aria-hidden="true" />
                                                </Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {products?.links && products.links.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={products.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
