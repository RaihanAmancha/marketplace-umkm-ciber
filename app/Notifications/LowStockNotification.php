<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Inventory;

class LowStockNotification extends BaseNotification
{
    public function __construct(private readonly Inventory $inventory) {}

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Stok Menipis',
            'message' => 'Stok "'.$this->inventory->product->name.'" di '
                .$this->inventory->warehouse->name.' tersisa '
                .$this->inventory->quantity.' (batas aman: '
                .$this->inventory->safety_stock.').',
            'url' => route('dc.inventories.index', absolute: false),
            'icon' => 'exclamation-triangle',
        ];
    }
}
