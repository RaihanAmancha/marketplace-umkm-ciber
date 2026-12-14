import { useState } from 'react';
import { Link, router, useForm, usePage } from '@inertiajs/react';
import { AnimatePresence, motion, useReducedMotion } from 'motion/react';
import { ChevronRight, Heart, Image as ImageIcon, ShoppingCart, Store } from 'lucide-react';
import { ProductCard } from '@/components/ProductCard';
import { StatusBadge } from '@/components/StatusBadge';
import { ShopLayout } from '@/layouts/ShopLayout';
import { route, rupiah } from '@/lib/utils';

const SPRING_TRANSITION = {
    type: 'spring',
    stiffness: 420,
    damping: 34,
};

export default function ProductDetail({ title, product, inWishlist = false, relatedProducts = [] }) {
    const { auth } = usePage().props;
    const isAuthenticated = Boolean(auth?.user);
    const shouldReduceMotion = useReducedMotion();
    const images = product.images ?? [];
    const [activeImage, setActiveImage] = useState(
        product.primary_image_url || images[0]?.url || ''
    );

    const { data, setData, post, processing } = useForm({
        product_id: product.id,
        quantity: 1,
    });

    const formattedWeight = Number(product.weight || 0)
        .toLocaleString('id-ID', { maximumFractionDigits: 2 });

    const submitAddToCart = (event) => {
        event.preventDefault();
        post(route('cart.items.store'), { preserveScroll: true });
    };

    const toggleWishlist = () => {
        router.post(route('wishlist.toggle', product.id), {}, { preserveScroll: true });
    };

    return (
        <ShopLayout title={title || product.name}>
            {/* Breadcrumb */}
            <nav
                className="mb-6 flex items-center gap-1.5 text-xs font-medium text-muted-foreground"
                aria-label="Breadcrumb"
            >
                <Link href={route('home')} className="hover:text-primary">
                    Beranda
                </Link>
                <ChevronRight className="size-3.5 shrink-0" aria-hidden="true" />
                <Link href={route('shop.catalog')} className="hover:text-primary">
                    Katalog
                </Link>
                {product.category && (
                    <>
                        <ChevronRight className="size-3.5 shrink-0" aria-hidden="true" />
                        <Link
                            href={route('shop.catalog', { kategori: product.category.slug })}
                            className="truncate hover:text-primary"
                        >
                            {product.category.name}
                        </Link>
                    </>
                )}
                <ChevronRight className="size-3.5 shrink-0" aria-hidden="true" />
                <span className="truncate text-foreground">{product.name}</span>
            </nav>

            <div className="grid gap-8 lg:grid-cols-12 lg:gap-12">
                {/* Gallery */}
                <div className="min-w-0 lg:col-span-6">
                    <div className="card relative aspect-square overflow-hidden bg-muted">
                        <AnimatePresence mode="wait" initial={false}>
                            {activeImage ? (
                                <motion.img
                                    key={activeImage}
                                    src={activeImage}
                                    alt={product.name}
                                    width={720}
                                    height={720}
                                    initial={shouldReduceMotion ? false : { opacity: 0, scale: 0.985 }}
                                    animate={{ opacity: 1, scale: 1 }}
                                    exit={shouldReduceMotion ? { opacity: 0 } : { opacity: 0, scale: 1.015 }}
                                    transition={
                                        shouldReduceMotion
                                            ? { duration: 0.01 }
                                            : { duration: 0.22, ease: [0.22, 1, 0.36, 1] }
                                    }
                                    className="size-full object-cover"
                                />
                            ) : (
                                <div className="flex size-full items-center justify-center text-muted-foreground/40">
                                    <ImageIcon className="size-16" aria-hidden="true" />
                                </div>
                            )}
                        </AnimatePresence>
                    </div>

                    {images.length > 1 && (
                        <div className="mt-3 grid grid-cols-5 gap-2.5">
                            {images.map((img, idx) => {
                                const isSelected = activeImage === img.url;
                                return (
                                    <motion.button
                                        key={img.id}
                                        type="button"
                                        whileTap={shouldReduceMotion ? undefined : { scale: 0.95 }}
                                        transition={SPRING_TRANSITION}
                                        onClick={() => setActiveImage(img.url)}
                                        className={`aspect-square cursor-pointer overflow-hidden rounded-lg border bg-muted transition-[border-color,box-shadow] duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring ${
                                            isSelected
                                                ? 'border-primary ring-2 ring-ring/25'
                                                : 'border-border hover:border-slate-400 dark:hover:border-slate-600'
                                        }`}
                                        aria-label={`Lihat gambar ${idx + 1}`}
                                        aria-pressed={isSelected}
                                    >
                                        <img
                                            src={img.url}
                                            alt={`Galeri ${idx + 1}`}
                                            width={120}
                                            height={120}
                                            loading="lazy"
                                            className="size-full object-cover"
                                        />
                                    </motion.button>
                                );
                            })}
                        </div>
                    )}
                </div>

                {/* Product Info & Purchase Panel */}
                <div className="min-w-0 lg:col-span-6">
                    <div className="lg:sticky lg:top-24">
                        <div className="flex items-start justify-between gap-4">
                            <div className="min-w-0">
                                {product.category && (
                                    <Link
                                        href={route('shop.catalog', { kategori: product.category.slug })}
                                        className="text-xs font-semibold text-primary hover:underline"
                                    >
                                        {product.category.name}
                                    </Link>
                                )}
                                <h1 className="mt-1.5 font-display text-3xl leading-[1.08] tracking-[-0.02em] text-foreground sm:text-4xl">
                                    {product.name}
                                </h1>
                            </div>

                            {isAuthenticated && (
                                <motion.button
                                    type="button"
                                    whileTap={shouldReduceMotion ? undefined : { scale: 0.9 }}
                                    transition={SPRING_TRANSITION}
                                    onClick={toggleWishlist}
                                    className={`flex size-10 shrink-0 cursor-pointer items-center justify-center rounded-lg border transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-ring ${
                                        inWishlist
                                            ? 'border-[var(--status-danger-border)] bg-[var(--status-danger-bg)] text-[var(--status-danger)]'
                                            : 'border-border bg-card text-muted-foreground hover:border-slate-300 hover:text-[var(--status-danger)]'
                                    }`}
                                    aria-label={inWishlist ? 'Hapus dari wishlist' : 'Simpan ke wishlist'}
                                    aria-pressed={inWishlist}
                                >
                                    <Heart
                                        className={`size-5 ${inWishlist ? 'fill-current' : ''}`}
                                        aria-hidden="true"
                                    />
                                </motion.button>
                            )}
                        </div>

                        {/* Price */}
                        <div className="mt-4 flex flex-wrap items-baseline gap-3">
                            <p className="text-3xl font-bold tracking-tight text-primary tabular-nums">
                                {rupiah(product.price)}
                            </p>
                            {product.has_discount && (
                                <>
                                    <p className="text-base text-muted-foreground line-through tabular-nums">
                                        {rupiah(product.compare_at_price)}
                                    </p>
                                    <StatusBadge color="red" className="tabular-nums">
                                        Hemat {product.discount_percentage}%
                                    </StatusBadge>
                                </>
                            )}
                        </div>

                        {/* Spec Strip */}
                        <dl className="surface-muted mt-6 grid grid-cols-2 divide-y divide-border sm:grid-cols-4 sm:divide-x sm:divide-y-0">
                            <div className="p-3.5">
                                <dt className="text-xs font-medium text-muted-foreground">
                                    Stok Tersedia
                                </dt>
                                <dd className="mt-0.5 text-sm font-semibold text-foreground tabular-nums">
                                    {product.stock} {product.unit}
                                </dd>
                            </div>
                            <div className="p-3.5">
                                <dt className="text-xs font-medium text-muted-foreground">
                                    Berat Bersih
                                </dt>
                                <dd className="mt-0.5 text-sm font-semibold text-foreground tabular-nums">
                                    {formattedWeight} gr
                                </dd>
                            </div>
                            <div className="p-3.5">
                                <dt className="text-xs font-medium text-muted-foreground">SKU</dt>
                                <dd className="mt-0.5 truncate font-mono text-xs font-semibold text-foreground">
                                    {product.sku}
                                </dd>
                            </div>
                            <div className="p-3.5">
                                <dt className="text-xs font-medium text-muted-foreground">Dilihat</dt>
                                <dd className="mt-0.5 text-sm font-semibold text-foreground tabular-nums">
                                    {Number(product.views_count || 0).toLocaleString('id-ID')}x
                                </dd>
                            </div>
                        </dl>

                        {/* Purchase Controls */}
                        {product.stock > 0 ? (
                            isAuthenticated ? (
                                <form
                                    id="add-to-cart-form"
                                    onSubmit={submitAddToCart}
                                    className="mt-6 flex flex-wrap items-end gap-3"
                                >
                                    <div>
                                        <label htmlFor="quantity" className="form-label">
                                            Jumlah
                                        </label>
                                        <div className="inline-flex h-11 items-center rounded-lg border border-input bg-card">
                                            <button
                                                type="button"
                                                onClick={() => setData('quantity', Math.max(1, data.quantity - 1))}
                                                className="flex h-full w-10 cursor-pointer items-center justify-center text-base font-medium text-muted-foreground transition-colors hover:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                                aria-label="Kurangi jumlah"
                                            >
                                                −
                                            </button>
                                            <input
                                                type="number"
                                                id="quantity"
                                                name="quantity"
                                                value={data.quantity}
                                                onChange={(e) =>
                                                    setData(
                                                        'quantity',
                                                        Math.min(product.stock, Math.max(1, Number(e.target.value) || 1))
                                                    )
                                                }
                                                min={1}
                                                max={product.stock}
                                                className="w-12 border-0 bg-transparent p-0 text-center text-sm font-semibold text-foreground tabular-nums focus:ring-0"
                                            />
                                            <button
                                                type="button"
                                                onClick={() =>
                                                    setData('quantity', Math.min(product.stock, data.quantity + 1))
                                                }
                                                className="flex h-full w-10 cursor-pointer items-center justify-center text-base font-medium text-muted-foreground transition-colors hover:text-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                                aria-label="Tambah jumlah"
                                            >
                                                +
                                            </button>
                                        </div>
                                    </div>
                                    <button type="submit" disabled={processing} className="btn-primary h-11 flex-1">
                                        <ShoppingCart className="size-4.5" aria-hidden="true" />
                                        Tambah ke Keranjang
                                    </button>
                                </form>
                            ) : (
                                <Link href={route('login')} className="btn-primary mt-6 h-11 w-full">
                                    <ShoppingCart className="size-4.5" aria-hidden="true" />
                                    Masuk untuk Membeli
                                </Link>
                            )
                        ) : (
                            <div className="surface-muted mt-6 px-4 py-3 text-center text-sm font-medium text-muted-foreground">
                                Stok produk sedang habis.
                            </div>
                        )}

                        {/* Verified Seller Strip */}
                        {product.umkm && (
                            <div className="card mt-6 flex items-center gap-3.5 p-4">
                                <span className="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent text-primary">
                                    <Store className="size-5" aria-hidden="true" />
                                </span>
                                <div className="min-w-0 flex-1">
                                    <p className="truncate text-sm font-semibold text-foreground">
                                        {product.umkm.business_name}
                                    </p>
                                    <p className="truncate text-xs text-muted-foreground">
                                        {product.umkm.city}, {product.umkm.province}
                                    </p>
                                </div>
                                <StatusBadge color="cobalt" className="shrink-0">
                                    Terverifikasi DC
                                </StatusBadge>
                            </div>
                        )}

                        {(product.documents?.length ?? 0) > 0 && (
                            <div className="mt-4 flex flex-wrap items-center gap-2">
                                <span className="text-xs font-medium text-muted-foreground">
                                    Legalitas &amp; Sertifikasi:
                                </span>
                                {product.documents.map((doc) => (
                                    <StatusBadge key={doc.id} color="emerald">
                                        {doc.type_label}
                                    </StatusBadge>
                                ))}
                            </div>
                        )}
                    </div>
                </div>
            </div>

            {/* Description */}
            <section className="card mt-10 p-6 sm:p-8">
                <h2 className="text-base font-bold text-foreground">Deskripsi Produk</h2>
                <p className="prose-measure mt-3 text-sm leading-relaxed whitespace-pre-line text-muted-foreground">
                    {product.description}
                </p>
            </section>

            {/* Related */}
            {relatedProducts.length > 0 && (
                <section className={`mt-12 ${product.stock > 0 ? 'pb-20 sm:pb-0' : ''}`}>
                    <h2 className="mb-5 text-lg font-bold tracking-tight text-foreground">
                        Produk Serupa
                    </h2>
                    <div className="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                        {relatedProducts.map((related) => (
                            <div key={related.id} className="min-w-0">
                                <ProductCard product={related} />
                            </div>
                        ))}
                    </div>
                </section>
            )}

            {/* Mobile Sticky Buy Bar */}
            {product.stock > 0 && (
                <div className="fixed inset-x-0 bottom-0 z-30 border-t border-border bg-card/95 px-4 py-3 backdrop-blur-md sm:hidden">
                    <div className="flex items-center justify-between gap-3">
                        <div>
                            <p className="text-xs font-medium text-muted-foreground">Harga</p>
                            <p className="text-base font-bold text-primary tabular-nums">
                                {rupiah(product.price)}
                            </p>
                        </div>
                        {isAuthenticated ? (
                            <button
                                type="button"
                                disabled={processing}
                                onClick={submitAddToCart}
                                className="btn-primary !py-2.5"
                            >
                                <ShoppingCart className="size-4" aria-hidden="true" />
                                Tambah ke Keranjang
                            </button>
                        ) : (
                            <Link href={route('login')} className="btn-primary !py-2.5">
                                Masuk untuk Membeli
                            </Link>
                        )}
                    </div>
                </div>
            )}
        </ShopLayout>
    );
}
