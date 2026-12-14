import { useRef, useState } from 'react';
import { Link, router, useForm } from '@inertiajs/react';
import { AlertTriangle, Eye, FileText, Paperclip, SquarePen, Store, Trash2, Upload } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { FormField } from '@/components/FormField';
import { MotionModal } from '@/components/MotionModal';
import { PageHeader } from '@/components/PageHeader';
import { StatusBadge } from '@/components/StatusBadge';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function UmkmProfileShow({ title = 'Profil Usaha', profile, documentTypes = [] }) {
    const fileInputRef = useRef(null);
    const [deleteTarget, setDeleteTarget] = useState(null);

    const { data, setData, post, processing, errors, reset } = useForm({
        type: '',
        file: null,
    });

    const handleUploadDocument = (event) => {
        event.preventDefault();
        post(route('umkm.documents.store'), {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                reset();
                if (fileInputRef.current) {
                    fileInputRef.current.value = '';
                }
            },
        });
    };

    const handleConfirmDelete = () => {
        if (!deleteTarget) {
            return;
        }

        router.delete(route('umkm.documents.destroy', deleteTarget.id), {
            preserveScroll: true,
            onFinish: () => setDeleteTarget(null),
        });
    };

    const showApprovalNotes =
        Boolean(profile.approval_notes) && ['rejected', 'revision'].includes(profile.status.value);

    return (
        <AppLayout title={title}>
            <div className="mx-auto flex max-w-4xl flex-col gap-6">
                <PageHeader
                    title={profile.business_name}
                    subtitle={profile.business_type}
                    badge={<StatusBadge color={profile.status.color}>{profile.status.label}</StatusBadge>}
                    breadcrumbs={[
                        { label: 'Toko UMKM', href: route('umkm.dashboard') },
                        { label: 'Profil Usaha' },
                    ]}
                    className="mb-0"
                    actions={
                        profile.can_update && (
                            <Link href={route('umkm.profile.edit')} className="btn-secondary">
                                <SquarePen className="size-4" aria-hidden="true" />
                                Edit Profil
                            </Link>
                        )
                    }
                />

                <section className="card flex flex-col gap-5 p-6 sm:p-8">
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
                        <div className="flex flex-col gap-1">
                            <h2 className="text-lg font-bold tracking-tight text-foreground">
                                {profile.business_name}
                            </h2>
                            <p className="text-sm text-muted-foreground">{profile.business_type}</p>
                        </div>
                    </div>

                    {showApprovalNotes && (
                        <Alert className="border-[var(--status-warning-border)] bg-[var(--status-warning-bg)] text-[var(--status-warning)]">
                            <AlertTriangle aria-hidden="true" />
                            <AlertTitle>Catatan Admin</AlertTitle>
                            <AlertDescription className="text-foreground/90">
                                {profile.approval_notes}
                            </AlertDescription>
                        </Alert>
                    )}

                    <dl className="surface-muted grid gap-x-6 gap-y-4 p-5 text-sm sm:grid-cols-2">
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Deskripsi</dt>
                            <dd className="mt-0.5 text-foreground/90">{profile.description || '-'}</dd>
                        </div>
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Nomor NIB</dt>
                            <dd className="mt-0.5 font-mono text-foreground/90">
                                {profile.nib_number || '-'}
                            </dd>
                        </div>
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Alamat</dt>
                            <dd className="mt-0.5 text-foreground/90">
                                {profile.address}, {profile.city}, {profile.province} {profile.postal_code || ''}
                            </dd>
                        </div>
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Kontak</dt>
                            <dd className="mt-0.5 text-foreground/90 tabular-nums">
                                {profile.phone}
                                {profile.email ? ` · ${profile.email}` : ''}
                            </dd>
                        </div>
                        {profile.approved_at_formatted && (
                            <div>
                                <dt className="text-xs font-medium text-muted-foreground">Disetujui Pada</dt>
                                <dd className="mt-0.5 font-medium text-foreground tabular-nums">
                                    {profile.approved_at_formatted}
                                </dd>
                            </div>
                        )}
                    </dl>
                </section>

                <section className="card flex flex-col gap-5 p-6 sm:p-8">
                    <div className="flex flex-col gap-0.5">
                        <h3 className="text-base font-bold text-foreground">Dokumen Legalitas</h3>
                        <p className="text-sm text-muted-foreground">
                            Unggah dokumen untuk mempercepat proses persetujuan admin.
                        </p>
                    </div>

                    <form
                        onSubmit={handleUploadDocument}
                        className="grid gap-3 rounded-xl border border-dashed border-border bg-muted/40 p-4 sm:grid-cols-[1fr_1fr_auto]"
                    >
                        <FormField label="Jenis Dokumen" name="type" required error={errors.type}>
                            <select
                                id="type"
                                name="type"
                                required
                                value={data.type}
                                onChange={(e) => setData('type', e.target.value)}
                                className="form-input"
                            >
                                <option value="">Pilih jenis</option>
                                {documentTypes.map((type) => (
                                    <option key={type.value} value={type.value}>
                                        {type.label}
                                    </option>
                                ))}
                            </select>
                        </FormField>

                        <FormField
                            label="Berkas"
                            name="file"
                            required
                            hint="PDF/JPG/PNG maks 4MB"
                            error={errors.file}
                        >
                            <input
                                ref={fileInputRef}
                                id="file"
                                name="file"
                                type="file"
                                accept=".pdf,.jpg,.jpeg,.png"
                                required
                                onChange={(e) => setData('file', e.target.files?.[0] ?? null)}
                                className="form-input"
                            />
                        </FormField>

                        <div className="flex items-end">
                            <button type="submit" disabled={processing} className="btn-primary w-full sm:w-auto">
                                <Upload className="size-4" aria-hidden="true" />
                                Unggah
                            </button>
                        </div>
                    </form>

                    {profile.documents.length === 0 ? (
                        <EmptyState
                            icon={Paperclip}
                            title="Belum ada dokumen"
                            description="Unggah NIB, KTP, NPWP, atau sertifikat lainnya."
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
                                            {doc.type.label}
                                        </p>
                                        <p className="truncate text-xs text-muted-foreground tabular-nums">
                                            {doc.name} · {doc.size_kb} KB
                                        </p>
                                        {doc.notes && (
                                            <p className="mt-0.5 text-xs text-[var(--status-warning)]">
                                                Catatan: {doc.notes}
                                            </p>
                                        )}
                                    </div>
                                    <StatusBadge color={doc.status.color}>{doc.status.label}</StatusBadge>
                                    <a
                                        href={doc.file_url}
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        className="btn-secondary !px-2.5 !py-1.5"
                                        aria-label={`Lihat dokumen ${doc.name}`}
                                    >
                                        <Eye className="size-4" aria-hidden="true" />
                                    </a>
                                    <button
                                        type="button"
                                        onClick={() => setDeleteTarget(doc)}
                                        className="btn-danger !px-2.5 !py-1.5"
                                        aria-label={`Hapus dokumen ${doc.name}`}
                                    >
                                        <Trash2 className="size-4" aria-hidden="true" />
                                    </button>
                                </li>
                            ))}
                        </ul>
                    )}
                </section>
            </div>

            <MotionModal
                open={Boolean(deleteTarget)}
                onOpenChange={(open) => !open && setDeleteTarget(null)}
                title="Hapus Dokumen"
                description={
                    <>
                        Yakin ingin menghapus dokumen{' '}
                        <span className="font-semibold text-foreground">{deleteTarget?.name}</span>? Tindakan
                        ini tidak dapat dibatalkan.
                    </>
                }
                footer={
                    <>
                        <Button type="button" variant="outline" onClick={() => setDeleteTarget(null)}>
                            Batal
                        </Button>
                        <Button
                            type="button"
                            variant="destructive"
                            onClick={handleConfirmDelete}
                            className="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                        >
                            Ya, Hapus
                        </Button>
                    </>
                }
            />
        </AppLayout>
    );
}
