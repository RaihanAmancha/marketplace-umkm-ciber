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
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reports,
        private readonly AuditLogService $auditLog,
    ) {}

    public function index(): InertiaResponse
    {
        return Inertia::render('Reports/Index', [
            'title' => 'Laporan',
        ]);
    }

    public function sales(Request $request): InertiaResponse|Response
    {
        return $this->respond($request, 'sales', 'Reports/Sales');
    }

    public function financial(Request $request): InertiaResponse|Response
    {
        return $this->respond($request, 'financial', 'Reports/Financial');
    }

    public function warehouse(Request $request): InertiaResponse|Response
    {
        return $this->respond($request, 'warehouse', 'Reports/Warehouse');
    }

    public function distribution(Request $request): InertiaResponse|Response
    {
        return $this->respond($request, 'distribution', 'Reports/Distribution');
    }

    public function verification(Request $request): InertiaResponse|Response
    {
        return $this->respond($request, 'verification', 'Reports/Verification');
    }

    public function umkm(Request $request): InertiaResponse|Response
    {
        return $this->respond($request, 'umkm', 'Reports/Umkm');
    }

    /**
     * Build the dataset and render the page, a PDF, or an Excel file
     * depending on the requested format.
     */
    private function respond(Request $request, string $method, string $page): InertiaResponse|Response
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

        return Inertia::render($page, [
            'title' => $data['title'],
            'routeName' => $request->route()?->getName(),
            'from' => $from->toDateString(),
            'until' => $until->toDateString(),
            'summary' => collect($data['summary'])
                ->map(fn (string $value, string $label): array => [
                    'label' => $label,
                    'value' => $value,
                ])
                ->values()
                ->all(),
            'headings' => $data['headings'],
            'rows' => collect($data['exportRows'])
                ->map(fn (array $row): array => collect($row)
                    ->map(fn (mixed $cell): array => [
                        'value' => $cell,
                        'is_currency' => is_float($cell),
                        'is_numeric' => is_int($cell) || is_float($cell),
                    ])
                    ->values()
                    ->all())
                ->values()
                ->all(),
        ]);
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
