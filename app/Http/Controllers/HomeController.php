<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with('category')
            ->active()
            ->featured()
            ->limit(4) // Reduced to 4 as requested
            ->get();

        $categories = Category::withCount('products')->get();

        // Dummy Testimonials Data
        $testimonials = [
            [
                'name' => 'Reza Darmansyah',
                'location' => 'Blitar',
                'content' => 'Solusi tepat buat merintis murai kompetisi. Sangkar presisi, desain mewah, dan sangat kokoh. Burung jadi lebih percaya diri saat digantang.',
                'rating' => 5
            ],
            [
                'name' => 'Rahmad Prihambudi',
                'location' => 'Gresik',
                'content' => 'Ilmunya mudah diterima, merch nya juga sampai tepat waktu. Kualitas kaos dan aksesoris lainnya sangat premium, tidak mengecewakan.',
                'rating' => 5
            ],
            [
                'name' => 'Fernanda',
                'location' => 'Madiun',
                'content' => 'Banyakin lagi om produk & variannya, saya udh punya kaos dan krodongnya awet poll keren. Ditunggu model-model terbarunya.',
                'rating' => 5
            ],
            [
                'name' => 'Budi Santoso',
                'location' => 'Jakarta Selatan',
                'content' => 'Finishing sangkarnya sangat halus. Jeruji rapi dan catnya tahan lama. Sudah pakai 1 tahun masih seperti baru. Recommended seller!',
                'rating' => 5
            ],
            [
                'name' => 'Agus Setiawan',
                'location' => 'Semarang',
                'content' => 'Pelayanan ramah dan pengiriman cepat. Barang sampai dengan aman tanpa cacat sedikitpun. Kualitas packing juara.',
                'rating' => 5
            ],
            [
                'name' => 'Dewi Lestari',
                'location' => 'Surabaya',
                'content' => 'Aksesoris tangkringannya sangat detail dan nyaman buat burung. Kelihatan kalau pengerjaannya pakai hati. Sukses terus Muji Jaya.',
                'rating' => 5
            ],
            [
                'name' => 'Eko Prasetyo',
                'location' => 'Solo',
                'content' => 'Suka banget sama desain krodongnya. Bahan tebal tapi adem, burung jadi tenang saat istirahat. Sablonannya juga mantap.',
                'rating' => 4
            ],
            [
                'name' => 'Hendra Gunawan',
                'location' => 'Bandung',
                'content' => 'Harga sangat bersaing untuk kualitas segini. Jauh lebih bagus daripada produk import yang harganya selangit. Lokal pride!',
                'rating' => 5
            ],
            [
                'name' => 'Iwan Fals',
                'location' => 'Depok',
                'content' => 'Respon admin cepat, konsultasi enak. Produk custom sesuai banget sama ekspektasi saya. Terima kasih Muji Jaya Production.',
                'rating' => 5
            ],
            [
                'name' => 'Joko Widodo',
                'location' => 'Tangerang',
                'content' => 'Sudah langganan beli pakan dan vitamin juga di sini. Burung sehat, performa stabil. Toko aksesoris burung terlengkap.',
                'rating' => 5
            ],
            [
                'name' => 'Kiki Fatmala',
                'location' => 'Bekasi',
                'content' => 'Pengiriman ke Bekasi super cepat. Pesan pagi, besok sore sudah sampai. Barang original dan sesuai deskripsi.',
                'rating' => 5
            ],
            [
                'name' => 'Lukman Hakim',
                'location' => 'Yogyakarta',
                'content' => 'Sangkar Muji Jaya emang beda. Aura mewahnya keluar banget pas di lapangan. Teman-teman komunitas banyak yang nanya beli di mana.',
                'rating' => 5
            ],
            [
                'name' => 'Maulana',
                'location' => 'Malang',
                'content' => 'Buat reseller sangat menguntungkan. Harga grosir masih masuk akal buat dijual lagi. Support penjualannya juga oke banget.',
                'rating' => 5
            ],
            [
                'name' => 'Nanda Putra',
                'location' => 'Sidoarjo',
                'content' => 'Terima kasih bonus stikernya om. Hal kecil tapi bikin senang pelanggan. Kualitas barang tidak perlu diragukan lagi.',
                'rating' => 4
            ],
            [
                'name' => 'Oscar Wijaya',
                'location' => 'Bali',
                'content' => 'Kirim ke Bali aman sentosa. Packing kayu sangat safety. Sangkar sampai tanpa lecet sedikitpun. Matur suksma!',
                'rating' => 5
            ],
        ];

        // Dummy FAQ data for Home
        $faqs = [
            [
                'question' => 'Apakah bisa pesan desain custom?',
                'answer' => 'Tentu bisa! Kami menerima pesanan custom mulai dari ukuran, bahan, hingga model sesuai keinginan Anda. Silakan hubungi kami via WhatsApp untuk diskusi lebih lanjut.'
            ],
            [
                'question' => 'Berapa lama proses pengerjaan?',
                'answer' => 'Untuk produk ready stock akan dikirim di hari yang sama atau H+1. Untuk produk custom, estimasi pengerjaan 3-7 hari kerja tergantung tingkat kesulitan dan antrian produksi.'
            ],
            [
                'question' => 'Apakah ada minimal order?',
                'answer' => 'Tidak ada minimal order untuk pembelian eceran. Namun untuk reseller atau pemesanan grosir, kami memiliki ketentuan minimal order dengan harga khusus.'
            ],
            [
                'question' => 'Pengiriman dari mana?',
                'answer' => 'Pengiriman dilakukan dari workshop kami di Kudus, Jawa Tengah. Kami melayani pengiriman ke seluruh wilayah Indonesia menggunakan berbagai ekspedisi terpercaya.'
            ],
            [
                'question' => 'Bagaimana jika barang rusak saat diterima?',
                'answer' => 'Kami memberikan garansi ganti baru jika barang rusak akibat kelalaian kami atau packing yang kurang aman. Wajib sertakan video unboxing saat klaim garansi.'
            ]
        ];

        return view('pages.home', compact('featuredProducts', 'categories', 'faqs', 'testimonials'));
    }
}
