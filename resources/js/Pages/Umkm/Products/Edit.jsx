import { useState } from 'react';
import { Link, router, useForm } from '@inertiajs/react';
import { MotionModal } from '@/components/MotionModal';
import { PageHeader } from '@/components/PageHeader';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';
import { ProductForm } from './ProductForm';

export default function UmkmProductsEdit({
    title = 'Edit Produk',
    product,
    categories = [],
    units = [],
    documentTypes = [],
}) {
    const [deleteImageTarget, setDeleteImageTarget] = useState(null);
    const [deleteDocTarget, setDeleteDocTarget] = useState(null);

    const { data, setData, post, processing, errors, transform } = useForm({
        _method: 'put',
        name: product.name ?? '',
        category_id: String(product.category_id ?? ''),
        unit: product.unit ?? 'pcs',
        description: product.description ?? '',
        price: product.price ?? '',
        compare_at_price: product.compare_at_price ?? '',
        weight: product.weight ?? '',
        images: [],
        documents: [{ type: '', file: null }],
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        transform((current) => ({
            ...current,
            documents: current.documents.filter((doc) => doc.type !== '' || doc.file !== null),
        }));
        post(route('umkm.products.update', product.uuid), {
            forceFormData: true,
        });
    };

    const handleSetPrimaryImage = (imageId) => {
        router.post(
            route('umkm.products.images.primary', imageId),
            {},
            { preserveScroll: true }
        );
    };

    const handleConfirmDeleteImage = () => {
        if (!deleteImageTarget) {
            return;
        }
        router.delete(route('umkm.products.images.destroy', deleteImageTarget.id), {
            preserveScroll: true,
            onFinish: () => setDeleteImageTarget(null),
        });
    };

    const handleConfirmDeleteDocument = () => {
        if (!deleteDocTarget) {
            return;
        }
        router.delete(route('umkm.products.documents.destroy', deleteDocTarget.id), {
            preserveScroll: true,
            onFinish: () => setDeleteDocTarget(null),
        });
    };

    return (
        <AppLayout title={title}>
            <div className="mx-auto max-w-3xl">
                <PageHeader
                    title="Edit Produk"
                    subtitle={
                        <>
                            {product.name} · <span className="font-mono">{product.sku}</span>
                        </>
                    }
                    backHref={route('umkm.products.show', product.uuid)}
                    backLabel="Kembali ke detail produk"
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
                            product={product}
                            onSetPrimaryImage={handleSetPrimaryImage}
                            onDeleteImage={(image) => setDeleteImageTarget(image)}
                            onDeleteDocument={(doc) => setDeleteDocTarget(doc)}
                        />

                        <div className="flex justify-end gap-2.5 border-t border-border pt-5">
                            <Link href={route('umkm.products.show', product.uuid)} className="btn-secondary">
                                Batal
                            </Link>
                            <button type="submit" disabled={processing} className="btn-primary">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <MotionModal
                open={Boolean(deleteImageTarget)}
                onOpenChange={(open) => !open && setDeleteImageTarget(null)}
                title="Hapus Gambar"
                description="Yakin ingin menghapus gambar produk ini?"
                footer={
                    <>
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => setDeleteImageTarget(null)}
                        >
                            Batal
                        </Button>
                        <Button
                            type="button"
                            variant="destructive"
                            onClick={handleConfirmDeleteImage}
                            className="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                        >
                            Ya, Hapus
                        </Button>
                    </>
                }
            />

            <MotionModal
                open={Boolean(deleteDocTarget)}
                onOpenChange={(open) => !open && setDeleteDocTarget(null)}
                title="Hapus Dokumen"
                description={
                    <>
                        Yakin ingin menghapus dokumen{' '}
                        <span className="font-semibold text-foreground">{deleteDocTarget?.name}</span>?
                    </>
                }
                footer={
                    <>
                        <Button
                            type="button"
                            variant="outline"
                            onClick={() => setDeleteDocTarget(null)}
                        >
                            Batal
                        </Button>
                        <Button
                            type="button"
                            variant="destructive"
                            onClick={handleConfirmDeleteDocument}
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
