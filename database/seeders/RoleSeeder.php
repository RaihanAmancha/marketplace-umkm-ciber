<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $descriptions = [
            UserRole::SuperAdmin->value => 'Akses penuh terhadap seluruh sistem.',
            UserRole::Chairman->value => 'Memantau statistik dan laporan organisasi.',
            UserRole::Finance->value => 'Verifikasi pembayaran dan pengelolaan keuangan.',
            UserRole::DcOfficer->value => 'Pengelolaan gudang dan distribusi barang.',
            UserRole::WebsiteAdmin->value => 'Pengelolaan konten, produk, dan verifikasi UMKM.',
            UserRole::UmkmMember->value => 'Anggota UMKM yang menitipkan produk.',
            UserRole::Customer->value => 'Pelanggan marketplace.',
        ];

        foreach (UserRole::cases() as $role) {
            Role::query()->updateOrCreate(
                ['slug' => $role->value],
                [
                    'name' => $role->label(),
                    'description' => $descriptions[$role->value],
                ]
            );
        }
    }
}
