import { useState } from 'react';
import { router, useForm } from '@inertiajs/react';
import { Check, Eye, FileText, Paperclip, Pencil, Store, X } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { FormField } from '@/components/FormField';
import { MotionModal } from '@/components/MotionModal';
import { PageHeader } from '@/components/PageHeader';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function UmkmShow({ profile, canApprove = false }) {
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
        approveForm.post(route('admin.umkm.approve', profile.uuid), {
            preserveScroll: true,
            onSuccess: () => {
                approveForm.reset();
                closeModal();
            },
        });
    };

    const submitRevise = (event) => {
        event.preventDefault();
        reviseForm.post(route('admin.umkm.revision', profile.uuid), {
            preserveScroll: true,
            onSuccess: () => {
                reviseForm.reset();
                closeModal();
            },
        });
    };

    const submitReject = (event) => {
        event.preventDefault();
        rejectForm.post(route('admin.umkm.reject', profile.uuid), {
            preserveScroll: true,
            onSuccess: () => {
                rejectForm.reset();
                closeModal();
            },
        });
    };

    const handleVerifyDocument = (documentId, status) => {
        router.post(
            route('admin.umkm.documents.verify', documentId),
            { status },
            { preserveScroll: true }
        );
    };

    return (
        <AppLayout title={profile.business_name}>
            <div className="mx-auto flex max-w-5xl flex-col gap-6">
                <PageHeader
                    title={profile.business_name}
                    backHref={route('admin.umkm.index')}
                    backLabel="Kembali ke daftar UMKM"
                    badge={<StatusBadge color={profile.status.color}>{profile.status.label}</StatusBadge>}
                    subtitle={
                        <span className="tabular-nums">
                            {profile.business_type} · {profile.products_count} produk
                        </span>
                    }
                    className="mb-0"
                    actions={
                        canApprove && (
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

                <section className="card flex flex-col gap-6 p-6 sm:p-8">
                    <div className="flex items-center gap-4">
                        <span className="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-border bg-accent text-accent-foreground">
                            {profile.logo_url ? (
                                <img
                                    src={profile.logo_url}
                                    alt={profile.business_name}
                                    className="size-full object-cover"
                                />
                            ) : (
                                <Store className="size-8" aria-hidden="true" />
                            )}
                        </span>
                        <div className="flex min-w-0 flex-col gap-0.5">
                            <p className="text-base font-bold text-foreground">{profile.business_name}</p>
                            <p className="text-sm text-muted-foreground">
                                {profile.city}, {profile.province}
                            </p>
                        </div>
                    </div>

                    <dl className="surface-muted grid gap-x-6 gap-y-4 p-5 text-sm sm:grid-cols-2">
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Pemilik</dt>
                            <dd className="mt-0.5 font-medium text-foreground">
                                {profile.owner.name} ({profile.owner.email})
                            </dd>
                        </div>
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Kontak Usaha</dt>
                            <dd className="mt-0.5 text-foreground/90 tabular-nums">
                                {profile.phone}
                                {profile.email ? ` · ${profile.email}` : ''}
                            </dd>
                        </div>
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Alamat</dt>
                            <dd className="mt-0.5 text-foreground/90">
                                {profile.address}, {profile.city}, {profile.province} {profile.postal_code}
                            </dd>
                        </div>
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Nomor NIB</dt>
                            <dd className="mt-0.5 font-mono text-foreground/90">
                                {profile.nib_number || '-'}
                            </dd>
                        </div>
                        <div className="sm:col-span-2">
                            <dt className="text-xs font-medium text-muted-foreground">Deskripsi</dt>
                            <dd className="mt-0.5 text-foreground/90">{profile.description || '-'}</dd>
                        </div>
                        {profile.approval_notes && (
                            <div className="sm:col-span-2">
                                <dt className="text-xs font-medium text-muted-foreground">
                                    Catatan Persetujuan Terakhir
                                </dt>
                                <dd className="mt-0.5 text-foreground/90">
                                    {profile.approval_notes}
                                    {profile.approver_name ? ` — ${profile.approver_name}` : ''}
                                </dd>
                            </div>
                        )}
                    </dl>
                </section>

                <section className="card flex flex-col gap-4 p-6 sm:p-8">
                    <h2 className="text-base font-bold text-foreground">Dokumen Legalitas</h2>
                    {profile.documents.length === 0 ? (
                        <EmptyState
                            icon={Paperclip}
                            title="Belum ada dokumen"
                            description="UMKM belum mengunggah dokumen legalitas."
                        />
                    ) : (
                        <ul className="divide-y divide-border">
                            {profile.documents.map((doc) => (
                                <li key={doc.id} className="flex flex-wrap items-center gap-3 py-3.5">
                                    <span className="flex size-9 shrink-0 items-center justify-center rounded-lg bg-muted text-muted-foreground">
                                        <FileText className="size-5" aria-hidden="true" />
                                    </span>
                                    <div className="min-w-0 flex-1">
                                        <p className="truncate text-sm font-semibold text-foreground">
                                            {doc.type_label}
                                        </p>
                                        <p className="truncate text-xs text-muted-foreground">{doc.name}</p>
                                    </div>
                                    <StatusBadge color={doc.status.color}>{doc.status.label}</StatusBadge>
                                    <a
                                        href={doc.file_url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="btn-secondary !px-2.5 !py-1.5"
                                        aria-label={`Lihat dokumen ${doc.type_label}`}
                                    >
                                        <Eye className="size-4" aria-hidden="true" />
                                    </a>
                                    {doc.is_pending && (
                                        <>
                                            <button
                                                type="button"
                                                onClick={() => handleVerifyDocument(doc.id, 'approved')}
                                                className="btn-primary !px-2.5 !py-1.5"
                                                aria-label={`Setujui dokumen ${doc.type_label}`}
                                            >
                                                <Check className="size-4" aria-hidden="true" />
                                            </button>
                                            <button
                                                type="button"
                                                onClick={() => handleVerifyDocument(doc.id, 'rejected')}
                                                className="btn-danger !px-2.5 !py-1.5"
                                                aria-label={`Tolak dokumen ${doc.type_label}`}
                                            >
                                                <X className="size-4" aria-hidden="true" />
                                            </button>
                                        </>
                                    )}
                                </li>
                            ))}
                        </ul>
                    )}
                </section>
            </div>

            <MotionModal
                open={activeModal === 'approve'}
                onOpenChange={(open) => !open && closeModal()}
                title="Setujui UMKM"
                description={
                    <>
                        Setujui pendaftaran{' '}
                        <span className="font-semibold text-foreground">{profile.business_name}</span>?
                        UMKM dapat langsung menambahkan produk setelah disetujui.
                    </>
                }
            >
                <form onSubmit={submitApprove} className="flex flex-col gap-4">
                    <FormField
                        label="Catatan (opsional)"
                        name="approve_notes"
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
                            Setujui
                        </button>
                    </div>
                </form>
            </MotionModal>

            <MotionModal
                open={activeModal === 'revise'}
                onOpenChange={(open) => !open && closeModal()}
                title="Minta Revisi"
                description="Berikan catatan perbaikan agar UMKM dapat melengkapi data."
            >
                <form onSubmit={submitRevise} className="flex flex-col gap-4">
                    <FormField
                        label="Catatan Revisi"
                        name="revise_notes"
                        multiline
                        rows={3}
                        required
                        placeholder="Jelaskan apa yang perlu diperbaiki oleh UMKM"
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
                title="Tolak UMKM"
                description="Sertakan alasan penolakan yang jelas bagi pendaftar UMKM."
            >
                <form onSubmit={submitReject} className="flex flex-col gap-4">
                    <FormField
                        label="Alasan Penolakan"
                        name="reject_notes"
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
                            Tolak Pendaftaran
                        </button>
                    </div>
                </form>
            </MotionModal>
        </AppLayout>
    );
}
