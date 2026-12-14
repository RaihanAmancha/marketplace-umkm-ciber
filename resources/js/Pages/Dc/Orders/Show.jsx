import { router, useForm } from '@inertiajs/react';
import { ArrowUpFromLine, Check, Truck } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { FormField } from '@/components/FormField';
import { OrderStepper } from '@/components/OrderStepper';
import { PageHeader } from '@/components/PageHeader';
import { StatusBadge } from '@/components/StatusBadge';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

export default function DcOrdersShow({ title, order, schedules = [] }) {
    const { data, setData, post, processing, errors } = useForm({
        distribution_schedule_id: order.distribution_schedule_id
            ? String(order.distribution_schedule_id)
            : '',
    });

    const handleShip = (event) => {
        event.preventDefault();
        post(route('dc.orders.ship', order.uuid));
    };

    const handleComplete = () => {
        router.post(route('dc.orders.complete', order.uuid));
    };

    const items = order.items ?? [];
    const outgoingGoods = order.outgoing_goods ?? [];

    return (
        <AppLayout title={title || `Pesanan ${order.order_number}`}>
            <div className="mx-auto flex max-w-5xl flex-col gap-6">
                <PageHeader
                    title={order.order_number}
                    subtitle={`Pesanan oleh ${order.user_name} · ${order.created_at_formatted}`}
                    backHref={route('dc.orders.index')}
                    backLabel="Kembali ke daftar pesanan"
                    badge={<StatusBadge color={order.status.color}>{order.status.label}</StatusBadge>}
                    className="mb-0"
                />

                <OrderStepper status={order.status} />

                <div className="grid gap-6 lg:grid-cols-12">
                    <div className="flex flex-col gap-6 lg:col-span-8">
                        <section className="card overflow-hidden">
                            <div className="border-b border-border px-6 py-4">
                                <h2 className="text-sm font-bold text-foreground">
                                    Barang yang Disiapkan
                                </h2>
                            </div>
                            <div className="overflow-x-auto">
                                <table className="min-w-full divide-y divide-border">
                                    <thead className="bg-muted/60">
                                        <tr>
                                            <th className="table-th">Produk</th>
                                            <th className="table-th">UMKM</th>
                                            <th className="table-th text-right">Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y divide-border">
                                        {items.map((item) => (
                                            <tr key={item.id} className="transition-colors hover:bg-muted/45">
                                                <td className="table-td">
                                                    <p className="font-semibold text-foreground">
                                                        {item.product_name}
                                                    </p>
                                                    {item.product_sku && (
                                                        <p className="font-mono text-xs text-muted-foreground">
                                                            {item.product_sku}
                                                        </p>
                                                    )}
                                                </td>
                                                <td className="table-td text-foreground/85">{item.umkm_name}</td>
                                                <td className="table-td text-right font-bold text-foreground tabular-nums">
                                                    {item.quantity}
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <section className="card overflow-hidden">
                            <div className="border-b border-border px-6 py-4">
                                <h2 className="text-sm font-bold text-foreground">
                                    Barang Keluar Terkait
                                </h2>
                            </div>
                            {outgoingGoods.length === 0 ? (
                                <EmptyState
                                    icon={ArrowUpFromLine}
                                    title="Belum ada barang keluar"
                                    description="Barang keluar dibuat otomatis setelah pembayaran diverifikasi."
                                />
                            ) : (
                                <ul className="divide-y divide-border">
                                    {outgoingGoods.map((outgoing) => (
                                        <li
                                            key={outgoing.id}
                                            className="flex items-center justify-between gap-3 px-6 py-3.5 text-sm"
                                        >
                                            <div>
                                                <p className="font-mono text-xs font-semibold text-foreground">
                                                    {outgoing.code}
                                                </p>
                                                <p className="mt-0.5 text-xs text-muted-foreground">
                                                    {outgoing.product_name} · {outgoing.warehouse_name}
                                                </p>
                                            </div>
                                            <span className="font-semibold text-foreground tabular-nums">
                                                {outgoing.quantity} pcs
                                            </span>
                                        </li>
                                    ))}
                                </ul>
                            )}
                        </section>
                    </div>

                    <div className="flex flex-col gap-4 lg:col-span-4">
                        <section className="card flex flex-col gap-3 p-5">
                            <h2 className="text-sm font-bold text-foreground">Aksi Pengiriman</h2>

                            {order.can_ship && (
                                <form onSubmit={handleShip} className="flex flex-col gap-3">
                                    {order.shipping_method === 'delivery' && schedules.length > 0 && (
                                        <FormField
                                            label="Jadwal Distribusi (opsional)"
                                            name="distribution_schedule_id"
                                            error={errors.distribution_schedule_id}
                                        >
                                            <select
                                                id="distribution_schedule_id"
                                                name="distribution_schedule_id"
                                                value={data.distribution_schedule_id}
                                                onChange={(e) =>
                                                    setData('distribution_schedule_id', e.target.value)
                                                }
                                                className="form-input"
                                            >
                                                <option value="">— Tanpa jadwal —</option>
                                                {schedules.map((schedule) => (
                                                    <option key={schedule.id} value={schedule.id}>
                                                        {schedule.code} · {schedule.scheduled_date_formatted}
                                                    </option>
                                                ))}
                                            </select>
                                        </FormField>
                                    )}
                                    <button type="submit" disabled={processing} className="btn-primary w-full">
                                        <Truck className="size-4" aria-hidden="true" />
                                        {order.shipping_method === 'delivery'
                                            ? 'Tandai Dikirim'
                                            : 'Tandai Siap Diambil'}
                                    </button>
                                </form>
                            )}

                            {order.can_complete && (
                                <button
                                    type="button"
                                    onClick={handleComplete}
                                    className="btn-primary w-full"
                                >
                                    <Check className="size-4" aria-hidden="true" />
                                    Tandai Selesai
                                </button>
                            )}

                            {!order.can_ship && !order.can_complete && (
                                <p className="text-sm text-muted-foreground">
                                    Tidak ada aksi yang tersedia untuk status pesanan ini.
                                </p>
                            )}
                        </section>

                        <section className="card flex flex-col gap-3.5 p-5">
                            <h2 className="text-sm font-bold text-foreground">Info Pesanan</h2>
                            <dl className="flex flex-col gap-2.5 text-sm">
                                <div className="flex justify-between gap-2">
                                    <dt className="text-muted-foreground">Pelanggan</dt>
                                    <dd className="font-semibold text-foreground">{order.user_name}</dd>
                                </div>
                                <div className="flex justify-between gap-2">
                                    <dt className="text-muted-foreground">Penerima</dt>
                                    <dd className="text-foreground/85">{order.recipient_name}</dd>
                                </div>
                                <div className="flex justify-between gap-2">
                                    <dt className="text-muted-foreground">Telepon</dt>
                                    <dd className="text-foreground/85 tabular-nums">
                                        {order.recipient_phone}
                                    </dd>
                                </div>
                                <div className="flex justify-between gap-2">
                                    <dt className="text-muted-foreground">Metode</dt>
                                    <dd className="text-foreground/85">
                                        {order.shipping_method === 'delivery' ? 'Diantar' : 'Ambil di DC'}
                                    </dd>
                                </div>
                                {order.shipping_address && (
                                    <div className="flex flex-col gap-0.5">
                                        <dt className="text-muted-foreground">Alamat</dt>
                                        <dd className="text-foreground/85">{order.shipping_address}</dd>
                                    </div>
                                )}
                                <div className="flex justify-between border-t border-border pt-2.5">
                                    <dt className="font-semibold text-foreground">Total</dt>
                                    <dd className="font-bold text-primary tabular-nums">
                                        {rupiah(order.total)}
                                    </dd>
                                </div>
                                {order.distribution_schedule_code && (
                                    <div className="flex justify-between gap-2">
                                        <dt className="text-muted-foreground">Jadwal</dt>
                                        <dd className="font-mono text-xs text-foreground/85">
                                            {order.distribution_schedule_code}
                                        </dd>
                                    </div>
                                )}
                            </dl>
                        </section>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
