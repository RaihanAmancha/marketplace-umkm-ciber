import { useForm } from '@inertiajs/react';
import { FormField } from '@/components/FormField';
import { PageHeader } from '@/components/PageHeader';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function SettingsEdit({ settings = {} }) {
    const { data, setData, post, processing, errors } = useForm({
        _method: 'patch',
        site_name: settings.site_name ?? 'CIBER Distribution Center',
        site_tagline: settings.site_tagline ?? '',
        site_address: settings.site_address ?? '',
        site_phone: settings.site_phone ?? '',
        site_email: settings.site_email ?? '',
        qris_merchant_name: settings.qris_merchant_name ?? 'CIBER Kota Depok',
        qris_image: null,
        platform_fee_percent: settings.platform_fee_percent ?? '5',
        invoice_ttl_hours: settings.invoice_ttl_hours ?? '24',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('admin.settings.update'), {
            forceFormData: true,
            preserveScroll: true,
        });
    };

    return (
        <AppLayout title="Pengaturan">
            <div className="mx-auto max-w-3xl">
                <PageHeader
                    title="Pengaturan Platform"
                    subtitle="Konfigurasi identitas resmi CIBER Kota Depok, QRIS pembayaran, dan parameter invoice."
                    breadcrumbs={[
                        { label: 'Admin', href: route('admin.dashboard') },
                        { label: 'Pengaturan' },
                    ]}
                />

                <form onSubmit={handleSubmit} className="flex flex-col gap-6">
                    <section className="card flex flex-col gap-5 p-6 sm:p-8">
                        <div className="flex flex-col gap-0.5">
                            <h2 className="text-base font-bold text-foreground">Identitas Situs</h2>
                            <p className="text-sm text-muted-foreground">
                                Informasi publik yang tampil pada header, footer, dan dokumen resmi.
                            </p>
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <FormField
                                label="Nama Situs"
                                name="site_name"
                                required
                                value={data.site_name}
                                onChange={(e) => setData('site_name', e.target.value)}
                                error={errors.site_name}
                            />
                            <FormField
                                label="Tagline"
                                name="site_tagline"
                                value={data.site_tagline}
                                onChange={(e) => setData('site_tagline', e.target.value)}
                                error={errors.site_tagline}
                            />
                            <div className="sm:col-span-2">
                                <FormField
                                    label="Alamat"
                                    name="site_address"
                                    value={data.site_address}
                                    onChange={(e) => setData('site_address', e.target.value)}
                                    error={errors.site_address}
                                />
                            </div>
                            <FormField
                                label="Telepon"
                                name="site_phone"
                                value={data.site_phone}
                                onChange={(e) => setData('site_phone', e.target.value)}
                                error={errors.site_phone}
                            />
                            <FormField
                                label="Email"
                                name="site_email"
                                type="email"
                                value={data.site_email}
                                onChange={(e) => setData('site_email', e.target.value)}
                                error={errors.site_email}
                            />
                        </div>
                    </section>

                    <section className="card flex flex-col gap-5 p-6 sm:p-8">
                        <div className="flex flex-col gap-1">
                            <h2 className="text-base font-bold text-foreground">Pembayaran QRIS</h2>
                            <p className="text-sm text-muted-foreground">
                                Unggah gambar QRIS statis milik koperasi/CIBER. Gambar ini ditampilkan kepada
                                pelanggan saat pembayaran.
                            </p>
                        </div>
                        <div className="grid gap-4 sm:grid-cols-2">
                            <FormField
                                label="Nama Merchant QRIS"
                                name="qris_merchant_name"
                                required
                                value={data.qris_merchant_name}
                                onChange={(e) => setData('qris_merchant_name', e.target.value)}
                                error={errors.qris_merchant_name}
                            />
                            <FormField
                                label="Gambar QRIS"
                                name="qris_image"
                                type="file"
                                accept=".jpg,.jpeg,.png"
                                hint="JPG/PNG maks 2MB."
                                error={errors.qris_image}
                                onChange={(e) => setData('qris_image', e.target.files?.[0] ?? null)}
                            />

                            {settings.qris_image_url && (
                                <div className="sm:col-span-2">
                                    <p className="form-label">QRIS Saat Ini</p>
                                    <img
                                        src={settings.qris_image_url}
                                        alt="QRIS"
                                        className="w-48 rounded-lg border border-border bg-white p-2"
                                    />
                                </div>
                            )}

                            <FormField
                                label="Biaya Platform (%)"
                                name="platform_fee_percent"
                                type="number"
                                min={0}
                                max={100}
                                step="0.5"
                                required
                                hint="Persentase potongan dari pendapatan UMKM per pesanan."
                                value={data.platform_fee_percent}
                                onChange={(e) => setData('platform_fee_percent', e.target.value)}
                                error={errors.platform_fee_percent}
                            />
                            <FormField
                                label="Masa Berlaku Invoice (jam)"
                                name="invoice_ttl_hours"
                                type="number"
                                min={1}
                                max={168}
                                required
                                value={data.invoice_ttl_hours}
                                onChange={(e) => setData('invoice_ttl_hours', e.target.value)}
                                error={errors.invoice_ttl_hours}
                            />
                        </div>
                    </section>

                    <div className="flex justify-end">
                        <button type="submit" disabled={processing} className="btn-primary">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </AppLayout>
    );
}
