<?php

declare(strict_types=1);

namespace App\Enums;

enum ProductStatus: string
{
    case Draft = 'draft';
    case WaitingVerification = 'waiting_verification';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Revision = 'revision';
    case WaitingDelivery = 'waiting_delivery';
    case ReceivedByDc = 'received_by_dc';
    case Published = 'published';
    case Unpublished = 'unpublished';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::WaitingVerification => 'Menunggu Verifikasi',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
            self::Revision => 'Perlu Revisi',
            self::WaitingDelivery => 'Menunggu Pengiriman ke DC',
            self::ReceivedByDc => 'Diterima DC',
            self::Published => 'Dipublikasikan',
            self::Unpublished => 'Tidak Dipublikasikan',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'zinc',
            self::WaitingVerification => 'amber',
            self::Approved => 'emerald',
            self::Rejected => 'red',
            self::Revision => 'sky',
            self::WaitingDelivery => 'violet',
            self::ReceivedByDc => 'indigo',
            self::Published => 'emerald',
            self::Unpublished => 'zinc',
        };
    }

    /**
     * Whether the UMKM owner may still edit the product's content.
     */
    public function isEditableByOwner(): bool
    {
        return in_array($this, [self::Draft, self::Rejected, self::Revision], true);
    }

    /**
     * Whether the product may be submitted for verification.
     */
    public function isSubmittable(): bool
    {
        return in_array($this, [self::Draft, self::Rejected, self::Revision], true);
    }
}
