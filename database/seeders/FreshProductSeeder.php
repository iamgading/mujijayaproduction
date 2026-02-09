<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use App\Models\Category;

class FreshProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Clean Database
        Schema::disableForeignKeyConstraints();
        Product::truncate();
        Category::truncate();
        Schema::enableForeignKeyConstraints();

        $this->command->info('Data produk dan kategori lama berhasil dihapus.');

        // 2. Create Categories
        $catBurung = Category::create([
            'name' => 'Sangkar Murai',
            'slug' => 'sangkar-murai',
            'description' => 'Kategori Sangkar Murai Terbaik',
        ]);
        
        $catAksesoris = Category::create([
            'name' => 'Aksesoris Burung',
            'slug' => 'aksesoris-burung',
            'description' => 'Perlengkapan dan aksesoris burung',
        ]);

        $this->command->info('Kategori baru berhasil dibuat.');

        // 3. Create Products (Matches Home Page Hardcoded Items)
        // Images are stored in storage/app/public/products/NAME
        // But need to ensure filenames match exactly what was copied.

        $products = [
            [
                'name' => 'Sangkar Murai Ebod Decal',
                'slug' => 'sangkar-murai-ebod-decal',
                'price' => 950000,
                'image' => 'products/EBOD.png', 
                'description' => 'Sangkar Murai berkualitas dari Ebod Jaya dengan desain decal yang menawan.',
                'short_description' => 'Sangkar Murai Ebod Decal Original',
                'features' => ['Bahan Kayu Jati', 'Decal Premium', 'Finishing Halus'],
                'specifications' => [
                    ['key' => 'Ukuran', 'value' => 'No. 1'],
                    ['key' => 'Berat', 'value' => '4 Kg'],
                ],
            ],
            [
                'name' => 'Sangkar Murai BnR Water Decal Reborn',
                'slug' => 'sangkar-murai-bnr-water-decal-reborn',
                'price' => 1600000,
                'image' => 'products/BNR.jpg',
                'description' => 'Sangkar BnR Reborn dengan teknologi water decal terbaru, tahan lama dan elegan.',
                'short_description' => 'Sangkar BnR Water Decal Reborn',
                'features' => ['Water Decal', 'Ruji Fiber', 'Tahan Air'],
                'specifications' => [
                    ['key' => 'Ukuran', 'value' => 'No. 2'],
                    ['key' => 'Diameter', 'value' => '58 cm'],
                ],
            ],
            [
                'name' => 'Sangkar Murai SORSEM Premium',
                'slug' => 'sangkar-murai-sorsem-premium',
                'price' => 2000000,
                'image' => 'products/SORSEM.png',
                'description' => 'Sangkar SORSEM kualitas premium untuk kontes dan harian.',
                'short_description' => 'Sangkar SORSEM Premium Quality',
                'features' => ['Limited Edition', 'Full Kayu Jati', 'Finishing Melamin'],
                'specifications' => [
                    ['key' => 'Ukuran', 'value' => 'No. 1'],
                    ['key' => 'Berat', 'value' => '5 Kg'],
                ],
            ],
            [
                'name' => 'Sangkar SMR Premium',
                'slug' => 'sangkar-smr-premium',
                'price' => 2600000,
                'image' => 'products/SMR.png',
                'description' => 'Sangkar SMR Premium pilihan para juara, desain kokoh dan mewah.',
                'short_description' => 'Sangkar SMR Premium Choice',
                'features' => ['Desain Mewah', 'Ruji Stainless', 'Mudah Tebok'],
                'specifications' => [
                    ['key' => 'Ukuran', 'value' => 'No. 1'],
                    ['key' => 'Diameter', 'value' => '60 cm'],
                ],
            ],
        ];

        foreach ($products as $p) {
            Product::create([
                'category_id' => $catBurung->id, // Assign all to Burung for now
                'name' => $p['name'],
                'slug' => $p['slug'],
                'price' => $p['price'],
                'description' => $p['description'],
                'short_description' => $p['short_description'],
                'image' => $p['image'], // Path relative to storage/app/public/
                'features' => $p['features'],
                'specifications' => $p['specifications'], // JSON cast handled by model/migration? Migration says text/json nullable.
                // Note: creating array directly might issue if 'features' field is JSON in DB but not cast in model.
                // Assuming it handles array -> json conversion or model casts present.
                'is_featured' => true,
                'is_active' => true,
            ]);
        }
        
        $this->command->info('4 Produk Unggulan berhasil ditambahkan.');
    }
}
