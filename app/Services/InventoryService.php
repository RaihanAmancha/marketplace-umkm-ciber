<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AuditEvent;
use App\Enums\StockMovementType;
use App\Enums\UserRole;
use App\Models\IncomingGood;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\OutgoingGood;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warehouse;
use App\Notifications\LowStockNotification;
use App\Repositories\Contracts\InventoryRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class InventoryService
{
    public function __construct(
        private readonly InventoryRepositoryInterface $inventories,
        private readonly ReferenceNumberGenerator $referenceNumber,
        private readonly AuditLogService $auditLog,
    ) {}

    /**
     * Record goods received from an UMKM into the warehouse: creates the
     * incoming-good document, increases inventory, writes the stock ledger,
     * and syncs the sellable product stock.
     */
    public function receiveIncoming(
        Product $product,
        Warehouse $warehouse,
        int $quantity,
        User $receiver,
        ?string $conditionNotes = null,
    ): IncomingGood {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Jumlah barang masuk minimal 1.');
        }

        return DB::transaction(function () use ($product, $warehouse, $quantity, $receiver, $conditionNotes): IncomingGood {
            $inventory = $this->inventories->firstOrCreateForProduct($product->id, $warehouse->id);
            $inventory = Inventory::query()->lockForUpdate()->findOrFail($inventory->id);

            $incoming = IncomingGood::query()->create([
                'code' => $this->referenceNumber->generate('IG', IncomingGood::class, 'code'),
                'product_id' => $product->id,
                'umkm_profile_id' => $product->umkm_profile_id,
                'warehouse_id' => $warehouse->id,
                'quantity' => $quantity,
                'condition_notes' => $conditionNotes,
                'received_by' => $receiver->id,
                'received_at' => now(),
            ]);

            $this->applyMovement(
                inventory: $inventory,
                type: StockMovementType::In,
                quantity: $quantity,
                reference: $incoming,
                reason: 'Penerimaan barang dari UMKM',
                actor: $receiver,
            );

            $this->syncProductStock($product);

            $this->auditLog->log(
                event: AuditEvent::IncomingGoodsReceived,
                user: $receiver,
                auditable: $incoming,
                newValues: ['code' => $incoming->code, 'quantity' => $quantity],
                description: 'Barang masuk '.$incoming->code.' ('.$product->name.' x'.$quantity.') diterima.',
            );

            return $incoming;
        });
    }

    /**
     * Release goods out of the warehouse (manual release or order fulfilment).
     */
    public function releaseOutgoing(
        Product $product,
        Warehouse $warehouse,
        int $quantity,
        User $releaser,
        ?Order $order = null,
        ?string $destination = null,
        ?string $notes = null,
    ): OutgoingGood {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Jumlah barang keluar minimal 1.');
        }

        return DB::transaction(function () use ($product, $warehouse, $quantity, $releaser, $order, $destination, $notes): OutgoingGood {
            $inventory = Inventory::query()
                ->where('product_id', $product->id)
                ->where('warehouse_id', $warehouse->id)
                ->lockForUpdate()
                ->first();

            if ($inventory === null || $inventory->quantity < $quantity) {
                throw new InvalidArgumentException(
                    'Stok gudang tidak mencukupi untuk produk '.$product->name.'.'
                );
            }

            $outgoing = OutgoingGood::query()->create([
                'code' => $this->referenceNumber->generate('OG', OutgoingGood::class, 'code'),
                'product_id' => $product->id,
                'warehouse_id' => $warehouse->id,
                'order_id' => $order?->id,
                'quantity' => $quantity,
                'destination' => $destination,
                'notes' => $notes,
                'released_by' => $releaser->id,
                'released_at' => now(),
            ]);

            $this->applyMovement(
                inventory: $inventory,
                type: StockMovementType::Out,
                quantity: -$quantity,
                reference: $outgoing,
                reason: $order !== null
                    ? 'Pengeluaran barang untuk pesanan '.$order->order_number
                    : 'Pengeluaran barang manual',
                actor: $releaser,
            );

            if ($order === null) {
                // Manual releases also reduce the sellable stock; order
                // fulfilment already reserved it at checkout time.
                $this->syncProductStock($product);
            }

            $this->auditLog->log(
                event: AuditEvent::OutgoingGoodsReleased,
                user: $releaser,
                auditable: $outgoing,
                newValues: ['code' => $outgoing->code, 'quantity' => $quantity],
                description: 'Barang keluar '.$outgoing->code.' ('.$product->name.' x'.$quantity.') dirilis.',
            );

            $this->notifyWhenLow($inventory->refresh());

            return $outgoing;
        });
    }

    /**
     * Manual stock adjustment (opname/correction) with a mandatory reason.
     */
    public function adjustStock(Inventory $inventory, int $newQuantity, string $reason, User $actor): StockMovement
    {
        if ($newQuantity < 0) {
            throw new InvalidArgumentException('Jumlah stok tidak boleh negatif.');
        }

        return DB::transaction(function () use ($inventory, $newQuantity, $reason, $actor): StockMovement {
            $inventory = Inventory::query()->lockForUpdate()->findOrFail($inventory->id);
            $delta = $newQuantity - $inventory->quantity;

            $movement = $this->applyMovement(
                inventory: $inventory,
                type: StockMovementType::Adjustment,
                quantity: $delta,
                reference: null,
                reason: $reason,
                actor: $actor,
            );

            $this->syncProductStock($inventory->product);

            $this->auditLog->log(
                event: AuditEvent::StockAdjusted,
                user: $actor,
                auditable: $inventory,
                oldValues: ['quantity' => $inventory->quantity - $delta],
                newValues: ['quantity' => $newQuantity],
                description: 'Stok '.$inventory->product->name.' disesuaikan menjadi '.$newQuantity.' ('.$reason.').',
            );

            $this->notifyWhenLow($inventory->refresh());

            return $movement;
        });
    }

    /**
     * Fulfil a paid order: release every item from warehouse inventory and
     * record outgoing goods. Called by the payment-verified listener.
     */
    public function releaseForOrder(Order $order, ?User $actor = null): void
    {
        $actor ??= $order->user;

        DB::transaction(function () use ($order, $actor): void {
            foreach ($order->items as $item) {
                $remaining = $item->quantity;

                $inventories = Inventory::query()
                    ->where('product_id', $item->product_id)
                    ->where('quantity', '>', 0)
                    ->orderByDesc('quantity')
                    ->lockForUpdate()
                    ->get();

                foreach ($inventories as $inventory) {
                    if ($remaining <= 0) {
                        break;
                    }

                    $take = min($remaining, $inventory->quantity);

                    $outgoing = OutgoingGood::query()->create([
                        'code' => $this->referenceNumber->generate('OG', OutgoingGood::class, 'code'),
                        'product_id' => $item->product_id,
                        'warehouse_id' => $inventory->warehouse_id,
                        'order_id' => $order->id,
                        'quantity' => $take,
                        'destination' => $order->shipping_method === 'delivery'
                            ? $order->shipping_address
                            : 'Diambil di Distribution Center',
                        'released_by' => $actor->id,
                        'released_at' => now(),
                    ]);

                    $this->applyMovement(
                        inventory: $inventory,
                        type: StockMovementType::Out,
                        quantity: -$take,
                        reference: $outgoing,
                        reason: 'Pengeluaran barang untuk pesanan '.$order->order_number,
                        actor: $actor,
                    );

                    $this->notifyWhenLow($inventory->refresh());

                    $remaining -= $take;
                }

                if ($remaining > 0) {
                    Log::warning('Inventori gudang tidak mencukupi saat memenuhi pesanan.', [
                        'order' => $order->order_number,
                        'product_id' => $item->product_id,
                        'shortage' => $remaining,
                    ]);
                }
            }
        });
    }

    /**
     * Recalculate the sellable stock on the product from warehouse totals,
     * keeping already-reserved (paid-but-unshipped) quantities intact.
     */
    public function syncProductStock(Product $product): void
    {
        $warehouseTotal = (int) Inventory::query()
            ->where('product_id', $product->id)
            ->sum('quantity');

        // Quantities sold but not yet released from the warehouse are still
        // physically present, so they must not be sellable again.
        $reserved = (int) $product->orderItems()
            ->whereHas('order', function ($query): void {
                $query->whereNotNull('paid_at')->whereNull('shipped_at')->whereNull('cancelled_at');
            })
            ->sum('quantity');

        $product->forceFill(['stock' => max(0, $warehouseTotal - $reserved)])->save();

        $this->auditLog->log(
            event: AuditEvent::StockUpdated,
            auditable: $product,
            newValues: ['stock' => $product->stock],
            description: 'Stok jual produk '.$product->name.' diperbarui menjadi '.$product->stock.'.',
        );
    }

    private function applyMovement(
        Inventory $inventory,
        StockMovementType $type,
        int $quantity,
        ?object $reference,
        string $reason,
        User $actor,
    ): StockMovement {
        $before = $inventory->quantity;
        $after = $before + $quantity;

        if ($after < 0) {
            throw new InvalidArgumentException('Pergerakan stok menghasilkan jumlah negatif.');
        }

        $inventory->forceFill(['quantity' => $after])->save();

        return StockMovement::query()->create([
            'inventory_id' => $inventory->id,
            'type' => $type,
            'quantity' => $quantity,
            'quantity_before' => $before,
            'quantity_after' => $after,
            'reference_type' => $reference?->getMorphClass(),
            'reference_id' => $reference?->getKey(),
            'reason' => $reason,
            'created_by' => $actor->id,
        ]);
    }

    private function notifyWhenLow(Inventory $inventory): void
    {
        if ($inventory->isBelowSafetyStock()) {
            app(NotificationService::class)->notifyRoles(
                new LowStockNotification($inventory),
                UserRole::DcOfficer,
            );
        }
    }
}
