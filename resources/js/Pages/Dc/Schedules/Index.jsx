import { Link, router } from '@inertiajs/react';
import { CalendarDays, Eye, Plus, RotateCcw } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function SchedulesIndex({
    title = 'Jadwal Distribusi',
    schedules,
    statuses = [],
    activeStatus = '',
}) {
    const items = schedules?.data ?? [];
    const hasActiveFilters = Boolean(activeStatus);

    const handleStatusChange = (event) => {
        const val = event.target.value;
        router.get(
            route('dc.schedules.index'),
            val ? { status: val } : {},
            { preserveState: true, preserveScroll: true, replace: true }
        );
    };

    const handleReset = () => {
        router.get(
            route('dc.schedules.index'),
            {},
            { preserveState: true, preserveScroll: true, replace: true }
        );
    };

    return (
        <AppLayout title={title}>
            <PageHeader
                title="Jadwal Distribusi"
                subtitle="Kelola rute, armada, dan tanggal pengiriman pesanan dari Distribution Center."
                breadcrumbs={[
                    { label: 'Distribution Center', href: route('dc.dashboard') },
                    { label: 'Jadwal Distribusi' },
                ]}
                actions={
                    <Link href={route('dc.schedules.create')} className="btn-primary">
                        <Plus className="size-4" aria-hidden="true" />
                        Buat Jadwal
                    </Link>
                }
            />

            <div className="card mb-5 flex flex-wrap items-center gap-2.5 p-3.5">
                <select
                    name="status"
                    aria-label="Filter status jadwal"
                    value={activeStatus}
                    onChange={handleStatusChange}
                    className="form-input !min-h-10 !w-auto !py-2"
                >
                    <option value="">Semua Status</option>
                    {statuses.map((status) => (
                        <option key={status.value} value={status.value}>
                            {status.label}
                        </option>
                    ))}
                </select>
                {hasActiveFilters && (
                    <Button type="button" variant="ghost" size="lg" onClick={handleReset}>
                        <RotateCcw data-icon="inline-start" aria-hidden="true" />
                        Reset
                    </Button>
                )}
            </div>

            <div className="card overflow-hidden">
                {items.length === 0 ? (
                    <EmptyState
                        icon={CalendarDays}
                        title="Belum ada jadwal distribusi"
                        description={
                            hasActiveFilters
                                ? 'Tidak ada jadwal dengan status tersebut.'
                                : 'Buat jadwal pengiriman untuk mengelompokkan pesanan.'
                        }
                    >
                        {hasActiveFilters ? (
                            <Button type="button" variant="outline" onClick={handleReset}>
                                Reset Filter
                            </Button>
                        ) : (
                            <Link href={route('dc.schedules.create')} className="btn-primary">
                                Buat Jadwal
                            </Link>
                        )}
                    </EmptyState>
                ) : (
                    <>
                        <div className="overflow-x-auto">
                            <table className="min-w-full divide-y divide-border">
                                <thead className="bg-muted/60">
                                    <tr>
                                        <th className="table-th">Kode</th>
                                        <th className="table-th">Judul</th>
                                        <th className="table-th">Tanggal</th>
                                        <th className="table-th">Tujuan</th>
                                        <th className="table-th text-right">Pesanan</th>
                                        <th className="table-th">Status</th>
                                        <th className="table-th text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((schedule) => (
                                        <tr
                                            key={schedule.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td font-mono text-xs font-semibold text-foreground">
                                                {schedule.code}
                                            </td>
                                            <td className="table-td font-medium text-foreground">
                                                {schedule.title}
                                            </td>
                                            <td className="table-td text-muted-foreground tabular-nums">
                                                {schedule.scheduled_date_formatted}
                                            </td>
                                            <td className="table-td max-w-48">
                                                <p className="line-clamp-1 text-foreground/85">
                                                    {schedule.destination}
                                                </p>
                                            </td>
                                            <td className="table-td text-right font-medium text-foreground tabular-nums">
                                                {schedule.orders_count}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color={schedule.status.color}>
                                                    {schedule.status.label}
                                                </StatusBadge>
                                            </td>
                                            <td className="table-td text-right">
                                                <Link
                                                    href={route('dc.schedules.show', schedule.uuid)}
                                                    className="btn-secondary !px-2.5 !py-1.5"
                                                    aria-label={`Detail ${schedule.code}`}
                                                >
                                                    <Eye className="size-4" aria-hidden="true" />
                                                </Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {schedules.links?.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={schedules.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
