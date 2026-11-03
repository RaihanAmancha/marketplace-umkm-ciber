<?php

declare(strict_types=1);

namespace App\Http\Controllers\Report;

use App\Enums\AuditEvent;
use App\Exports\ReportExport;
use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reports,
        private readonly AuditLogService $auditLog,
    ) {}

    public function index(): View
    {
        return view('reports.index');
    }

    public function sales(Request $request): View|Response
    {
        return $this->respond($request, 'sales', 'reports.sales');
    }

    public function financial(Request $request): View|Response
    {
        return $this->respond($request, 'financial', 'reports.financial');
    }

    public function warehouse(Request $request): View|Response
    {
        return $this->respond($request, 'warehouse', 'reports.warehouse');
    }

    public function distribution(Request $request): View|Response
    {
        return $this->respond($request, 'distribution', 'reports.distribution');
    }

    public function verification(Request $request): View|Response
    {
        return $this->respond($request, 'verification', 'reports.verification');
    }

    public function umkm(Request $request): View|Response
    {
        return $this->respond($request, 'umkm', 'reports.umkm');
    }

    /**
     * Build the dataset and render the page, a PDF, or an Excel file
     * depending on the requested format.
     */
    private function respond(Request $request, string $method, string $view): View|Response
    {
        [$from, $until] = $this->period($request);

        /** @var array<string, mixed> $data */
        $data = $this->reports->{$method}($from, $until);

        $format = $request->string('format')->toString();

        if ($format === 'pdf' || $format === 'xlsx') {
            $this->auditLog->log(
                event: AuditEvent::ReportExported,
                user: $request->user(),
                description: $data['title'].' diekspor ('.strtoupper($format).') periode '
                    .$from->format('d/m/Y').' – '.$until->format('d/m/Y').'.',
            );
        }

        $filename = Str::slug($data['title']).'-'.$from->format('Ymd').'-'.$until->format('Ymd');

        if ($format === 'pdf') {
            return Pdf::loadView('pdf.report', $data)
                ->setPaper('a4', 'landscape')
                ->download($filename.'.pdf');
        }

        if ($format === 'xlsx') {
            return Excel::download(
                new ReportExport($data['title'], $data['headings'], $data['exportRows']),
                $filename.'.xlsx',
            );
        }

        return view($view, [...$data, 'from' => $from, 'until' => $until]);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function period(Request $request): array
    {
        $from = $this->parseDate($request->string('dari')->toString()) ?? now()->startOfMonth();
        $until = $this->parseDate($request->string('sampai')->toString()) ?? now();

        if ($from->greaterThan($until)) {
            [$from, $until] = [$until, $from];
        }

        return [$from, $until];
    }

    private function parseDate(string $value): ?Carbon
    {
        if ($value === '') {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable) {
            return null;
        }
    }
}
