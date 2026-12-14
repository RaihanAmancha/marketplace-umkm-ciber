import { Link, router, usePage } from '@inertiajs/react';
import { Bell } from 'lucide-react';
import { AppIcon } from '@/components/AppIcon';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { cn, route } from '@/lib/utils';

export function NotificationBell() {
    const { notifications = { unreadCount: 0, latest: [] } } = usePage().props;
    const { unreadCount = 0, latest = [] } = notifications;

    return (
        <DropdownMenu>
            <DropdownMenuTrigger
                render={
                    <button
                        type="button"
                        className="icon-btn relative"
                        aria-label={`Notifikasi${unreadCount > 0 ? `, ${unreadCount} belum dibaca` : ''}`}
                    />
                }
            >
                <Bell className="size-5" aria-hidden="true" />
                {unreadCount > 0 && (
                    <span
                        aria-live="polite"
                        className="absolute top-1 right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-destructive px-1 text-[10px] font-bold text-destructive-foreground tabular-nums ring-2 ring-background"
                    >
                        {unreadCount > 9 ? '9+' : unreadCount}
                    </span>
                )}
            </DropdownMenuTrigger>

            <DropdownMenuContent
                align="end"
                sideOffset={8}
                className="w-80 overflow-hidden rounded-xl border border-border bg-popover p-0 shadow-[var(--shadow-lg)]"
            >
                <DropdownMenuGroup>
                    <div className="flex items-center justify-between border-b border-border bg-muted/60 px-4 py-3">
                        <DropdownMenuLabel className="p-0 text-sm font-semibold text-foreground">
                            Notifikasi
                        </DropdownMenuLabel>
                        {unreadCount > 0 && (
                            <button
                                type="button"
                                onClick={() => router.post(route('notifications.read-all'))}
                                className="cursor-pointer rounded text-xs font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                Tandai semua dibaca
                            </button>
                        )}
                    </div>
                </DropdownMenuGroup>

                <DropdownMenuGroup className="max-h-80 divide-y divide-border overflow-y-auto">
                    {latest.length === 0 ? (
                        <div className="flex flex-col items-center gap-2 px-4 py-8 text-center">
                            <Bell className="size-7 text-muted-foreground/50" aria-hidden="true" />
                            <p className="text-sm text-muted-foreground">Belum ada notifikasi.</p>
                        </div>
                    ) : (
                        latest.map((item) => (
                            <DropdownMenuItem
                                key={item.id}
                                onClick={() => router.post(route('notifications.read', item.id))}
                                className={cn(
                                    'flex w-full cursor-pointer items-start gap-3 rounded-none px-4 py-3 text-left transition-colors duration-150',
                                    item.read_at === null && 'bg-accent/50'
                                )}
                            >
                                <span className="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg bg-accent text-accent-foreground">
                                    <AppIcon name={item.icon || 'bell'} className="size-4" />
                                </span>
                                <span className="flex min-w-0 flex-1 flex-col gap-0.5">
                                    <span className="flex items-center gap-1.5">
                                        <span className="block truncate text-sm font-semibold text-foreground">
                                            {item.title}
                                        </span>
                                        {item.read_at === null && (
                                            <span className="size-1.5 shrink-0 rounded-full bg-primary" aria-hidden="true" />
                                        )}
                                    </span>
                                    <span className="line-clamp-2 block text-xs text-muted-foreground">
                                        {item.message}
                                    </span>
                                    <span className="mt-0.5 block text-[11px] text-muted-foreground/80">
                                        {item.time_ago}
                                    </span>
                                </span>
                            </DropdownMenuItem>
                        ))
                    )}
                </DropdownMenuGroup>

                <DropdownMenuSeparator className="my-0" />

                <DropdownMenuGroup>
                    <DropdownMenuItem
                        render={<Link href={route('notifications.index')} />}
                        className="block w-full cursor-pointer justify-center rounded-none bg-muted/40 px-4 py-2.5 text-center text-xs font-semibold text-primary"
                    >
                        Lihat semua notifikasi
                    </DropdownMenuItem>
                </DropdownMenuGroup>
            </DropdownMenuContent>
        </DropdownMenu>
    );
}
