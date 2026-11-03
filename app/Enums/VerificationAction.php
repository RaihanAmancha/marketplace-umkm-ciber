<?php

declare(strict_types=1);

namespace App\Enums;

enum VerificationAction: string
{
    case Submitted = 'submitted';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Revision = 'revision';
    case Received = 'received';
    case Published = 'published';
    case Unpublished = 'unpublished';

    public function label(): string
    {
        return match ($this) {
            self::Submitted => 'Diajukan untuk Verifikasi',
            self::Approved => 'Disetujui',
            self::Rejected => 'Ditolak',
            self::Revision => 'Diminta Revisi',
            self::Received => 'Diterima Distribution Center',
            self::Published => 'Dipublikasikan',
            self::Unpublished => 'Ditarik dari Publikasi',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Submitted => 'amber',
            self::Approved => 'emerald',
            self::Rejected => 'red',
            self::Revision => 'sky',
            self::Received => 'indigo',
            self::Published => 'emerald',
            self::Unpublished => 'zinc',
        };
    }
}
