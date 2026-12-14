import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { ClipboardCheck, Clock, Paperclip, SquarePen, Trash2 } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { MotionModal } from '@/components/MotionModal';
import { PageHeader } from '@/components/PageHeader';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

export default function UmkmProductsShow({ title, product }) {
    const [submitModalOpen, setSubmitModalOpen] = useState(false);
    const [deleteModalOpen, setDeleteModalOpen] = useState(false);

    const handleSubmitVerification = () => {
        router.post(
            route('umkm.products.submit', product.uuid),
            {},
            {
                onFinish: () => setSubmitModalOpen(false),
            }
        );
    };

    const handleDeleteProduct = () => {
        router.delete(route('umkm.products.destroy', product.uuid), {
            onFinish: () => setDeleteModalOpen(false),
        });
    };

    return (
        <AppLayout title={title || product.name}>
            <div className="mx-auto flex max-w-5xl flex-col gap-6">
                <PageHeader
                    title={product.name}
                    backHref={route('umkm.products.index')}
                    backLabel="Kembali ke daftar produk"
                    badge={<StatusBadge color={product.status.color}>{product.status.label}</StatusBadge>}
                    subtitle={
                        <span className="inline-flex flex-wrap items-center gap-1.5 text-xs">
                            <span className="font-mono font-medium text-foreground/85">{product.sku}</span>
                            <span>·</span>
                            <span>{product.category_name}</span>
                        </span>
                    }
                    className="mb-0"
                    actions={
                        <>
                            {product.can_update && (
                                <Link href={route('umkm.products.edit', product.uuid)} className="btn-secondary">
                                    <SquarePen className="size-4" aria-hidden="true" />
                                    Edit
                                </Link>
                            )}
                            {product.can_submit && (
                                <button
                                    type="button"
                                    onClick={() => setSubmitModalOpen(true)}
                                    className="btn-primary"
                                >
                                    <ClipboardCheck className="size-4" aria-hidden="true" />
                                    Ajukan Verifikasi
                                </button>
                            )}
                            {product.can_delete && (
                                <button
                                    type="button"
                                    onClick={() => setDeleteModalOpen(true)}
                                    className="btn-danger"
                                >
                                    <Trash2 className="size-4" aria-hidden="true" />
                                    Hapus
                                </button>
                            )}
                        </>
                    }
                />

                <section className="card flex flex-col gap-6 p-6">
                    {product.images.length > 0 && (
                        <div className="grid grid-cols-3 gap-3 sm:grid-cols-6">
                            {product.images.map((image) => (
                                <div
                                    key={image.id}
                                    className="relative aspect-square overflow-hidden rounded-lg border border-border bg-muted"
                                >
                                    <img src={image.url} alt="Gambar produk" className="size-full object-cover" />
                                    {image.is_primary && (
                                        <span className="absolute top-1.5 left-1.5 rounded-md bg-primary px-1.5 py-0.5 text-[10px] font-bold text-primary-foreground">
                                            Utama
                                        </span>
                                    )}
                                </div>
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
                            <dt className="text-xs font-medium text-muted-foreground">Stok di DC</dt>
                            <dd className="mt-0.5 text-sm font-semibold text-foreground tabular-nums">
                                {product.stock} {product.unit}
                            </dd>
                        </div>
                        <div className="p-3.5">
                            <dt className="text-xs font-medium text-muted-foreground">Berat</dt>
                            <dd className="mt-0.5 text-sm font-semibold text-foreground tabular-nums">
                                {product.weight} gr
                            </dd>
                        </div>
                        <div className="p-3.5">
                            <dt className="text-xs font-medium text-muted-foreground">Dilihat</dt>
                            <dd className="mt-0.5 text-sm font-semibold text-foreground tabular-nums">
                                {Number(product.views_count).toLocaleString('id-ID')}x
                            </dd>
                        </div>
                    </dl>

                    <div className="flex flex-col gap-2 border-t border-border pt-5">
                        <h3 className="text-xs font-semibold text-muted-foreground">Deskripsi</h3>
                        <p className="prose-measure text-sm leading-relaxed whitespace-pre-line text-foreground/85">
                            {product.description}
                        </p>
                    </div>

                    {product.documents.length > 0 && (
                        <div className="flex flex-col gap-2.5 border-t border-border pt-5">
                            <h3 className="text-xs font-semibold text-muted-foreground">Dokumen Produk</h3>
                            <ul className="flex flex-col gap-2">
                                {product.documents.map((doc) => (
                                    <li key={doc.id}>
                                        <a
                                            href={doc.file_url}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="flex items-center gap-2 rounded-lg border border-border px-3.5 py-2.5 text-sm font-medium text-foreground/85 transition-colors hover:border-primary hover:text-primary"
                                        >
                                            <Paperclip className="size-4 text-muted-foreground" aria-hidden="true" />
                                            <span>
                                                {doc.type_label} — {doc.name}
                                            </span>
                                        </a>
                                    </li>
                                ))}
                            </ul>
                        </div>
                    )}
                </section>

                <section className="card flex flex-col gap-4 p-6">
                    <h3 className="text-sm font-bold text-foreground">Riwayat Verifikasi</h3>
                    {product.verifications.length === 0 ? (
                        <EmptyState
                            icon={Clock}
                            title="Belum ada riwayat"
                            description="Riwayat verifikasi produk akan tampil di sini."
                        />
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
                                            {verification.created_at_formatted}
                                        </span>
                                        <span className="text-xs text-muted-foreground">
                                            oleh {verification.actor_name}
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

            {product.can_submit && (
                <MotionModal
                    open={submitModalOpen}
                    onOpenChange={setSubmitModalOpen}
                    title="Ajukan Verifikasi Produk"
                    description={
                        <>
                            Ajukan produk <span className="font-semibold text-foreground">{product.name}</span>{' '}
                            untuk diverifikasi oleh admin?
                        </>
                    }
                    footer={
                        <>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => setSubmitModalOpen(false)}
                            >
                                Batal
                            </Button>
                            <button type="button" onClick={handleSubmitVerification} className="btn-primary">
                                Ya, Ajukan
                            </button>
                        </>
                    }
                />
            )}

            {product.can_delete && (
                <MotionModal
                    open={deleteModalOpen}
                    onOpenChange={setDeleteModalOpen}
                    title="Hapus Produk"
                    description={
                        <>
                            Yakin ingin menghapus produk{' '}
                            <span className="font-semibold text-foreground">{product.name}</span>?
                        </>
                    }
                    footer={
                        <>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => setDeleteModalOpen(false)}
                            >
                                Batal
                            </Button>
                            <Button
                                type="button"
                                variant="destructive"
                                onClick={handleDeleteProduct}
                                className="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                            >
                                Ya, Hapus
                            </Button>
                        </>
                    }
                />
            )}
        </AppLayout>
    );
}
