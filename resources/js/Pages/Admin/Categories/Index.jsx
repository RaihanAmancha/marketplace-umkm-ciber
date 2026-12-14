import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { LayoutGrid, Pencil, Plus, Trash2 } from 'lucide-react';
import { AppIcon } from '@/components/AppIcon';
import { EmptyState } from '@/components/EmptyState';
import { MotionModal } from '@/components/MotionModal';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function CategoriesIndex({ categories }) {
    const [deleteTarget, setDeleteTarget] = useState(null);
    const items = categories?.data ?? [];

    const handleDelete = () => {
        if (!deleteTarget) return;
        router.delete(deleteTarget.destroy_url, {
            preserveScroll: true,
            onFinish: () => setDeleteTarget(null),
        });
    };

    return (
        <AppLayout title="Kategori">
            <PageHeader
                title="Kategori Produk"
                subtitle="Atur struktur kategori dan urutan tampilan pada katalog marketplace UMKM CIBER."
                breadcrumbs={[
                    { label: 'Admin', href: route('admin.dashboard') },
                    { label: 'Kategori' },
                ]}
                actions={
                    <Link href={route('admin.categories.create')} className="btn-primary">
                        <Plus className="size-4" aria-hidden="true" /> Tambah Kategori
                    </Link>
                }
            />

            <div className="card overflow-hidden">
                {items.length === 0 ? (
                    <EmptyState
                        icon={LayoutGrid}
                        title="Belum ada kategori"
                        description="Tambahkan kategori produk untuk mengelompokkan katalog UMKM."
                    >
                        <Link href={route('admin.categories.create')} className="btn-primary">
                            Tambah Kategori
                        </Link>
                    </EmptyState>
                ) : (
                    <>
                        <div className="overflow-x-auto">
                            <table className="min-w-full divide-y divide-border">
                                <thead className="bg-muted/60">
                                    <tr>
                                        <th className="table-th">Kategori</th>
                                        <th className="table-th">Induk</th>
                                        <th className="table-th text-right">Produk</th>
                                        <th className="table-th text-right">Urutan</th>
                                        <th className="table-th">Status</th>
                                        <th className="table-th text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((category) => (
                                        <tr
                                            key={category.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td">
                                                <div className="flex items-center gap-3">
                                                    <span className="flex size-9 shrink-0 items-center justify-center rounded-lg bg-accent text-accent-foreground">
                                                        <AppIcon name={category.icon} className="size-4.5" />
                                                    </span>
                                                    <div className="min-w-0">
                                                        <p className="truncate font-semibold text-foreground">
                                                            {category.name}
                                                        </p>
                                                        <p className="truncate font-mono text-xs text-muted-foreground">
                                                            {category.slug}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td className="table-td text-muted-foreground">
                                                {category.parent_name ?? '—'}
                                            </td>
                                            <td className="table-td text-right font-medium text-foreground tabular-nums">
                                                {category.products_count}
                                            </td>
                                            <td className="table-td text-right text-muted-foreground tabular-nums">
                                                {category.sort_order}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color={category.is_active ? 'emerald' : 'zinc'}>
                                                    {category.is_active ? 'Aktif' : 'Nonaktif'}
                                                </StatusBadge>
                                            </td>
                                            <td className="table-td">
                                                <div className="flex justify-end gap-1.5">
                                                    <Link
                                                        href={category.edit_url}
                                                        className="btn-secondary !px-2.5 !py-1.5"
                                                        aria-label={`Edit ${category.name}`}
                                                    >
                                                        <Pencil className="size-4" aria-hidden="true" />
                                                    </Link>
                                                    {category.products_count === 0 && (
                                                        <button
                                                            type="button"
                                                            onClick={() => setDeleteTarget(category)}
                                                            className="btn-danger !px-2.5 !py-1.5"
                                                            aria-label={`Hapus ${category.name}`}
                                                        >
                                                            <Trash2 className="size-4" aria-hidden="true" />
                                                        </button>
                                                    )}
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {categories?.links && categories.links.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={categories.links} />
                            </div>
                        )}
                    </>
                )}
            </div>

            <MotionModal
                open={Boolean(deleteTarget)}
                onOpenChange={(open) => !open && setDeleteTarget(null)}
                title="Hapus Kategori"
                description={
                    <>
                        Hapus kategori{' '}
                        <span className="font-semibold text-foreground">{deleteTarget?.name}</span>?
                        Tindakan ini tidak dapat dibatalkan.
                    </>
                }
                footer={
                    <>
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => setDeleteTarget(null)}
                        >
                            Batal
                        </Button>
                        <Button
                            type="button"
                            variant="destructive"
                            onClick={handleDelete}
                            className="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                        >
                            Hapus
                        </Button>
                    </>
                }
            />
        </AppLayout>
    );
}
