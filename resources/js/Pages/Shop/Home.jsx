import { Link } from '@inertiajs/react';
import { motion, useReducedMotion } from 'motion/react';
import {
    Archive,
    ArrowRight,
    Banknote,
    ChevronRight,
    ClipboardCheck,
    Image as ImageIcon,
    Package,
    QrCode,
    ShieldCheck,
    Store,
    Truck,
} from 'lucide-react';
import { AppIcon } from '@/components/AppIcon';
import { EmptyState } from '@/components/EmptyState';
import { ProductCard } from '@/components/ProductCard';
import { AnimatedGridPattern } from '@/components/magicui/AnimatedGridPattern';
import { BlurFade } from '@/components/magicui/BlurFade';
import { Marquee } from '@/components/magicui/Marquee';
import { ShimmerButton } from '@/components/magicui/ShimmerButton';
import { ShopLayout } from '@/layouts/ShopLayout';
import { route, rupiah } from '@/lib/utils';

const SPRING_TRANSITION = {
    type: 'spring',
    stiffness: 380,
    damping: 32,
};

const DC_WORKFLOW_STEPS = [
    {
        key: 'kurasi',
        Icon: ClipboardCheck,
        title: 'Kurasi dan Verifikasi Legalitas',
        desc: 'Tim admin memeriksa kelengkapan profil usaha, dokumen izin edar, serta standar kemasan sebelum produk tayang di katalog.',
    },
    {
        key: 'inventori',
        Icon: Archive,
        title: 'Inventori Terpusat di DC',
        desc: 'Barang masuk tercatat langsung di gudang Distribution Center sehingga jumlah stok selalu sinkron dengan etalase toko.',
    },
    {
        key: 'transaksi',
        Icon: Banknote,
        title: 'Pembayaran QRIS dan Laporan Rapi',
        desc: 'Pembayaran diverifikasi tim keuangan dengan penerbitan invoice, kwitansi PDF, serta pencairan pendapatan UMKM yang transparan.',
    },
];

export default function Home({
    title = 'Beranda',
    featuredProducts = [],
    latestProducts = [],
    categories = [],
}) {
    const shouldReduceMotion = useReducedMotion();
    const heroProducts = (featuredProducts.length > 0 ? featuredProducts : latestProducts).slice(0, 3);
    const leadProduct = heroProducts[0] ?? null;
    const secondaryProducts = heroProducts.slice(1, 3);

    const gridContainerVariants = {
        hidden: {},
        visible: {
            transition: {
                staggerChildren: shouldReduceMotion ? 0 : 0.045,
            },
        },
    };

    const gridItemVariants = shouldReduceMotion
        ? {
              hidden: { opacity: 1, y: 0 },
              visible: { opacity: 1, y: 0 },
          }
        : {
              hidden: { opacity: 0, y: 14 },
              visible: {
                  opacity: 1,
                  y: 0,
                  transition: SPRING_TRANSITION,
              },
          };

    return (
        <ShopLayout title={title}>
            {/* Editorial 3-Zone Hero Showcase */}
            <section className="relative overflow-hidden border-b border-border pt-4 pb-14 sm:pt-8 sm:pb-16">
                <div className="pointer-events-none absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_at_75%_35%,black_25%,transparent_75%)]">
                    <AnimatedGridPattern
                        width={48}
                        height={48}
                        maxOpacity={0.07}
                        className="text-primary/25 dark:text-primary/30"
                    />
                </div>

                <div className="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                    {/* Zone 1–3 Text Hierarchy */}
                    <div className="flex min-w-0 flex-col gap-6 lg:col-span-6">
                        <BlurFade delay={0} yOffset={10} inView={false}>
                            <h1 className="font-display text-4xl leading-[1.04] tracking-[-0.02em] text-foreground sm:text-5xl lg:text-[3.5rem]">
                                Belanja Produk UMKM, Langsung dari Distribution Center Depok
                            </h1>
                        </BlurFade>

                        <BlurFade delay={0.06} yOffset={10} inView={false}>
                            <p className="prose-measure text-base leading-relaxed text-muted-foreground sm:text-[1.0625rem]">
                                Karya terkurasi pelaku usaha Kota Depok dengan stok terpusat di gudang DC, kualitas
                                terjaga, dan pembayaran QRIS terpadu.
                            </p>
                        </BlurFade>

                        <BlurFade delay={0.12} yOffset={10} inView={false}>
                            <div className="flex flex-wrap items-center gap-3 pt-1">
                                <ShimmerButton
                                    render={<Link href={route('shop.catalog')} />}
                                >
                                    Jelajahi Katalog
                                    <ArrowRight className="m-arrow size-4" aria-hidden="true" />
                                </ShimmerButton>

                                <Link href={route('register.umkm')} className="btn-secondary min-h-11 px-5 py-3">
                                    Gabung sebagai UMKM
                                </Link>
                            </div>
                        </BlurFade>

                        <BlurFade delay={0.18} yOffset={8} inView={false}>
                            <dl className="mt-4 grid grid-cols-1 gap-5 border-t border-border pt-6 sm:grid-cols-3 sm:gap-5">
                                {[
                                    { Icon: ShieldCheck, title: 'Produk Terverifikasi', desc: 'Lolos kurasi dan dokumen' },
                                    { Icon: QrCode, title: 'Pembayaran QRIS', desc: 'Cepat dan tercatat otomatis' },
                                    { Icon: Truck, title: 'Distribusi Terjadwal', desc: 'Stok tersentralisasi di DC' },
                                ].map(({ Icon, title: itemTitle, desc }) => (
                                    <div key={itemTitle} className="flex items-start gap-2.5">
                                        <span className="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg border border-border bg-card text-primary">
                                            <Icon className="size-4" aria-hidden="true" />
                                        </span>
                                        <div className="min-w-0">
                                            <dt className="text-xs font-semibold text-foreground">{itemTitle}</dt>
                                            <dd className="mt-0.5 text-xs leading-snug text-muted-foreground">
                                                {desc}
                                            </dd>
                                        </div>
                                    </div>
                                ))}
                            </dl>
                        </BlurFade>
                    </div>

                    {/* Hero Product Showcase */}
                    <BlurFade delay={0.1} yOffset={12} inView={false} className="min-w-0 lg:col-span-6">
                        {leadProduct ? (
                            <div className="grid gap-4 sm:grid-cols-12">
                                <Link
                                    href={route('shop.products.show', leadProduct.slug)}
                                    className={`card card-hover group relative flex min-w-0 flex-col overflow-hidden ${
                                        secondaryProducts.length > 0 ? 'sm:col-span-7' : 'sm:col-span-12'
                                    }`}
                                >
                                    <div className="relative aspect-[4/3] overflow-hidden bg-muted sm:aspect-square">
                                        {leadProduct.primary_image_url ? (
                                            <img
                                                src={leadProduct.primary_image_url}
                                                alt={leadProduct.name}
                                                width={720}
                                                height={720}
                                                fetchPriority="high"
                                                className="m-zoom-img size-full object-cover"
                                            />
                                        ) : (
                                            <div className="flex size-full items-center justify-center text-muted-foreground/40">
                                                <ImageIcon className="size-12" aria-hidden="true" />
                                            </div>
                                        )}
                                        {leadProduct.has_discount && (
                                            <span className="absolute top-3 left-3 rounded-md bg-destructive px-2 py-0.5 text-xs font-bold text-destructive-foreground tabular-nums">
                                                -{leadProduct.discount_percentage}%
                                            </span>
                                        )}
                                    </div>
                                    <div className="flex flex-1 flex-col justify-between gap-3 p-4">
                                        <div>
                                            <p className="text-xs font-medium text-muted-foreground">
                                                {leadProduct.category?.name ?? 'Pilihan DC'}
                                            </p>
                                            <h2 className="mt-1 line-clamp-1 text-base font-bold text-foreground transition-colors duration-150 group-hover:text-primary">
                                                {leadProduct.name}
                                            </h2>
                                        </div>
                                        <div className="flex items-center justify-between gap-2 border-t border-border pt-2.5">
                                            <span className="text-base font-bold text-primary tabular-nums">
                                                {rupiah(leadProduct.price)}
                                            </span>
                                            <span className="truncate text-xs text-muted-foreground">
                                                {leadProduct.umkm?.business_name ?? ''}
                                            </span>
                                        </div>
                                    </div>
                                </Link>

                                {secondaryProducts.length > 0 && (
                                    <div className="grid gap-4 sm:col-span-5">
                                        {secondaryProducts.map((item) => (
                                            <Link
                                                key={item.id}
                                                href={route('shop.products.show', item.slug)}
                                                className="card card-hover group flex min-w-0 overflow-hidden sm:flex-col"
                                            >
                                                <div className="relative aspect-square w-28 shrink-0 overflow-hidden bg-muted sm:aspect-[16/10] sm:w-full">
                                                    {item.primary_image_url ? (
                                                        <img
                                                            src={item.primary_image_url}
                                                            alt={item.name}
                                                            width={480}
                                                            height={300}
                                                            decoding="async"
                                                            className="m-zoom-img size-full object-cover"
                                                        />
                                                    ) : (
                                                        <div className="flex size-full items-center justify-center text-muted-foreground/40">
                                                            <ImageIcon className="size-8" aria-hidden="true" />
                                                        </div>
                                                    )}
                                                </div>
                                                <div className="flex min-w-0 flex-1 flex-col justify-between gap-2 p-3.5">
                                                    <div>
                                                        <p className="truncate text-xs font-medium text-muted-foreground">
                                                            {item.category?.name ?? 'UMKM Depok'}
                                                        </p>
                                                        <h3 className="mt-0.5 line-clamp-2 text-sm font-semibold text-foreground transition-colors duration-150 group-hover:text-primary">
                                                            {item.name}
                                                        </h3>
                                                    </div>
                                                    <p className="text-sm font-bold text-primary tabular-nums">
                                                        {rupiah(item.price)}
                                                    </p>
                                                </div>
                                            </Link>
                                        ))}
                                    </div>
                                )}
                            </div>
                        ) : (
                            <div className="card overflow-hidden p-6 sm:p-8">
                                <div className="flex items-center justify-between border-b border-border pb-4">
                                    <div>
                                        <p className="text-sm font-bold text-foreground">
                                            Distribution Center CIBER Depok
                                        </p>
                                        <p className="text-xs text-muted-foreground">
                                            Pusat kurasi, inventori, dan pengiriman produk UMKM
                                        </p>
                                    </div>
                                    <span className="flex size-10 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                                        <Store className="size-5" aria-hidden="true" />
                                    </span>
                                </div>
                                <div className="mt-5 grid grid-cols-2 gap-3">
                                    {categories.slice(0, 4).map((category) => (
                                        <Link
                                            key={category.id}
                                            href={route('shop.catalog', { kategori: category.slug })}
                                            className="surface-muted flex items-center gap-3 p-3 transition-colors hover:bg-accent"
                                        >
                                            <span className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-card text-primary shadow-[var(--shadow-xs)]">
                                                <AppIcon name={category.icon} className="size-4" />
                                            </span>
                                            <span className="min-w-0">
                                                <span className="block truncate text-xs font-semibold text-foreground">
                                                    {category.name}
                                                </span>
                                                <span className="block text-xs text-muted-foreground tabular-nums">
                                                    {category.products_count} produk
                                                </span>
                                            </span>
                                        </Link>
                                    ))}
                                </div>
                            </div>
                        )}
                    </BlurFade>
                </div>
            </section>

            {/* Category & DC Trust Marquee */}
            {categories.length > 0 && (
                <section className="mt-10" aria-label="Sorotan kategori UMKM">
                    <div className="relative overflow-hidden rounded-xl border border-border bg-card/60 py-3">
                        <div className="pointer-events-none absolute inset-y-0 left-0 z-10 w-10 bg-gradient-to-r from-background to-transparent" />
                        <div className="pointer-events-none absolute inset-y-0 right-0 z-10 w-10 bg-gradient-to-l from-background to-transparent" />
                        <Marquee duration="34s" gap="0.75rem" pauseOnHover>
                            {categories.map((category) => (
                                <Link
                                    key={category.id}
                                    href={route('shop.catalog', { kategori: category.slug })}
                                    className="inline-flex shrink-0 items-center gap-2.5 rounded-lg border border-border bg-card px-3.5 py-2 text-sm font-medium text-foreground transition-colors duration-150 hover:border-primary/40 hover:bg-accent hover:text-accent-foreground focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                >
                                    <span className="flex size-6 items-center justify-center rounded-md bg-accent text-primary">
                                        <AppIcon name={category.icon} className="size-3.5" />
                                    </span>
                                    <span>{category.name}</span>
                                    <span className="font-mono text-xs text-muted-foreground tabular-nums">
                                        {category.products_count}
                                    </span>
                                </Link>
                            ))}
                        </Marquee>
                    </div>
                </section>
            )}

            {/* Hairline Category Directory */}
            {categories.length > 0 && (
                <section className="mt-14 sm:mt-16">
                    <div className="mb-6 flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <h2 className="text-xl font-bold tracking-tight text-foreground sm:text-2xl">
                                Jelajahi Kategori
                            </h2>
                            <p className="mt-1 text-sm text-muted-foreground">
                                Temukan produk unggulan lokal sesuai kebutuhan Anda
                            </p>
                        </div>
                        <Link
                            href={route('shop.catalog')}
                            className="m-link group text-sm font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)]"
                        >
                            <span>Lihat semua</span>
                            <ChevronRight className="m-arrow size-4" aria-hidden="true" />
                        </Link>
                    </div>

                    <div className="grid grid-cols-2 divide-x divide-y divide-border overflow-hidden rounded-xl border border-border bg-card sm:grid-cols-3 lg:grid-cols-6">
                        {categories.map((category) => (
                            <Link
                                key={category.id}
                                href={route('shop.catalog', { kategori: category.slug })}
                                className="group flex flex-col justify-between p-4 transition-colors duration-150 hover:bg-muted/70 focus:outline-none focus-visible:bg-muted/70 focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset"
                            >
                                <div className="flex items-center justify-between gap-2">
                                    <span className="flex size-9 items-center justify-center rounded-lg bg-accent text-primary transition-colors duration-150 group-hover:bg-primary group-hover:text-primary-foreground">
                                        <AppIcon name={category.icon} className="size-4.5" />
                                    </span>
                                    <span className="font-mono text-xs font-medium text-muted-foreground tabular-nums">
                                        {String(category.products_count).padStart(2, '0')}
                                    </span>
                                </div>
                                <div className="mt-4">
                                    <span className="block text-sm font-semibold text-foreground transition-colors duration-150 group-hover:text-primary">
                                        {category.name}
                                    </span>
                                    <span className="mt-0.5 block text-xs text-muted-foreground tabular-nums">
                                        {category.products_count} produk
                                    </span>
                                </div>
                            </Link>
                        ))}
                    </div>
                </section>
            )}

            {/* Featured Products */}
            {featuredProducts.length > 0 && (
                <section className="mt-16 sm:mt-20">
                    <div className="mb-6 flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <h2 className="text-xl font-bold tracking-tight text-foreground sm:text-2xl">
                                Produk Unggulan
                            </h2>
                            <p className="mt-1 text-sm text-muted-foreground">
                                Pilihan terkurasi dari pelaku UMKM Kota Depok
                            </p>
                        </div>
                        <Link
                            href={route('shop.catalog', { urutkan: 'popular' })}
                            className="m-link group text-sm font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)]"
                        >
                            <span>Lihat semua</span>
                            <ChevronRight className="m-arrow size-4" aria-hidden="true" />
                        </Link>
                    </div>

                    <motion.div
                        variants={gridContainerVariants}
                        initial="hidden"
                        whileInView="visible"
                        viewport={{ once: true, amount: 0.08 }}
                        className="grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4"
                    >
                        {featuredProducts.map((product) => (
                            <motion.div key={product.id} variants={gridItemVariants} className="min-w-0">
                                <ProductCard product={product} />
                            </motion.div>
                        ))}
                    </motion.div>
                </section>
            )}

            {/* Latest Products */}
            <section className="mt-16 sm:mt-20">
                <div className="mb-6 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 className="text-xl font-bold tracking-tight text-foreground sm:text-2xl">
                            Produk Terbaru
                        </h2>
                        <p className="mt-1 text-sm text-muted-foreground">
                            Baru diterima dan siap kirim dari Distribution Center
                        </p>
                    </div>
                    <Link
                        href={route('shop.catalog')}
                        className="m-link group text-sm font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)]"
                    >
                        <span>Lihat semua</span>
                        <ChevronRight className="m-arrow size-4" aria-hidden="true" />
                    </Link>
                </div>

                {latestProducts.length === 0 ? (
                    <div className="card">
                        <EmptyState
                            icon={Package}
                            title="Belum ada produk"
                            description="Produk UMKM akan tampil di sini setelah dipublikasikan."
                        />
                    </div>
                ) : (
                    <motion.div
                        variants={gridContainerVariants}
                        initial="hidden"
                        whileInView="visible"
                        viewport={{ once: true, amount: 0.08 }}
                        className="grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4"
                    >
                        {latestProducts.map((product) => (
                            <motion.div key={product.id} variants={gridItemVariants} className="min-w-0">
                                <ProductCard product={product} />
                            </motion.div>
                        ))}
                    </motion.div>
                )}
            </section>

            {/* DC Operational Workflow Storytelling */}
            <section className="mt-20 border-y border-border py-14 sm:py-18">
                <BlurFade className="mb-10 max-w-3xl">
                    <h2 className="font-display text-2xl leading-snug tracking-[-0.015em] text-foreground sm:text-3xl">
                        Standar operasional Distribution Center CIBER
                    </h2>
                    <p className="prose-measure mt-2.5 text-sm leading-relaxed text-muted-foreground sm:text-base">
                        Setiap pesanan diproses melalui sistem gudang dan keuangan terpusat agar pembeli dan pelaku
                        UMKM sama-sama terlindungi.
                    </p>
                </BlurFade>

                <ol className="grid gap-8 md:grid-cols-3">
                    {DC_WORKFLOW_STEPS.map(({ key, Icon, title: stepTitle, desc }, index) => (
                        <li key={key} className="flex flex-col border-t border-border pt-5">
                            <BlurFade delay={index * 0.07} yOffset={10}>
                                <div className="flex items-center justify-between gap-3">
                                    <span className="flex size-10 items-center justify-center rounded-lg bg-accent text-primary">
                                        <Icon className="size-5" aria-hidden="true" />
                                    </span>
                                    <span className="rounded-md bg-muted px-2 py-0.5 text-xs font-medium text-muted-foreground tabular-nums">
                                        Tahap {index + 1}
                                    </span>
                                </div>
                                <h3 className="mt-4 text-base font-bold text-foreground">{stepTitle}</h3>
                                <p className="mt-1.5 text-sm leading-relaxed text-muted-foreground">{desc}</p>
                            </BlurFade>
                        </li>
                    ))}
                </ol>
            </section>

            {/* Partner CTA Banner */}
            <BlurFade className="mt-16">
                <section className="m-cta-banner overflow-hidden rounded-2xl bg-[var(--color-cobalt-950)] p-8 text-white sm:p-12 dark:border dark:border-border dark:bg-card">
                    <div className="relative flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                        <div className="max-w-2xl">
                            <h2 className="font-display text-2xl tracking-[-0.015em] text-white sm:text-3xl">
                                Punya Usaha UMKM di Kota Depok?
                            </h2>
                            <p className="mt-2.5 text-sm leading-relaxed text-slate-200 sm:text-base dark:text-muted-foreground">
                                Titipkan produk Anda di Distribution Center CIBER untuk mendapatkan verifikasi kurasi,
                                penyimpanan gudang, pemasaran digital, dan pencatatan keuangan otomatis.
                            </p>
                        </div>
                        <div className="flex shrink-0 flex-wrap gap-3">
                            <Link
                                href={route('register.umkm')}
                                className="group inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-lg bg-white px-6 py-3 text-sm font-semibold text-[var(--color-cobalt-950)] shadow-[var(--shadow-sm)] transition-[background-color,transform] duration-150 ease-[var(--ease-out)] hover:-translate-y-px hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[var(--color-cobalt-950)] active:translate-y-px active:scale-[0.985]"
                            >
                                Daftar Sekarang, Gratis
                                <ArrowRight className="m-arrow size-4" aria-hidden="true" />
                            </Link>
                            <Link
                                href={route('shop.catalog')}
                                className="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-lg border border-white/30 px-5 py-3 text-sm font-semibold text-white transition-[background-color,transform] duration-150 ease-[var(--ease-out)] hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white active:scale-[0.985]"
                            >
                                Lihat Katalog
                            </Link>
                        </div>
                    </div>
                </section>
            </BlurFade>
        </ShopLayout>
    );
}
