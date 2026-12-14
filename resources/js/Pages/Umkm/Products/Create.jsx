import { Link, useForm } from '@inertiajs/react';
import { PageHeader } from '@/components/PageHeader';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';
import { ProductForm } from './ProductForm';

export default function UmkmProductsCreate({
    title = 'Tambah Produk',
    categories = [],
    units = [],
    documentTypes = [],
}) {
    const { data, setData, post, processing, errors, transform } = useForm({
        name: '',
        category_id: '',
        unit: units[0] ?? 'pcs',
        description: '',
        price: '',
        compare_at_price: '',
        weight: '',
        images: [],
        documents: [{ type: '', file: null }],
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        transform((current) => ({
            ...current,
            documents: current.documents.filter((doc) => doc.type !== '' || doc.file !== null),
        }));
        post(route('umkm.products.store'), {
            forceFormData: true,
        });
    };

    return (
        <AppLayout title={title}>
            <div className="mx-auto max-w-3xl">
                <PageHeader
                    title="Tambah Produk Baru"
                    subtitle="Produk disimpan sebagai draf terlebih dahulu. Setelah siap, ajukan verifikasi ke admin."
                    backHref={route('umkm.products.index')}
                    backLabel="Kembali ke katalog produk"
                />

                <div className="card p-6 sm:p-8">
                    <form onSubmit={handleSubmit} className="flex flex-col gap-6">
                        <ProductForm
                            data={data}
                            setData={setData}
                            errors={errors}
                            categories={categories}
                            units={units}
                            documentTypes={documentTypes}
                        />

                        <div className="flex justify-end gap-2.5 border-t border-border pt-5">
                            <Link href={route('umkm.products.index')} className="btn-secondary">
                                Batal
                            </Link>
                            <button type="submit" disabled={processing} className="btn-primary">
                                Simpan sebagai Draf
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AppLayout>
    );
}
