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

        // Dummy Testimonials Data (Gaul Jateng/Jatim Style)
        $testimonials = [
            [
                'name' => 'Cak Bowo Wani',
                'location' => 'Surabaya',
                'content' => 'Cuk, sangkarmu jan mbois ilakes! Manukku langsung gacor dor gak onok obate. Pengiriman cepet sisan, pokoke Muji Jaya jos gandos kotos-kotos!',
                'rating' => 5
            ],
            [
                'name' => 'Mas Yoyok Semar',
                'location' => 'Semarang',
                'content' => 'Barang istimewa, rego kakyawan alias bersahabat pol. Garapane alus tenan, rapi jali. Suwun Mas Gading, mugo laris manis tanjung kimpul!',
                'rating' => 5
            ],
            [
                'name' => 'Sam Rendi Arema',
                'location' => 'Malang',
                'content' => 'Ayas tuku nang kene gak nyesel blass. Sangkar Murai ne ngganteng pol, mevvah! Review jujur no tipu-tipu, recommended seller wes pokoke.',
                'rating' => 5
            ],
            [
                'name' => 'Bocah Ngapak',
                'location' => 'Purwokerto',
                'content' => 'Sangkare apik tenan lih, ora ngapak ora kepenak. Manuke dadi tambah gahar nang gantangan. Regane miring kualitase osi (oke punya).',
                'rating' => 5
            ],
            [
                'name' => 'Kang Asep Solo',
                'location' => 'Solo',
                'content' => 'Ampun djago! Kualitas e ora main-main, jan top markotop. Bakul e ramah, fast respon. Matur nuwun sanget, sesuk order meneh nggih!',
                'rating' => 5
            ],
            [
                'name' => 'Juragan Kicau',
                'location' => 'Gresik',
                'content' => 'Gak bahaya ta? Sangkar apik ngene didol murah! Asli wenak dipandang, manuk jadi anteng. Wajib beli nang kene rek, ojok liyane.',
                'rating' => 5
            ],
            [
                'name' => 'Mas Doni Kudus',
                'location' => 'Kudus',
                'content' => 'Panggone tonggo dewe, kualitas internasional. Sangkar harian rasa kontes. Sukses terus Muji Jaya, bakul e amanah pol.',
                'rating' => 5
            ],
            [
                'name' => 'Om Tole Jogja',
                'location' => 'Yogyakarta',
                'content' => 'Istimewa! Sangkare nJawani banget, klasiknya dapet, mewahnya dapet. Rego cocok ning kantong pelajar. Mantap jiwa!',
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
