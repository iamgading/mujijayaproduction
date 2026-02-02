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
            ->limit(6)
            ->get();

        $categories = Category::withCount('products')->get();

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

        return view('pages.home', compact('featuredProducts', 'categories', 'faqs'));
    }
}
