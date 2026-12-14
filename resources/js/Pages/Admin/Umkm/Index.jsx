import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { Eye, RotateCcw, Search, Store } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function UmkmIndex({ profiles, statuses = [], filters = {} }) {
    const [search, setSearch] = useState(filters.q ?? '');
    const [status, setStatus] = useState(filters.status ?? '');

    const items = profiles?.data ?? [];
    const hasActiveFilters = Boolean(search || status || filters.q || filters.status);

    const applyFilters = (nextSearch, nextStatus) => {
        const params = {};
        if (nextSearch) params.q = nextSearch;
        if (nextStatus) params.status = nextStatus;

        router.get(route('admin.umkm.index'), params, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const handleSubmit = (event) => {
        event.preventDefault();
        applyFilters(search, status);
    };

    const handleStatusChange = (event) => {
        const nextStatus = event.target.value;
        setStatus(nextStatus);
        applyFilters(search, nextStatus);
    };

    const handleReset = () => {
        setSearch('');
        setStatus('');
        applyFilters('', '');
    };

    return (
        <AppLayout title="Manajemen UMKM">
            <PageHeader
                title="Keanggotaan UMKM"
                subtitle="Kelola pendaftaran, verifikasi legalitas NIB, dan status keaktifan anggota UMKM CIBER Depok."
                breadcrumbs={[
                    { label: 'Admin', href: route('admin.dashboard') },
                    { label: 'UMKM' },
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
                        placeholder="Cari nama usaha, pemilik, atau NIB..."
                        className="form-input !min-h-10 !py-2 !pl-10"
                    />
                </div>
                <select
                    name="status"
                    value={status}
                    onChange={handleStatusChange}
                    aria-label="Filter status UMKM"
                    className="form-input !min-h-10 !w-auto !py-2"
                >
                    <option value="">Semua Status</option>
                    {statuses.map((item) => (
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
                        icon={Store}
                        title="Tidak ada data UMKM"
                        description={
                            hasActiveFilters
                                ? 'Tidak ditemukan UMKM yang sesuai dengan filter pencarian.'
                                : 'Belum ada UMKM yang terdaftar.'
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
                                        <th className="table-th">Usaha</th>
                                        <th className="table-th">Pemilik</th>
                                        <th className="table-th">Jenis</th>
                                        <th className="table-th text-right">Produk</th>
                                        <th className="table-th">Terdaftar</th>
                                        <th className="table-th">Status</th>
                                        <th className="table-th text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((profile) => (
                                        <tr
                                            key={profile.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td">
                                                <p className="font-semibold text-foreground">
                                                    {profile.business_name}
                                                </p>
                                                <p className="text-xs text-muted-foreground">{profile.city}</p>
                                            </td>
                                            <td className="table-td text-foreground/90">{profile.owner_name}</td>
                                            <td className="table-td text-muted-foreground">
                                                {profile.business_type}
                                            </td>
                                            <td className="table-td text-right font-medium text-foreground tabular-nums">
                                                {profile.products_count}
                                            </td>
                                            <td className="table-td text-muted-foreground tabular-nums">
                                                {profile.created_at_formatted}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color={profile.status.color}>
                                                    {profile.status.label}
                                                </StatusBadge>
                                            </td>
                                            <td className="table-td text-right">
                                                <Link
                                                    href={profile.show_url}
                                                    className="btn-secondary !px-2.5 !py-1.5"
                                                    aria-label={`Detail ${profile.business_name}`}
                                                >
                                                    <Eye className="size-4" aria-hidden="true" />
                                                </Link>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {profiles?.links && profiles.links.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={profiles.links} />
                            </div>
                        )}
                    </>
                )}
            </div>
        </AppLayout>
    );
}
