import { Link, useForm } from '@inertiajs/react';
import { Inbox } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { FormField } from '@/components/FormField';
import { PageHeader } from '@/components/PageHeader';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function IncomingCreate({
    title = 'Terima Barang Masuk',
    products = [],
    warehouses = [],
    preselectedId = null,
}) {
    const { data, setData, post, processing, errors } = useForm({
        product_id: preselectedId ? String(preselectedId) : '',
        warehouse_id: warehouses[0]?.id ? String(warehouses[0].id) : '',
        quantity: '',
        condition_notes: '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('dc.incoming.store'));
    };

    return (
        <AppLayout title={title}>
            <div className="mx-auto max-w-2xl">
                <PageHeader
                    title="Terima Barang dari UMKM"
                    subtitle={
                        <>
                            Pilih produk berstatus{' '}
                            <span className="font-semibold text-foreground">
                                Menunggu Pengiriman ke DC
                            </span>
                            . Setelah dicatat, stok gudang bertambah dan produk siap dipublikasikan oleh admin.
                        </>
                    }
                    backHref={route('dc.incoming.index')}
                    backLabel="Kembali ke barang masuk"
                />

                <div className="card p-6 sm:p-8">
                    {products.length === 0 ? (
                        <EmptyState
                            icon={Inbox}
                            title="Tidak ada produk menunggu"
                            description="Saat ini tidak ada produk yang menunggu pengiriman ke DC."
                        >
                            <Link href={route('dc.incoming.index')} className="btn-secondary">
                                Kembali
                            </Link>
                        </EmptyState>
                    ) : (
                        <form onSubmit={handleSubmit} className="flex flex-col gap-4">
                            <FormField label="Produk" name="product_id" required error={errors.product_id}>
                                <select
                                    id="product_id"
                                    name="product_id"
                                    required
                                    value={data.product_id}
                                    onChange={(e) => setData('product_id', e.target.value)}
                                    className="form-input"
                                >
                                    <option value="">Pilih produk</option>
                                    {products.map((product) => (
                                        <option key={product.id} value={product.id}>
                                            {product.name} — {product.umkm_name}
                                        </option>
                                    ))}
                                </select>
                            </FormField>

                            <div className="grid gap-4 sm:grid-cols-2">
                                <FormField
                                    label="Gudang Tujuan"
                                    name="warehouse_id"
                                    required
                                    error={errors.warehouse_id}
                                >
                                    <select
                                        id="warehouse_id"
                                        name="warehouse_id"
                                        required
                                        value={data.warehouse_id}
                                        onChange={(e) => setData('warehouse_id', e.target.value)}
                                        className="form-input"
                                    >
                                        {warehouses.map((warehouse) => (
                                            <option key={warehouse.id} value={warehouse.id}>
                                                {warehouse.name}
                                            </option>
                                        ))}
                                    </select>
                                </FormField>

                                <FormField
                                    label="Jumlah Diterima"
                                    name="quantity"
                                    type="number"
                                    min="1"
                                    required
                                    placeholder="0"
                                    value={data.quantity}
                                    onChange={(e) => setData('quantity', e.target.value)}
                                    error={errors.quantity}
                                />
                            </div>

                            <FormField
                                label="Catatan Kondisi Barang"
                                name="condition_notes"
                                multiline
                                rows={2}
                                placeholder="Contoh: kemasan utuh, kondisi baik"
                                value={data.condition_notes}
                                onChange={(e) => setData('condition_notes', e.target.value)}
                                error={errors.condition_notes}
                            />

                            <div className="flex justify-end gap-2.5 border-t border-border pt-4">
                                <Link href={route('dc.incoming.index')} className="btn-secondary">
                                    Batal
                                </Link>
                                <button type="submit" disabled={processing} className="btn-primary">
                                    <Inbox className="size-4" aria-hidden="true" />
                                    Catat Penerimaan
                                </button>
                            </div>
                        </form>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}
