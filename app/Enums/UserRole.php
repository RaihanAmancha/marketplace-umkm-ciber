<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case Chairman = 'chairman';
    case Finance = 'finance';
    case DcOfficer = 'dc_officer';
    case WebsiteAdmin = 'website_admin';
    case UmkmMember = 'umkm_member';
    case Customer = 'customer';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Chairman => 'Ketua CIBER',
            self::Finance => 'Keuangan',
            self::DcOfficer => 'Petugas Distribution Center',
            self::WebsiteAdmin => 'Admin Website',
            self::UmkmMember => 'Anggota UMKM',
            self::Customer => 'Pelanggan',
        };
    }

    /**
     * Roles that may access the back-office area.
     *
     * @return array<int, self>
     */
    public static function backoffice(): array
    {
        return [
            self::SuperAdmin,
            self::Chairman,
            self::Finance,
            self::DcOfficer,
            self::WebsiteAdmin,
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $role): string => $role->value, self::cases());
    }
}
