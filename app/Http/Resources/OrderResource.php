<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Order
 */
class OrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'order_number' => $this->order_number,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'subtotal' => (float) $this->subtotal,
            'shipping_cost' => (float) $this->shipping_cost,
            'total' => (float) $this->total,
            'shipping_method' => $this->shipping_method,
            'recipient_name' => $this->recipient_name,
            'recipient_phone' => $this->recipient_phone,
            'shipping_address' => $this->shipping_address,
            'paid_at' => $this->paid_at?->toIso8601String(),
            'completed_at' => $this->completed_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            'items' => $this->whenLoaded(
                'items',
                fn () => $this->items->map(static fn (OrderItem $item): array => [
                    'product_name' => $item->product_name,
                    'product_sku' => $item->product_sku,
                    'price' => (float) $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => (float) $item->subtotal,
                ])
            ),
            'invoice' => $this->whenLoaded('invoice', fn (): array => [
                'invoice_number' => $this->invoice->invoice_number,
                'status' => $this->invoice->status->value,
                'amount' => (float) $this->invoice->amount,
                'due_at' => $this->invoice->due_at->toIso8601String(),
            ]),
        ];
    }
}
