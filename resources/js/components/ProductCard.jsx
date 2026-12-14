import { Link } from '@inertiajs/react';
import { Image as ImageIcon, Star, Store } from 'lucide-react';
import { route, rupiah } from '@/lib/utils';

export function ProductCard({ product }) {
    return (
        <Link
            href={route('shop.products.show', product.slug)}
            className="card card-hover group flex h-full flex-col overflow-hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
        >
            <div className="relative aspect-square overflow-hidden bg-muted">
                {product.primary_image_url ? (
                    <img
                        src={product.primary_image_url}
                        alt={product.name}
                        width={600}
                        height={600}
                        loading="lazy"
                        decoding="async"
                        className="m-zoom-img size-full object-cover"
                    />
                ) : (
                    <div className="flex size-full items-center justify-center text-muted-foreground/40">
                        <ImageIcon className="size-10" aria-hidden="true" />
                    </div>
                )}

                {product.has_discount && (
                    <span className="absolute top-2.5 left-2.5 rounded-md bg-destructive px-2 py-0.5 text-xs font-bold text-destructive-foreground tabular-nums shadow-sm">
                        -{product.discount_percentage}%
                    </span>
                )}

                {product.is_featured && (
                    <span className="absolute top-2.5 right-2.5 inline-flex items-center gap-1 rounded-md bg-slate-950/80 px-2 py-0.5 text-xs font-medium text-white backdrop-blur-sm dark:bg-white/90 dark:text-slate-950">
                        <Star className="size-3 text-amber-400 dark:text-amber-600" aria-hidden="true" />
                        Unggulan
                    </span>
                )}

                {product.stock < 1 && (
                    <div className="absolute inset-0 flex items-center justify-center bg-slate-950/55 backdrop-blur-[1px]">
                        <span className="rounded-md bg-card px-3 py-1 text-xs font-semibold text-foreground shadow-sm">
                            Stok Habis
                        </span>
                    </div>
                )}
            </div>

            <div className="flex flex-1 flex-col gap-1.5 p-4">
                <span className="truncate text-xs font-medium text-muted-foreground">
                    {product.category?.name ?? 'Produk UMKM'}
                </span>

                <h3 className="line-clamp-2 text-sm leading-snug font-semibold text-foreground transition-colors duration-150 group-hover:text-primary">
                    {product.name}
                </h3>

                <div className="mt-1 flex flex-wrap items-baseline gap-x-2 gap-y-0.5">
                    <p className="text-base font-bold tracking-tight text-primary tabular-nums">
                        {rupiah(product.price)}
                    </p>
                    {product.has_discount && (
                        <p className="text-xs text-muted-foreground line-through tabular-nums">
                            {rupiah(product.compare_at_price)}
                        </p>
                    )}
                </div>

                <div className="mt-auto pt-2.5">
                    <div className="flex items-center justify-between gap-2 border-t border-border pt-2.5 text-xs text-muted-foreground">
                        <span className="flex min-w-0 items-center gap-1.5">
                            <Store className="size-3.5 shrink-0 text-muted-foreground/80" aria-hidden="true" />
                            <span className="truncate">{product.umkm?.business_name ?? 'UMKM Depok'}</span>
                        </span>
                        {product.stock > 0 && product.stock <= 5 && (
                            <span className="shrink-0 font-medium text-[var(--status-warning)] tabular-nums">
                                Sisa {product.stock}
                            </span>
                        )}
                    </div>
                </div>
            </div>
        </Link>
    );
}
