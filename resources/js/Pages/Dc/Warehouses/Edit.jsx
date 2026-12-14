import { Link, useForm } from '@inertiajs/react';
import { FormField } from '@/components/FormField';
import { PageHeader } from '@/components/PageHeader';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function WarehousesEdit({ title = 'Edit Gudang', warehouse }) {
    const { data, setData, put, processing, errors } = useForm({
        code: warehouse.code ?? '',
        name: warehouse.name ?? '',
        address: warehouse.address ?? '',
        phone: warehouse.phone ?? '',
        is_active: Boolean(warehouse.is_active),
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        put(route('dc.warehouses.update', warehouse.id));
    };

    return (
        <AppLayout title={title}>
            <div className="mx-auto max-w-2xl">
                <PageHeader
                    title={`Edit Gudang: ${warehouse.name}`}
                    subtitle="Perbarui kode, alamat, kontak, atau status operasional gudang."
                    backHref={route('dc.warehouses.index')}
                    backLabel="Kembali ke daftar gudang"
                />

                <div className="card p-6 sm:p-8">
                    <form onSubmit={handleSubmit} className="grid gap-4 sm:grid-cols-2">
                        <FormField
                            label="Kode Gudang"
                            name="code"
                            required
                            value={data.code}
                            onChange={(e) => setData('code', e.target.value)}
                            error={errors.code}
                        />

                        <FormField
                            label="Nama Gudang"
                            name="name"
                            required
                            value={data.name}
                            onChange={(e) => setData('name', e.target.value)}
                            error={errors.name}
                        />

                        <div className="sm:col-span-2">
                            <FormField
                                label="Alamat"
                                name="address"
                                multiline
                                rows={2}
                                value={data.address}
                                onChange={(e) => setData('address', e.target.value)}
                                error={errors.address}
                            />
                        </div>

                        <FormField
                            label="Telepon"
                            name="phone"
                            type="tel"
                            value={data.phone}
                            onChange={(e) => setData('phone', e.target.value)}
                            error={errors.phone}
                        />

                        <label className="flex cursor-pointer items-center gap-2.5 text-sm text-foreground/90 sm:col-span-2">
                            <input
                                type="checkbox"
                                name="is_active"
                                checked={data.is_active}
                                onChange={(e) => setData('is_active', e.target.checked)}
                                className="size-4 rounded border-input text-primary focus:ring-ring"
                            />
                            Gudang aktif
                        </label>

                        <div className="flex justify-end gap-2.5 border-t border-border pt-4 sm:col-span-2">
                            <Link href={route('dc.warehouses.index')} className="btn-secondary">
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
