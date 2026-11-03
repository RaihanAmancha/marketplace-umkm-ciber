<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        Warehouse::query()->updateOrCreate(
            ['code' => 'DC-DEPOK-01'],
            [
                'name' => 'Distribution Center CIBER Depok',
                'address' => 'Jl. Margonda Raya No. 1, Depok, Jawa Barat',
                'phone' => '0217654321',
                'is_active' => true,
            ]
        );
    }
}
