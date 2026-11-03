<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            WarehouseSeeder::class,
            SettingSeeder::class,
        ]);

        if (app()->environment('local', 'development')) {
            $this->call(DemoDataSeeder::class);
        }
    }
}
