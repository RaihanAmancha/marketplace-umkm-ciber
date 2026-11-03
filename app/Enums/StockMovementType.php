<?php

declare(strict_types=1);

namespace App\Enums;

enum StockMovementType: string
{
    case In = 'in';
    case Out = 'out';
    case Adjustment = 'adjustment';

    public function label(): string
    {
        return match ($this) {
            self::In => 'Barang Masuk',
            self::Out => 'Barang Keluar',
            self::Adjustment => 'Penyesuaian Stok',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::In => 'emerald',
            self::Out => 'red',
            self::Adjustment => 'sky',
        };
    }
}
