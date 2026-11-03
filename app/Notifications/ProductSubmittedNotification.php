<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Product;

class ProductSubmittedNotification extends BaseNotification
{
    public function __construct(private readonly Product $product) {}

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Produk Menunggu Verifikasi',
            'message' => 'Produk "'.$this->product->name.'" dari '
                .$this->product->umkmProfile->business_name.' menunggu verifikasi.',
            'url' => route('admin.verifications.show', $this->product, absolute: false),
            'icon' => 'clipboard-document-check',
        ];
    }
}
