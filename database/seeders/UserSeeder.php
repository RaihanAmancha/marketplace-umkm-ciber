<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'role' => UserRole::SuperAdmin,
                'name' => 'Super Admin CIBER',
                'email' => 'superadmin@ciberdepok.id',
            ],
            [
                'role' => UserRole::Chairman,
                'name' => 'Ketua CIBER',
                'email' => 'ketua@ciberdepok.id',
            ],
            [
                'role' => UserRole::Finance,
                'name' => 'Staf Keuangan',
                'email' => 'keuangan@ciberdepok.id',
            ],
            [
                'role' => UserRole::DcOfficer,
                'name' => 'Petugas DC',
                'email' => 'dc@ciberdepok.id',
            ],
            [
                'role' => UserRole::WebsiteAdmin,
                'name' => 'Admin Website',
                'email' => 'admin@ciberdepok.id',
            ],
        ];

        foreach ($accounts as $account) {
            $roleId = Role::query()->where('slug', $account['role']->value)->firstOrFail()->id;

            User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'role_id' => $roleId,
                    'name' => $account['name'],
                    'phone' => '081200000000',
                    'password' => 'password',
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]
            );
        }
    }
}
