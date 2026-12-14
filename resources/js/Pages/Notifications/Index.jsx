import { router, usePage } from '@inertiajs/react';
import { Bell, ChevronRight } from 'lucide-react';
import { AppIcon } from '@/components/AppIcon';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Pagination } from '@/components/Pagination';
import { AppLayout } from '@/layouts/AppLayout';
import { ShopLayout } from '@/layouts/ShopLayout';
import { cn, route } from '@/lib/utils';

export default function NotificationsIndex({ title = 'Notifikasi', notificationsList }) {
    const { auth } = usePage().props;
    const Layout = auth?.user?.is_customer ? ShopLayout : AppLayout;
    const items = notificationsList?.data ?? [];

    return (
        <Layout title={title}>
            <div className="mx-auto flex max-w-3xl flex-col gap-5">
                <PageHeader
                    title="Notifikasi"
                    subtitle="Riwayat pembaruan pesanan, verifikasi, dan aktivitas sistem."
                    className="mb-0"
                    actions={
                        <button
                            type="button"
                            onClick={() => router.post(route('notifications.read-all'))}
                            className="btn-secondary !py-2 text-xs"
                        >
                            Tandai semua dibaca
                        </button>
                    }
                />

                {items.length === 0 ? (
                    <div className="card">
                        <EmptyState
                            icon={Bell}
                            title="Belum ada notifikasi"
                            description="Notifikasi terkait aktivitas akun Anda akan tampil di sini."
                        />
                    </div>
                ) : (
                    <>
                        <div className="card divide-y divide-border overflow-hidden">
                            {items.map((item) => (
                                <button
                                    key={item.id}
                                    type="button"
                                    onClick={() => router.post(route('notifications.read', item.id))}
                                    className={cn(
                                        'flex w-full cursor-pointer items-start gap-3.5 px-5 py-4 text-left transition-colors duration-150 hover:bg-muted/60',
                                        item.read_at === null && 'bg-accent/55'
                                    )}
                                >
                                    <span className="mt-0.5 flex size-9 shrink-0 items-center justify-center rounded-lg bg-accent text-accent-foreground">
                                        <AppIcon name={item.icon || 'bell'} className="size-4" />
                                    </span>
                                    <span className="flex min-w-0 flex-1 flex-col gap-0.5">
                                        <span className="flex items-center gap-2">
                                            <span className="truncate text-sm font-semibold text-foreground">
                                                {item.title}
                                            </span>
                                            {item.read_at === null && (
                                                <span className="size-2 shrink-0 rounded-full bg-primary" />
                                            )}
                                        </span>
                                        <span className="text-sm text-muted-foreground">{item.message}</span>
                                        <span className="mt-0.5 text-xs text-muted-foreground/80 tabular-nums">
                                            {item.time_ago}
                                        </span>
                                    </span>
                                    <ChevronRight
                                        className="mt-1 size-4 shrink-0 text-muted-foreground/50"
                                        aria-hidden="true"
                                    />
                                </button>
                            ))}
                        </div>

                        {notificationsList?.links && notificationsList.links.length > 3 && (
                            <Pagination links={notificationsList.links} />
                        )}
                    </>
                )}
            </div>
        </Layout>
    );
}
