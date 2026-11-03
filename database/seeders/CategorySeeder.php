<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Makanan & Minuman', 'icon' => 'cake', 'description' => 'Produk kuliner khas UMKM Depok.'],
            ['name' => 'Fashion & Aksesoris', 'icon' => 'shopping-bag', 'description' => 'Pakaian, tas, dan aksesoris buatan lokal.'],
            ['name' => 'Kerajinan Tangan', 'icon' => 'sparkles', 'description' => 'Produk kerajinan dan dekorasi rumah.'],
            ['name' => 'Kesehatan & Kecantikan', 'icon' => 'heart', 'description' => 'Produk perawatan tubuh dan herbal.'],
            ['name' => 'Pertanian & Perkebunan', 'icon' => 'leaf', 'description' => 'Hasil tani, kebun, dan olahannya.'],
            ['name' => 'Rumah Tangga', 'icon' => 'home', 'description' => 'Perlengkapan dan kebutuhan rumah tangga.'],
        ];

        foreach ($categories as $index => $category) {
            Category::query()->updateOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'icon' => $category['icon'],
                    'is_active' => true,
                    'sort_order' => $index,
                ]
            );
        }
    }
}
