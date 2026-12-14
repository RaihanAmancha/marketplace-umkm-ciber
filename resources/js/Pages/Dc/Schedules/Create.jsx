import { Link, useForm } from '@inertiajs/react';
import { PageHeader } from '@/components/PageHeader';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';
import { ScheduleForm } from './ScheduleForm';

export default function SchedulesCreate({
    title = 'Buat Jadwal Distribusi',
    warehouses = [],
    assignableOrders = [],
}) {
    const { data, setData, post, processing, errors } = useForm({
        title: '',
        warehouse_id: warehouses[0]?.id ? String(warehouses[0].id) : '',
        scheduled_date: '',
        driver_name: '',
        vehicle_number: '',
        destination: '',
        notes: '',
        order_ids: [],
    });

    const handleSubmit = (event) => {
        event.preventDefault();
        post(route('dc.schedules.store'));
    };

    return (
        <AppLayout title={title}>
            <div className="mx-auto max-w-3xl">
                <PageHeader
                    title="Buat Jadwal Distribusi"
                    subtitle="Tentukan tanggal keberangkatan, armada, dan pesanan yang diangkut."
                    backHref={route('dc.schedules.index')}
                    backLabel="Kembali ke daftar jadwal"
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
                            <Link href={route('dc.schedules.index')} className="btn-secondary">
                                Batal
                            </Link>
                            <button type="submit" disabled={processing} className="btn-primary">
                                Simpan Jadwal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </AppLayout>
    );
}
