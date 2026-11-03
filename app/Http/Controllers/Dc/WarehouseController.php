<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dc;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dc\StoreWarehouseRequest;
use App\Http\Requests\Dc\UpdateWarehouseRequest;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public function index(): View
    {
        return view('dc.warehouses.index', [
            'warehouses' => Warehouse::query()
                ->withCount('inventories')
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('dc.warehouses.create');
    }

    public function store(StoreWarehouseRequest $request): RedirectResponse
    {
        Warehouse::query()->create([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('dc.warehouses.index')
            ->with('success', 'Gudang berhasil ditambahkan.');
    }

    public function edit(Warehouse $warehouse): View
    {
        return view('dc.warehouses.edit', ['warehouse' => $warehouse]);
    }

    public function update(UpdateWarehouseRequest $request, Warehouse $warehouse): RedirectResponse
    {
        $warehouse->fill([
            ...$request->validated(),
            'is_active' => $request->boolean('is_active', true),
        ])->save();

        return redirect()
            ->route('dc.warehouses.index')
            ->with('success', 'Gudang berhasil diperbarui.');
    }
}
