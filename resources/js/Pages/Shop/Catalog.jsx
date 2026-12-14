import { useState } from 'react';
import { Link, router } from '@inertiajs/react';
import { AnimatePresence, motion, useReducedMotion } from 'motion/react';
import { ChevronRight, Filter, Search, X } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { Pagination } from '@/components/Pagination';
import { ProductCard } from '@/components/ProductCard';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
} from '@/components/ui/sheet';
import { ShopLayout } from '@/layouts/ShopLayout';
import { route } from '@/lib/utils';

const SORT_LABELS = {
    price_asc: 'Harga Terendah',
    price_desc: 'Harga Tertinggi',
    popular: 'Terpopuler',
};

const SPRING_TRANSITION = {
    type: 'spring',
    stiffness: 400,
    damping: 32,
};

function buildCatalogParams({ kategori, q, urutkan }) {
    const params = {};
    if (kategori) params.kategori = kategori;
    if (q) params.q = q;
    if (urutkan) params.urutkan = urutkan;
    return params;
}

export default function Catalog({
    title = 'Katalog Produk',
    products,
    categories = [],
    activeCategory = null,
    search = '',
    sort = '',
}) {
    const shouldReduceMotion = useReducedMotion();
    const [filterOpen, setFilterOpen] = useState(false);
    const hasFilters = Boolean(search || activeCategory || sort);

    const handleSortChange = (event) => {
        router.get(
            route(
                'shop.catalog',
                buildCatalogParams({
                    kategori: activeCategory?.slug,
                    q: search,
                    urutkan: event.target.value,
                })
            ),
            {},
            { preserveScroll: true }
        );
    };

    const gridContainerVariants = {
        hidden: {},
        visible: {
            transition: {
                staggerChildren: shouldReduceMotion ? 0 : 0.035,
            },
        },
    };

    const gridItemVariants = shouldReduceMotion
        ? {
              hidden: { opacity: 1, y: 0 },
              visible: { opacity: 1, y: 0 },
          }
        : {
              hidden: { opacity: 0, y: 12 },
              visible: {
                  opacity: 1,
                  y: 0,
                  transition: SPRING_TRANSITION,
              },
          };

    const CategoryLinks = ({ mobile = false }) => (
        <nav className="flex flex-col gap-1" aria-label="Filter kategori">
            <Link
                href={route('shop.catalog', buildCatalogParams({ q: search, urutkan: sort }))}
                onClick={() => mobile && setFilterOpen(false)}
                className={`flex items-center justify-between rounded-lg px-3 py-2 text-sm transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring ${
                    activeCategory === null
                        ? 'bg-accent font-semibold text-accent-foreground'
                        : 'font-medium text-muted-foreground hover:bg-muted hover:text-foreground'
                }`}
            >
                <span>Semua Kategori</span>
            </Link>
            {categories.map((category) => {
                const isActive = activeCategory?.id === category.id;

                return (
                    <Link
                        key={category.id}
                        href={route(
                            'shop.catalog',
                            buildCatalogParams({ kategori: category.slug, q: search, urutkan: sort })
                        )}
                        onClick={() => mobile && setFilterOpen(false)}
                        className={`flex items-center justify-between gap-2 rounded-lg px-3 py-2 text-sm transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring ${
                            isActive
                                ? 'bg-accent font-semibold text-accent-foreground'
                                : 'font-medium text-muted-foreground hover:bg-muted hover:text-foreground'
                        }`}
                    >
                        <span className="truncate">{category.name}</span>
                        <span
                            className={`shrink-0 text-xs tabular-nums ${
                                isActive ? 'text-accent-foreground' : 'text-muted-foreground/80'
                            }`}
                        >
                            {category.products_count}
                        </span>
                    </Link>
                );
            })}
        </nav>
    );

    const gridKey = `${activeCategory?.slug ?? 'all'}-${sort || 'latest'}-${search || ''}-${products.current_page ?? 1}`;

    return (
        <ShopLayout title={title} initialSearch={search}>
            {/* Header */}
            <div className="mb-6 flex flex-col gap-4 border-b border-border pb-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <nav
                        className="mb-2 flex items-center gap-1.5 text-xs font-medium text-muted-foreground"
                        aria-label="Breadcrumb"
                    >
                        <Link href={route('home')} className="hover:text-primary">
                            Beranda
                        </Link>
                        <ChevronRight className="size-3.5 shrink-0" aria-hidden="true" />
                        {activeCategory ? (
                            <>
                                <Link href={route('shop.catalog')} className="hover:text-primary">
                                    Katalog
                                </Link>
                                <ChevronRight className="size-3.5 shrink-0" aria-hidden="true" />
                                <span className="text-foreground">{activeCategory.name}</span>
                            </>
                        ) : (
                            <span className="text-foreground">Katalog Produk</span>
                        )}
                    </nav>
                    <h1 className="font-display text-3xl tracking-[-0.02em] text-foreground sm:text-4xl">
                        {activeCategory ? activeCategory.name : 'Katalog Produk UMKM'}
                    </h1>
                    <p className="mt-1 text-sm text-muted-foreground">
                        Menampilkan{' '}
                        <span className="font-semibold text-foreground tabular-nums">
                            {products.total}
                        </span>{' '}
                        produk terverifikasi
                        {search && (
                            <>
                                {' '}
                                untuk kata kunci &ldquo;
                                <span className="font-medium text-foreground">{search}</span>&rdquo;
                            </>
                        )}
                    </p>
                </div>

                <div className="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        onClick={() => setFilterOpen(true)}
                        className="btn-secondary min-h-10 py-2 lg:hidden"
                    >
                        <Filter className="size-4 text-muted-foreground" aria-hidden="true" />
                        Kategori
                        {activeCategory && (
                            <span className="rounded bg-accent px-1.5 py-0.5 text-[11px] font-semibold text-accent-foreground">
                                1
                            </span>
                        )}
                    </button>

                    <label htmlFor="urutkan" className="sr-only">
                        Urutkan produk
                    </label>
                    <select
                        id="urutkan"
                        value={sort}
                        onChange={handleSortChange}
                        className="form-input !w-auto !py-2 !pr-8 text-sm"
                    >
                        <option value="">Urutkan: Terbaru</option>
                        <option value="price_asc">Harga Terendah</option>
                        <option value="price_desc">Harga Tertinggi</option>
                        <option value="popular">Terpopuler</option>
                    </select>
                </div>
            </div>

            {/* Active Filter Chips */}
            <AnimatePresence initial={false}>
                {hasFilters && (
                    <motion.div
                        initial={shouldReduceMotion ? false : { opacity: 0, y: -6 }}
                        animate={{ opacity: 1, y: 0 }}
                        exit={shouldReduceMotion ? { opacity: 0 } : { opacity: 0, y: -6 }}
                        transition={shouldReduceMotion ? { duration: 0.01 } : SPRING_TRANSITION}
                        className="mb-6 flex flex-wrap items-center gap-2"
                    >
                        <span className="text-xs font-medium text-muted-foreground">Filter aktif:</span>
                        {activeCategory && (
                            <Link
                                href={route('shop.catalog', buildCatalogParams({ q: search, urutkan: sort }))}
                                className="inline-flex items-center gap-1.5 rounded-full border border-border bg-accent px-3 py-1 text-xs font-medium text-accent-foreground transition-colors hover:bg-primary hover:text-primary-foreground"
                            >
                                <span>Kategori: {activeCategory.name}</span>
                                <X className="size-3.5" aria-hidden="true" />
                            </Link>
                        )}
                        {search && (
                            <Link
                                href={route('shop.catalog', buildCatalogParams({ kategori: activeCategory?.slug, urutkan: sort }))}
                                className="inline-flex items-center gap-1.5 rounded-full border border-border bg-accent px-3 py-1 text-xs font-medium text-accent-foreground transition-colors hover:bg-primary hover:text-primary-foreground"
                            >
                                <span>Pencarian: &ldquo;{search}&rdquo;</span>
                                <X className="size-3.5" aria-hidden="true" />
                            </Link>
                        )}
                        {sort && SORT_LABELS[sort] && (
                            <Link
                                href={route('shop.catalog', buildCatalogParams({ kategori: activeCategory?.slug, q: search }))}
                                className="inline-flex items-center gap-1.5 rounded-full border border-border bg-card px-3 py-1 text-xs font-medium text-foreground transition-colors hover:bg-muted"
                            >
                                <span>Urutan: {SORT_LABELS[sort]}</span>
                                <X className="size-3.5" aria-hidden="true" />
                            </Link>
                        )}
                        <Link
                            href={route('shop.catalog')}
                            className="px-2 py-1 text-xs font-semibold text-muted-foreground hover:text-primary"
                        >
                            Reset semua
                        </Link>
                    </motion.div>
                )}
            </AnimatePresence>

            <div className="flex flex-col gap-8 lg:flex-row">
                <aside className="hidden w-64 shrink-0 lg:block">
                    <div className="card sticky top-24 p-5">
                        <h2 className="mb-3 flex items-center gap-2 text-xs font-semibold text-muted-foreground">
                            <Filter className="size-4" aria-hidden="true" />
                            Kategori Produk
                        </h2>
                        <CategoryLinks />
                    </div>
                </aside>

                <div className="min-w-0 flex-1">
                    {products.data.length === 0 ? (
                        <div className="card">
                            <EmptyState
                                icon={Search}
                                title="Produk tidak ditemukan"
                                description="Coba gunakan kata kunci lain, ubah urutan, atau hapus filter kategori yang dipilih."
                            >
                                {hasFilters && (
                                    <Link href={route('shop.catalog')} className="btn-primary">
                                        Reset Filter
                                    </Link>
                                )}
                            </EmptyState>
                        </div>
                    ) : (
                        <>
                            <motion.div
                                key={gridKey}
                                variants={gridContainerVariants}
                                initial="hidden"
                                animate="visible"
                                className="grid grid-cols-2 gap-4 sm:grid-cols-3 xl:grid-cols-4"
                            >
                                {products.data.map((product) => (
                                    <motion.div key={product.id} variants={gridItemVariants} className="min-w-0">
                                        <ProductCard product={product} />
                                    </motion.div>
                                ))}
                            </motion.div>
                            <div className="mt-8">
                                <Pagination links={products.links} />
                            </div>
                        </>
                    )}
                </div>
            </div>

            {/* Mobile Category Sheet */}
            <Sheet open={filterOpen} onOpenChange={setFilterOpen}>
                <SheetContent side="bottom" className="max-h-[80vh] rounded-t-2xl p-5">
                    <SheetHeader className="mb-3 p-0 text-left">
                        <SheetTitle>Pilih Kategori</SheetTitle>
                        <SheetDescription>
                            Saring produk UMKM terverifikasi berdasarkan kategori usaha.
                        </SheetDescription>
                    </SheetHeader>
                    <div className="overflow-y-auto">
                        <CategoryLinks mobile />
                    </div>
                </SheetContent>
            </Sheet>
        </ShopLayout>
    );
}
