import { useState } from 'react';
import { Link } from '@inertiajs/react';
import { BarChart3, ChevronRight } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { cn, rupiah } from '@/lib/utils';

export function RevenueChart({
    points = [],
    title = 'Pemasukan 30 Hari Terakhir',
    reportHref = null,
}) {
    const [selected, setSelected] = useState(Math.max(0, points.length - 1));
    const maxIncome = Math.max(1, ...points.map((p) => Number(p.total || 0)));
    const midIncome = maxIncome / 2;
    const active = points[selected] ?? points[points.length - 1];
    const firstDate = points[0]?.short ?? '';
    const lastDate = points[points.length - 1]?.short ?? '';

    return (
        <div className="card p-5 sm:p-6">
            <div className="flex flex-wrap items-start justify-between gap-3">
                <div className="flex flex-col gap-1">
                    <h2 className="text-base font-bold text-foreground">{title}</h2>
                    {active && (
                        <p className="flex flex-wrap items-center gap-2 text-xs text-muted-foreground">
                            <span className="font-medium text-foreground/85">{active.date}</span>
                            <span className="font-bold text-primary tabular-nums">
                                {rupiah(active.total)}
                            </span>
                        </p>
                    )}
                </div>

                {reportHref && (
                    <Link
                        href={reportHref}
                        className="group inline-flex items-center gap-1 rounded text-xs font-semibold text-primary transition-colors hover:text-[var(--brand-primary-hover)] focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    >
                        Laporan lengkap
                        <ChevronRight className="m-arrow size-3.5" aria-hidden="true" />
                    </Link>
                )}
            </div>

            {points.length === 0 ? (
                <EmptyState
                    icon={BarChart3}
                    title="Belum ada data pemasukan"
                    description="Grafik akan tampil setelah ada transaksi pemasukan terverifikasi."
                />
            ) : (
                <>
                    <p className="sr-only">
                        Grafik {title}: {points.length} hari tercatat, puncak pemasukan harian {rupiah(maxIncome)}, periode {firstDate} hingga {lastDate}.
                    </p>

                    <div className="mt-6 flex gap-3">
                        <div className="flex h-40 w-16 shrink-0 flex-col justify-between py-0.5 text-right text-[10px] font-medium text-muted-foreground tabular-nums">
                            <span className="truncate">{rupiah(maxIncome)}</span>
                            <span className="truncate">{rupiah(midIncome)}</span>
                            <span>Rp0</span>
                        </div>

                        <div className="relative flex-1">
                            <div className="pointer-events-none absolute inset-0 flex flex-col justify-between" aria-hidden="true">
                                <div className="border-t border-dashed border-border" />
                                <div className="border-t border-dashed border-border" />
                                <div className="border-t border-border" />
                            </div>

                            <div className="relative flex h-40 items-end gap-1 pt-2">
                                {points.map((point, idx) => {
                                    const barHeight = Math.max(
                                        4,
                                        Math.round((Number(point.total || 0) / maxIncome) * 144)
                                    );
                                    const isSelected = selected === idx;

                                    return (
                                        <button
                                            key={point.date}
                                            type="button"
                                            onMouseEnter={() => setSelected(idx)}
                                            onFocus={() => setSelected(idx)}
                                            onClick={() => setSelected(idx)}
                                            aria-pressed={isSelected}
                                            className="group relative flex h-full flex-1 cursor-pointer items-end rounded-t focus:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                                            aria-label={`${point.date}: ${rupiah(point.total)}`}
                                        >
                                            <span
                                                className={cn(
                                                    'm-bar-grow block w-full rounded-t transition-colors duration-150',
                                                    isSelected
                                                        ? 'bg-primary'
                                                        : 'bg-primary/25 hover:bg-primary/55'
                                                )}
                                                style={{
                                                    height: `${barHeight}px`,
                                                    '--bar-delay': `${Math.min(idx * 14, 240)}ms`,
                                                }}
                                            />
                                        </button>
                                    );
                                })}
                            </div>
                        </div>
                    </div>

                    <div className="mt-2 flex justify-between pl-19 text-[11px] font-medium text-muted-foreground tabular-nums">
                        <span>{firstDate}</span>
                        <span>{lastDate}</span>
                    </div>
                </>
            )}
        </div>
    );
}
