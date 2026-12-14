import { useState } from 'react';
import { router } from '@inertiajs/react';
import { CheckCircle2, Clock, Star, X } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { MotionModal } from '@/components/MotionModal';
import { PageHeader } from '@/components/PageHeader';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { cn, route, rupiah } from '@/lib/utils';

export default function ProductsShow({ product, canPublish = false, canUnpublish = false }) {
    const [unpublishOpen, setUnpublishOpen] = useState(false);

    const handlePublish = () => {
        router.post(route('admin.products.publish', product.uuid), {}, { preserveScroll: true });
    };

    const handleUnpublish = () => {
        router.post(
            route('admin.products.unpublish', product.uuid),
            {},
            {
                preserveScroll: true,
                onFinish: () => setUnpublishOpen(false),
            }
        );
    };

    const handleToggleFeatured = () => {
        router.post(route('admin.products.featured', product.uuid), {}, { preserveScroll: true });
    };

    return (
        <AppLayout title={product.name}>
            <div className="mx-auto flex max-w-5xl flex-col gap-6">
                <PageHeader
                    title={product.name}
                    backHref={route('admin.products.index')}
                    backLabel="Kembali ke daftar produk"
                    badge={<StatusBadge color={product.status.color}>{product.status.label}</StatusBadge>}
                    subtitle={
                        <span className="inline-flex flex-wrap items-center gap-1.5 text-xs">
                            <span className="font-mono font-medium text-foreground/85">{product.sku}</span>
                            <span>·</span>
                            <span>{product.category_name}</span>
                            <span>·</span>
                            <span>{product.umkm_name}</span>
                        </span>
                    }
                    className="mb-0"
                    actions={
                        <>
                            {canPublish && (
                                <button type="button" onClick={handlePublish} className="btn-primary">
                                    <CheckCircle2 className="size-4" aria-hidden="true" /> Publikasikan
                                </button>
                            )}
                            {canUnpublish && (
                                <button
                                    type="button"
                                    onClick={() => setUnpublishOpen(true)}
                                    className="btn-secondary"
                                >
                                    <X className="size-4" aria-hidden="true" /> Tarik Publikasi
                                </button>
                            )}
                            {product.is_published && (
                                <button type="button" onClick={handleToggleFeatured} className="btn-secondary">
                                    <Star
                                        className={cn('size-4', product.is_featured && 'text-[var(--craft)]')}
                                        aria-hidden="true"
                                    />
                                    {product.is_featured ? 'Hapus Unggulan' : 'Jadikan Unggulan'}
                                </button>
                            )}
                        </>
                    }
                />

                <section className="card flex flex-col gap-6 p-6">
                    {product.images.length > 0 && (
                        <div className="grid grid-cols-3 gap-3 sm:grid-cols-6">
                            {product.images.map((image) => (
                                <a
                                    key={image.id}
                                    href={image.url}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="aspect-square overflow-hidden rounded-lg border border-border bg-muted transition-colors hover:border-primary"
                                >
                                    <img
                                        src={image.url}
                                        alt="Gambar produk"
                                        className="size-full object-cover"
                                    />
                                </a>
                            ))}
                        </div>
                    )}

                    <dl className="surface-muted grid grid-cols-2 divide-y divide-border sm:grid-cols-4 sm:divide-x sm:divide-y-0">
                        <div className="p-3.5">
                            <dt className="text-xs font-medium text-muted-foreground">Harga</dt>
                            <dd className="mt-0.5 text-sm font-bold text-primary tabular-nums">
                                {rupiah(product.price)}
                            </dd>
                        </div>
                        <div className="p-3.5">
                            <dt className="text-xs font-medium text-muted-foreground">Stok Jual</dt>
                            <dd className="mt-0.5 text-sm font-semibold text-foreground tabular-nums">
                                {product.stock} {product.unit}
                            </dd>
                        </div>
                        <div className="p-3.5">
                            <dt className="text-xs font-medium text-muted-foreground">Dilihat</dt>
                            <dd className="mt-0.5 text-sm font-semibold text-foreground tabular-nums">
                                {Number(product.views_count ?? 0).toLocaleString('id-ID')}x
                            </dd>
                        </div>
                        <div className="p-3.5">
                            <dt className="text-xs font-medium text-muted-foreground">Dipublikasikan</dt>
                            <dd className="mt-0.5 text-sm font-semibold text-foreground tabular-nums">
                                {product.published_at_formatted}
                            </dd>
                        </div>
                    </dl>

                    {product.inventories.length > 0 && (
                        <div className="flex flex-col gap-2.5">
                            <h2 className="text-xs font-semibold text-muted-foreground">
                                Inventori Gudang
                            </h2>
                            <ul className="flex flex-col gap-2">
                                {product.inventories.map((inventory) => (
                                    <li
                                        key={inventory.id}
                                        className="flex items-center justify-between rounded-lg border border-border px-3.5 py-2.5 text-sm"
                                    >
                                        <span className="text-foreground/85">
                                            {inventory.warehouse_name}
                                            {inventory.rack_location ? ` · Rak ${inventory.rack_location}` : ''}
                                        </span>
                                        <span className="font-semibold text-foreground tabular-nums">
                                            {inventory.quantity} {product.unit}
                                        </span>
                                    </li>
                                ))}
                            </ul>
                        </div>
                    )}

                    <div className="flex flex-col gap-2 border-t border-border pt-5">
                        <h2 className="text-xs font-semibold text-muted-foreground">Deskripsi</h2>
                        <p className="prose-measure text-sm leading-relaxed whitespace-pre-line text-foreground/85">
                            {product.description}
                        </p>
                    </div>
                </section>

                <section className="card flex flex-col gap-4 p-6">
                    <h2 className="text-sm font-bold text-foreground">Riwayat Verifikasi</h2>
                    {product.verifications.length === 0 ? (
                        <EmptyState icon={Clock} title="Belum ada riwayat" />
                    ) : (
                        <ol className="flex flex-col gap-4 border-l-2 border-border pl-4">
                            {product.verifications.map((verification) => (
                                <li key={verification.id} className="relative">
                                    <span className="absolute top-1 -left-[21px] size-2.5 rounded-full border-2 border-card bg-primary" />
                                    <div className="flex flex-wrap items-center gap-2">
                                        <StatusBadge color={verification.action.color}>
                                            {verification.action.label}
                                        </StatusBadge>
                                        <span className="text-xs text-muted-foreground tabular-nums">
                                            {verification.created_at_formatted} · {verification.actor_name}
                                        </span>
                                    </div>
                                    {verification.notes && (
                                        <p className="mt-1.5 text-sm text-muted-foreground">
                                            {verification.notes}
                                        </p>
                                    )}
                                </li>
                            ))}
                        </ol>
                    )}
                </section>
            </div>

            <MotionModal
                open={unpublishOpen}
                onOpenChange={setUnpublishOpen}
                title="Tarik Publikasi Produk"
                description={
                    <>
                        Tarik produk{' '}
                        <span className="font-semibold text-foreground">{product.name}</span> dari
                        marketplace?
                    </>
                }
                footer={
                    <>
                        <Button type="button" variant="outline" onClick={() => setUnpublishOpen(false)}>
                            Batal
                        </Button>
                        <Button
                            type="button"
                            variant="destructive"
                            onClick={handleUnpublish}
                            className="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                        >
                            Tarik Publikasi
                        </Button>
                    </>
                }
            />
        </AppLayout>
    );
}
