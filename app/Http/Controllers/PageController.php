<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function gallery()
    {
        // Dummy gallery data - grouped by category
        $galleries = [
            [
                'category' => 'Sangkar Burung',
                'description' => 'Koleksi sangkar burung premium dengan berbagai ukuran dan model',
                'images' => [
                    ['title' => 'Sangkar Murai Batu Premium', 'type' => 'product'],
                    ['title' => 'Sangkar Lovebird Racing', 'type' => 'product'],
                    ['title' => 'Sangkar Cucak Ijo Kotak', 'type' => 'product'],
                    ['title' => 'Sangkar Pleci Minimalis', 'type' => 'product'],
                ]
            ],
            [
                'category' => 'Tangkringan',
                'description' => 'Tangkringan kayu jati premium berbagai model dan ukuran',
                'images' => [
                    ['title' => 'Tangkringan Jati Premium', 'type' => 'product'],
                    ['title' => 'Tangkringan Hipno Terapi', 'type' => 'product'],
                    ['title' => 'Tangkringan Full Amplas', 'type' => 'product'],
                ]
            ],
            [
                'category' => 'Cover Kandang',
                'description' => 'Krodong berkualitas untuk perlindungan burung kesayangan',
                'images' => [
                    ['title' => 'Krodong Murai Batu Premium', 'type' => 'product'],
                    ['title' => 'Krodong Lovebird Custom', 'type' => 'product'],
                    ['title' => 'Krodong Cucak Ijo', 'type' => 'product'],
                ]
            ],
            [
                'category' => 'Proses Produksi',
                'description' => 'Behind the scenes pembuatan produk kami',
                'images' => [
                    ['title' => 'Workshop Produksi', 'type' => 'workshop'],
                    ['title' => 'Finishing Tangkringan', 'type' => 'workshop'],
                    ['title' => 'Quality Control', 'type' => 'workshop'],
                    ['title' => 'Pengemasan Produk', 'type' => 'workshop'],
                ]
            ],
            [
                'category' => 'Testimoni Pelanggan',
                'description' => 'Kepuasan pelanggan adalah prioritas kami',
                'images' => [
                    ['title' => 'Pelanggan dari Semarang', 'type' => 'testimonial'],
                    ['title' => 'Kontes Burung Jateng', 'type' => 'testimonial'],
                    ['title' => 'Pelanggan dari Solo', 'type' => 'testimonial'],
                ]
            ],
        ];

        return view('pages.gallery', compact('galleries'));
    }

    public function blog()
    {
        $articles = Article::published()->latest()->get();
        // Since the view uses standard blade loops and model accessors, this should work fine.
        // We might need to ensure 'categories' are dynamic too.
        $categories = Article::select('category')->distinct()->pluck('category')->prepend('Semua');

        return view('pages.blog', compact('articles', 'categories'));
    }

    public function blogDetail($slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();

        // Related articles: same category, not current, limit 2
        $relatedArticles = Article::published()
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(2)
            ->get();

        return view('pages.blog-detail', compact('article', 'relatedArticles'));
    }

    public function reseller()
    {
        // Dummy reseller/partner data
        $partners = [
            [
                'name' => 'Toko Burung Sejahtera',
                'city' => 'Kudus',
                'province' => 'Jawa Tengah',
                'address' => 'Jl. Jenderal Sudirman No. 123, Kudus',
                'phone' => '081234567890',
                'type' => 'official',
                'products' => ['Tangkringan', 'Cover Kandang', 'Aksesoris'],
            ],
            [
                'name' => 'Kicau Mania Shop',
                'city' => 'Semarang',
                'province' => 'Jawa Tengah',
                'address' => 'Jl. Pandanaran No. 45, Semarang',
                'phone' => '082345678901',
                'type' => 'official',
                'products' => ['Tangkringan', 'Kaos Komunitas'],
            ],
            [
                'name' => 'Solo Bird Shop',
                'city' => 'Surakarta',
                'province' => 'Jawa Tengah',
                'address' => 'Pasar Burung Depok, Solo',
                'phone' => '083456789012',
                'type' => 'reseller',
                'products' => ['Tangkringan', 'Cover Kandang'],
            ],
            [
                'name' => 'Yogya Kicau',
                'city' => 'Yogyakarta',
                'province' => 'D.I. Yogyakarta',
                'address' => 'Jl. Malioboro No. 88, Yogyakarta',
                'phone' => '084567890123',
                'type' => 'reseller',
                'products' => ['Tangkringan', 'Aksesoris'],
            ],
            [
                'name' => 'Pasar Burung Pramuka',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'address' => 'Pasar Burung Pramuka Lt. 2 Blok A-12',
                'phone' => '085678901234',
                'type' => 'reseller',
                'products' => ['Tangkringan', 'Cover Kandang', 'Kaos'],
            ],
            [
                'name' => 'Surabaya Bird Center',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'address' => 'Jl. Raya Darmo No. 156, Surabaya',
                'phone' => '086789012345',
                'type' => 'official',
                'products' => ['Tangkringan', 'Cover Kandang', 'Aksesoris'],
            ],
            [
                'name' => 'Bandung Kicau Store',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'address' => 'Jl. Asia Afrika No. 99, Bandung',
                'phone' => '087890123456',
                'type' => 'reseller',
                'products' => ['Tangkringan'],
            ],
            [
                'name' => 'Malang Bird Shop',
                'city' => 'Malang',
                'province' => 'Jawa Timur',
                'address' => 'Jl. Ijen No. 25, Malang',
                'phone' => '088901234567',
                'type' => 'reseller',
                'products' => ['Tangkringan', 'Cover Kandang'],
            ],
        ];

        $cities = array_unique(array_column($partners, 'city'));
        sort($cities);

        return view('pages.reseller', compact('partners', 'cities'));
    }

    public function faq()
    {
        // Dummy FAQ data organized by category
        $faqs = [
            [
                'category' => 'Pemesanan',
                'icon' => 'shopping-cart',
                'questions' => [
                    [
                        'question' => 'Bagaimana cara memesan produk Muji Jaya?',
                        'answer' => 'Anda dapat memesan produk kami melalui WhatsApp. Cukup klik tombol "Pesan via WhatsApp" pada halaman produk yang Anda inginkan, dan tim kami akan segera merespons pesanan Anda.',
                    ],
                    [
                        'question' => 'Apakah bisa pesan produk custom?',
                        'answer' => 'Tentu bisa! Kami menerima pesanan custom untuk cover kandang dengan bordir nama, tangkringan ukuran khusus, dan produk lainnya. Hubungi kami via WhatsApp untuk konsultasi kebutuhan custom Anda.',
                    ],
                    [
                        'question' => 'Berapa minimal order untuk pembelian?',
                        'answer' => 'Tidak ada minimal order untuk pembelian satuan. Namun untuk harga grosir/reseller, minimal pembelian adalah 12 pcs per item.',
                    ],
                    [
                        'question' => 'Apakah tersedia sistem Pre-Order?',
                        'answer' => 'Ya, untuk produk tertentu kami membuka sistem Pre-Order dengan waktu produksi 3-7 hari kerja tergantung jenis dan jumlah pesanan.',
                    ],
                ],
            ],
            [
                'category' => 'Pengiriman',
                'icon' => 'truck',
                'questions' => [
                    [
                        'question' => 'Pengiriman ke mana saja?',
                        'answer' => 'Kami melayani pengiriman ke seluruh Indonesia melalui ekspedisi JNE, J&T, SiCepat, dan Anteraja. Untuk wilayah Kudus dan sekitarnya, tersedia opsi COD (Cash on Delivery).',
                    ],
                    [
                        'question' => 'Berapa lama estimasi pengiriman?',
                        'answer' => 'Estimasi pengiriman tergantung lokasi tujuan: Jawa 2-4 hari, Luar Jawa 4-7 hari. Waktu tersebut dihitung setelah paket diserahkan ke ekspedisi.',
                    ],
                    [
                        'question' => 'Apakah ada biaya packing?',
                        'answer' => 'Tidak ada biaya packing tambahan. Semua produk kami kemas dengan aman menggunakan bubble wrap dan kardus tebal tanpa biaya tambahan.',
                    ],
                    [
                        'question' => 'Bagaimana jika barang rusak saat pengiriman?',
                        'answer' => 'Kami memberikan garansi pengiriman. Jika barang rusak saat pengiriman, segera foto dan video unboxing, lalu hubungi kami dalam waktu 1x24 jam untuk proses klaim.',
                    ],
                ],
            ],
            [
                'category' => 'Produk',
                'icon' => 'package',
                'questions' => [
                    [
                        'question' => 'Apa bahan tangkringan yang digunakan?',
                        'answer' => 'Tangkringan kami menggunakan kayu jati pilihan grade A yang sudah melalui proses pengeringan dan anti rayap. Tersedia juga pilihan kayu sawo dan mahoni untuk kebutuhan tertentu.',
                    ],
                    [
                        'question' => 'Apakah cover kandang bisa dicuci?',
                        'answer' => 'Ya, cover kandang kami terbuat dari bahan PE Cotton yang bisa dicuci. Cuci dengan deterjen lembut, jangan gunakan pemutih, dan jemur di tempat teduh untuk menjaga kualitas.',
                    ],
                    [
                        'question' => 'Berapa lama garansi produk?',
                        'answer' => 'Garansi produk berbeda-beda: Tangkringan 6 bulan, Cover Kandang 3 bulan, dan Aksesoris lainnya 1 bulan. Garansi berlaku untuk cacat produksi, bukan kerusakan akibat pemakaian.',
                    ],
                    [
                        'question' => 'Apa perbedaan tangkringan ulir dan biasa?',
                        'answer' => 'Tangkringan ulir memiliki variasi diameter yang bermanfaat untuk melatih kekuatan cengkeraman kaki burung. Tangkringan biasa memiliki diameter seragam cocok untuk penggunaan sehari-hari.',
                    ],
                ],
            ],
            [
                'category' => 'Pembayaran',
                'icon' => 'credit-card',
                'questions' => [
                    [
                        'question' => 'Metode pembayaran apa saja yang tersedia?',
                        'answer' => 'Kami menerima pembayaran via Transfer Bank (BCA, Mandiri, BRI, BNI), E-Wallet (OVO, GoPay, Dana, ShopeePay), dan COD untuk wilayah Kudus dan sekitarnya.',
                    ],
                    [
                        'question' => 'Apakah bisa bayar di tempat (COD)?',
                        'answer' => 'COD tersedia untuk wilayah Kudus, Jepara, Pati, Demak, dan sekitarnya dengan minimal pembelian Rp 100.000. Untuk luar wilayah tersebut, pembayaran di muka.',
                    ],
                    [
                        'question' => 'Apakah ada sistem cicilan?',
                        'answer' => 'Saat ini kami belum menyediakan sistem cicilan. Pembayaran dilakukan secara penuh sebelum pengiriman atau COD untuk wilayah yang tersedia.',
                    ],
                ],
            ],
            [
                'category' => 'Mitra & Reseller',
                'icon' => 'users',
                'questions' => [
                    [
                        'question' => 'Bagaimana cara menjadi reseller?',
                        'answer' => 'Untuk menjadi reseller, hubungi kami via WhatsApp dengan menyebutkan identitas dan lokasi toko Anda. Tim kami akan menjelaskan syarat dan ketentuan kemitraan.',
                    ],
                    [
                        'question' => 'Apa keuntungan menjadi mitra resmi?',
                        'answer' => 'Mitra resmi mendapatkan: harga khusus grosir, prioritas stok produk baru, support khusus, materi promosi, dan listing di website kami.',
                    ],
                    [
                        'question' => 'Berapa minimal order untuk reseller?',
                        'answer' => 'Minimal order pertama untuk reseller adalah Rp 500.000. Setelah itu, minimal order berikutnya Rp 300.000 per transaksi.',
                    ],
                ],
            ],
        ];

        return view('pages.faq', compact('faqs'));
    }
}

