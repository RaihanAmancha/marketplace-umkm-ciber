import { ShoppingBag } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatCard } from '@/components/StatCard';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

export default function UmkmSalesIndex({
    title = 'Penjualan',
    sales,
    totalQuantity = 0,
    totalAmount = 0,
}) {
    const items = sales?.data ?? [];

    return (
        <AppLayout title={title}>
            <PageHeader
                title="Riwayat Penjualan"
                subtitle="Daftar produk usaha Anda yang telah terjual dan terverifikasi pembayarannya."
                breadcrumbs={[
                    { label: 'Toko UMKM', href: route('umkm.dashboard') },
                    { label: 'Penjualan' },
                ]}
            />

            <div className="mb-6 grid gap-4 sm:grid-cols-2">
                <StatCard
                    title="Total Produk Terjual"
                    value={`${totalQuantity} item`}
                    icon="shopping-bag"
                    color="cobalt"
                />
                <StatCard
                    title="Total Nilai Penjualan"
                    value={rupiah(totalAmount)}
                    icon="banknotes"
                    color="emerald"
                />
            </div>

            <div className="card overflow-hidden">
                {items.length === 0 ? (
                    <EmptyState
                        icon={ShoppingBag}
                        title="Belum ada penjualan"
                        description="Penjualan produk Anda yang sudah dibayar akan tampil di sini."
                    />
                ) : (
                    <>
                        <div className="overflow-x-auto">
                            <table className="min-w-full divide-y divide-border">
                                <thead className="bg-muted/60">
                                    <tr>
                                        <th className="table-th">Produk</th>
                                        <th className="table-th">No. Pesanan</th>
                                        <th className="table-th">Tanggal</th>
                                        <th className="table-th text-right">Qty</th>
                                        <th className="table-th text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((sale) => (
                                        <tr
                                            key={sale.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td font-semibold text-foreground">
                                                {sale.product_name}
                                            </td>
                                            <td className="table-td font-mono text-xs text-muted-foreground">
                                                {sale.order_number}
                                            </td>
                                            <td className="table-td text-muted-foreground tabular-nums">
                                                {sale.paid_at_formatted}
                                            </td>
                                            <td className="table-td text-right text-foreground tabular-nums">
                                                {sale.quantity}
                                            </td>
                                            <td className="table-td text-right font-bold text-foreground tabular-nums">
                                                {rupiah(sale.subtotal)}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {sales?.links && sales.links.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={sales.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
