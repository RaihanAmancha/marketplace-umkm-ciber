import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { ArrowUpFromLine, Plus, RotateCcw, Search } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function OutgoingIndex({ title = 'Barang Keluar', outgoingGoods, search = '' }) {
    const [q, setQ] = useState(search);
    const items = outgoingGoods?.data ?? [];
    const hasActiveFilters = Boolean(q.trim() || search);

    const applySearch = (nextQ) => {
        const trimmed = nextQ.trim();
        router.get(
            route('dc.outgoing.index'),
            trimmed ? { q: trimmed } : {},
            { preserveState: true, preserveScroll: true, replace: true }
        );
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
                title="Barang Keluar Gudang"
                subtitle="Daftar pelepasan stok untuk pemenuhan pesanan pelanggan dan retur UMKM."
                breadcrumbs={[
                    { label: 'Distribution Center', href: route('dc.dashboard') },
                    { label: 'Barang Keluar' },
                ]}
                actions={
                    <Link href={route('dc.outgoing.create')} className="btn-primary">
                        <Plus className="size-4" aria-hidden="true" />
                        Rilis Barang
                    </Link>
                }
            />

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
                        placeholder="Cari kode, produk, atau pesanan..."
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
                        icon={ArrowUpFromLine}
                        title="Belum ada barang keluar"
                        description={
                            hasActiveFilters
                                ? 'Tidak ditemukan barang keluar yang sesuai.'
                                : 'Barang keluar untuk pesanan dibuat otomatis saat pembayaran diverifikasi.'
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
                                        <th className="table-th">Kode</th>
                                        <th className="table-th">Produk</th>
                                        <th className="table-th">Gudang</th>
                                        <th className="table-th text-right">Jumlah</th>
                                        <th className="table-th">Pesanan</th>
                                        <th className="table-th">Tujuan</th>
                                        <th className="table-th">Dirilis</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((outgoing) => (
                                        <tr
                                            key={outgoing.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td font-mono text-xs font-semibold text-foreground">
                                                {outgoing.code}
                                            </td>
                                            <td className="table-td font-medium text-foreground">
                                                {outgoing.product_name}
                                            </td>
                                            <td className="table-td text-muted-foreground">
                                                {outgoing.warehouse_name}
                                            </td>
                                            <td className="table-td text-right font-semibold text-foreground tabular-nums">
                                                {outgoing.quantity}
                                            </td>
                                            <td className="table-td font-mono text-xs text-muted-foreground">
                                                {outgoing.order_number ?? '—'}
                                            </td>
                                            <td className="table-td max-w-48">
                                                <p className="line-clamp-1 text-foreground/85">
                                                    {outgoing.destination ?? '-'}
                                                </p>
                                            </td>
                                            <td className="table-td text-muted-foreground tabular-nums">
                                                {outgoing.released_at_formatted}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {outgoingGoods.links?.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={outgoingGoods.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
