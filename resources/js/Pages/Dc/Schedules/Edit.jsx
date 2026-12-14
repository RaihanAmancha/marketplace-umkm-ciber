import { Link, useForm } from '@inertiajs/react';
import { PageHeader } from '@/components/PageHeader';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';
import { ScheduleForm } from './ScheduleForm';

export default function SchedulesEdit({
    title = 'Edit Jadwal Distribusi',
    schedule,
    warehouses = [],
    assignableOrders = [],
}) {
    const { data, setData, put, processing, errors } = useForm({
        title: schedule.title ?? '',
        warehouse_id: schedule.warehouse_id
            ? String(schedule.warehouse_id)
            : warehouses[0]?.id
              ? String(warehouses[0].id)
              : '',
        scheduled_date: schedule.scheduled_date ?? '',
        driver_name: schedule.driver_name ?? '',
        vehicle_number: schedule.vehicle_number ?? '',
        destination: schedule.destination ?? '',
        notes: schedule.notes ?? '',
        order_ids: schedule.order_ids ?? [],
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        put(route('dc.schedules.update', schedule.uuid));
    };

    return (
        <AppLayout title={title}>
            <div className="mx-auto max-w-3xl">
                <PageHeader
                    title={
                        <>
                            Edit Jadwal: <span className="font-mono">{schedule.code}</span>
                        </>
                    }
                    subtitle="Perbarui detail rute, armada, atau daftar pesanan pada jadwal ini."
                    backHref={route('dc.schedules.show', schedule.uuid)}
                    backLabel="Kembali ke detail jadwal"
                />

                <div className="card p-6 sm:p-8">
                    <form onSubmit={handleSubmit} className="flex flex-col gap-6">
                        <ScheduleForm
                            data={data}
                            setData={setData}
                            errors={errors}
                            warehouses={warehouses}
                            assignableOrders={assignableOrders}
                        />

                        <div className="flex justify-end gap-2.5 border-t border-border pt-5">
                            <Link href={route('dc.schedules.show', schedule.uuid)} className="btn-secondary">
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
