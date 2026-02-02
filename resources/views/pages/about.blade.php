@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<!-- Page Header -->
<section class="relative bg-brand-600 py-20 overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <svg class="w-full h-full" viewBox="0 0 100 100" fill="none">
            <defs>
                <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                    <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/>
                </pattern>
            </defs>
            <rect width="100" height="100" fill="url(#grid)" />
        </svg>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="inline-block text-gray-400 font-semibold text-sm uppercase tracking-wider mb-4">Profil Perusahaan</span>
            <h1 class="text-4xl md:text-5xl font-heading font-bold text-white leading-tight">Tentang {{ config('mujijaya.name') }}</h1>
            <p class="mt-6 text-xl text-gray-400 leading-relaxed">
                Mengenal lebih dekat produsen aksesoris burung terpercaya dari Kudus, Jawa Tengah.
            </p>
        </div>
    </div>
</section>

<!-- About Content -->
<section class="py-20 bg-[#F3F2EC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Image Side -->
            <div class="relative" data-aos="fade-right">
                <div class="aspect-[4/3] bg-gray-100 overflow-hidden border border-gray-200">
                    <div class="w-full h-full flex items-center justify-center">
                        <div class="text-center">
                            <svg class="w-24 h-24 mx-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <p class="mt-4 text-gray-400 font-medium">Foto Workshop / Produksi</p>
                        </div>
                    </div>
                </div>
                
                <!-- Decorative Elements -->
                <div class="absolute -bottom-8 -right-8 w-40 h-40 bg-gray-100 -z-10"></div>
                <div class="absolute -top-8 -left-8 w-24 h-24 bg-gray-200 -z-10"></div>
            </div>
            
            <!-- Text Side -->
            <div data-aos="fade-left">
                <span class="text-gray-500 font-semibold text-sm uppercase tracking-wider">Sejarah Kami</span>
                <h2 class="mt-3 text-3xl md:text-4xl font-heading font-bold text-gray-900 leading-tight">
                    Berawal dari Hobi, Berkembang Menjadi Usaha
                </h2>
                
                <div class="mt-6 space-y-4 text-gray-600 leading-relaxed">
                    <p>
                        <strong class="text-gray-900">{{ config('mujijaya.name') }}</strong> adalah produsen aksesoris burung yang berlokasi di <strong class="text-gray-900">{{ config('mujijaya.contact.address') }}</strong>. Kami telah berpengalaman dalam memproduksi berbagai macam kebutuhan untuk burung kesayangan Anda.
                    </p>
                    <p>
                        Berawal dari hobi memelihara burung, kami memahami kebutuhan para pecinta burung akan aksesoris yang berkualitas namun tetap terjangkau. Dengan semangat tersebut, kami hadir untuk menyediakan produk-produk terbaik.
                    </p>
                    <p>
                        Setiap produk kami dibuat dengan teliti menggunakan bahan-bahan pilihan. Kami berkomitmen untuk memberikan yang terbaik bagi pelanggan dan tentunya untuk burung-burung kesayangan Anda.
                    </p>
                </div>
                
                <!-- Stats -->
                <div class="mt-10 grid grid-cols-3 gap-6">
                    <div class="text-center p-4 bg-gray-50 border border-gray-100" data-aos="zoom-in" data-aos-delay="100">
                        <span class="block text-3xl font-heading font-bold text-brand-600">5+</span>
                        <span class="text-sm text-gray-600">Tahun Pengalaman</span>
                    </div>
                    <div class="text-center p-4 bg-gray-50 border border-gray-100" data-aos="zoom-in" data-aos-delay="200">
                        <span class="block text-3xl font-heading font-bold text-brand-600">500+</span>
                        <span class="text-sm text-gray-600">Pelanggan Puas</span>
                    </div>
                    <div class="text-center p-4 bg-gray-50 border border-gray-100" data-aos="zoom-in" data-aos-delay="300">
                        <span class="block text-3xl font-heading font-bold text-brand-600">50+</span>
                        <span class="text-sm text-gray-600">Varian Produk</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-aos="fade-up">
            <span class="text-gray-500 font-semibold text-sm uppercase tracking-wider">Keunggulan Kami</span>
            <h2 class="mt-2 text-3xl md:text-4xl font-heading font-bold text-gray-900">Mengapa Memilih Kami?</h2>
            <div class="mt-4 w-20 h-1 bg-brand-600 mx-auto"></div>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Value 1 -->
            <div class="bg-white p-8 text-center border border-gray-100 card-hover shadow-sm hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 mx-auto bg-brand-600 flex items-center justify-center mb-6 shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
                <h3 class="text-xl font-heading font-semibold text-gray-900 mb-3">Kualitas Bahan</h3>
                <p class="text-gray-600">Kami hanya menggunakan bahan-bahan pilihan yang aman dan tahan lama untuk setiap produk.</p>
            </div>
            
            <!-- Value 2 -->
            <div class="bg-white p-8 text-center border border-gray-100 card-hover shadow-sm hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 mx-auto bg-brand-600 flex items-center justify-center mb-6 shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-heading font-semibold text-gray-900 mb-3">Harga Terjangkau</h3>
                <p class="text-gray-600">Kualitas premium dengan harga yang ramah kantong untuk semua pecinta burung.</p>
            </div>
            
            <!-- Value 3 -->
            <div class="bg-white p-8 text-center border border-gray-100 card-hover shadow-sm hover:shadow-xl transition-all" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 mx-auto bg-brand-600 flex items-center justify-center mb-6 shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-heading font-semibold text-gray-900 mb-3">Respon Cepat</h3>
                <p class="text-gray-600">Pelayanan ramah dan responsif melalui WhatsApp untuk kemudahan order.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team/Workshop Section -->
<section class="py-20 bg-[#F3F2EC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Text Side -->
            <div class="order-2 lg:order-1" data-aos="fade-right">
                <span class="text-gray-500 font-semibold text-sm uppercase tracking-wider">Tim Kami</span>
                <h2 class="mt-3 text-3xl md:text-4xl font-heading font-bold text-gray-900 leading-tight">
                    Dikerjakan dengan Teliti oleh Tangan Terampil
                </h2>
                
                <div class="mt-6 space-y-4 text-gray-600 leading-relaxed">
                    <p>
                        Setiap produk {{ config('mujijaya.name') }} dikerjakan oleh tim kami yang berpengalaman. Mulai dari pemilihan bahan, proses produksi, hingga pengemasan dilakukan dengan standar kualitas yang ketat.
                    </p>
                    <p>
                        Kami mengutamakan kenyamanan dan keamanan burung dalam setiap produk yang kami buat. Itulah mengapa pelanggan kami terus mempercayakan kebutuhan aksesoris burung mereka kepada kami.
                    </p>
                </div>
                
                <!-- Features List -->
                <div class="mt-8 space-y-4">
                    <div class="flex items-center gap-4" data-aos="fade-up" data-aos-delay="100">
                        <div class="w-10 h-10 bg-gray-100 flex items-center justify-center border border-gray-200">
                            <svg class="w-5 h-5 text-brand-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <span class="text-gray-700">Handmade dengan detail yang teliti</span>
                    </div>
                    <div class="flex items-center gap-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="w-10 h-10 bg-gray-100 flex items-center justify-center border border-gray-200">
                            <svg class="w-5 h-5 text-brand-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <span class="text-gray-700">Quality control sebelum pengiriman</span>
                    </div>
                    <div class="flex items-center gap-4" data-aos="fade-up" data-aos-delay="300">
                        <div class="w-10 h-10 bg-gray-100 flex items-center justify-center border border-gray-200">
                            <svg class="w-5 h-5 text-brand-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <span class="text-gray-700">Pengemasan aman untuk pengiriman</span>
                    </div>
                </div>
            </div>
            
            <!-- Image Side -->
            <div class="order-1 lg:order-2" data-aos="fade-left">
                <div class="aspect-square bg-gray-100 overflow-hidden border border-gray-200">
                    <div class="w-full h-full flex items-center justify-center">
                        <div class="text-center">
                            <svg class="w-24 h-24 mx-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <p class="mt-4 text-gray-400 font-medium">Foto Tim/Workshop</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Video Section -->
<section class="py-20 bg-[#F3F2EC]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Video Profil</span>
            <h2 class="mt-2 text-3xl md:text-4xl font-heading font-bold text-gray-900">Lihat Proses Produksi Kami</h2>
            <p class="mt-4 text-gray-600 max-w-2xl mx-auto">Saksikan bagaimana kami memproduksi aksesoris burung berkualitas tinggi dengan penuh dedikasi</p>
        </div>
        
        <!-- Video Container -->
        <div class="relative overflow-hidden shadow-2xl" data-aos="zoom-in">
            <!-- Video Thumbnail with Play Button (for placeholder) -->
            <div id="video-placeholder" class="aspect-video bg-gradient-to-br from-brand-700 to-brand-600 flex items-center justify-center cursor-pointer group">
                <!-- Decorative Elements -->
                <div class="absolute inset-0 opacity-20">
                    <svg class="w-full h-full" viewBox="0 0 100 100" fill="none">
                        <defs>
                            <pattern id="video-pattern" width="20" height="20" patternUnits="userSpaceOnUse">
                                <circle cx="10" cy="10" r="1.5" fill="white" opacity="0.3"/>
                            </pattern>
                        </defs>
                        <rect width="100" height="100" fill="url(#video-pattern)" />
                    </svg>
                </div>
                
                <!-- Play Button -->
                <div class="relative z-10 flex flex-col items-center">
                    <button id="play-video-btn" class="w-24 h-24 bg-white flex items-center justify-center shadow-2xl group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-brand-600 ml-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </button>
                    <p class="mt-6 text-white text-lg font-medium">Tonton Video Kami</p>
                    <p class="mt-2 text-brand-200 text-sm">Durasi: 2:30 menit</p>
                </div>
                
                <!-- Corner Decorations -->
                <div class="absolute top-4 left-4">
                    <svg class="w-8 h-8 text-white/20" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
            </div>
            
            <!-- YouTube Embed (hidden by default) -->
            <div id="video-embed" class="aspect-video hidden">
                <!-- Replace with actual YouTube video ID -->
                <iframe 
                    id="youtube-player"
                    class="w-full h-full"
                    src=""
                    data-src="https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1"
                    title="Video Profil Muji Jaya"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
        
        <!-- Video Stats -->
        <div class="mt-8 flex flex-wrap justify-center gap-8" data-aos="fade-up" data-aos-delay="100">
            <div class="flex items-center gap-3 text-gray-600">
                <svg class="w-5 h-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <span>Proses Produksi</span>
            </div>
            <div class="flex items-center gap-3 text-gray-600">
                <svg class="w-5 h-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
                <span>Tips Perawatan</span>
            </div>
            <div class="flex items-center gap-3 text-gray-600">
                <svg class="w-5 h-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Behind The Scene</span>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Video Player
    const playBtn = document.getElementById('play-video-btn');
    const placeholder = document.getElementById('video-placeholder');
    const embedContainer = document.getElementById('video-embed');
    const youtubePlayer = document.getElementById('youtube-player');
    
    if (playBtn) {
        placeholder.addEventListener('click', () => {
            placeholder.classList.add('hidden');
            embedContainer.classList.remove('hidden');
            youtubePlayer.src = youtubePlayer.dataset.src;
        });
    }
</script>
@endpush

<!-- Location Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-aos="fade-up">
            <span class="text-gray-500 font-semibold text-sm uppercase tracking-wider">Lokasi Kami</span>
            <h2 class="mt-2 text-3xl md:text-4xl font-heading font-bold text-gray-900">Kunjungi Workshop Kami</h2>
            <p class="mt-4 text-gray-600 max-w-2xl mx-auto">{{ config('mujijaya.contact.full_address') }}</p>
        </div>
        
        <!-- Map Placeholder -->
        <div class="bg-white overflow-hidden shadow-lg border border-gray-100" data-aos="zoom-in">
            <div class="aspect-[21/9] bg-gray-100 flex items-center justify-center">
                <div class="text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <p class="text-gray-500 font-medium">Google Maps</p>
                    <p class="text-sm text-gray-400 mt-1">{{ config('mujijaya.contact.address') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-brand-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="zoom-in">
        <h2 class="text-3xl md:text-4xl font-heading font-bold text-white mb-4">
            Tertarik dengan Produk Kami?
        </h2>
        <p class="text-gray-400 text-lg mb-10 max-w-2xl mx-auto">
            Jangan ragu untuk menghubungi kami. Kami siap membantu Anda menemukan produk yang tepat untuk burung kesayangan.
        </p>
        
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('products.index') }}" 
               class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-white text-brand-600 font-bold text-lg hover:bg-gray-100 transition-all">
                Lihat Produk
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
            <a href="{{ route('contact.index') }}" 
               class="inline-flex items-center justify-center gap-2 px-8 py-4 border-2 border-white text-white font-bold text-lg hover:bg-white hover:text-brand-600 transition-all">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>
@endsection
