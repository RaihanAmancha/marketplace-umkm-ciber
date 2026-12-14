import { useState } from 'react';
import { Link, router, useForm } from '@inertiajs/react';
import { ShoppingBag, SquarePen, Trash2 } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { MotionModal } from '@/components/MotionModal';
import { PageHeader } from '@/components/PageHeader';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route, rupiah } from '@/lib/utils';

export default function SchedulesShow({ title, schedule, statuses = [] }) {
    const [deleteModalOpen, setDeleteModalOpen] = useState(false);

    const { data, setData, post, processing } = useForm({
        status: schedule.status.value,
    });

    const handleStatusSubmit = (event) => {
        event.preventDefault();
        post(route('dc.schedules.status', schedule.uuid));
    };

    const handleDelete = () => {
        router.delete(route('dc.schedules.destroy', schedule.uuid), {
            onFinish: () => setDeleteModalOpen(false),
        });
    };

    const orders = schedule.orders ?? [];

    return (
        <AppLayout title={title || `Jadwal ${schedule.code}`}>
            <div className="mx-auto flex max-w-5xl flex-col gap-6">
                <PageHeader
                    title={schedule.title}
                    subtitle={<span className="font-mono text-xs">{schedule.code}</span>}
                    backHref={route('dc.schedules.index')}
                    backLabel="Kembali ke daftar jadwal"
                    badge={<StatusBadge color={schedule.status.color}>{schedule.status.label}</StatusBadge>}
                    className="mb-0"
                    actions={
                        <>
                            {schedule.can_update && (
                                <Link href={route('dc.schedules.edit', schedule.uuid)} className="btn-secondary">
                                    <SquarePen className="size-4" aria-hidden="true" />
                                    Edit
                                </Link>
                            )}
                            {schedule.can_delete && (
                                <button
                                    type="button"
                                    onClick={() => setDeleteModalOpen(true)}
                                    className="btn-danger"
                                >
                                    <Trash2 className="size-4" aria-hidden="true" />
                                    Hapus
                                </button>
                            )}
                        </>
                    }
                />

                <section className="card flex flex-col gap-6 p-6">
                    <dl className="surface-muted grid gap-4 p-4 text-sm sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">
                                Tanggal Distribusi
                            </dt>
                            <dd className="mt-0.5 font-semibold text-foreground tabular-nums">
                                {schedule.scheduled_date_formatted}
                            </dd>
                        </div>
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Gudang</dt>
                            <dd className="mt-0.5 font-semibold text-foreground">
                                {schedule.warehouse_name}
                            </dd>
                        </div>
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Tujuan</dt>
                            <dd className="mt-0.5 font-semibold text-foreground">
                                {schedule.destination}
                            </dd>
                        </div>
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Pengemudi</dt>
                            <dd className="mt-0.5 font-semibold text-foreground">
                                {schedule.driver_name || '—'}
                            </dd>
                        </div>
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Kendaraan</dt>
                            <dd className="mt-0.5 font-mono font-semibold text-foreground">
                                {schedule.vehicle_number || '—'}
                            </dd>
                        </div>
                        <div>
                            <dt className="text-xs font-medium text-muted-foreground">Dibuat oleh</dt>
                            <dd className="mt-0.5 font-semibold text-foreground">
                                {schedule.creator_name}
                            </dd>
                        </div>
                        {schedule.notes && (
                            <div className="sm:col-span-2 lg:col-span-3">
                                <dt className="text-xs font-medium text-muted-foreground">Catatan</dt>
                                <dd className="mt-0.5 text-foreground/85">{schedule.notes}</dd>
                            </div>
                        )}
                    </dl>

                    {schedule.can_update && (
                        <form
                            onSubmit={handleStatusSubmit}
                            className="flex flex-wrap items-end gap-2.5 border-t border-border pt-5"
                        >
                            <div>
                                <label htmlFor="status" className="form-label">
                                    Ubah Status
                                </label>
                                <select
                                    id="status"
                                    name="status"
                                    value={data.status}
                                    onChange={(e) => setData('status', e.target.value)}
                                    className="form-input !min-h-10 !w-auto !py-2"
                                >
                                    {statuses.map((status) => (
                                        <option key={status.value} value={status.value}>
                                            {status.label}
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <button type="submit" disabled={processing} className="btn-primary !py-2">
                                Perbarui Status
                            </button>
                        </form>
                    )}
                </section>

                <section className="card overflow-hidden">
                    <div className="border-b border-border px-6 py-4">
                        <h2 className="text-sm font-bold text-foreground">
                            Pesanan dalam Jadwal ({orders.length})
                        </h2>
                    </div>
                    {orders.length === 0 ? (
                        <EmptyState
                            icon={ShoppingBag}
                            title="Belum ada pesanan"
                            description="Tambahkan pesanan melalui halaman edit jadwal."
                        />
                    ) : (
                        <div className="overflow-x-auto">
                            <table className="min-w-full divide-y divide-border">
                                <thead className="bg-muted/60">
                                    <tr>
                                        <th className="table-th">No. Pesanan</th>
                                        <th className="table-th">Penerima</th>
                                        <th className="table-th">Alamat</th>
                                        <th className="table-th text-right">Total</th>
                                        <th className="table-th">Status</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {orders.map((order) => (
                                        <tr
                                            key={order.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td">
                                                <Link
                                                    href={route('dc.orders.show', order.uuid)}
                                                    className="font-mono text-xs font-semibold text-primary hover:underline"
                                                >
                                                    {order.order_number}
                                                </Link>
                                            </td>
                                            <td className="table-td text-foreground/90">
                                                {order.recipient_name} ·{' '}
                                                <span className="tabular-nums">{order.recipient_phone}</span>
                                            </td>
                                            <td className="table-td max-w-56">
                                                <p className="line-clamp-1 text-muted-foreground">
                                                    {order.shipping_address}
                                                </p>
                                            </td>
                                            <td className="table-td text-right font-semibold text-foreground tabular-nums">
                                                {rupiah(order.total)}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color={order.status.color}>
                                                    {order.status.label}
                                                </StatusBadge>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </section>
            </div>

            {schedule.can_delete && (
                <MotionModal
                    open={deleteModalOpen}
                    onOpenChange={setDeleteModalOpen}
                    title="Hapus Jadwal Distribusi"
                    description={
                        <>
                            Hapus jadwal{' '}
                            <span className="font-mono font-semibold text-foreground">{schedule.code}</span>?
                            Pesanan yang terhubung akan dilepas dari jadwal ini.
                        </>
                    }
                    footer={
                        <>
                            <Button
                                type="button"
                                variant="outline"
                                onClick={() => setDeleteModalOpen(false)}
                            >
                                Batal
                            </Button>
                            <Button
                                type="button"
                                variant="destructive"
                                onClick={handleDelete}
                                className="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                            >
                                Ya, Hapus
                            </Button>
                        </>
                    }
                />
            )}
        </AppLayout>
    );
}
