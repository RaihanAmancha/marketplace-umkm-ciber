<?php

declare(strict_types=1);

namespace App\Enums;

enum ProductDocumentType: string
{
    case HalalCertificate = 'halal_certificate';
    case Pirt = 'pirt';
    case Bpom = 'bpom';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::HalalCertificate => 'Sertifikat Halal',
            self::Pirt => 'Izin PIRT',
            self::Bpom => 'Izin BPOM',
            self::Other => 'Dokumen Lainnya',
        };
    }
}
