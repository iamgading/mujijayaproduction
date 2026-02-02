<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
        // Dummy blog articles
        $articles = [
            [
                'slug' => 'tips-memilih-tangkringan-yang-tepat',
                'title' => 'Tips Memilih Tangkringan yang Tepat untuk Burung Ocehan',
                'excerpt' => 'Tangkringan yang tepat sangat penting untuk kesehatan kaki burung. Pelajari cara memilih diameter, bahan, dan tekstur yang sesuai untuk burung ocehan Anda.',
                'category' => 'Tips & Trik',
                'author' => 'Tim Muji Jaya',
                'date' => '28 Januari 2026',
                'read_time' => '5 menit',
                'featured' => true,
            ],
            [
                'slug' => 'cara-merawat-cover-kandang-agar-awet',
                'title' => 'Cara Merawat Cover Kandang Agar Tetap Awet dan Bersih',
                'excerpt' => 'Cover kandang yang terawat akan lebih awet dan menjaga kesehatan burung. Simak tips mencuci dan menyimpan cover kandang dengan benar.',
                'category' => 'Perawatan',
                'author' => 'Tim Muji Jaya',
                'date' => '25 Januari 2026',
                'read_time' => '4 menit',
                'featured' => false,
            ],
            [
                'slug' => 'mengenal-jenis-kayu-untuk-tangkringan',
                'title' => 'Mengenal Jenis Kayu Terbaik untuk Tangkringan Burung',
                'excerpt' => 'Tidak semua kayu cocok untuk tangkringan. Pelajari perbedaan kayu jati, sawo, dan mahoni untuk tangkringan burung kesayangan Anda.',
                'category' => 'Edukasi',
                'author' => 'Tim Muji Jaya',
                'date' => '20 Januari 2026',
                'read_time' => '6 menit',
                'featured' => true,
            ],
            [
                'slug' => 'persiapan-burung-sebelum-lomba',
                'title' => 'Persiapan Burung Sebelum Mengikuti Lomba Kicau',
                'excerpt' => 'Persiapan yang matang adalah kunci sukses di arena lomba. Simak checklist lengkap sebelum membawa burung Anda ke kontes.',
                'category' => 'Tips & Trik',
                'author' => 'Tim Muji Jaya',
                'date' => '15 Januari 2026',
                'read_time' => '7 menit',
                'featured' => false,
            ],
            [
                'slug' => 'pentingnya-krodong-untuk-burung-ocehan',
                'title' => 'Pentingnya Krodong untuk Kesehatan Mental Burung Ocehan',
                'excerpt' => 'Krodong bukan hanya penutup biasa. Fungsinya sangat penting untuk menjaga mental dan kualitas kicau burung ocehan.',
                'category' => 'Edukasi',
                'author' => 'Tim Muji Jaya',
                'date' => '10 Januari 2026',
                'read_time' => '5 menit',
                'featured' => false,
            ],
            [
                'slug' => 'cara-membersihkan-sangkar-burung',
                'title' => 'Cara Membersihkan Sangkar Burung yang Benar',
                'excerpt' => 'Kebersihan sangkar berpengaruh pada kesehatan burung. Pelajari cara dan jadwal membersihkan sangkar yang tepat.',
                'category' => 'Perawatan',
                'author' => 'Tim Muji Jaya',
                'date' => '5 Januari 2026',
                'read_time' => '4 menit',
                'featured' => false,
            ],
        ];

        $categories = ['Semua', 'Tips & Trik', 'Perawatan', 'Edukasi'];

        return view('pages.blog', compact('articles', 'categories'));
    }

    public function blogDetail($slug)
    {
        // Dummy article content
        $articles = [
            'tips-memilih-tangkringan-yang-tepat' => [
                'title' => 'Tips Memilih Tangkringan yang Tepat untuk Burung Ocehan',
                'category' => 'Tips & Trik',
                'author' => 'Tim Muji Jaya',
                'date' => '28 Januari 2026',
                'read_time' => '5 menit',
                'content' => '
                    <p class="lead">Tangkringan adalah salah satu komponen penting dalam sangkar burung ocehan. Pemilihan tangkringan yang tepat tidak hanya memberikan kenyamanan, tapi juga menjaga kesehatan kaki burung kesayangan Anda.</p>
                    
                    <h2>1. Perhatikan Diameter Tangkringan</h2>
                    <p>Diameter tangkringan harus disesuaikan dengan ukuran kaki burung. Untuk burung kecil seperti pleci, gunakan diameter 0.8-1 cm. Sementara untuk murai batu atau cucak ijo, diameter 1.2-1.5 cm lebih ideal.</p>
                    
                    <h2>2. Pilih Bahan yang Tepat</h2>
                    <p>Kayu jati adalah pilihan terbaik karena keras, tahan lama, dan tidak mudah berjamur. Kayu sawo juga bagus karena memiliki tekstur alami yang disukai burung. Hindari kayu yang terlalu lunak karena mudah rusak dan bisa menjadi sarang bakteri.</p>
                    
                    <h2>3. Perhatikan Tekstur Permukaan</h2>
                    <p>Tekstur tangkringan sebaiknya tidak terlalu halus dan tidak terlalu kasar. Permukaan yang sedikit bertekstur membantu burung mencengkeram dengan nyaman tanpa melukai kakinya.</p>
                    
                    <h2>4. Tangkringan Ulir untuk Latihan</h2>
                    <p>Tangkringan dengan desain ulir sangat baik untuk melatih kekuatan cengkeraman kaki burung. Variasi diameter pada tangkringan ulir membuat otot kaki burung lebih kuat dan fleksibel.</p>
                    
                    <h2>5. Pastikan Finishing Aman</h2>
                    <p>Jika tangkringan menggunakan finishing, pastikan menggunakan bahan yang aman dan tidak beracun. Finishing natural polish adalah pilihan terbaik karena aman untuk burung.</p>
                    
                    <blockquote>
                        "Tangkringan yang bagus adalah investasi untuk kesehatan burung jangka panjang. Jangan ragu memilih yang berkualitas."
                    </blockquote>
                    
                    <h2>Kesimpulan</h2>
                    <p>Memilih tangkringan yang tepat membutuhkan pertimbangan diameter, bahan, tekstur, dan finishing. Dengan tangkringan yang sesuai, burung Anda akan lebih nyaman dan sehat, sehingga bisa tampil maksimal saat berkicau.</p>
                ',
            ],
            'cara-merawat-cover-kandang-agar-awet' => [
                'title' => 'Cara Merawat Cover Kandang Agar Tetap Awet dan Bersih',
                'category' => 'Perawatan',
                'author' => 'Tim Muji Jaya',
                'date' => '25 Januari 2026',
                'read_time' => '4 menit',
                'content' => '
                    <p class="lead">Cover kandang atau krodong adalah investasi penting untuk burung ocehan Anda. Dengan perawatan yang tepat, cover kandang bisa awet bertahun-tahun.</p>
                    
                    <h2>1. Cuci Secara Berkala</h2>
                    <p>Cuci cover kandang minimal 2 minggu sekali menggunakan deterjen lembut. Hindari pemutih karena bisa merusak serat kain.</p>
                    
                    <h2>2. Jemur dengan Benar</h2>
                    <p>Jemur di tempat teduh, hindari sinar matahari langsung yang bisa membuat warna pudar. Pastikan cover benar-benar kering sebelum digunakan kembali.</p>
                    
                    <h2>3. Simpan di Tempat Kering</h2>
                    <p>Saat tidak digunakan, simpan cover kandang di tempat yang kering dan bebas serangga. Gunakan plastik atau container tertutup.</p>
                    
                    <h2>4. Hindari Bahan Kimia Keras</h2>
                    <p>Jangan gunakan bahan kimia keras saat mencuci. Residu kimia bisa berbahaya untuk burung.</p>
                    
                    <h2>5. Periksa Kondisi Secara Rutin</h2>
                    <p>Periksa jahitan dan kondisi kain secara berkala. Segera perbaiki jika ada yang rusak agar tidak makin parah.</p>
                ',
            ],
        ];

        $article = $articles[$slug] ?? null;

        if (!$article) {
            abort(404);
        }

        // Related articles (dummy)
        $relatedArticles = [
            [
                'slug' => 'mengenal-jenis-kayu-untuk-tangkringan',
                'title' => 'Mengenal Jenis Kayu Terbaik untuk Tangkringan',
                'category' => 'Edukasi',
                'date' => '20 Januari 2026',
            ],
            [
                'slug' => 'pentingnya-krodong-untuk-burung-ocehan',
                'title' => 'Pentingnya Krodong untuk Kesehatan Burung',
                'category' => 'Edukasi',
                'date' => '10 Januari 2026',
            ],
        ];

        return view('pages.blog-detail', compact('article', 'slug', 'relatedArticles'));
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

