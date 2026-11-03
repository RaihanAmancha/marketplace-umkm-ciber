<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ProductStatus;
use App\Enums\VerificationAction;
use App\Events\ProductStatusChanged;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Drives the product verification workflow:
 *
 * draft → waiting_verification → approved (→ waiting_delivery)
 *       → received_by_dc → published
 * with reject / revision branches back to the owner.
 */
class ProductVerificationService
{
    public function approve(Product $product, User $actor, ?string $notes = null): Product
    {
        // Approval immediately moves the product into the delivery queue —
        // the UMKM must hand the goods over to the Distribution Center.
        return $this->transition(
            product: $product,
            actor: $actor,
            action: VerificationAction::Approved,
            to: ProductStatus::WaitingDelivery,
            notes: $notes,
        );
    }

    public function reject(Product $product, User $actor, string $notes): Product
    {
        return $this->transition(
            product: $product,
            actor: $actor,
            action: VerificationAction::Rejected,
            to: ProductStatus::Rejected,
            notes: $notes,
        );
    }

    public function requestRevision(Product $product, User $actor, string $notes): Product
    {
        return $this->transition(
            product: $product,
            actor: $actor,
            action: VerificationAction::Revision,
            to: ProductStatus::Revision,
            notes: $notes,
        );
    }

    /**
     * Called by the DC module when the physical goods arrive.
     */
    public function markReceived(Product $product, User $actor, ?string $notes = null): Product
    {
        return $this->transition(
            product: $product,
            actor: $actor,
            action: VerificationAction::Received,
            to: ProductStatus::ReceivedByDc,
            notes: $notes,
        );
    }

    public function publish(Product $product, User $actor): Product
    {
        $product->forceFill(['published_at' => now()]);

        return $this->transition(
            product: $product,
            actor: $actor,
            action: VerificationAction::Published,
            to: ProductStatus::Published,
        );
    }

    public function unpublish(Product $product, User $actor, ?string $notes = null): Product
    {
        return $this->transition(
            product: $product,
            actor: $actor,
            action: VerificationAction::Unpublished,
            to: ProductStatus::Unpublished,
            notes: $notes,
        );
    }

    private function transition(
        Product $product,
        User $actor,
        VerificationAction $action,
        ProductStatus $to,
        ?string $notes = null,
    ): Product {
        return DB::transaction(function () use ($product, $actor, $action, $to, $notes): Product {
            $from = $product->status;

            $product->forceFill(['status' => $to])->save();

            $product->verifications()->create([
                'actor_id' => $actor->id,
                'action' => $action,
                'status_from' => $from->value,
                'status_to' => $to->value,
                'notes' => $notes,
            ]);

            event(new ProductStatusChanged(
                product: $product,
                action: $action,
                from: $from,
                to: $to,
                notes: $notes,
            ));

            return $product;
        });
    }
}
