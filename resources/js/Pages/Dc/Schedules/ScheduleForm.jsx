import { FormField } from '@/components/FormField';
import { rupiah } from '@/lib/utils';

export function ScheduleForm({ data, setData, errors, warehouses = [], assignableOrders = [] }) {
    const toggleOrder = (orderId) => {
        const current = data.order_ids ?? [];
        if (current.includes(orderId)) {
            setData(
                'order_ids',
                current.filter((id) => id !== orderId)
            );
        } else {
            setData('order_ids', [...current, orderId]);
        }
    };

    return (
        <div className="flex flex-col gap-6">
            <div className="grid gap-4 sm:grid-cols-2">
                <div className="sm:col-span-2">
                    <FormField
                        label="Judul Jadwal"
                        name="title"
                        required
                        placeholder="Contoh: Pengiriman Area Beji"
                        value={data.title}
                        onChange={(e) => setData('title', e.target.value)}
                        error={errors.title}
                    />
                </div>

                <FormField label="Gudang" name="warehouse_id" required error={errors.warehouse_id}>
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
                    label="Tanggal Distribusi"
                    name="scheduled_date"
                    type="date"
                    required
                    value={data.scheduled_date}
                    onChange={(e) => setData('scheduled_date', e.target.value)}
                    error={errors.scheduled_date}
                />

                <FormField
                    label="Nama Pengemudi"
                    name="driver_name"
                    value={data.driver_name}
                    onChange={(e) => setData('driver_name', e.target.value)}
                    error={errors.driver_name}
                />

                <FormField
                    label="Nomor Kendaraan"
                    name="vehicle_number"
                    placeholder="B 1234 ABC"
                    value={data.vehicle_number}
                    onChange={(e) => setData('vehicle_number', e.target.value)}
                    error={errors.vehicle_number}
                />

                <div className="sm:col-span-2">
                    <FormField
                        label="Tujuan"
                        name="destination"
                        required
                        placeholder="Area atau alamat tujuan"
                        value={data.destination}
                        onChange={(e) => setData('destination', e.target.value)}
                        error={errors.destination}
                    />
                </div>

                <div className="sm:col-span-2">
                    <FormField
                        label="Catatan"
                        name="notes"
                        multiline
                        rows={2}
                        value={data.notes}
                        onChange={(e) => setData('notes', e.target.value)}
                        error={errors.notes}
                    />
                </div>
            </div>

            <div className="flex flex-col gap-2 border-t border-border pt-5">
                <div>
                    <p className="form-label !mb-0.5">Pesanan yang Diangkut</p>
                    <p className="text-xs text-muted-foreground">
                        Pesanan berbayar dengan metode pengiriman &ldquo;diantar&rdquo; yang belum masuk jadwal lain.
                    </p>
                </div>

                {assignableOrders.length === 0 ? (
                    <p className="rounded-lg border border-dashed border-border p-4 text-sm text-muted-foreground">
                        Tidak ada pesanan yang dapat dijadwalkan saat ini.
                    </p>
                ) : (
                    <div className="flex max-h-56 flex-col gap-1.5 overflow-y-auto rounded-lg border border-border p-3">
                        {assignableOrders.map((order) => (
                            <label
                                key={order.id}
                                className="flex cursor-pointer items-center gap-3 rounded-md px-2 py-1.5 text-sm text-foreground/90 transition-colors hover:bg-muted"
                            >
                                <input
                                    type="checkbox"
                                    checked={(data.order_ids ?? []).includes(order.id)}
                                    onChange={() => toggleOrder(order.id)}
                                    className="size-4 rounded border-input text-primary focus:ring-ring"
                                />
                                <span className="font-mono text-xs font-semibold text-foreground">
                                    {order.order_number}
                                </span>
                                <span className="text-muted-foreground tabular-nums">
                                    — {order.recipient_name} · {rupiah(order.total)}
                                </span>
                            </label>
                        ))}
                    </div>
                )}

                {errors.order_ids && (
                    <p role="alert" className="text-xs font-medium text-destructive">
                        {errors.order_ids}
                    </p>
                )}
            </div>
        </div>
    );
}
