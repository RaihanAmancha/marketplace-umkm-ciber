import { Link, useForm } from '@inertiajs/react';
import { FormField } from '@/components/FormField';
import { PageHeader } from '@/components/PageHeader';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function UmkmProfileEdit({ title = 'Edit Profil Usaha', profile, businessTypes = [] }) {
    const { data, setData, post, processing, errors } = useForm({
        _method: 'patch',
        business_name: profile.business_name ?? '',
        business_type: profile.business_type ?? '',
        description: profile.description ?? '',
        address: profile.address ?? '',
        city: profile.city ?? '',
        province: profile.province ?? '',
        postal_code: profile.postal_code ?? '',
        phone: profile.phone ?? '',
        email: profile.email ?? '',
        nib_number: profile.nib_number ?? '',
        logo: null,
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('umkm.profile.update'), {
            forceFormData: true,
        });
    };

    return (
        <AppLayout title={title}>
            <div className="mx-auto max-w-3xl">
                <PageHeader
                    title="Edit Profil Usaha"
                    subtitle="Perubahan pada profil yang berstatus ditolak atau revisi akan otomatis diajukan ulang untuk persetujuan admin."
                    backHref={route('umkm.profile.show')}
                    backLabel="Kembali ke profil usaha"
                />

                <div className="card p-6 sm:p-8">
                    <form onSubmit={handleSubmit} className="grid gap-4 sm:grid-cols-2">
                        <FormField
                            label="Nama Usaha"
                            name="business_name"
                            required
                            value={data.business_name}
                            onChange={(e) => setData('business_name', e.target.value)}
                            error={errors.business_name}
                        />

                        <FormField label="Jenis Usaha" name="business_type" required error={errors.business_type}>
                            <select
                                id="business_type"
                                name="business_type"
                                required
                                value={data.business_type}
                                onChange={(e) => setData('business_type', e.target.value)}
                                className="form-input"
                            >
                                <option value="">Pilih jenis usaha</option>
                                {businessTypes.map((type) => (
                                    <option key={type} value={type}>
                                        {type}
                                    </option>
                                ))}
                            </select>
                        </FormField>

                        <div className="sm:col-span-2">
                            <FormField
                                label="Deskripsi Usaha"
                                name="description"
                                multiline
                                rows={3}
                                value={data.description}
                                onChange={(e) => setData('description', e.target.value)}
                                error={errors.description}
                            />
                        </div>

                        <div className="sm:col-span-2">
                            <FormField
                                label="Alamat Usaha"
                                name="address"
                                multiline
                                rows={2}
                                required
                                value={data.address}
                                onChange={(e) => setData('address', e.target.value)}
                                error={errors.address}
                            />
                        </div>

                        <FormField
                            label="Kota"
                            name="city"
                            required
                            value={data.city}
                            onChange={(e) => setData('city', e.target.value)}
                            error={errors.city}
                        />
                        <FormField
                            label="Provinsi"
                            name="province"
                            required
                            value={data.province}
                            onChange={(e) => setData('province', e.target.value)}
                            error={errors.province}
                        />
                        <FormField
                            label="Kode Pos"
                            name="postal_code"
                            value={data.postal_code}
                            onChange={(e) => setData('postal_code', e.target.value)}
                            error={errors.postal_code}
                        />
                        <FormField
                            label="Telepon Usaha"
                            name="phone"
                            type="tel"
                            required
                            value={data.phone}
                            onChange={(e) => setData('phone', e.target.value)}
                            error={errors.phone}
                        />
                        <FormField
                            label="Email Usaha"
                            name="email"
                            type="email"
                            value={data.email}
                            onChange={(e) => setData('email', e.target.value)}
                            error={errors.email}
                        />
                        <FormField
                            label="Nomor NIB"
                            name="nib_number"
                            value={data.nib_number}
                            onChange={(e) => setData('nib_number', e.target.value)}
                            error={errors.nib_number}
                        />

                        <div className="flex flex-col gap-3 sm:col-span-2">
                            {profile.logo_url && (
                                <div className="flex items-center gap-3">
                                    <img
                                        src={profile.logo_url}
                                        alt={profile.business_name}
                                        className="size-12 rounded-lg border border-border object-cover"
                                    />
                                    <span className="text-xs text-muted-foreground">
                                        Logo saat ini (unggah file baru untuk mengganti)
                                    </span>
                                </div>
                            )}
                            <FormField
                                label="Logo Usaha"
                                name="logo"
                                hint="JPG/PNG/WEBP maks 2MB."
                                error={errors.logo}
                            >
                                <input
                                    id="logo"
                                    name="logo"
                                    type="file"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    onChange={(e) => setData('logo', e.target.files?.[0] ?? null)}
                                    className="form-input"
                                />
                            </FormField>
                        </div>

                        <div className="flex justify-end gap-2.5 border-t border-border pt-4 sm:col-span-2">
                            <Link href={route('umkm.profile.show')} className="btn-secondary">
                                Batal
                            </Link>
                            <button type="submit" disabled={processing} className="btn-primary">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AppLayout>
    );
}
