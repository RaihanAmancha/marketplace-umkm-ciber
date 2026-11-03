<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dc;

use App\Enums\StockMovementType;
use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(Request $request): View
    {
        $type = StockMovementType::tryFrom($request->string('type')->toString());
        $search = $request->string('q')->toString();

        return view('dc.stock-movements.index', [
            'movements' => StockMovement::query()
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
                ->withQueryString(),
            'types' => StockMovementType::cases(),
            'activeType' => $type,
            'search' => $search,
        ]);
    }
}
