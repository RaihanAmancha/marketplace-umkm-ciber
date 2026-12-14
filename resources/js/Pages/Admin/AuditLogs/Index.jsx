import { useState } from 'react';
import { router } from '@inertiajs/react';
import { Clock, RotateCcw, Search } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function AuditLogsIndex({ logs, events = [], filters = {} }) {
    const [search, setSearch] = useState(filters.q ?? '');
    const [eventFilter, setEventFilter] = useState(filters.event ?? '');

    const items = logs?.data ?? [];
    const hasActiveFilters = Boolean(search || eventFilter || filters.q || filters.event);

    const applyFilters = (nextSearch, nextEvent) => {
        const params = {};
        if (nextSearch) params.q = nextSearch;
        if (nextEvent) params.event = nextEvent;

        router.get(route('admin.audit-logs.index'), params, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const handleSubmit = (event) => {
        event.preventDefault();
        applyFilters(search, eventFilter);
    };

    const handleEventChange = (event) => {
        const nextEvent = event.target.value;
        setEventFilter(nextEvent);
        applyFilters(search, nextEvent);
    };

    const handleReset = () => {
        setSearch('');
        setEventFilter('');
        applyFilters('', '');
    };

    return (
        <AppLayout title="Audit Log">
            <PageHeader
                title="Audit Log Sistem"
                subtitle="Jejak aktivitas keamanan, perubahan status, dan transaksi penting di seluruh platform."
                breadcrumbs={[
                    { label: 'Admin', href: route('admin.dashboard') },
                    { label: 'Audit Log' },
                ]}
            />

            <form
                onSubmit={handleSubmit}
                className="card mb-5 flex flex-wrap items-center gap-2.5 p-3.5"
            >
                <div className="relative min-w-56 flex-1 sm:max-w-sm">
                    <Search
                        className="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted-foreground"
                        aria-hidden="true"
                    />
                    <input
                        type="search"
                        name="q"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari deskripsi atau nama pengguna..."
                        className="form-input !min-h-10 !py-2 !pl-10"
                    />
                </div>
                <select
                    name="event"
                    value={eventFilter}
                    onChange={handleEventChange}
                    aria-label="Filter aktivitas audit log"
                    className="form-input !min-h-10 !w-auto max-w-56 !py-2"
                >
                    <option value="">Semua Aktivitas</option>
                    {events.map((item) => (
                        <option key={item.value} value={item.value}>
                            {item.label}
                        </option>
                    ))}
                </select>
                <Button type="submit" variant="secondary" size="lg">
                    Cari
                </Button>
                {hasActiveFilters && (
                    <Button type="button" variant="ghost" size="lg" onClick={handleReset}>
                        <RotateCcw data-icon="inline-start" aria-hidden="true" />
                        Reset
                    </Button>
                )}
            </form>

            <div className="card overflow-hidden">
                {items.length === 0 ? (
                    <EmptyState
                        icon={Clock}
                        title="Belum ada catatan audit"
                        description={
                            hasActiveFilters
                                ? 'Tidak ditemukan aktivitas yang sesuai dengan filter.'
                                : 'Aktivitas sistem akan tercatat otomatis di sini.'
                        }
                    >
                        {hasActiveFilters && (
                            <Button type="button" variant="outline" onClick={handleReset}>
                                Reset Filter
                            </Button>
                        )}
                    </EmptyState>
                ) : (
                    <>
                        <div className="overflow-x-auto">
                            <table className="min-w-full divide-y divide-border">
                                <thead className="bg-muted/60">
                                    <tr>
                                        <th className="table-th">Waktu</th>
                                        <th className="table-th">Pengguna</th>
                                        <th className="table-th">Aktivitas</th>
                                        <th className="table-th">Deskripsi</th>
                                        <th className="table-th">IP</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((log) => (
                                        <tr
                                            key={log.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td whitespace-nowrap text-muted-foreground tabular-nums">
                                                {log.created_at_formatted}
                                            </td>
                                            <td className="table-td font-medium text-foreground">
                                                {log.user_name}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color="cobalt">{log.event_label}</StatusBadge>
                                            </td>
                                            <td className="table-td max-w-md">
                                                <p className="line-clamp-2 text-foreground/90">{log.description}</p>
                                            </td>
                                            <td className="table-td font-mono text-xs text-muted-foreground tabular-nums">
                                                {log.ip_address}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {logs?.links && logs.links.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={logs.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
