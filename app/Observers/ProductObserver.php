<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\AuditEvent;
use App\Models\Product;
use App\Services\AuditLogService;

class ProductObserver
{
    public function __construct(private readonly AuditLogService $auditLog) {}

    public function created(Product $product): void
    {
        $this->auditLog->log(
            event: AuditEvent::ProductCreated,
            auditable: $product,
            newValues: $product->only(['name', 'sku', 'price', 'stock', 'status']),
            description: 'Produk "'.$product->name.'" dibuat.',
        );
    }

    public function updated(Product $product): void
    {
        $changes = collect($product->getChanges())
            ->except(['updated_at'])
            ->toArray();

        if ($changes === []) {
            return;
        }

        $original = collect($product->getOriginal())
            ->only(array_keys($changes))
            ->toArray();

        $this->auditLog->log(
            event: AuditEvent::ProductUpdated,
            auditable: $product,
            oldValues: $original,
            newValues: $changes,
            description: 'Produk "'.$product->name.'" diperbarui.',
        );
    }

    public function deleted(Product $product): void
    {
        $this->auditLog->log(
            event: AuditEvent::ProductDeleted,
            auditable: $product,
            oldValues: $product->only(['name', 'sku', 'status']),
            description: 'Produk "'.$product->name.'" dihapus.',
        );
    }
}
