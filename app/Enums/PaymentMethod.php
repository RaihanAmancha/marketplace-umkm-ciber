<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentMethod: string
{
    case QrisStatic = 'qris_static';
    case Midtrans = 'midtrans';
    case Tripay = 'tripay';
    case Xendit = 'xendit';

    public function label(): string
    {
        return match ($this) {
            self::QrisStatic => 'QRIS',
            self::Midtrans => 'Midtrans',
            self::Tripay => 'Tripay',
            self::Xendit => 'Xendit',
        };
    }

    /**
     * Methods that rely on manual proof upload + finance verification.
     */
    public function requiresManualVerification(): bool
    {
        return $this === self::QrisStatic;
    }
}
