<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Enums\VerificationAction;
use App\Models\Product;

class ProductStatusUpdatedNotification extends BaseNotification
{
    public function __construct(
        private readonly Product $product,
        private readonly VerificationAction $action,
        private readonly ?string $notes = null,
    ) {}

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Status Produk Diperbarui',
            'message' => 'Produk "'.$this->product->name.'": '.$this->action->label()
                .($this->notes ? '. Catatan: '.$this->notes : ''),
            'url' => route('umkm.products.show', $this->product, absolute: false),
            'icon' => 'cube',
        ];
    }
}
