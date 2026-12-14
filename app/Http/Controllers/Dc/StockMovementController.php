<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dc;

use App\Enums\StockMovementType;
use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StockMovementController extends Controller
{
    public function index(Request $request): Response
    {
        $type = StockMovementType::tryFrom($request->string('type')->toString());
        $search = $request->string('q')->toString();

        $movements = StockMovement::query()
            ->with(['inventory.product', 'inventory.warehouse', 'creator'])
            ->when($type, fn (Builder $query, StockMovementType $type) => $query->where('type', $type))
            ->when($search, function (Builder $query, string $search): void {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $search).'%';
                $query->whereHas(
                    'inventory.product',
                    fn (Builder $q) => $q->where('name', 'like', $like)->orWhere('sku', 'like', $like)
                );
            })
            ->latest()
            ->paginate(20)
            ->withQueryString()
            ->through(fn (StockMovement $movement): array => [
                'id' => $movement->id,
                'created_at_formatted' => $movement->created_at?->translatedFormat('d M Y H:i') ?? '-',
                'product_name' => $movement->inventory?->product?->name ?? '-',
                'warehouse_name' => $movement->inventory?->warehouse?->name ?? '-',
                'type' => [
                    'value' => $movement->type->value,
                    'label' => $movement->type->label(),
                    'color' => $movement->type->color(),
                ],
                'quantity' => (int) $movement->quantity,
                'quantity_before' => (int) $movement->quantity_before,
                'quantity_after' => (int) $movement->quantity_after,
                'reason' => $movement->reason,
                'creator_name' => $movement->creator?->name ?? 'Sistem',
            ]);

        return Inertia::render('Dc/StockMovements/Index', [
            'title' => 'Pergerakan Stok',
            'movements' => $movements,
            'types' => collect(StockMovementType::cases())->map(fn (StockMovementType $case): array => [
                'value' => $case->value,
                'label' => $case->label(),
            ])->values()->all(),
            'filters' => [
                'q' => $search,
                'type' => $type?->value ?? '',
            ],
        ]);
    }
}
