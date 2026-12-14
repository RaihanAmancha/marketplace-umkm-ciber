import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { ClipboardCheck, Image as ImageIcon, RotateCcw, Search } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

export default function VerificationsIndex({ products, filters = {} }) {
    const [search, setSearch] = useState(filters.q ?? '');
    const items = products?.data ?? [];
    const hasActiveFilters = Boolean(search || filters.q);

    const applySearch = (nextSearch) => {
        const params = nextSearch ? { q: nextSearch } : {};
        router.get(route('admin.verifications.index'), params, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const handleSubmit = (event) => {
        event.preventDefault();
        applySearch(search);
    };

    const handleReset = () => {
        setSearch('');
        applySearch('');
    };

    return (
        <AppLayout title="Verifikasi Produk">
            <PageHeader
                title="Antrean Verifikasi Produk"
                subtitle="Periksa kelayakan produk, foto, dan dokumen legalitas UMKM sebelum diterima di Distribution Center."
                breadcrumbs={[
                    { label: 'Admin', href: route('admin.dashboard') },
                    { label: 'Verifikasi Produk' },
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
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari nama produk atau SKU..."
                        className="form-input !min-h-10 !py-2 !pl-10"
                    />
                </div>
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
                        icon={ClipboardCheck}
                        title="Tidak ada antrean verifikasi"
                        description="Semua produk yang diajukan sudah diproses."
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
                                        <th className="table-th">Kategori</th>
                                        <th className="table-th text-right">Harga</th>
                                        <th className="table-th">Diajukan</th>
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
                                            <td className="table-td font-medium text-foreground/90">
                                                {product.umkm_name}
                                            </td>
                                            <td className="table-td text-muted-foreground">
                                                {product.category_name}
                                            </td>
                                            <td className="table-td text-right font-semibold text-foreground tabular-nums">
                                                {rupiah(product.price)}
                                            </td>
                                            <td className="table-td text-muted-foreground tabular-nums">
                                                {product.submitted_ago}
                                            </td>
                                            <td className="table-td text-right">
                                                <Link
                                                    href={product.review_url}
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
