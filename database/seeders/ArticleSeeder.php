<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Tips Memilih Tangkringan yang Tepat untuk Burung Ocehan',
                'category' => 'Tips & Trik',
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
            [
                'title' => 'Cara Merawat Cover Kandang Agar Tetap Awet dan Bersih',
                'category' => 'Perawatan',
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
            [
                'title' => 'Mengenal Jenis Kayu Terbaik untuk Tangkringan Burung',
                'category' => 'Edukasi',
                'content' => '<p>Tidak semua kayu cocok untuk tangkringan. Pelajari perbedaan kayu jati, sawo, dan mahoni untuk tangkringan burung kesayangan Anda...</p>',
            ],
            [
                'title' => 'Persiapan Burung Sebelum Mengikuti Lomba Kicau',
                'category' => 'Tips & Trik',
                'content' => '<p>Persiapan yang matang adalah kunci sukses di arena lomba. Simak checklist lengkap sebelum membawa burung Anda ke kontes...</p>',
            ],
            [
                'title' => 'Pentingnya Krodong untuk Kesehatan Mental Burung Ocehan',
                'category' => 'Edukasi',
                'content' => '<p>Krodong bukan hanya penutup biasa. Fungsinya sangat penting untuk menjaga mental dan kualitas kicau burung ocehan...</p>',
            ],
            [
                'title' => 'Cara Membersihkan Sangkar Burung yang Benar',
                'category' => 'Perawatan',
                'content' => '<p>Kebersihan sangkar berpengaruh pada kesehatan burung. Pelajari cara dan jadwal membersihkan sangkar yang tepat...</p>',
            ],
        ];

        foreach ($articles as $data) {
            $slug = Str::slug($data['title']);
            if (Article::where('slug', $slug)->exists()) {
                continue;
            }

            Article::create([
                'title' => $data['title'],
                'slug' => $slug,
                'category' => $data['category'],
                'content' => $data['content'],
                'excerpt' => Str::limit(strip_tags($data['content']), 150),
                'author' => 'Tim Muji Jaya',
                'is_published' => true,
                'published_at' => now(),
            ]);
        }
    }
}
