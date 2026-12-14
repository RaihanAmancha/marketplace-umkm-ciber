<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dc;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dc\StoreWarehouseRequest;
use App\Http\Requests\Dc\UpdateWarehouseRequest;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class WarehouseController extends Controller
{
    public function index(): Response
    {
        $warehouses = Warehouse::query()
            ->withCount('inventories')
            ->orderBy('name')
            ->paginate(15)
            ->through(fn (Warehouse $warehouse): array => [
                'id' => $warehouse->id,
                'code' => $warehouse->code,
                'name' => $warehouse->name,
                'address' => $warehouse->address,
                'inventories_count' => (int) $warehouse->inventories_count,
                'is_active' => (bool) $warehouse->is_active,
            ]);

        return Inertia::render('Dc/Warehouses/Index', [
            'title' => 'Gudang',
            'warehouses' => $warehouses,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Dc/Warehouses/Create', [
            'title' => 'Tambah Gudang',
        ]);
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

    public function edit(Warehouse $warehouse): Response
    {
        return Inertia::render('Dc/Warehouses/Edit', [
            'title' => 'Edit Gudang',
            'warehouse' => [
                'id' => $warehouse->id,
                'code' => $warehouse->code,
                'name' => $warehouse->name,
                'address' => $warehouse->address ?? '',
                'phone' => $warehouse->phone ?? '',
                'is_active' => (bool) $warehouse->is_active,
            ],
        ]);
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
