import { Link, useForm } from '@inertiajs/react';
import { RefreshCw } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { FormField } from '@/components/FormField';
import { PageHeader } from '@/components/PageHeader';
import { StatusBadge } from '@/components/StatusBadge';
import { AppLayout } from '@/layouts/AppLayout';
import { cn, route } from '@/lib/utils';

export default function InventoryAdjust({ title = 'Penyesuaian Stok', inventory }) {
    const { data, setData, post, processing, errors } = useForm({
        quantity: String(inventory.quantity ?? 0),
        safety_stock:
            inventory.safety_stock !== null && inventory.safety_stock !== undefined
                ? String(inventory.safety_stock)
                : '',
        rack_location: inventory.rack_location ?? '',
        reason: '',
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('dc.inventories.adjust.store', inventory.id));
    };

    const movements = inventory.stock_movements ?? [];

    return (
        <AppLayout title={title}>
            <div className="mx-auto flex max-w-3xl flex-col gap-6">
                <PageHeader
                    title="Penyesuaian Stok"
                    subtitle={
                        <span className="tabular-nums">
                            {inventory.product_name} · {inventory.warehouse_name} · stok saat ini{' '}
                            <span className="font-bold text-foreground">{inventory.quantity}</span>
                        </span>
                    }
                    backHref={route('dc.inventories.index')}
                    backLabel="Kembali ke inventori"
                    className="mb-0"
                />

                <div className="card p-6 sm:p-8">
                    <form onSubmit={handleSubmit} className="grid gap-4 sm:grid-cols-2">
                        <FormField
                            label="Jumlah Stok Baru"
                            name="quantity"
                            type="number"
                            min="0"
                            required
                            value={data.quantity}
                            onChange={(e) => setData('quantity', e.target.value)}
                            error={errors.quantity}
                        />

                        <FormField
                            label="Batas Stok Aman"
                            name="safety_stock"
                            type="number"
                            min="0"
                            value={data.safety_stock}
                            onChange={(e) => setData('safety_stock', e.target.value)}
                            error={errors.safety_stock}
                        />

                        <FormField
                            label="Lokasi Rak"
                            name="rack_location"
                            placeholder="Contoh: R3-B"
                            value={data.rack_location}
                            onChange={(e) => setData('rack_location', e.target.value)}
                            error={errors.rack_location}
                        />

                        <div className="sm:col-span-2">
                            <FormField
                                label="Alasan Penyesuaian"
                                name="reason"
                                multiline
                                rows={2}
                                required
                                placeholder="Contoh: hasil stock opname, barang rusak, koreksi pencatatan"
                                value={data.reason}
                                onChange={(e) => setData('reason', e.target.value)}
                                error={errors.reason}
                            />
                        </div>

                        <div className="flex justify-end gap-2.5 border-t border-border pt-4 sm:col-span-2">
                            <Link href={route('dc.inventories.index')} className="btn-secondary">
                                Batal
                            </Link>
                            <button type="submit" disabled={processing} className="btn-primary">
                                Simpan Penyesuaian
                            </button>
                        </div>
                    </form>
                </div>

                <div className="card overflow-hidden">
                    <div className="border-b border-border px-6 py-4">
                        <h2 className="text-sm font-bold text-foreground">10 Pergerakan Terakhir</h2>
                    </div>
                    {movements.length === 0 ? (
                        <EmptyState icon={RefreshCw} title="Belum ada pergerakan" />
                    ) : (
                        <ul className="divide-y divide-border">
                            {movements.map((movement) => (
                                <li
                                    key={movement.id}
                                    className="flex items-center justify-between gap-3 px-6 py-3.5 text-sm"
                                >
                                    <div className="min-w-0">
                                        <div className="flex items-center gap-2">
                                            <StatusBadge color={movement.type.color}>
                                                {movement.type.label}
                                            </StatusBadge>
                                            <span className="text-xs text-muted-foreground tabular-nums">
                                                {movement.created_at_formatted}
                                            </span>
                                        </div>
                                        <p className="mt-1 truncate text-xs text-muted-foreground">
                                            {movement.reason}
                                        </p>
                                    </div>
                                    <div className="shrink-0 text-right tabular-nums">
                                        <p
                                            className={cn(
                                                'font-bold',
                                                movement.quantity >= 0
                                                    ? 'text-[var(--status-success)]'
                                                    : 'text-[var(--status-danger)]'
                                            )}
                                        >
                                            {movement.quantity >= 0 ? '+' : ''}
                                            {movement.quantity}
                                        </p>
                                        <p className="text-xs text-muted-foreground">
                                            {movement.quantity_before} → {movement.quantity_after}
                                        </p>
                                    </div>
                                </li>
                            ))}
                        </ul>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}
