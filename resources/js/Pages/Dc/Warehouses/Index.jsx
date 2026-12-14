import { Link } from '@inertiajs/react';
import { Home, Plus, SquarePen } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function WarehousesIndex({ title = 'Gudang', warehouses }) {
    const items = warehouses?.data ?? [];

    return (
        <AppLayout title={title}>
            <PageHeader
                title="Daftar Gudang DC"
                subtitle="Kelola lokasi gudang penyimpanan Distribution Center CIBER Kota Depok."
                breadcrumbs={[
                    { label: 'Distribution Center', href: route('dc.dashboard') },
                    { label: 'Gudang' },
                ]}
                actions={
                    <Link href={route('dc.warehouses.create')} className="btn-primary">
                        <Plus className="size-4" aria-hidden="true" />
                        Tambah Gudang
                    </Link>
                }
            />

            <div className="card overflow-hidden">
                {items.length === 0 ? (
                    <EmptyState icon={Home} title="Belum ada gudang">
                        <Link href={route('dc.warehouses.create')} className="btn-primary">
                            Tambah Gudang
                        </Link>
                    </EmptyState>
                ) : (
                    <>
                        <div className="overflow-x-auto">
                            <table className="min-w-full divide-y divide-border">
                                <thead className="bg-muted/60">
                                    <tr>
                                        <th className="table-th">Kode</th>
                                        <th className="table-th">Nama</th>
                                        <th className="table-th">Alamat</th>
                                        <th className="table-th text-right">Item Inventori</th>
                                        <th className="table-th">Status</th>
                                        <th className="table-th text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((warehouse) => (
                                        <tr
                                            key={warehouse.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td font-mono text-xs font-semibold text-foreground">
                                                {warehouse.code}
                                            </td>
                                            <td className="table-td font-medium text-foreground">
                                                {warehouse.name}
                                            </td>
                                            <td className="table-td max-w-56">
                                                <p className="line-clamp-1 text-muted-foreground">
                                                    {warehouse.address ?? '-'}
                                                </p>
                                            </td>
                                            <td className="table-td text-right font-medium text-foreground tabular-nums">
                                                {warehouse.inventories_count}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color={warehouse.is_active ? 'emerald' : 'zinc'}>
                                                    {warehouse.is_active ? 'Aktif' : 'Nonaktif'}
                                                </StatusBadge>
                                            </td>
                                            <td className="table-td text-right">
                                                <Link
                                                    href={route('dc.warehouses.edit', warehouse.id)}
                                                    className="btn-secondary !px-2.5 !py-1.5"
                                                    aria-label={`Edit ${warehouse.name}`}
                                                >
                                                    <SquarePen className="size-4" aria-hidden="true" />
                                                </Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {warehouses.links?.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={warehouses.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
