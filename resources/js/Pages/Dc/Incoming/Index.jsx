import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { Inbox, Plus, RotateCcw, Search } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function IncomingIndex({ title = 'Barang Masuk', incomingGoods, search = '' }) {
    const [q, setQ] = useState(search);
    const items = incomingGoods?.data ?? [];
    const hasActiveFilters = Boolean(q.trim() || search);

    const applySearch = (nextQ) => {
        const trimmed = nextQ.trim();
        router.get(
            route('dc.incoming.index'),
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
                title="Barang Masuk Gudang"
                subtitle="Catatan penerimaan barang titipan dari pelaku UMKM ke Distribution Center."
                breadcrumbs={[
                    { label: 'Distribution Center', href: route('dc.dashboard') },
                    { label: 'Barang Masuk' },
                ]}
                actions={
                    <Link href={route('dc.incoming.create')} className="btn-primary">
                        <Plus className="size-4" aria-hidden="true" />
                        Terima Barang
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
                        placeholder="Cari kode atau produk..."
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
                        icon={Inbox}
                        title="Belum ada barang masuk"
                        description={
                            hasActiveFilters
                                ? 'Tidak ditemukan catatan barang masuk yang sesuai.'
                                : 'Catat penerimaan barang dari UMKM di sini.'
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
                                        <th className="table-th">UMKM</th>
                                        <th className="table-th">Gudang</th>
                                        <th className="table-th text-right">Jumlah</th>
                                        <th className="table-th">Diterima</th>
                                        <th className="table-th">Petugas</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((incoming) => (
                                        <tr
                                            key={incoming.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td font-mono text-xs font-semibold text-foreground">
                                                {incoming.code}
                                            </td>
                                            <td className="table-td font-medium text-foreground">
                                                {incoming.product_name}
                                            </td>
                                            <td className="table-td text-foreground/85">{incoming.umkm_name}</td>
                                            <td className="table-td text-muted-foreground">
                                                {incoming.warehouse_name}
                                            </td>
                                            <td className="table-td text-right font-semibold text-foreground tabular-nums">
                                                {incoming.quantity}
                                            </td>
                                            <td className="table-td text-muted-foreground tabular-nums">
                                                {incoming.received_at_formatted}
                                            </td>
                                            <td className="table-td text-muted-foreground">
                                                {incoming.receiver_name}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {incomingGoods.links?.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={incomingGoods.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
