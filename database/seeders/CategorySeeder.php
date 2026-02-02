<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Tangkringan',
                'slug' => 'tangkringan',
                'icon' => 'perch',
                'description' => 'Berbagai macam tangkringan berkualitas untuk burung kesayangan Anda.',
            ],
            [
                'name' => 'Cover Kandang',
                'slug' => 'cover-kandang',
                'icon' => 'cover',
                'description' => 'Cover kandang premium untuk melindungi burung dari cuaca.',
            ],
            [
                'name' => 'Kaos Komunitas',
                'slug' => 'kaos-komunitas',
                'icon' => 'shirt',
                'description' => 'Kaos keren untuk komunitas pecinta burung.',
            ],
            [
                'name' => 'Aksesoris Lainnya',
                'slug' => 'aksesoris',
                'icon' => 'accessories',
                'description' => 'Berbagai aksesoris pendukung perawatan burung.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
