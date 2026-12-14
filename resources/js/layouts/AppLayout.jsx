import { useEffect, useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import {
    ChevronDown,
    ChevronRight,
    ChevronUp,
    LogOut,
    Menu,
    Moon,
    PanelLeftClose,
    PanelLeftOpen,
    ShoppingCart,
    Store,
    Sun,
    UserCircle,
} from 'lucide-react';
import { AppIcon } from '@/components/AppIcon';
import { FlashMessages } from '@/components/FlashMessages';
import { NotificationBell } from '@/components/NotificationBell';
import { Badge } from '@/components/ui/badge';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Separator } from '@/components/ui/separator';
import { Sheet, SheetContent, SheetDescription, SheetHeader, SheetTitle } from '@/components/ui/sheet';
import { useTheme } from '@/hooks/use-theme';
import { cn, route } from '@/lib/utils';

const SIDEBAR_STORAGE_KEY = 'ciber-sidebar-collapsed';

function SidebarSectionLabel({ collapsed, first = false, children }) {
    if (collapsed) {
        return first ? null : <Separator className="my-2" />;
    }

    return (
        <p
            className={cn(
                'px-3 pb-1 text-xs font-semibold text-muted-foreground',
                first ? 'pt-1' : 'pt-4'
            )}
        >
            {children}
        </p>
    );
}

function SidebarItem({ href, icon, active = false, collapsed = false, onNavigate, children }) {
    return (
        <Link
            href={href}
            onClick={onNavigate}
            title={collapsed ? String(children) : undefined}
            aria-label={collapsed ? String(children) : undefined}
            aria-current={active ? 'page' : undefined}
            className={cn(
                'group/nav relative flex items-center rounded-lg text-sm font-medium transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-sidebar-ring',
                collapsed ? 'mx-auto size-10 justify-center px-0' : 'gap-2.5 px-3 py-2',
                active
                    ? 'bg-sidebar-accent font-semibold text-sidebar-accent-foreground'
                    : 'text-muted-foreground hover:bg-muted hover:text-foreground'
            )}
        >
            <AppIcon
                name={icon}
                className={cn(
                    'size-4 shrink-0 transition-colors',
                    active
                        ? 'text-sidebar-accent-foreground'
                        : 'text-muted-foreground group-hover/nav:text-foreground'
                )}
            />
            {!collapsed && <span className="truncate">{children}</span>}
            {collapsed && (
                <span
                    role="tooltip"
                    className="pointer-events-none absolute left-full z-50 ml-3 hidden rounded-md border border-border bg-popover px-2.5 py-1 text-xs font-medium whitespace-nowrap text-popover-foreground opacity-0 shadow-[var(--shadow-md)] transition-opacity duration-150 group-hover/nav:opacity-100 group-focus-visible/nav:opacity-100 lg:block"
                >
                    {children}
                </span>
            )}
        </Link>
    );
}

function SidebarNav({ user, collapsed = false, onNavigate }) {
    const currentRoute = typeof window !== 'undefined' && window.route ? window.route().current() : '';
    const isRoute = (pattern) => {
        if (!currentRoute) return false;
        if (pattern.endsWith('.*')) {
            return currentRoute.startsWith(pattern.slice(0, -1));
        }
        return currentRoute === pattern;
    };

    let hasRenderedSection = false;
    const claimFirst = () => {
        if (!hasRenderedSection) {
            hasRenderedSection = true;
            return true;
        }
        return false;
    };

    return (
        <nav
            className={cn(
                'flex flex-1 flex-col gap-0.5 p-3',
                collapsed ? 'overflow-visible' : 'overflow-y-auto'
            )}
            aria-label="Navigasi konsol"
        >
            {user?.is_admin_area && (
                <>
                    <SidebarSectionLabel collapsed={collapsed} first={claimFirst()}>
                        Manajemen
                    </SidebarSectionLabel>
                    <SidebarItem href={route('admin.dashboard')} icon="home" active={isRoute('admin.dashboard')} collapsed={collapsed} onNavigate={onNavigate}>
                        Dashboard
                    </SidebarItem>
                    <SidebarItem href={route('admin.umkm.index')} icon="building-storefront" active={isRoute('admin.umkm.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        UMKM
                    </SidebarItem>
                    <SidebarItem href={route('admin.verifications.index')} icon="clipboard-document-check" active={isRoute('admin.verifications.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Verifikasi Produk
                    </SidebarItem>
                    <SidebarItem href={route('admin.products.index')} icon="cube" active={isRoute('admin.products.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Produk
                    </SidebarItem>
                    <SidebarItem href={route('admin.categories.index')} icon="squares-2x2" active={isRoute('admin.categories.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Kategori
                    </SidebarItem>
                </>
            )}

            {(user?.is_finance || user?.is_super_admin) && (
                <>
                    <SidebarSectionLabel collapsed={collapsed} first={claimFirst()}>
                        Keuangan
                    </SidebarSectionLabel>
                    {user?.is_finance && (
                        <SidebarItem href={route('finance.dashboard')} icon="home" active={isRoute('finance.dashboard')} collapsed={collapsed} onNavigate={onNavigate}>
                            Dashboard
                        </SidebarItem>
                    )}
                    <SidebarItem href={route('finance.payments.index')} icon="banknotes" active={isRoute('finance.payments.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Verifikasi Pembayaran
                    </SidebarItem>
                    <SidebarItem href={route('finance.transactions.index')} icon="wallet" active={isRoute('finance.transactions.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Transaksi
                    </SidebarItem>
                    <SidebarItem href={route('finance.invoices.index')} icon="document-text" active={isRoute('finance.invoices.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Invoice
                    </SidebarItem>
                    <SidebarItem href={route('finance.revenues.index')} icon="receipt-percent" active={isRoute('finance.revenues.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Pendapatan UMKM
                    </SidebarItem>
                </>
            )}

            {(user?.is_dc || user?.is_super_admin) && (
                <>
                    <SidebarSectionLabel collapsed={collapsed} first={claimFirst()}>
                        Distribution Center
                    </SidebarSectionLabel>
                    {user?.is_dc && (
                        <SidebarItem href={route('dc.dashboard')} icon="home" active={isRoute('dc.dashboard')} collapsed={collapsed} onNavigate={onNavigate}>
                            Dashboard
                        </SidebarItem>
                    )}
                    <SidebarItem href={route('dc.incoming.index')} icon="inbox-arrow-down" active={isRoute('dc.incoming.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Barang Masuk
                    </SidebarItem>
                    <SidebarItem href={route('dc.outgoing.index')} icon="truck" active={isRoute('dc.outgoing.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Barang Keluar
                    </SidebarItem>
                    <SidebarItem href={route('dc.inventories.index')} icon="archive-box" active={isRoute('dc.inventories.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Inventori
                    </SidebarItem>
                    <SidebarItem href={route('dc.stock-movements.index')} icon="arrow-path" active={isRoute('dc.stock-movements.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Pergerakan Stok
                    </SidebarItem>
                    <SidebarItem href={route('dc.schedules.index')} icon="clock" active={isRoute('dc.schedules.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Jadwal Distribusi
                    </SidebarItem>
                    <SidebarItem href={route('dc.orders.index')} icon="shopping-bag" active={isRoute('dc.orders.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Pesanan
                    </SidebarItem>
                    <SidebarItem href={route('dc.warehouses.index')} icon="home" active={isRoute('dc.warehouses.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Gudang
                    </SidebarItem>
                </>
            )}

            {user?.is_chairman && (
                <>
                    <SidebarSectionLabel collapsed={collapsed} first={claimFirst()}>
                        Eksekutif
                    </SidebarSectionLabel>
                    <SidebarItem href={route('chairman.dashboard')} icon="home" active={isRoute('chairman.dashboard')} collapsed={collapsed} onNavigate={onNavigate}>
                        Dashboard
                    </SidebarItem>
                </>
            )}

            {user?.is_umkm && (
                <>
                    <SidebarSectionLabel collapsed={collapsed} first={claimFirst()}>
                        Toko UMKM
                    </SidebarSectionLabel>
                    <SidebarItem href={route('umkm.dashboard')} icon="home" active={isRoute('umkm.dashboard')} collapsed={collapsed} onNavigate={onNavigate}>
                        Dashboard
                    </SidebarItem>
                    <SidebarItem href={route('umkm.profile.show')} icon="building-storefront" active={isRoute('umkm.profile.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Profil Usaha
                    </SidebarItem>
                    {user?.has_approved_umkm && (
                        <>
                            <SidebarItem href={route('umkm.products.index')} icon="cube" active={isRoute('umkm.products.*')} collapsed={collapsed} onNavigate={onNavigate}>
                                Produk Saya
                            </SidebarItem>
                            <SidebarItem href={route('umkm.sales.index')} icon="shopping-bag" active={isRoute('umkm.sales.*')} collapsed={collapsed} onNavigate={onNavigate}>
                                Penjualan
                            </SidebarItem>
                            <SidebarItem href={route('umkm.revenues.index')} icon="banknotes" active={isRoute('umkm.revenues.*')} collapsed={collapsed} onNavigate={onNavigate}>
                                Pendapatan
                            </SidebarItem>
                        </>
                    )}
                </>
            )}

            {!user?.is_umkm && (
                <>
                    <SidebarSectionLabel collapsed={collapsed} first={claimFirst()}>
                        Lainnya
                    </SidebarSectionLabel>
                    <SidebarItem href={route('reports.index')} icon="receipt-percent" active={isRoute('reports.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Laporan
                    </SidebarItem>
                </>
            )}

            {user?.is_super_admin && (
                <>
                    <SidebarItem href={route('admin.users.index')} icon="users" active={isRoute('admin.users.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Pengguna
                    </SidebarItem>
                    <SidebarItem href={route('admin.audit-logs.index')} icon="clock" active={isRoute('admin.audit-logs.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Audit Log
                    </SidebarItem>
                    <SidebarItem href={route('admin.settings.edit')} icon="building" active={isRoute('admin.settings.*')} collapsed={collapsed} onNavigate={onNavigate}>
                        Pengaturan
                    </SidebarItem>
                </>
            )}
        </nav>
    );
}

export function AppLayout({ title = '', children }) {
    const { auth } = usePage().props;
    const user = auth?.user;
    const { dark, toggle } = useTheme();
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    const [scrolled, setScrolled] = useState(false);
    const [collapsed, setCollapsed] = useState(() => {
        if (typeof window === 'undefined') return false;
        try {
            return localStorage.getItem(SIDEBAR_STORAGE_KEY) === 'true';
        } catch {
            return false;
        }
    });

    const toggleSidebar = () => {
        setCollapsed((prev) => {
            const next = !prev;
            try {
                localStorage.setItem(SIDEBAR_STORAGE_KEY, String(next));
            } catch {
                // ignore storage errors
            }
            return next;
        });
    };

    useEffect(() => {
        const onScroll = () => setScrolled(window.scrollY > 400);
        window.addEventListener('scroll', onScroll, { passive: true });
        return () => window.removeEventListener('scroll', onScroll);
    }, []);

    return (
        <>
            <Head title={title} />

            <div className="flex min-h-screen bg-background text-foreground">
                <a
                    href="#main-content"
                    className="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[80] focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-primary-foreground focus:shadow-lg"
                >
                    Lewati ke konten utama
                </a>

                {/* Desktop fixed collapsible sidebar */}
                <aside
                    aria-label="Sidebar navigasi"
                    className={cn(
                        'fixed inset-y-0 left-0 z-40 hidden flex-col border-r border-sidebar-border bg-sidebar text-sidebar-foreground transition-[width] duration-200 ease-[var(--ease-out)] lg:flex',
                        collapsed ? 'w-[4.5rem]' : 'w-64'
                    )}
                >
                    <div
                        className={cn(
                            'flex h-16 shrink-0 items-center border-b border-sidebar-border',
                            collapsed ? 'justify-center px-2' : 'justify-between gap-2 px-4'
                        )}
                    >
                        <Link
                            href={route('dashboard')}
                            className="flex min-w-0 items-center gap-2.5 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-sidebar-ring"
                            aria-label="CIBER DC Dashboard"
                        >
                            <span className="flex size-9 shrink-0 items-center justify-center rounded-lg bg-sidebar-primary text-sidebar-primary-foreground shadow-[var(--shadow-xs)]">
                                <Store className="size-5" aria-hidden="true" />
                            </span>
                            {!collapsed && (
                                <div className="min-w-0">
                                    <p className="truncate text-sm font-bold tracking-tight text-sidebar-foreground">
                                        CIBER <span className="text-primary">DC</span>
                                    </p>
                                    <p className="truncate text-[11px] font-medium text-muted-foreground">
                                        {user?.role?.label}
                                    </p>
                                </div>
                            )}
                        </Link>

                        {!collapsed && (
                            <button
                                type="button"
                                onClick={toggleSidebar}
                                className="icon-btn !size-8 shrink-0"
                                aria-label="Ciutkan sidebar"
                                aria-expanded={true}
                                title="Ciutkan sidebar"
                            >
                                <PanelLeftClose className="size-4" aria-hidden="true" />
                            </button>
                        )}
                    </div>

                    {collapsed && (
                        <div className="flex justify-center border-b border-sidebar-border py-2">
                            <button
                                type="button"
                                onClick={toggleSidebar}
                                className="icon-btn !size-9"
                                aria-label="Bentangkan sidebar"
                                aria-expanded={false}
                                title="Bentangkan sidebar"
                            >
                                <PanelLeftOpen className="size-4" aria-hidden="true" />
                            </button>
                        </div>
                    )}

                    <SidebarNav user={user} collapsed={collapsed} />

                    <div className="border-t border-sidebar-border p-3">
                        <Link
                            href={route('home')}
                            title={collapsed ? 'Lihat Marketplace' : undefined}
                            aria-label={collapsed ? 'Lihat Marketplace' : undefined}
                            className={cn(
                                'flex items-center rounded-lg border border-border bg-muted/60 text-sm font-medium text-foreground transition-colors duration-150 hover:bg-muted focus:outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                collapsed ? 'mx-auto size-10 justify-center px-0' : 'gap-2.5 px-3 py-2'
                            )}
                        >
                            <ShoppingCart className="size-4 shrink-0 text-primary" aria-hidden="true" />
                            {!collapsed && (
                                <>
                                    <span className="truncate">Lihat Marketplace</span>
                                    <ChevronRight className="ml-auto size-4 text-muted-foreground" aria-hidden="true" />
                                </>
                            )}
                        </Link>
                    </div>
                </aside>

                {/* Mobile navigation sheet */}
                <Sheet open={mobileMenuOpen} onOpenChange={setMobileMenuOpen}>
                    <SheetContent side="left" className="w-72 p-0">
                        <SheetHeader className="border-b border-border px-5 py-4">
                            <SheetTitle className="flex items-center gap-2.5">
                                <span className="flex size-8 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                                    <Store className="size-4" aria-hidden="true" />
                                </span>
                                <span>
                                    CIBER <span className="text-primary">DC</span>
                                </span>
                            </SheetTitle>
                            <SheetDescription className="sr-only">
                                Menu navigasi konsol {user?.role?.label || 'pengguna'}
                            </SheetDescription>
                        </SheetHeader>
                        <div className="flex h-[calc(100%-4.25rem)] flex-col">
                            <SidebarNav user={user} onNavigate={() => setMobileMenuOpen(false)} />
                            <div className="border-t border-border p-3">
                                <Link
                                    href={route('home')}
                                    onClick={() => setMobileMenuOpen(false)}
                                    className="flex items-center gap-2.5 rounded-lg border border-border bg-muted/60 px-3 py-2 text-sm font-medium text-foreground transition-colors hover:bg-muted"
                                >
                                    <ShoppingCart className="size-4 text-primary" aria-hidden="true" />
                                    <span>Lihat Marketplace</span>
                                    <ChevronRight className="ml-auto size-4 text-muted-foreground" aria-hidden="true" />
                                </Link>
                            </div>
                        </div>
                    </SheetContent>
                </Sheet>

                <div
                    className={cn(
                        'flex min-w-0 flex-1 flex-col transition-[padding-left] duration-200 ease-[var(--ease-out)]',
                        collapsed ? 'lg:pl-[4.5rem]' : 'lg:pl-64'
                    )}
                >
                    <header className="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-border bg-background/90 px-4 backdrop-blur-md sm:px-6">
                        <button
                            type="button"
                            onClick={() => setMobileMenuOpen(true)}
                            aria-expanded={mobileMenuOpen}
                            className="icon-btn lg:hidden"
                            aria-label="Buka menu navigasi"
                        >
                            <Menu className="size-5" aria-hidden="true" />
                        </button>

                        <div className="flex min-w-0 flex-1 items-center gap-2.5">
                            <h1 className="page-title min-w-0 truncate text-base sm:text-lg">{title}</h1>
                            {user?.role?.label && (
                                <Badge variant="secondary" className="hidden shrink-0 sm:inline-flex">
                                    {user.role.label}
                                </Badge>
                            )}
                        </div>

                        <button
                            type="button"
                            onClick={toggle}
                            className="icon-btn"
                            aria-label={dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'}
                            aria-pressed={dark}
                        >
                            {dark ? <Sun className="size-5" aria-hidden="true" /> : <Moon className="size-5" aria-hidden="true" />}
                        </button>

                        <NotificationBell />

                        <DropdownMenu>
                            <DropdownMenuTrigger
                                render={
                                    <button
                                        type="button"
                                        className="flex h-11 cursor-pointer items-center gap-2 rounded-lg px-2 transition-colors duration-150 hover:bg-muted focus:outline-none focus-visible:ring-2 focus-visible:ring-ring sm:h-10"
                                        aria-label="Menu akun"
                                    />
                                }
                            >
                                <span className="flex size-7 items-center justify-center overflow-hidden rounded-full bg-primary text-xs font-bold text-primary-foreground">
                                    {user?.avatar_url ? (
                                        <img src={user.avatar_url} alt={user.name} className="size-full object-cover" />
                                    ) : (
                                        user?.name?.slice(0, 1).toUpperCase()
                                    )}
                                </span>
                                <span className="hidden max-w-32 truncate text-sm font-medium text-foreground sm:block">
                                    {user?.name}
                                </span>
                                <ChevronDown className="hidden size-4 text-muted-foreground sm:block" aria-hidden="true" />
                            </DropdownMenuTrigger>

                            <DropdownMenuContent
                                align="end"
                                sideOffset={8}
                                className="w-60 overflow-hidden rounded-xl border border-border bg-popover p-0 shadow-[var(--shadow-lg)]"
                            >
                                <DropdownMenuGroup>
                                    <DropdownMenuLabel className="border-b border-border bg-muted/60 px-4 py-3 font-normal">
                                        <p className="truncate text-sm font-semibold text-foreground">{user?.name}</p>
                                        <p className="truncate text-xs text-muted-foreground">{user?.email}</p>
                                    </DropdownMenuLabel>
                                </DropdownMenuGroup>

                                <DropdownMenuGroup className="py-1">
                                    <DropdownMenuItem
                                        render={<Link href={route('profile.edit')} />}
                                        className="cursor-pointer rounded-none px-4 py-2.5 text-sm font-medium"
                                    >
                                        <UserCircle className="text-muted-foreground" aria-hidden="true" />
                                        Profil Saya
                                    </DropdownMenuItem>
                                </DropdownMenuGroup>

                                <DropdownMenuSeparator className="my-0" />

                                <DropdownMenuGroup className="py-1">
                                    <DropdownMenuItem
                                        variant="destructive"
                                        onClick={() => router.post(route('logout'))}
                                        className="cursor-pointer rounded-none px-4 py-2.5 text-sm font-medium"
                                    >
                                        <LogOut aria-hidden="true" />
                                        Keluar
                                    </DropdownMenuItem>
                                </DropdownMenuGroup>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </header>

                    <main id="main-content" className="mx-auto w-full max-w-7xl flex-1 p-4 sm:p-6 lg:p-8">
                        <FlashMessages />
                        {children}
                    </main>
                </div>

                {scrolled && (
                    <button
                        type="button"
                        onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}
                        className="fixed right-5 bottom-5 z-40 flex size-10 cursor-pointer items-center justify-center rounded-lg border border-border bg-card text-foreground shadow-[var(--shadow-md)] transition-colors hover:bg-muted hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-ring active:scale-[0.97]"
                        aria-label="Kembali ke atas"
                    >
                        <ChevronUp className="size-5" aria-hidden="true" />
                    </button>
                )}
            </div>
        </>
    );
}
