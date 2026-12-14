import { useState } from 'react';
import { Link, useForm } from '@inertiajs/react';
import { Check, Clock, Eye, Paperclip, Pencil, X } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { FormField } from '@/components/FormField';
import { MotionModal } from '@/components/MotionModal';
import { PageHeader } from '@/components/PageHeader';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

export default function VerificationsShow({ product, canVerify = false }) {
    const [activeModal, setActiveModal] = useState(null);

    const approveForm = useForm({ notes: '' });
    const reviseForm = useForm({ notes: '' });
    const rejectForm = useForm({ notes: '' });

    const openModal = (type) => {
        approveForm.clearErrors();
        reviseForm.clearErrors();
        rejectForm.clearErrors();
        setActiveModal(type);
    };

    const closeModal = () => setActiveModal(null);

    const submitApprove = (event) => {
        event.preventDefault();
        approveForm.post(route('admin.verifications.approve', product.uuid), {
            onSuccess: () => {
                approveForm.reset();
                closeModal();
            },
        });
    };

    const submitRevise = (event) => {
        event.preventDefault();
        reviseForm.post(route('admin.verifications.revision', product.uuid), {
            onSuccess: () => {
                reviseForm.reset();
                closeModal();
            },
        });
    };

    const submitReject = (event) => {
        event.preventDefault();
        rejectForm.post(route('admin.verifications.reject', product.uuid), {
            onSuccess: () => {
                rejectForm.reset();
                closeModal();
            },
        });
    };

    const umkm = product.umkm_profile;

    return (
        <AppLayout title={`Verifikasi: ${product.name}`}>
            <div className="mx-auto flex max-w-6xl flex-col gap-6">
                <PageHeader
                    title={product.name}
                    backHref={route('admin.verifications.index')}
                    backLabel="Kembali ke antrean verifikasi"
                    badge={<StatusBadge color={product.status.color}>{product.status.label}</StatusBadge>}
                    subtitle={
                        <span className="inline-flex flex-wrap items-center gap-1.5 text-xs">
                            <span className="font-mono font-medium text-foreground/85">{product.sku}</span>
                            <span>·</span>
                            <span>{product.category_name}</span>
                            <span>·</span>
                            <span>{umkm.business_name}</span>
                        </span>
                    }
                    className="mb-0"
                    actions={
                        canVerify && (
                            <>
                                <button
                                    type="button"
                                    onClick={() => openModal('approve')}
                                    className="btn-primary"
                                >
                                    <Check className="size-4" aria-hidden="true" /> Setujui
                                </button>
                                <button
                                    type="button"
                                    onClick={() => openModal('revise')}
                                    className="btn-secondary"
                                >
                                    <Pencil className="size-4" aria-hidden="true" /> Minta Revisi
                                </button>
                                <button
                                    type="button"
                                    onClick={() => openModal('reject')}
                                    className="btn-danger"
                                >
                                    <X className="size-4" aria-hidden="true" /> Tolak
                                </button>
                            </>
                        )
                    }
                />

                <div className="grid gap-6 lg:grid-cols-12">
                    <div className="flex flex-col gap-6 lg:col-span-8">
                        <section className="card flex flex-col gap-6 p-6">
                            <h2 className="text-sm font-bold text-foreground">Detail &amp; Foto Produk</h2>

                            {product.images.length > 0 && (
                                <div className="grid grid-cols-3 gap-3 sm:grid-cols-6">
                                    {product.images.map((image) => (
                                        <a
                                            key={image.id}
                                            href={image.url}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="group relative aspect-square overflow-hidden rounded-lg border border-border bg-muted transition-colors hover:border-primary"
                                        >
                                            <img
                                                src={image.url}
                                                alt="Gambar produk"
                                                className="size-full object-cover transition-transform duration-200 group-hover:scale-105"
                                            />
                                        </a>
                                    ))}
                                </div>
                            )}

                            <dl className="surface-muted grid grid-cols-2 divide-y divide-border sm:grid-cols-4 sm:divide-x sm:divide-y-0">
                                <div className="p-3.5">
                                    <dt className="text-xs font-medium text-muted-foreground">Harga Jual</dt>
                                    <dd className="mt-0.5 text-sm font-bold text-primary tabular-nums">
                                        {rupiah(product.price)}
                                    </dd>
                                </div>
                                <div className="p-3.5">
                                    <dt className="text-xs font-medium text-muted-foreground">Berat</dt>
                                    <dd className="mt-0.5 text-sm font-semibold text-foreground tabular-nums">
                                        {product.weight} gr
                                    </dd>
                                </div>
                                <div className="p-3.5">
                                    <dt className="text-xs font-medium text-muted-foreground">Satuan</dt>
                                    <dd className="mt-0.5 text-sm font-semibold text-foreground">
                                        {product.unit}
                                    </dd>
                                </div>
                                <div className="p-3.5">
                                    <dt className="text-xs font-medium text-muted-foreground">UMKM</dt>
                                    <dd className="mt-0.5 truncate text-sm font-semibold text-foreground">
                                        {umkm.business_name}
                                    </dd>
                                </div>
                            </dl>

                            <div className="flex flex-col gap-2 border-t border-border pt-5">
                                <h3 className="text-xs font-semibold text-muted-foreground">
                                    Deskripsi Produk
                                </h3>
                                <p className="prose-measure text-sm leading-relaxed whitespace-pre-line text-foreground/85">
                                    {product.description}
                                </p>
                            </div>
                        </section>

                        <section className="card flex flex-col gap-4 p-6">
                            <h2 className="text-sm font-bold text-foreground">
                                Pemeriksaan Dokumen &amp; Legalitas
                            </h2>
                            <div className="grid gap-6 sm:grid-cols-2">
                                <div className="flex flex-col gap-2.5">
                                    <h3 className="text-xs font-semibold text-muted-foreground">
                                        Dokumen Produk
                                    </h3>
                                    {product.documents.length === 0 ? (
                                        <p className="text-sm text-muted-foreground">
                                            Tidak ada dokumen dilampirkan.
                                        </p>
                                    ) : (
                                        <ul className="flex flex-col gap-2">
                                            {product.documents.map((doc) => (
                                                <li key={doc.id}>
                                                    <a
                                                        href={doc.file_url}
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        className="flex items-center justify-between gap-2 rounded-lg border border-border px-3 py-2.5 text-sm font-medium text-foreground/85 transition-colors hover:border-primary hover:text-primary"
                                                    >
                                                        <span className="flex min-w-0 items-center gap-2">
                                                            <Paperclip
                                                                className="size-4 shrink-0 text-muted-foreground"
                                                                aria-hidden="true"
                                                            />
                                                            <span className="truncate">{doc.type_label}</span>
                                                        </span>
                                                        <Eye
                                                            className="size-4 shrink-0 text-muted-foreground"
                                                            aria-hidden="true"
                                                        />
                                                    </a>
                                                </li>
                                            ))}
                                        </ul>
                                    )}
                                </div>

                                <div className="flex flex-col gap-2.5">
                                    <h3 className="text-xs font-semibold text-muted-foreground">
                                        Legalitas UMKM
                                    </h3>
                                    {umkm.documents.length === 0 ? (
                                        <p className="text-sm text-muted-foreground">
                                            UMKM belum mengunggah dokumen.
                                        </p>
                                    ) : (
                                        <ul className="flex flex-col gap-2">
                                            {umkm.documents.map((doc) => (
                                                <li key={doc.id} className="flex items-center gap-2">
                                                    <a
                                                        href={doc.file_url}
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        className="flex min-w-0 flex-1 items-center gap-2 rounded-lg border border-border px-3 py-2.5 text-sm font-medium text-foreground/85 transition-colors hover:border-primary hover:text-primary"
                                                    >
                                                        <Paperclip
                                                            className="size-4 shrink-0 text-muted-foreground"
                                                            aria-hidden="true"
                                                        />
                                                        <span className="truncate">{doc.type_label}</span>
                                                    </a>
                                                    <StatusBadge color={doc.status.color} className="shrink-0">
                                                        {doc.status.label}
                                                    </StatusBadge>
                                                </li>
                                            ))}
                                        </ul>
                                    )}
                                </div>
                            </div>
                        </section>
                    </div>

                    <div className="flex flex-col gap-6 lg:col-span-4">
                        <section className="card flex flex-col gap-4 p-5">
                            <h2 className="text-sm font-bold text-foreground">Profil Pengaju</h2>
                            <div className="flex items-center gap-3">
                                <span className="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent text-sm font-bold text-accent-foreground">
                                    {umkm.business_name?.slice(0, 1).toUpperCase()}
                                </span>
                                <div className="min-w-0">
                                    <p className="truncate text-sm font-semibold text-foreground">
                                        {umkm.business_name}
                                    </p>
                                    <p className="truncate text-xs text-muted-foreground">
                                        {umkm.city}, {umkm.province}
                                    </p>
                                </div>
                            </div>
                            <Link href={umkm.show_url} className="btn-secondary w-full !py-2 text-xs">
                                Lihat Profil UMKM
                            </Link>
                        </section>

                        <section className="card flex flex-col gap-4 p-5">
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
                                                    {verification.created_at_formatted}
                                                </span>
                                            </div>
                                            <p className="mt-1 text-xs font-medium text-muted-foreground">
                                                Oleh {verification.actor_name}
                                            </p>
                                            {verification.notes && (
                                                <p className="mt-1.5 rounded-lg bg-muted p-2.5 text-xs leading-relaxed text-foreground/85">
                                                    {verification.notes}
                                                </p>
                                            )}
                                        </li>
                                    ))}
                                </ol>
                            )}
                        </section>
                    </div>
                </div>
            </div>

            <MotionModal
                open={activeModal === 'approve'}
                onOpenChange={(open) => !open && closeModal()}
                title="Setujui Produk"
                description={
                    <>
                        Setujui produk <span className="font-semibold text-foreground">{product.name}</span>?
                        Status akan berubah menjadi{' '}
                        <span className="font-semibold text-foreground">Menunggu Pengiriman ke DC</span> dan
                        petugas DC akan diberi tahu.
                    </>
                }
            >
                <form onSubmit={submitApprove} className="flex flex-col gap-4">
                    <FormField
                        label="Catatan (opsional)"
                        name="approve_product_notes"
                        multiline
                        rows={2}
                        value={approveForm.data.notes}
                        onChange={(e) => approveForm.setData('notes', e.target.value)}
                        error={approveForm.errors.notes}
                    />
                    <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <Button type="button" variant="outline" onClick={closeModal}>
                            Batal
                        </Button>
                        <button type="submit" disabled={approveForm.processing} className="btn-primary">
                            Setujui Produk
                        </button>
                    </div>
                </form>
            </MotionModal>

            <MotionModal
                open={activeModal === 'revise'}
                onOpenChange={(open) => !open && closeModal()}
                title="Minta Revisi Produk"
                description="Berikan catatan revisi agar UMKM dapat memperbaiki detail produk."
            >
                <form onSubmit={submitRevise} className="flex flex-col gap-4">
                    <FormField
                        label="Catatan Revisi"
                        name="revise_product_notes"
                        multiline
                        rows={3}
                        required
                        placeholder="Jelaskan apa yang perlu diperbaiki"
                        value={reviseForm.data.notes}
                        onChange={(e) => reviseForm.setData('notes', e.target.value)}
                        error={reviseForm.errors.notes}
                    />
                    <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <Button type="button" variant="outline" onClick={closeModal}>
                            Batal
                        </Button>
                        <button type="submit" disabled={reviseForm.processing} className="btn-primary">
                            Kirim Permintaan Revisi
                        </button>
                    </div>
                </form>
            </MotionModal>

            <MotionModal
                open={activeModal === 'reject'}
                onOpenChange={(open) => !open && closeModal()}
                title="Tolak Produk"
                description="Sertakan alasan penolakan yang jelas untuk pengajuan produk ini."
            >
                <form onSubmit={submitReject} className="flex flex-col gap-4">
                    <FormField
                        label="Alasan Penolakan"
                        name="reject_product_notes"
                        multiline
                        rows={3}
                        required
                        placeholder="Jelaskan alasan penolakan"
                        value={rejectForm.data.notes}
                        onChange={(e) => rejectForm.setData('notes', e.target.value)}
                        error={rejectForm.errors.notes}
                    />
                    <div className="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <Button type="button" variant="outline" onClick={closeModal}>
                            Batal
                        </Button>
                        <button type="submit" disabled={rejectForm.processing} className="btn-danger">
                            Tolak Produk
                        </button>
                    </div>
                </form>
            </MotionModal>
        </AppLayout>
    );
}
