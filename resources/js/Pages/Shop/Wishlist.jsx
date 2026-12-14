import { Link, router } from '@inertiajs/react';
import { motion, useReducedMotion } from 'motion/react';
import { Heart } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { Pagination } from '@/components/Pagination';
import { ProductCard } from '@/components/ProductCard';
import { ShopLayout } from '@/layouts/ShopLayout';
import { route } from '@/lib/utils';

const SPRING_TRANSITION = {
    type: 'spring',
    stiffness: 400,
    damping: 32,
};

export default function Wishlist({ title = 'Wishlist', wishlists }) {
    const shouldReduceMotion = useReducedMotion();
    const items = wishlists?.data ?? [];

    const gridContainerVariants = {
        hidden: {},
        visible: {
            transition: {
                staggerChildren: shouldReduceMotion ? 0 : 0.04,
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

    return (
        <ShopLayout title={title}>
            <div className="mb-6 border-b border-border pb-5">
                <h1 className="font-display text-3xl tracking-[-0.02em] text-foreground sm:text-4xl">
                    Wishlist Saya
                </h1>
                <p className="mt-1 text-sm text-muted-foreground">
                    Daftar produk UMKM favorit yang Anda simpan.
                </p>
            </div>

            {items.length === 0 ? (
                <div className="card">
                    <EmptyState
                        icon={Heart}
                        title="Wishlist masih kosong"
                        description="Simpan produk favoritmu dengan menekan ikon hati pada halaman detail produk."
                    >
                        <Link href={route('shop.catalog')} className="btn-primary">
                            Jelajahi Katalog
                        </Link>
                    </EmptyState>
                </div>
            ) : (
                <>
                    <motion.div
                        variants={gridContainerVariants}
                        initial="hidden"
                        animate="visible"
                        className="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4"
                    >
                        {items.map((item) => (
                            <motion.div key={item.id} variants={gridItemVariants} className="relative min-w-0">
                                <ProductCard product={item.product} />
                                <button
                                    type="button"
                                    onClick={() =>
                                        router.post(
                                            route('wishlist.toggle', item.product.id),
                                            {},
                                            { preserveScroll: true }
                                        )
                                    }
                                    className="absolute top-2.5 right-2.5 z-10 flex size-8 cursor-pointer items-center justify-center rounded-full border border-[var(--status-danger-border)] bg-card text-[var(--status-danger)] shadow-[var(--shadow-xs)] transition-colors hover:bg-[var(--status-danger-bg)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                    aria-label={`Hapus ${item.product.name} dari wishlist`}
                                >
                                    <Heart className="size-4 fill-current" aria-hidden="true" />
                                </button>
                            </motion.div>
                        ))}
                    </motion.div>

                    <div className="mt-8">
                        <Pagination links={wishlists.links} />
                    </div>
                </>
            )}
        </ShopLayout>
    );
}
