import { Head, Link } from '@inertiajs/react';
import { motion, useReducedMotion } from 'motion/react';
import { Archive, ArrowLeft, QrCode, ShieldCheck, Store } from 'lucide-react';
import { FlashMessages } from '@/components/FlashMessages';
import { AnimatedGridPattern } from '@/components/magicui/AnimatedGridPattern';
import { route } from '@/lib/utils';

const SPRING_TRANSITION = {
    type: 'spring',
    stiffness: 380,
    damping: 34,
};

export function AuthLayout({ title = '', maxWidth = 'max-w-md', children }) {
    const shouldReduceMotion = useReducedMotion();

    return (
        <>
            <Head title={title} />

            <div className="grid min-h-screen bg-background text-foreground lg:grid-cols-12">
                <aside className="relative hidden flex-col justify-between overflow-hidden bg-[var(--color-cobalt-950)] p-10 text-white lg:col-span-5 lg:flex xl:p-14">
                    <div className="pointer-events-none absolute inset-0 [mask-image:radial-gradient(ellipse_at_70%_25%,black_30%,transparent_80%)]">
                        <AnimatedGridPattern
                            width={44}
                            height={44}
                            maxOpacity={0.09}
                            className="text-blue-200/15"
                        />
                    </div>

                    <div className="relative">
                        <Link
                            href={route('home')}
                            className="inline-flex items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        >
                            <span className="flex size-10 items-center justify-center rounded-lg bg-primary text-primary-foreground ring-1 ring-white/20">
                                <Store className="size-5" aria-hidden="true" />
                            </span>
                            <div>
                                <span className="block text-base font-bold tracking-tight text-white">
                                    CIBER <span className="text-blue-300">DC</span>
                                </span>
                                <span className="block text-xs font-medium text-slate-300">
                                    Kota Depok
                                </span>
                            </div>
                        </Link>

                        <div className="mt-14 max-w-md">
                            <h2 className="font-display text-3xl leading-[1.08] tracking-[-0.015em] text-white xl:text-4xl">
                                Ekosistem niaga dan distribusi terpadu untuk UMKM Kota Depok.
                            </h2>
                            <p className="mt-4 text-sm leading-relaxed text-slate-300">
                                Menghubungkan pelaku usaha lokal terverifikasi dengan gudang Distribution Center dan
                                pembeli secara transparan, akurat, dan terstandar.
                            </p>
                        </div>

                        <dl className="mt-10 flex flex-col gap-5 border-t border-white/15 pt-8">
                            <div className="flex items-start gap-3.5">
                                <span className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-blue-200 ring-1 ring-white/15">
                                    <ShieldCheck className="size-4" aria-hidden="true" />
                                </span>
                                <div>
                                    <dt className="text-sm font-semibold text-white">Kurasi &amp; Legalitas Terverifikasi</dt>
                                    <dd className="mt-0.5 text-xs leading-relaxed text-slate-300">
                                        Setiap produk dan profil UMKM melalui pemeriksaan dokumen serta standar mutu DC.
                                    </dd>
                                </div>
                            </div>
                            <div className="flex items-start gap-3.5">
                                <span className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-blue-200 ring-1 ring-white/15">
                                    <Archive className="size-4" aria-hidden="true" />
                                </span>
                                <div>
                                    <dt className="text-sm font-semibold text-white">Stok &amp; Distribusi Real-Time</dt>
                                    <dd className="mt-0.5 text-xs leading-relaxed text-slate-300">
                                        Penyimpanan terpusat di Distribution Center dengan jadwal pengiriman terjadwal.
                                    </dd>
                                </div>
                            </div>
                            <div className="flex items-start gap-3.5">
                                <span className="flex size-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-blue-200 ring-1 ring-white/15">
                                    <QrCode className="size-4" aria-hidden="true" />
                                </span>
                                <div>
                                    <dt className="text-sm font-semibold text-white">
                                        Pembayaran QRIS &amp; Pembukuan Otomatis
                                    </dt>
                                    <dd className="mt-0.5 text-xs leading-relaxed text-slate-300">
                                        Transaksi tercatat rapi beserta invoice, kwitansi, dan pencairan pendapatan UMKM.
                                    </dd>
                                </div>
                            </div>
                        </dl>
                    </div>

                    <div className="relative border-t border-white/15 pt-6 text-xs text-slate-300">
                        &copy; {new Date().getFullYear()} CIBER Kota Depok — Marketplace &amp; Distribution Center UMKM
                    </div>
                </aside>

                <main className="flex flex-col justify-between px-4 py-8 sm:px-8 lg:col-span-7 lg:px-12">
                    <div className="mx-auto flex w-full max-w-2xl items-center justify-between">
                        <Link
                            href={route('home')}
                            className="m-link inline-flex items-center gap-2 text-sm font-medium text-muted-foreground transition-colors hover:text-primary"
                        >
                            <ArrowLeft className="size-4" aria-hidden="true" />
                            Kembali ke Marketplace
                        </Link>
                        <Link href={route('home')} className="flex items-center gap-2 lg:hidden">
                            <span className="flex size-8 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                                <Store className="size-4" aria-hidden="true" />
                            </span>
                            <span className="text-sm font-bold text-foreground">
                                CIBER <span className="text-primary">DC</span>
                            </span>
                        </Link>
                    </div>

                    <div className="my-auto py-8">
                        <motion.div
                            initial={shouldReduceMotion ? false : { opacity: 0, y: 12 }}
                            animate={{ opacity: 1, y: 0 }}
                            transition={shouldReduceMotion ? { duration: 0.01 } : SPRING_TRANSITION}
                            className={`card mx-auto w-full ${maxWidth} p-6 sm:p-8`}
                        >
                            <FlashMessages inline={false} />
                            {children}
                        </motion.div>
                    </div>

                    <p className="text-center text-xs text-muted-foreground lg:hidden">
                        &copy; {new Date().getFullYear()} CIBER Kota Depok — Marketplace &amp; Distribution Center UMKM
                    </p>
                </main>
            </div>
        </>
    );
}
