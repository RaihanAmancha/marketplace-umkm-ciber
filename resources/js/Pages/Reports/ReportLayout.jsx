import { useEffect, useState } from 'react';
import { router } from '@inertiajs/react';
import { BarChart3, Download, FileDown } from 'lucide-react';
import { EmptyState } from '@/components/EmptyState';
import { PageHeader } from '@/components/PageHeader';
import { Button } from '@/components/ui/button';
import { AppLayout } from '@/layouts/AppLayout';
import { cn, route, rupiah } from '@/lib/utils';

const SUMMARY_GRID_COLS = {
    1: 'xl:grid-cols-1',
    2: 'xl:grid-cols-2',
    3: 'xl:grid-cols-3',
    4: 'xl:grid-cols-4',
};

export function ReportLayout({
    title,
    routeName,
    from,
    until,
    summary = [],
    headings = [],
    rows = [],
}) {
    const [dari, setDari] = useState(from ?? '');
    const [sampai, setSampai] = useState(until ?? '');

    useEffect(() => {
        setDari(from ?? '');
        setSampai(until ?? '');
    }, [from, until]);

    const handleFilter = (event) => {
        event.preventDefault();
        router.get(
            route(routeName),
            { dari, sampai },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            }
        );
    };

    const gridCols = SUMMARY_GRID_COLS[Math.min(4, Math.max(1, summary.length))] ?? 'xl:grid-cols-4';
    const pdfHref = route(routeName, { dari: from, sampai: until, format: 'pdf' });
    const xlsxHref = route(routeName, { dari: from, sampai: until, format: 'xlsx' });

    return (
        <AppLayout title={title}>
            <div className="flex flex-col gap-6">
                <PageHeader
                    title={title}
                    subtitle={
                        from && until ? (
                            <span className="tabular-nums">
                                Periode {from} s/d {until}
                            </span>
                        ) : null
                    }
                    backHref={route('reports.index')}
                    backLabel="Kembali ke pusat laporan"
                    className="mb-0"
                    actions={
                        <>
                            <a
                                href={pdfHref}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="btn-secondary !py-2"
                            >
                                <FileDown className="size-4 text-muted-foreground" aria-hidden="true" />
                                Ekspor PDF
                            </a>
                            <a
                                href={xlsxHref}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="btn-primary !py-2"
                            >
                                <Download className="size-4" aria-hidden="true" />
                                Ekspor Excel
                            </a>
                        </>
                    }
                />

                <form
                    onSubmit={handleFilter}
                    className="card flex flex-wrap items-end gap-3 p-3.5"
                >
                    <div className="flex flex-col gap-1">
                        <label className="form-label !mb-0" htmlFor="dari">
                            Dari Tanggal
                        </label>
                        <input
                            type="date"
                            id="dari"
                            name="dari"
                            value={dari}
                            onChange={(e) => setDari(e.target.value)}
                            className="form-input !min-h-10 !w-auto !py-2"
                        />
                    </div>
                    <div className="flex flex-col gap-1">
                        <label className="form-label !mb-0" htmlFor="sampai">
                            Sampai Tanggal
                        </label>
                        <input
                            type="date"
                            id="sampai"
                            name="sampai"
                            value={sampai}
                            onChange={(e) => setSampai(e.target.value)}
                            className="form-input !min-h-10 !w-auto !py-2"
                        />
                    </div>
                    <Button type="submit" variant="secondary" size="lg">
                        Terapkan
                    </Button>
                </form>

                {summary.length > 0 && (
                    <div className={cn('grid gap-4 sm:grid-cols-2', gridCols)}>
                        {summary.map((item) => (
                            <div key={item.label} className="card flex flex-col gap-1.5 p-5">
                                <p className="text-xs font-medium text-muted-foreground">{item.label}</p>
                                <p className="text-2xl font-bold tracking-tight text-foreground tabular-nums">
                                    {item.value}
                                </p>
                            </div>
                        ))}
                    </div>
                )}

                <div className="card overflow-hidden">
                    {rows.length === 0 ? (
                        <EmptyState
                            icon={BarChart3}
                            title="Tidak ada data pada periode ini"
                            description="Coba ubah rentang tanggal laporan."
                        />
                    ) : (
                        <div className="overflow-x-auto">
                            <table className="min-w-full divide-y divide-border">
                                <thead className="bg-muted/60">
                                    <tr>
                                        {headings.map((heading, headingIndex) => {
                                            const firstCell = rows[0]?.[headingIndex];
                                            const alignRight = Boolean(
                                                firstCell?.is_numeric || firstCell?.is_currency
                                            );
                                            return (
                                                <th
                                                    key={heading}
                                                    className={cn('table-th', alignRight && 'text-right')}
                                                >
                                                    {heading}
                                                </th>
                                            );
                                        })}
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-border">
                                    {rows.map((row, rowIndex) => (
                                        <tr
                                            key={rowIndex}
                                            className="transition-colors duration-150 hover:bg-muted/45"
                                        >
                                            {row.map((cell, cellIndex) => (
                                                <td
                                                    key={cellIndex}
                                                    className={cn(
                                                        'table-td',
                                                        (cell.is_numeric || cell.is_currency) &&
                                                            'text-right font-medium text-foreground tabular-nums'
                                                    )}
                                                >
                                                    {cell.is_currency ? rupiah(cell.value) : cell.value}
                                                </td>
                                            ))}
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}
