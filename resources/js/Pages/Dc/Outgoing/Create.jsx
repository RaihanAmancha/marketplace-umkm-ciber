import { Link, useForm } from '@inertiajs/react';
import { ArrowUpFromLine } from 'lucide-react';
import { FormField } from '@/components/FormField';
import { PageHeader } from '@/components/PageHeader';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function OutgoingCreate({ title = 'Rilis Barang Keluar', products = [], warehouses = [] }) {
    const { data, setData, post, processing, errors } = useForm({
        product_id: '',
        warehouse_id: warehouses[0]?.id ? String(warehouses[0].id) : '',
        quantity: '',
        destination: '',
        notes: '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('dc.outgoing.store'));
    };

    return (
        <AppLayout title={title}>
            <div className="mx-auto max-w-2xl">
                <PageHeader
                    title="Rilis Barang Keluar (Manual)"
                    subtitle="Untuk pengeluaran non-pesanan, misalnya pengembalian ke UMKM, sampel, atau barang rusak. Pengeluaran untuk pesanan berjalan otomatis saat pembayaran diverifikasi."
                    backHref={route('dc.outgoing.index')}
                    backLabel="Kembali ke barang keluar"
                />

                <div className="card p-6 sm:p-8">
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
                                        {product.name} (stok gudang: {product.total_stock})
                                    </option>
                                ))}
                            </select>
                        </FormField>

                        <div className="grid gap-4 sm:grid-cols-2">
                            <FormField label="Gudang Asal" name="warehouse_id" required error={errors.warehouse_id}>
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
                                label="Jumlah"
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
                            label="Tujuan"
                            name="destination"
                            required
                            placeholder="Contoh: dikembalikan ke UMKM Dapur Rahma"
                            value={data.destination}
                            onChange={(e) => setData('destination', e.target.value)}
                            error={errors.destination}
                        />

                        <FormField
                            label="Catatan"
                            name="notes"
                            multiline
                            rows={2}
                            placeholder="Alasan pengeluaran barang"
                            value={data.notes}
                            onChange={(e) => setData('notes', e.target.value)}
                            error={errors.notes}
                        />

                        <div className="flex justify-end gap-2.5 border-t border-border pt-4">
                            <Link href={route('dc.outgoing.index')} className="btn-secondary">
                                Batal
                            </Link>
                            <button type="submit" disabled={processing} className="btn-primary">
                                <ArrowUpFromLine className="size-4" aria-hidden="true" />
                                Rilis Barang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AppLayout>
    );
}
