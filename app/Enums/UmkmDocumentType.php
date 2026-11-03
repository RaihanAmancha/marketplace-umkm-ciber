<?php

declare(strict_types=1);

namespace App\Enums;

enum UmkmDocumentType: string
{
    case Nib = 'nib';
    case Ktp = 'ktp';
    case Npwp = 'npwp';
    case HalalCertificate = 'halal_certificate';
    case Pirt = 'pirt';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Nib => 'NIB (Nomor Induk Berusaha)',
            self::Ktp => 'KTP Pemilik',
            self::Npwp => 'NPWP',
            self::HalalCertificate => 'Sertifikat Halal',
            self::Pirt => 'Izin PIRT',
            self::Other => 'Dokumen Lainnya',
        };
    }
}
