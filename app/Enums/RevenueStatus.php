<?php

declare(strict_types=1);

namespace App\Enums;

enum RevenueStatus: string
{
    case Pending = 'pending';
    case Settled = 'settled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Belum Dicairkan',
            self::Settled => 'Sudah Dicairkan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'amber',
            self::Settled => 'emerald',
        };
    }
}
