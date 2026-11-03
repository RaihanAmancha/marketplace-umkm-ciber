<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Product;

class ProductAwaitingDeliveryNotification extends BaseNotification
{
    public function __construct(private readonly Product $product) {}

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Produk Menunggu Pengiriman ke DC',
            'message' => 'Produk "'.$this->product->name.'" dari '
                .$this->product->umkmProfile->business_name
                .' disetujui dan menunggu diterima di Distribution Center.',
            'url' => route('dc.incoming.create', ['product' => $this->product->uuid], absolute: false),
            'icon' => 'truck',
        ];
    }
}
