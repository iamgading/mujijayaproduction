<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Tangkringan
            [
                'category_slug' => 'tangkringan',
                'name' => 'Tangkringan Kayu Jati Premium',
                'slug' => 'tangkringan-kayu-jati-premium',
                'description' => 'Tangkringan burung dari kayu jati pilihan dengan finishing halus dan tahan lama. Cocok untuk berbagai jenis burung ocehan. Dibuat dengan teliti oleh pengrajin berpengalaman.',
                'short_description' => 'Tangkringan premium kayu jati asli',
                'price' => 150000,
                'features' => ['Kayu jati asli', 'Finishing halus', 'Tahan lama', 'Diameter 1.5cm'],
                'specifications' => [
                    'Bahan' => 'Kayu Jati Grade A',
                    'Panjang' => '35 cm',
                    'Diameter' => '1.5 cm',
                    'Berat' => '150 gram',
                    'Finishing' => 'Natural Polish',
                    'Garansi' => '6 Bulan',
                ],
                'is_featured' => true,
            ],
            [
                'category_slug' => 'tangkringan',
                'name' => 'Tangkringan Kayu Sawo Natural',
                'slug' => 'tangkringan-kayu-sawo',
                'description' => 'Tangkringan dari kayu sawo dengan tekstur alami yang disukai burung. Kuat dan tidak mudah patah.',
                'short_description' => 'Tangkringan kayu sawo natural',
                'price' => 85000,
                'features' => ['Kayu sawo asli', 'Tekstur natural', 'Anti rayap'],
                'specifications' => [
                    'Bahan' => 'Kayu Sawo',
                    'Panjang' => '30 cm',
                    'Diameter' => '1.5 cm',
                    'Berat' => '120 gram',
                    'Finishing' => 'Natural',
                ],
                'is_featured' => false,
            ],
            [
                'category_slug' => 'tangkringan',
                'name' => 'Tangkringan Ulir Premium',
                'slug' => 'tangkringan-ulir-premium',
                'description' => 'Tangkringan dengan desain ulir untuk latihan kaki burung. Membantu memperkuat cengkeraman kaki burung.',
                'short_description' => 'Tangkringan ulir untuk latihan',
                'price' => 120000,
                'features' => ['Desain ulir', 'Latihan kaki', 'Kayu pilihan'],
                'specifications' => [
                    'Bahan' => 'Kayu Jati',
                    'Panjang' => '32 cm',
                    'Diameter' => '1.2 - 2 cm (variasi)',
                    'Berat' => '140 gram',
                    'Model' => 'Ulir Spiral',
                ],
                'is_featured' => true,
            ],

            // Cover Kandang
            [
                'category_slug' => 'cover-kandang',
                'name' => 'Cover Kandang Kotak Hitam Polos',
                'slug' => 'cover-kandang-kotak-hitam',
                'description' => 'Cover kandang kotak warna hitam polos. Bahan tebal dan tidak tembus cahaya. Cocok untuk istirahat burung.',
                'short_description' => 'Cover kandang hitam polos',
                'price' => 75000,
                'features' => ['Bahan tebal', 'Anti tembus cahaya', 'Mudah dicuci'],
                'specifications' => [
                    'Bahan' => 'PE Cotton Premium',
                    'Ukuran' => 'Kotak 40x40x60 cm',
                    'Warna' => 'Hitam Polos',
                    'Berat' => '350 gram',
                    'Ketebalan' => '2 Layer',
                ],
                'is_featured' => true,
            ],
            [
                'category_slug' => 'cover-kandang',
                'name' => 'Cover Kandang Bulat Navy',
                'slug' => 'cover-kandang-bulat-navy',
                'description' => 'Cover untuk kandang bulat warna navy. Jahitan rapi dan kuat. Tersedia berbagai ukuran.',
                'short_description' => 'Cover kandang bulat navy',
                'price' => 85000,
                'features' => ['Untuk kandang bulat', 'Warna navy', 'Jahitan kuat'],
                'specifications' => [
                    'Bahan' => 'PE Cotton Premium',
                    'Ukuran' => 'Diameter 35 cm, Tinggi 55 cm',
                    'Warna' => 'Navy Blue',
                    'Berat' => '320 gram',
                    'Ketebalan' => '1 Layer',
                ],
                'is_featured' => false,
            ],
            [
                'category_slug' => 'cover-kandang',
                'name' => 'Cover Kandang Custom Bordir',
                'slug' => 'cover-kandang-custom-bordir',
                'description' => 'Cover kandang dengan bordir nama sesuai pesanan. Bisa request warna dan ukuran. Cocok untuk hadiah.',
                'short_description' => 'Cover custom dengan bordir',
                'price' => 150000,
                'features' => ['Custom bordir', 'Request warna', 'Berbagai ukuran'],
                'specifications' => [
                    'Bahan' => 'PE Cotton Premium',
                    'Ukuran' => 'Custom (Request)',
                    'Warna' => 'Pilihan 10+ Warna',
                    'Bordir' => 'Maksimal 15 Karakter',
                    'Waktu Produksi' => '3-5 Hari Kerja',
                ],
                'is_featured' => true,
            ],

            // Kaos Komunitas
            [
                'category_slug' => 'kaos-komunitas',
                'name' => 'Kaos Murai Batu Lover',
                'slug' => 'kaos-murai-batu-lover',
                'description' => 'Kaos dengan desain Murai Batu keren. Bahan cotton combed 30s yang nyaman dipakai sehari-hari.',
                'short_description' => 'Kaos komunitas Murai Batu',
                'price' => 95000,
                'features' => ['Cotton combed 30s', 'Sablon DTF', 'Size S-XXL'],
                'specifications' => [
                    'Bahan' => 'Cotton Combed 30s',
                    'Ukuran' => 'S, M, L, XL, XXL',
                    'Sablon' => 'DTF Premium',
                    'Warna' => 'Hitam, Navy, Maroon',
                    'Berat' => '200 gram',
                ],
                'is_featured' => false,
            ],
            [
                'category_slug' => 'kaos-komunitas',
                'name' => 'Kaos Kenari Mania',
                'slug' => 'kaos-kenari-mania',
                'description' => 'Kaos untuk pecinta kenari dengan desain eksklusif. Bahan adem dan tidak mudah luntur.',
                'short_description' => 'Kaos komunitas Kenari',
                'price' => 95000,
                'features' => ['Cotton combed 30s', 'Anti luntur', 'Desain eksklusif'],
                'specifications' => [
                    'Bahan' => 'Cotton Combed 30s',
                    'Ukuran' => 'S, M, L, XL, XXL',
                    'Sablon' => 'DTF Premium',
                    'Warna' => 'Kuning, Hitam, Putih',
                    'Berat' => '200 gram',
                ],
                'is_featured' => false,
            ],

            // Aksesoris
            [
                'category_slug' => 'aksesoris',
                'name' => 'Cepuk Makan Stainless',
                'slug' => 'cepuk-makan-stainless',
                'description' => 'Tempat makan burung dari stainless steel. Mudah dibersihkan dan tahan karat.',
                'short_description' => 'Cepuk stainless anti karat',
                'price' => 35000,
                'features' => ['Stainless steel', 'Anti karat', 'Mudah dibersihkan'],
                'specifications' => [
                    'Bahan' => 'Stainless Steel 304',
                    'Diameter' => '8 cm',
                    'Tinggi' => '3 cm',
                    'Kapasitas' => '50 ml',
                    'Berat' => '45 gram',
                ],
                'is_featured' => false,
            ],
            [
                'category_slug' => 'aksesoris',
                'name' => 'Gantungan Sangkar Double',
                'slug' => 'gantungan-sangkar-double',
                'description' => 'Gantungan sangkar untuk 2 kandang sekaligus. Besi tebal dan kokoh. Cat anti karat.',
                'short_description' => 'Gantungan untuk 2 kandang',
                'price' => 250000,
                'features' => ['Kapasitas 2 kandang', 'Besi tebal', 'Anti karat'],
                'specifications' => [
                    'Bahan' => 'Besi Hollow 3x3 cm',
                    'Tinggi' => '180 cm',
                    'Lebar' => '80 cm',
                    'Jarak Gantung' => '50 cm',
                    'Finishing' => 'Cat Powder Coating',
                    'Berat' => '8 kg',
                ],
                'is_featured' => true,
            ],
            [
                'category_slug' => 'aksesoris',
                'name' => 'Krodong Mandi Transparan',
                'slug' => 'krodong-mandi-transparan',
                'description' => 'Krodong untuk memandikan burung. Bahan plastik transparan anti bocor.',
                'short_description' => 'Krodong mandi transparan',
                'price' => 65000,
                'features' => ['Plastik tebal', 'Transparan', 'Anti bocor'],
                'specifications' => [
                    'Bahan' => 'Plastik PVC 0.3mm',
                    'Ukuran' => 'Universal',
                    'Warna' => 'Transparan',
                    'Berat' => '150 gram',
                ],
                'is_featured' => false,
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::where('slug', $productData['category_slug'])->first();
            
            if ($category) {
                unset($productData['category_slug']);
                $productData['category_id'] = $category->id;
                Product::create($productData);
            }
        }
    }
}

