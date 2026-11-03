<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site.name', 'value' => 'CIBER Distribution Center', 'group' => 'site'],
            ['key' => 'site.tagline', 'value' => 'Marketplace & Distribution Center UMKM Kota Depok', 'group' => 'site'],
            ['key' => 'site.address', 'value' => 'Jl. Margonda Raya No. 1, Depok, Jawa Barat', 'group' => 'site'],
            ['key' => 'site.phone', 'value' => '021-7654321', 'group' => 'site'],
            ['key' => 'site.email', 'value' => 'info@ciberdepok.id', 'group' => 'site'],
            ['key' => 'payment.qris_image', 'value' => null, 'group' => 'payment'],
            ['key' => 'payment.qris_merchant_name', 'value' => 'CIBER Kota Depok', 'group' => 'payment'],
            ['key' => 'payment.platform_fee_percent', 'value' => '5', 'group' => 'payment', 'type' => 'integer'],
            ['key' => 'payment.invoice_ttl_hours', 'value' => '24', 'group' => 'payment', 'type' => 'integer'],
        ];

        foreach ($settings as $setting) {
            Setting::query()->updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'group' => $setting['group'],
                    'type' => $setting['type'] ?? 'string',
                ]
            );
        }
    }
}
