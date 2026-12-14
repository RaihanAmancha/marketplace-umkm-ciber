import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { Check, Pencil, Plus, RotateCcw, Search, Trash2, Users, XCircle } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { MotionModal } from '@/components/MotionModal';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { StatusBadge } from '@/components/StatusBadge';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { route } from '@/lib/utils';

export default function UsersIndex({ users, roles = [], filters = {} }) {
    const [search, setSearch] = useState(filters.q ?? '');
    const [role, setRole] = useState(filters.role ?? '');
    const [deleteTarget, setDeleteTarget] = useState(null);

    const items = users?.data ?? [];
    const hasActiveFilters = Boolean(search || role || filters.q || filters.role);

    const applyFilters = (nextSearch, nextRole) => {
        const params = {};
        if (nextSearch) params.q = nextSearch;
        if (nextRole) params.role = nextRole;

        router.get(route('admin.users.index'), params, {
            preserveState: true,
            preserveScroll: true,
            replace: true,
        });
    };

    const handleSubmit = (event) => {
        event.preventDefault();
        applyFilters(search, role);
    };

    const handleRoleChange = (event) => {
        const nextRole = event.target.value;
        setRole(nextRole);
        applyFilters(search, nextRole);
    };

    const handleReset = () => {
        setSearch('');
        setRole('');
        applyFilters('', '');
    };

    const handleToggleActive = (user) => {
        router.post(user.toggle_active_url, {}, { preserveScroll: true });
    };

    const handleDelete = () => {
        if (!deleteTarget) return;
        router.delete(deleteTarget.destroy_url, {
            preserveScroll: true,
            onFinish: () => setDeleteTarget(null),
        });
    };

    return (
        <AppLayout title="Manajemen Pengguna">
            <PageHeader
                title="Manajemen Pengguna"
                subtitle="Kelola akun operator, admin, tim keuangan, petugas DC, anggota UMKM, dan pelanggan."
                breadcrumbs={[
                    { label: 'Admin', href: route('admin.dashboard') },
                    { label: 'Pengguna' },
                ]}
                actions={
                    <Link href={route('admin.users.create')} className="btn-primary">
                        <Plus className="size-4" aria-hidden="true" /> Tambah Pengguna
                    </Link>
                }
            />

            <form
                onSubmit={handleSubmit}
                className="card mb-5 flex flex-wrap items-center gap-2.5 p-3.5"
            >
                <div className="relative min-w-48 flex-1 sm:max-w-sm">
                    <Search
                        className="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted-foreground"
                        aria-hidden="true"
                    />
                    <input
                        type="search"
                        name="q"
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari nama atau email..."
                        className="form-input !min-h-10 !py-2 !pl-10"
                    />
                </div>
                <select
                    name="role"
                    value={role}
                    onChange={handleRoleChange}
                    aria-label="Filter peran pengguna"
                    className="form-input !min-h-10 !w-auto !py-2"
                >
                    <option value="">Semua Peran</option>
                    {roles.map((item) => (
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
                        icon={Users}
                        title="Tidak ada pengguna"
                        description={
                            hasActiveFilters
                                ? 'Tidak ditemukan pengguna yang cocok dengan filter.'
                                : 'Belum ada pengguna terdaftar.'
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
                                        <th className="table-th">Pengguna</th>
                                        <th className="table-th">Peran</th>
                                        <th className="table-th">Login Terakhir</th>
                                        <th className="table-th">Status</th>
                                        <th className="table-th text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {items.map((user) => (
                                        <tr
                                            key={user.id}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            <td className="table-td">
                                                <div className="flex items-center gap-3">
                                                    <span className="flex size-9 shrink-0 items-center justify-center rounded-full bg-accent text-sm font-bold text-accent-foreground">
                                                        {user.name?.slice(0, 1).toUpperCase()}
                                                    </span>
                                                    <div className="min-w-0">
                                                        <p className="truncate font-semibold text-foreground">
                                                            {user.name}
                                                        </p>
                                                        <p className="truncate text-xs text-muted-foreground">
                                                            {user.email}
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color="cobalt">{user.role_name}</StatusBadge>
                                            </td>
                                            <td className="table-td text-muted-foreground tabular-nums">
                                                {user.last_login_ago}
                                            </td>
                                            <td className="table-td">
                                                <StatusBadge color={user.is_active ? 'emerald' : 'red'}>
                                                    {user.is_active ? 'Aktif' : 'Nonaktif'}
                                                </StatusBadge>
                                            </td>
                                            <td className="table-td">
                                                <div className="flex justify-end gap-1.5">
                                                    <Link
                                                        href={user.edit_url}
                                                        className="btn-secondary !px-2.5 !py-1.5"
                                                        aria-label={`Edit ${user.name}`}
                                                    >
                                                        <Pencil className="size-4" aria-hidden="true" />
                                                    </Link>
                                                    {!user.is_self && (
                                                        <>
                                                            <button
                                                                type="button"
                                                                onClick={() => handleToggleActive(user)}
                                                                className="btn-secondary !px-2.5 !py-1.5"
                                                                aria-label={
                                                                    user.is_active
                                                                        ? `Nonaktifkan ${user.name}`
                                                                        : `Aktifkan ${user.name}`
                                                                }
                                                            >
                                                                {user.is_active ? (
                                                                    <XCircle
                                                                        className="size-4"
                                                                        aria-hidden="true"
                                                                    />
                                                                ) : (
                                                                    <Check
                                                                        className="size-4"
                                                                        aria-hidden="true"
                                                                    />
                                                                )}
                                                            </button>
                                                            <button
                                                                type="button"
                                                                onClick={() => setDeleteTarget(user)}
                                                                className="btn-danger !px-2.5 !py-1.5"
                                                                aria-label={`Hapus ${user.name}`}
                                                            >
                                                                <Trash2 className="size-4" aria-hidden="true" />
                                                            </button>
                                                        </>
                                                    )}
                                                </div>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                        {users?.links && users.links.length > 3 && (
                            <div className="border-t border-border px-4 py-3.5">
                                <Pagination links={users.links} />
                            </div>
                        )}
                    </>
                )}
            </div>

            <MotionModal
                open={Boolean(deleteTarget)}
                onOpenChange={(open) => !open && setDeleteTarget(null)}
                title="Hapus Pengguna"
                description={
                    <>
                        Hapus pengguna{' '}
                        <span className="font-semibold text-foreground">{deleteTarget?.name}</span>?
                        Tindakan ini tidak dapat dibatalkan.
                    </>
                }
                footer={
                    <>
                        <Button type="button" variant="outline" onClick={() => setDeleteTarget(null)}>
                            Batal
                        </Button>
                        <Button
                            type="button"
                            variant="destructive"
                            onClick={handleDelete}
                            className="bg-destructive text-destructive-foreground hover:bg-destructive/90"
                        >
                            Hapus
                        </Button>
                    </>
                }
            />
        </AppLayout>
    );
}
