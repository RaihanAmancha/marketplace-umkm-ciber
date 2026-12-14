import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { Eye, Image as ImageIcon, Package, Plus, RotateCcw, Search, SquarePen } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

export default function UmkmProductsIndex({
    title = 'Produk Saya',
    products,
    statuses = [],
    activeStatus = '',
    search = '',
}) {
    const [query, setQuery] = useState(search ?? '');
    const [statusFilter, setStatusFilter] = useState(activeStatus ?? '');
    const items = products?.data ?? [];
    const hasActiveFilters = Boolean(query.trim() || statusFilter || search || activeStatus);

    const applyFilters = (nextQuery, nextStatus) => {
        router.get(
            route('umkm.products.index'),
            {
                q: nextQuery.trim() || undefined,
                status: nextStatus || undefined,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            }
        );
    };

    const handleSearchSubmit = (event) => {
        event.preventDefault();
        applyFilters(query, statusFilter);
    };

    const handleStatusChange = (event) => {
        const nextStatus = event.target.value;
        setStatusFilter(nextStatus);
        applyFilters(query, nextStatus);
    };

    const handleReset = () => {
        setQuery('');
        setStatusFilter('');
        applyFilters('', '');
    };

    return (
        <AppLayout title={title}>
            <PageHeader
                title="Katalog Produk Saya"
                subtitle="Kelola daftar produk UMKM, unggah foto & dokumen legalitas, lalu ajukan verifikasi ke CIBER DC."
                breadcrumbs={[
                    { label: 'Toko UMKM', href: route('umkm.dashboard') },
                    { label: 'Produk Saya' },
                ]}
                actions={
                    <Link href={route('umkm.products.create')} className="btn-primary">
                        <Plus className="size-4" aria-hidden="true" />
                        Tambah Produk
                    </Link>
                }
            />

            <form
                onSubmit={handleSearchSubmit}
                className="card mb-5 flex flex-wrap items-center gap-2.5 p-3.5"
            >
                <div className="relative min-w-48 flex-1 sm:max-w-sm">
                    <Search
                        className="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted-foreground"
                        aria-hidden="true"
                    />
                    <input
                        type="search"
                        name="q"
                        value={query}
                        onChange={(e) => setQuery(e.target.value)}
                        placeholder="Cari produk..."
                        className="form-input !min-h-10 !py-2 !pl-10"
                    />
                </div>
                <select
                    name="status"
                    value={statusFilter}
                    onChange={handleStatusChange}
                    className="form-input !min-h-10 !w-auto !py-2"
                    aria-label="Filter status produk"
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
                        icon={Package}
                        title="Belum ada produk"
                        description={
                            hasActiveFilters
                                ? 'Tidak ditemukan produk yang sesuai dengan filter.'
                                : 'Tambahkan produk pertama Anda dan ajukan untuk verifikasi.'
                        }
                    >
                        {hasActiveFilters ? (
                            <Button type="button" variant="outline" onClick={handleReset}>
                                Reset Filter
                            </Button>
                        ) : (
                            <Link href={route('umkm.products.create')} className="btn-primary">
                                Tambah Produk
                            </Link>
                        )}
                    </EmptyState>
                ) : (
                    <>
                        <div className="overflow-x-auto">
                            <table className="min-w-full divide-y divide-border">
                                <thead className="bg-muted/60">
                                    <tr>
                                        <th className="table-th">Produk</th>
                                        <th className="table-th">Kategori</th>
                                        <th className="table-th text-right">Harga</th>
                                        <th className="table-th text-right">Stok</th>
                                        <th className="table-th">Status</th>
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
                                                        <p className="max-w-56 truncate font-semibold text-foreground">
                                                            {product.name}
                                                        </p>
                                                        <p className="font-mono text-xs text-muted-foreground">
                                                            {product.sku}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td className="table-td text-muted-foreground">
                                                {product.category_name}
                                            </td>
                                            <td className="table-td text-right font-semibold text-foreground tabular-nums">
                                                {rupiah(product.price)}
                                            </td>
                                            <td className="table-td text-right text-foreground tabular-nums">
                                                {product.stock} {product.unit}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color={product.status.color}>
                                                    {product.status.label}
                                                </StatusBadge>
                                            </td>
                                            <td className="table-td">
                                                <div className="flex justify-end gap-1.5">
                                                    <Link
                                                        href={route('umkm.products.show', product.uuid)}
                                                        className="btn-secondary !px-2.5 !py-1.5"
                                                        aria-label={`Detail ${product.name}`}
                                                    >
                                                        <Eye className="size-4" aria-hidden="true" />
                                                    </Link>
                                                    {product.can_update && (
                                                        <Link
                                                            href={route('umkm.products.edit', product.uuid)}
                                                            className="btn-secondary !px-2.5 !py-1.5"
                                                            aria-label={`Edit ${product.name}`}
                                                        >
                                                            <SquarePen className="size-4" aria-hidden="true" />
                                                        </Link>
                                                    )}
                                                </div>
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
