<?php

declare(strict_types=1);

namespace App\Http\Controllers\Umkm;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UmkmDashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function __invoke(Request $request): Response
    {
        $stats = $this->dashboard->umkmStats($request->user());
        $profile = $stats['profile'];
        $counts = $stats['productCounts'] ?? [];

        return Inertia::render('Umkm/Dashboard', [
            'title' => 'Dashboard UMKM',
            'profile' => $profile ? [
                'business_name' => $profile->business_name,
                'business_type' => $profile->business_type,
                'city' => $profile->city,
                'province' => $profile->province,
                'is_approved' => $profile->isApproved(),
                'approval_notes' => $profile->approval_notes,
                'status' => [
                    'value' => $profile->status->value,
                    'label' => $profile->status->label(),
                    'color' => $profile->status->color(),
                ],
            ] : null,
            'productsTotal' => (int) ($stats['productsTotal'] ?? 0),
            'productsPublished' => (int) ($counts['published'] ?? 0),
            'salesTotal' => (float) ($stats['salesTotal'] ?? 0),
            'revenuePending' => (float) ($stats['revenuePending'] ?? 0),
            'productStatusSegments' => collect(ProductStatus::cases())
                ->filter(fn (ProductStatus $status): bool => ($counts[$status->value] ?? 0) > 0)
                ->map(fn (ProductStatus $status): array => [
                    'label' => $status->label(),
                    'value' => (int) $counts[$status->value],
                    'color' => $status->color(),
                ])
                ->values()
                ->all(),
            'recentSales' => collect($stats['recentSales'])->map(fn ($sale): array => [
                'id' => $sale->id,
                'product_name' => $sale->product_name,
                'order_number' => $sale->order->order_number ?? '-',
                'date_formatted' => $sale->created_at->translatedFormat('d M Y'),
                'subtotal' => (float) $sale->subtotal,
                'quantity' => (int) $sale->quantity,
            ])->values()->all(),
        ]);
    }
}
