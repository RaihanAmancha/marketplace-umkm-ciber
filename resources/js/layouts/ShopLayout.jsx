import { useEffect, useRef, useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { AnimatePresence, motion, useReducedMotion } from 'motion/react';
import {
    ChevronDown,
    ChevronUp,
    Heart,
    LayoutGrid,
    LogOut,
    Mail,
    MapPin,
    Moon,
    Phone,
    Search,
    ShoppingBag,
    ShoppingCart,
    Smartphone,
    Store,
    Sun,
    User,
    UserCircle,
    X,
} from 'lucide-react';
import { FlashMessages } from '@/components/FlashMessages';
import { NotificationBell } from '@/components/NotificationBell';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useTheme } from '@/hooks/use-theme';
import { cn, route } from '@/lib/utils';

export function ShopLayout({ title = '', initialSearch = '', children }) {
    const { auth, cartCount = 0, site = {}, categories = [] } = usePage().props;
    const user = auth?.user;
    const { dark, toggle } = useTheme();
    const shouldReduceMotion = useReducedMotion();
    const [scrolledHeader, setScrolledHeader] = useState(false);
    const [showBackToTop, setShowBackToTop] = useState(false);
    const [searchQuery, setSearchQuery] = useState(initialSearch || '');
    const searchInputRef = useRef(null);

    useEffect(() => {
        setSearchQuery(initialSearch || '');
    }, [initialSearch]);

    useEffect(() => {
        const onScroll = () => {
            const y = window.scrollY;
            setScrolledHeader(y > 12);
            setShowBackToTop(y > 400);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
        return () => window.removeEventListener('scroll', onScroll);
    }, []);

    useEffect(() => {
        const onKeyDown = (event) => {
            if (event.key !== '/' || event.ctrlKey || event.metaKey || event.altKey) {
                return;
            }
            const active = document.activeElement;
            if (active && (['INPUT', 'TEXTAREA', 'SELECT'].includes(active.tagName) || active.isContentEditable)) {
                return;
            }
            if (searchInputRef.current) {
                event.preventDefault();
                searchInputRef.current.focus();
                searchInputRef.current.select();
            }
        };

        window.addEventListener('keydown', onKeyDown);
        return () => window.removeEventListener('keydown', onKeyDown);
    }, []);

    const handleSearch = (event) => {
        event.preventDefault();
        router.get(route('shop.catalog'), searchQuery.trim() ? { q: searchQuery.trim() } : {});
    };

    const currentRoute = typeof window !== 'undefined' && window.route ? window.route().current() : '';
    const hasQuickCategories = Array.isArray(categories) && categories.length > 0;

    return (
        <>
            <Head title={title} />

            <div className="flex min-h-screen flex-col bg-background text-foreground">
                <a
                    href="#main-content"
                    className="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[80] focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-primary-foreground focus:shadow-lg"
                >
                    Lewati ke konten utama
                </a>

                <header
                    className={cn(
                        'sticky top-0 z-30 border-b border-border/80 bg-background/90 backdrop-blur-md transition-[background-color,box-shadow,border-color] duration-200 ease-[var(--ease-out)]',
                        scrolledHeader && 'border-border bg-card/95 shadow-[var(--shadow-xs)]'
                    )}
                >
                    <div className="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:gap-4 sm:px-6 lg:px-8">
                        <Link
                            href={route('home')}
                            aria-label="CIBER DC — Beranda Marketplace UMKM Depok"
                            className="flex shrink-0 items-center gap-2.5 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            <span className="flex size-9 items-center justify-center rounded-lg bg-primary text-primary-foreground shadow-[var(--shadow-xs)]">
                                <Store className="size-5" aria-hidden="true" />
                            </span>
                            <span className="hidden flex-col leading-none sm:flex">
                                <span className="text-sm font-bold tracking-tight text-foreground">
                                    CIBER <span className="text-primary">DC</span>
                                </span>
                                <span className="mt-0.5 text-[11px] font-medium text-muted-foreground">
                                    UMKM Kota Depok
                                </span>
                            </span>
                        </Link>

                        <form onSubmit={handleSearch} className="hidden max-w-md flex-1 md:block" role="search">
                            <div className="relative">
                                <Search
                                    className="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted-foreground"
                                    aria-hidden="true"
                                />
                                <input
                                    ref={searchInputRef}
                                    type="search"
                                    value={searchQuery}
                                    onChange={(e) => setSearchQuery(e.target.value)}
                                    placeholder="Cari produk UMKM Depok..."
                                    aria-label="Cari produk UMKM Depok"
                                    className="form-input !min-h-10 !pr-14 !pl-10"
                                />
                                {searchQuery ? (
                                    <button
                                        type="button"
                                        onClick={() => setSearchQuery('')}
                                        aria-label="Bersihkan pencarian"
                                        className="absolute top-1/2 right-2.5 flex size-6 -translate-y-1/2 cursor-pointer items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                                    >
                                        <X className="size-3.5" aria-hidden="true" />
                                    </button>
                                ) : (
                                    <kbd
                                        aria-hidden="true"
                                        className="pointer-events-none absolute top-1/2 right-3 hidden -translate-y-1/2 rounded border border-border bg-muted px-1.5 py-0.5 font-mono text-[10px] font-medium text-muted-foreground lg:inline-block"
                                    >
                                        /
                                    </kbd>
                                )}
                            </div>
                        </form>

                        <nav className="ml-auto flex items-center gap-1.5 sm:gap-2" aria-label="Navigasi utama">
                            <Link
                                href={route('home')}
                                className={cn(
                                    'm-link hidden rounded-lg px-2.5 py-2 text-sm font-medium transition-colors duration-150 lg:inline-flex',
                                    currentRoute === 'home'
                                        ? 'font-semibold text-primary'
                                        : 'text-muted-foreground hover:text-foreground'
                                )}
                            >
                                Beranda
                            </Link>

                            <Link
                                href={route('shop.catalog')}
                                className={cn(
                                    'm-link hidden rounded-lg px-2.5 py-2 text-sm font-medium transition-colors duration-150 sm:inline-flex',
                                    currentRoute === 'shop.catalog' || currentRoute?.startsWith('shop.categories.')
                                        ? 'font-semibold text-primary'
                                        : 'text-muted-foreground hover:text-foreground'
                                )}
                            >
                                Katalog
                            </Link>

                            {hasQuickCategories && (
                                <DropdownMenu>
                                    <DropdownMenuTrigger
                                        render={
                                            <button
                                                type="button"
                                                className="hidden h-9 cursor-pointer items-center gap-1 rounded-lg px-2.5 text-sm font-medium text-muted-foreground transition-colors duration-150 hover:bg-muted hover:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring lg:inline-flex"
                                            />
                                        }
                                    >
                                        <span>Kategori</span>
                                        <ChevronDown className="size-3.5 text-muted-foreground" aria-hidden="true" />
                                    </DropdownMenuTrigger>
                                    <DropdownMenuContent
                                        align="start"
                                        sideOffset={8}
                                        className="w-56 overflow-hidden rounded-xl border border-border bg-popover p-1.5 shadow-[var(--shadow-lg)]"
                                    >
                                        <DropdownMenuGroup>
                                            <DropdownMenuLabel className="px-2.5 py-1.5 text-xs font-semibold text-muted-foreground">
                                                Jelajahi Kategori
                                            </DropdownMenuLabel>
                                            {categories.slice(0, 8).map((category) => (
                                                <DropdownMenuItem
                                                    key={category.id ?? category.slug}
                                                    render={
                                                        <Link href={route('shop.categories.show', category.slug)} />
                                                    }
                                                    className="cursor-pointer rounded-lg px-2.5 py-2 text-sm font-medium"
                                                >
                                                    <span className="truncate">{category.name}</span>
                                                </DropdownMenuItem>
                                            ))}
                                        </DropdownMenuGroup>
                                        <DropdownMenuSeparator />
                                        <DropdownMenuGroup>
                                            <DropdownMenuItem
                                                render={<Link href={route('shop.catalog')} />}
                                                className="cursor-pointer rounded-lg px-2.5 py-2 text-sm font-semibold text-primary"
                                            >
                                                Semua Produk
                                            </DropdownMenuItem>
                                        </DropdownMenuGroup>
                                    </DropdownMenuContent>
                                </DropdownMenu>
                            )}

                            <span className="mx-1 hidden h-5 w-px bg-border sm:block" aria-hidden="true" />

                            <button
                                type="button"
                                onClick={toggle}
                                className="icon-btn"
                                aria-label={dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'}
                                aria-pressed={dark}
                            >
                                {dark ? <Sun className="size-5" aria-hidden="true" /> : <Moon className="size-5" aria-hidden="true" />}
                            </button>

                            {user ? (
                                <>
                                    <Link href={route('wishlist.index')} className="icon-btn" aria-label="Wishlist">
                                        <Heart className="size-5" aria-hidden="true" />
                                    </Link>

                                    <Link
                                        href={route('cart.index')}
                                        className="icon-btn relative"
                                        aria-label={`Keranjang${cartCount > 0 ? `, ${cartCount} item` : ''}`}
                                    >
                                        <ShoppingCart className="size-5" aria-hidden="true" />
                                        <AnimatePresence mode="popLayout" initial={false}>
                                            {cartCount > 0 && (
                                                <motion.span
                                                    key={cartCount}
                                                    initial={shouldReduceMotion ? false : { scale: 0.55, opacity: 0 }}
                                                    animate={{ scale: 1, opacity: 1 }}
                                                    exit={shouldReduceMotion ? { opacity: 0 } : { scale: 0.55, opacity: 0 }}
                                                    transition={
                                                        shouldReduceMotion
                                                            ? { duration: 0.01 }
                                                            : { type: 'spring', stiffness: 460, damping: 22 }
                                                    }
                                                    aria-live="polite"
                                                    className="absolute top-1 right-1 flex h-4 min-w-4 items-center justify-center rounded-full bg-primary px-1 text-[10px] font-bold text-primary-foreground tabular-nums ring-2 ring-background"
                                                >
                                                    {cartCount > 99 ? '99+' : cartCount}
                                                </motion.span>
                                            )}
                                        </AnimatePresence>
                                    </Link>

                                    <NotificationBell />

                                    <DropdownMenu>
                                        <DropdownMenuTrigger
                                            render={
                                                <button
                                                    type="button"
                                                    className="flex h-11 cursor-pointer items-center gap-2 rounded-lg px-2 transition-colors duration-150 hover:bg-muted focus:outline-none focus-visible:ring-2 focus-visible:ring-ring sm:h-10"
                                                    aria-label="Menu pengguna"
                                                />
                                            }
                                        >
                                            <span className="flex size-7 items-center justify-center overflow-hidden rounded-full bg-primary text-xs font-bold text-primary-foreground">
                                                {user.avatar_url ? (
                                                    <img src={user.avatar_url} alt={user.name} className="size-full object-cover" />
                                                ) : (
                                                    user.name.slice(0, 1).toUpperCase()
                                                )}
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
                                                    <p className="truncate text-sm font-semibold text-foreground">{user.name}</p>
                                                    <p className="truncate text-xs text-muted-foreground">{user.email}</p>
                                                </DropdownMenuLabel>
                                            </DropdownMenuGroup>

                                            <DropdownMenuGroup className="py-1">
                                                {!user.is_customer && (
                                                    <DropdownMenuItem
                                                        render={<Link href={route('dashboard')} />}
                                                        className="cursor-pointer rounded-none px-4 py-2.5 text-sm font-medium"
                                                    >
                                                        <LayoutGrid className="text-muted-foreground" aria-hidden="true" />
                                                        Dashboard
                                                    </DropdownMenuItem>
                                                )}
                                                <DropdownMenuItem
                                                    render={<Link href={route('orders.index')} />}
                                                    className="cursor-pointer rounded-none px-4 py-2.5 text-sm font-medium"
                                                >
                                                    <ShoppingBag className="text-muted-foreground" aria-hidden="true" />
                                                    Pesanan Saya
                                                </DropdownMenuItem>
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
                                </>
                            ) : (
                                <>
                                    <Link href={route('login')} className="btn-secondary hidden !py-2 sm:inline-flex">
                                        Masuk
                                    </Link>
                                    <Link href={route('register')} className="btn-primary hidden !py-2 sm:inline-flex">
                                        Daftar
                                    </Link>
                                    <Link href={route('login')} className="icon-btn sm:hidden" aria-label="Masuk">
                                        <User className="size-5" aria-hidden="true" />
                                    </Link>
                                </>
                            )}
                        </nav>
                    </div>

                    <div className="border-t border-border/80 px-4 py-2.5 md:hidden">
                        <form onSubmit={handleSearch} role="search">
                            <div className="relative">
                                <Search
                                    className="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-muted-foreground"
                                    aria-hidden="true"
                                />
                                <input
                                    type="search"
                                    value={searchQuery}
                                    onChange={(e) => setSearchQuery(e.target.value)}
                                    placeholder="Cari produk UMKM Depok..."
                                    aria-label="Cari produk UMKM Depok"
                                    className="form-input !min-h-10 !pl-10"
                                />
                            </div>
                        </form>
                    </div>
                </header>

                <main id="main-content" className="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
                    <FlashMessages />
                    {children}
                </main>

                <footer className="mt-16 border-t border-slate-800 bg-[#0B1120] text-slate-200">
                    <div className="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-12 lg:px-8">
                        <div className="flex flex-col gap-4 lg:col-span-4">
                            <div className="flex items-center gap-3">
                                <span className="flex size-10 items-center justify-center rounded-lg bg-[#1E3A8A] text-white">
                                    <Store className="size-5" aria-hidden="true" />
                                </span>
                                <div className="flex flex-col">
                                    <span className="text-base font-bold tracking-tight text-white">
                                        CIBER <span className="text-blue-400">DC</span>
                                    </span>
                                    <span className="text-xs font-medium text-slate-400">Kota Depok</span>
                                </div>
                            </div>
                            <p className="font-display text-xl leading-snug text-slate-100">
                                Karya autentik pelaku UMKM lokal, terkurasi untuk Depok.
                            </p>
                            <p className="max-w-sm text-sm leading-relaxed text-slate-400">
                                {site.tagline || 'Marketplace & Distribution Center UMKM Kota Depok'}
                            </p>
                        </div>

                        <div className="flex flex-col gap-4 lg:col-span-2">
                            <p className="text-xs font-semibold text-slate-400">Marketplace</p>
                            <ul className="flex flex-col gap-2.5 text-sm">
                                <li>
                                    <Link href={route('home')} className="m-link text-slate-300 transition-colors hover:text-white">
                                        Beranda
                                    </Link>
                                </li>
                                <li>
                                    <Link href={route('shop.catalog')} className="m-link text-slate-300 transition-colors hover:text-white">
                                        Katalog Produk
                                    </Link>
                                </li>
                                <li>
                                    <Link href={route('register.umkm')} className="m-link text-slate-300 transition-colors hover:text-white">
                                        Daftar sebagai UMKM
                                    </Link>
                                </li>
                                <li>
                                    <Link href={route('register')} className="m-link text-slate-300 transition-colors hover:text-white">
                                        Daftar Pelanggan
                                    </Link>
                                </li>
                            </ul>
                        </div>

                        <div className="flex flex-col gap-4 lg:col-span-3">
                            <p className="text-xs font-semibold text-slate-400">Hubungi Kami</p>
                            <ul className="flex flex-col gap-3 text-sm text-slate-300">
                                <li className="flex items-start gap-2.5">
                                    <MapPin className="mt-0.5 size-4 shrink-0 text-blue-400" aria-hidden="true" />
                                    <span>{site.address || 'Depok, Jawa Barat'}</span>
                                </li>
                                <li className="flex items-center gap-2.5">
                                    <Phone className="size-4 shrink-0 text-blue-400" aria-hidden="true" />
                                    <span className="tabular-nums">{site.phone || '-'}</span>
                                </li>
                                <li className="flex items-center gap-2.5">
                                    <Mail className="size-4 shrink-0 text-blue-400" aria-hidden="true" />
                                    <span>{site.email || '-'}</span>
                                </li>
                            </ul>
                        </div>

                        <div className="flex flex-col gap-4 lg:col-span-3">
                            <p className="text-xs font-semibold text-slate-400">Aplikasi Web</p>
                            <p className="text-sm leading-relaxed text-slate-400">
                                Pasang CIBER DC di perangkat Anda untuk akses katalog dan pemesanan lebih cepat.
                            </p>
                            <div>
                                <button
                                    type="button"
                                    onClick={() => window.promptPwaInstall?.()}
                                    className="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-slate-700 bg-slate-800/90 px-4 py-2 text-sm font-semibold text-white transition-colors hover:border-slate-600 hover:bg-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400"
                                >
                                    <Smartphone className="size-4 text-blue-400" aria-hidden="true" />
                                    Pasang Aplikasi
                                </button>
                            </div>
                        </div>
                    </div>

                    <div className="border-t border-slate-800/80">
                        <div className="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-5 text-xs text-slate-400 sm:px-6 lg:px-8">
                            <p>&copy; {new Date().getFullYear()} CIBER Kota Depok. Seluruh hak cipta dilindungi.</p>
                            <p>Platform Distribution Center &amp; Marketplace UMKM</p>
                        </div>
                    </div>
                </footer>

                {showBackToTop && (
                    <button
                        type="button"
                        onClick={() => window.scrollTo({ top: 0, behavior: shouldReduceMotion ? 'auto' : 'smooth' })}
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
