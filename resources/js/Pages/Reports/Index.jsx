import { Link } from '@inertiajs/react';
import { ChevronRight } from 'lucide-react';
import { AppIcon } from '@/components/AppIcon';
import { PageHeader } from '@/components/PageHeader';
import { AppLayout } from '@/layouts/AppLayout';
import { cn, route } from '@/lib/utils';

const REPORTS = [
    {
        route: 'reports.sales',
        icon: 'shopping-bag',
        tone: 'bg-accent text-accent-foreground',
        title: 'Laporan Penjualan',
        description: 'Pesanan terbayar, jumlah produk terjual, dan total penjualan per periode.',
    },
    {
        route: 'reports.financial',
        icon: 'wallet',
        tone: 'bg-[var(--status-success-bg)] text-[var(--status-success)]',
        title: 'Laporan Keuangan',
        description: 'Pemasukan, pengeluaran, dan saldo bersih dari seluruh transaksi otomatis.',
    },
    {
        route: 'reports.warehouse',
        icon: 'archive-box',
        tone: 'bg-muted text-foreground',
        title: 'Laporan Gudang',
        description: 'Posisi stok tiap produk per gudang beserta pergerakan pada periode.',
    },
    {
        route: 'reports.distribution',
        icon: 'truck',
        tone: 'bg-accent text-accent-foreground',
        title: 'Laporan Distribusi',
        description: 'Barang keluar, barang masuk, dan jadwal distribusi pada periode.',
    },
    {
        route: 'reports.verification',
        icon: 'clipboard-document-check',
        tone: 'bg-[var(--craft-subtle)] text-[var(--craft-subtle-foreground)]',
        title: 'Laporan Verifikasi',
        description: 'Aktivitas verifikasi produk: disetujui, ditolak, dan revisi.',
    },
    {
        route: 'reports.umkm',
        icon: 'building-storefront',
        tone: 'bg-muted text-foreground',
        title: 'Laporan UMKM',
        description: 'Ringkasan UMKM terdaftar beserta performa penjualan per periode.',
    },
];

export default function ReportsIndex({ title = 'Laporan' }) {
    return (
        <AppLayout title={title}>
            <PageHeader
                title="Pusat Laporan & Analitik"
                subtitle="Pilih jenis laporan operasional untuk melihat ringkasan data, filter periode, dan ekspor ke PDF atau Excel."
                breadcrumbs={[
                    { label: 'Dashboard', href: route('dashboard') },
                    { label: 'Laporan' },
                ]}
            />

            <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                {REPORTS.map((report) => (
                    <Link
                        key={report.route}
                        href={route(report.route)}
                        className="card card-hover group flex flex-col justify-between gap-4 p-5"
                    >
                        <div className="flex flex-col gap-3.5">
                            <div className="flex items-start justify-between gap-3">
                                <span
                                    className={cn(
                                        'flex size-10 items-center justify-center rounded-lg',
                                        report.tone
                                    )}
                                >
                                    <AppIcon name={report.icon} className="size-5" />
                                </span>
                                <ChevronRight
                                    className="m-arrow size-4 text-muted-foreground/60 group-hover:text-primary"
                                    aria-hidden="true"
                                />
                            </div>
                            <div className="flex flex-col gap-1.5">
                                <h3 className="text-base font-bold text-foreground transition-colors group-hover:text-primary">
                                    {report.title}
                                </h3>
                                <p className="text-sm leading-relaxed text-muted-foreground">
                                    {report.description}
                                </p>
                            </div>
                        </div>
                        <span className="inline-flex items-center gap-1 border-t border-border pt-3 text-xs font-semibold text-primary">
                            Buka laporan
                            <ChevronRight className="m-arrow size-3.5" aria-hidden="true" />
                        </span>
                    </Link>
                ))}
            </div>
        </AppLayout>
    );
}
