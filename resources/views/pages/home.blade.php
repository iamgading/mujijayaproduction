@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section - Full Screen -->
<!-- Hero Section - Full Screen -->
<section class="relative min-h-screen bg-[#F3F2EC] overflow-hidden flex items-center">
    <!-- Floating Decorative Elements -->
    
    <!-- Bird Cage Icon - Top Left -->
    <div class="absolute top-32 left-16 opacity-70" data-aos="fade-down" data-aos-delay="400">
        <svg class="w-12 h-12 text-brand-500" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2">
            <!-- Cage Top -->
            <path d="M20 20 L32 8 L44 20" stroke-linecap="round"/>
            <!-- Cage Body -->
            <path d="M20 20 L20 50 Q32 58 44 50 L44 20"/>
            <!-- Bars -->
            <line x1="26" y1="20" x2="26" y2="50"/>
            <line x1="32" y1="8" x2="32" y2="54"/>
            <line x1="38" y1="20" x2="38" y2="50"/>
            <!-- Horizontal Lines -->
            <line x1="20" y1="32" x2="44" y2="32"/>
            <line x1="20" y1="44" x2="44" y2="44"/>
        </svg>
    </div>
    
    <!-- Dots Pattern - Top Center -->
    <div class="absolute top-28 left-1/2 transform -translate-x-1/2" data-aos="fade-down" data-aos-delay="500">
        <div class="grid grid-cols-5 gap-2">
            @for($i = 0; $i < 25; $i++)
            <div class="w-1.5 h-1.5 {{ $i % 3 === 0 ? 'bg-brand-600' : 'bg-brand-300' }}"></div>
            @endfor
        </div>
    </div>
    
    <!-- Small Circle - Top Center Right -->
    <div class="absolute top-24 right-1/3 opacity-60" data-aos="fade-down" data-aos-delay="300">
        <div class="w-4 h-4 border-2 border-brand-500"></div>
    </div>
    
    <!-- Perch/Tangkringan Icon - Center Right Floating -->
    <div class="absolute top-1/3 right-1/3 opacity-80" data-aos="fade-left" data-aos-delay="600">
        <svg class="w-10 h-10 text-brand-600" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2">
            <!-- Perch Base -->
            <rect x="8" y="32" width="32" height="4" rx="2"/>
            <!-- Perch Pole -->
            <line x1="24" y1="12" x2="24" y2="32"/>
            <!-- Top Perch -->
            <rect x="12" y="8" width="24" height="4" rx="2"/>
            <!-- Check Mark -->
            <path d="M30 18 L34 22 L42 14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    
    <!-- Light Bulb/Idea Icon - Top Right -->
    <div class="absolute top-28 right-24 opacity-90" data-aos="fade-down" data-aos-delay="400">
        <svg class="w-14 h-14 text-brand-600" viewBox="0 0 48 48" fill="none">
            <!-- Rays -->
            <line x1="24" y1="4" x2="24" y2="10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <line x1="38" y1="10" x2="34" y2="14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <line x1="42" y1="24" x2="36" y2="24" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <line x1="10" y1="10" x2="14" y2="14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <line x1="6" y1="24" x2="12" y2="24" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <!-- Bulb -->
            <circle cx="24" cy="24" r="10" stroke="currentColor" stroke-width="2" fill="none"/>
            <path d="M20 34 L28 34 L28 38 L20 38 Z" stroke="currentColor" stroke-width="2" fill="none"/>
        </svg>
    </div>
    
    <!-- Decorative Stripes - Bottom Left -->
    <div class="absolute bottom-16 left-8" data-aos="fade-up" data-aos-delay="500">
        <svg class="w-24 h-24 text-brand-500" viewBox="0 0 80 80" fill="currentColor" opacity="0.6">
            <path d="M0 80 C0 60, 20 40, 40 40 C60 40, 80 60, 80 80 L60 80 C60 70, 50 60, 40 60 C30 60, 20 70, 20 80 Z"/>
            <path d="M10 80 C10 65, 25 50, 40 50 C55 50, 70 65, 70 80 L55 80 C55 72, 48 65, 40 65 C32 65, 25 72, 25 80 Z"/>
            <path d="M20 80 C20 70, 30 60, 40 60 C50 60, 60 70, 60 80 L50 80 C50 75, 45 70, 40 70 C35 70, 30 75, 30 80 Z"/>
        </svg>
    </div>
    
    <!-- Main Content Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left Side - Text Content -->
            <div class="relative z-10 py-20 lg:py-0">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-heading font-extrabold text-gray-900 leading-tight mb-6">
                    <span data-aos="fade-up" data-aos-delay="100">Produsen Aksesoris Burung</span>
                    <br>
                    <span data-aos="fade-up" data-aos-delay="200" class="text-brand-600">Berkualitas</span>
                    <span data-aos="fade-up" data-aos-delay="250"> Terpercaya</span>
                    <br>
                    <span data-aos="fade-up" data-aos-delay="300">Dan Tepat Waktu</span>
                </h1>
                
                <p class="text-lg text-gray-600 mb-8 max-w-lg leading-relaxed" data-aos="fade-up" data-aos-delay="400">
                    Kami menyediakan sangkar burung premium, tangkringan presisi, dan aksesoris kustom untuk performa juara burung kesayangan Anda.
                </p>
                
                <div class="flex flex-wrap gap-4" data-aos="fade-up" data-aos-delay="500">
                    <a href="{{ route('products.index') }}" class="px-8 py-4 bg-brand-600 text-white font-bold hover:bg-brand-600 transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                        Belanja Sekarang
                    </a>
                    <a href="{{ route('about') }}" class="px-8 py-4 bg-white text-brand-600 border-2 border-brand-600 font-bold hover:bg-gray-50 transition-all">
                        Tentang Kami
                    </a>
                </div>
            </div>
            
            <!-- Right Side - Product Illustration -->
            <div class="relative" data-aos="fade-left" data-aos-delay="400">
                <!-- Isometric Product Display Grid - Bird Cages & Accessories -->
                <div class="relative w-full aspect-square max-w-lg mx-auto">
                    
                    <!-- Main Large Cage -->
                    <div class="absolute right-10 bottom-10 transform rotate-6">
                        <svg class="w-44 h-52" viewBox="0 0 120 140" fill="none">
                            <!-- Shadow -->
                            <ellipse cx="60" cy="135" rx="45" ry="8" fill="#e5e7eb"/>
                            <!-- Cage Base -->
                            <rect x="20" y="100" width="80" height="20" rx="4" fill="#d4a574" stroke="#a67c52" stroke-width="2"/>
                            <!-- Cage Body -->
                            <path d="M25 100 L25 40 Q60 20 95 40 L95 100" stroke="#1f2937" stroke-width="2.5" fill="white"/>
                            <!-- Cage Top -->
                            <path d="M25 40 L60 15 L95 40" stroke="#1f2937" stroke-width="2.5" fill="none"/>
                            <!-- Loop on top -->
                            <circle cx="60" cy="12" r="6" stroke="#1f2937" stroke-width="2" fill="none"/>
                            <!-- Vertical Bars -->
                            <line x1="35" y1="40" x2="35" y2="100" stroke="#1f2937" stroke-width="1.5"/>
                            <line x1="48" y1="32" x2="48" y2="100" stroke="#1f2937" stroke-width="1.5"/>
                            <line x1="60" y1="28" x2="60" y2="100" stroke="#1f2937" stroke-width="1.5"/>
                            <line x1="72" y1="32" x2="72" y2="100" stroke="#1f2937" stroke-width="1.5"/>
                            <line x1="85" y1="40" x2="85" y2="100" stroke="#1f2937" stroke-width="1.5"/>
                            <!-- Horizontal Bars -->
                            <line x1="25" y1="55" x2="95" y2="55" stroke="#1f2937" stroke-width="1.5"/>
                            <line x1="25" y1="75" x2="95" y2="75" stroke="#1f2937" stroke-width="1.5"/>
                            <!-- Door -->
                            <rect x="42" y="78" width="20" height="22" rx="2" fill="#fafafa" stroke="#1f2937" stroke-width="1.5"/>
                            <circle cx="58" cy="89" r="2" fill="#1f2937"/>
                            <!-- Perch inside -->
                            <line x1="30" y1="65" x2="90" y2="65" stroke="#a67c52" stroke-width="3" stroke-linecap="round"/>
                            <!-- Bird silhouette -->
                            <ellipse cx="55" cy="62" rx="6" ry="4" fill="#374151"/>
                            <circle cx="58" cy="59" r="3" fill="#374151"/>
                        </svg>
                    </div>
                    
                    <!-- Medium Cage - Left -->
                    <div class="absolute left-5 bottom-20 transform -rotate-6">
                        <svg class="w-32 h-40" viewBox="0 0 100 120" fill="none">
                            <!-- Shadow -->
                            <ellipse cx="50" cy="115" rx="35" ry="6" fill="#e5e7eb"/>
                            <!-- Cage Base -->
                            <rect x="15" y="85" width="70" height="16" rx="3" fill="#d4a574" stroke="#a67c52" stroke-width="2"/>
                            <!-- Cage Body -->
                            <path d="M20 85 L20 35 Q50 18 80 35 L80 85" stroke="#1f2937" stroke-width="2" fill="white"/>
                            <!-- Cage Top -->
                            <path d="M20 35 L50 12 L80 35" stroke="#1f2937" stroke-width="2" fill="none"/>
                            <!-- Bars -->
                            <line x1="32" y1="35" x2="32" y2="85" stroke="#1f2937" stroke-width="1.2"/>
                            <line x1="50" y1="22" x2="50" y2="85" stroke="#1f2937" stroke-width="1.2"/>
                            <line x1="68" y1="35" x2="68" y2="85" stroke="#1f2937" stroke-width="1.2"/>
                            <line x1="20" y1="50" x2="80" y2="50" stroke="#1f2937" stroke-width="1.2"/>
                            <line x1="20" y1="68" x2="80" y2="68" stroke="#1f2937" stroke-width="1.2"/>
                            <!-- Perch -->
                            <line x1="25" y1="58" x2="75" y2="58" stroke="#a67c52" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                    </div>
                    
                    <!-- Small Cage - Top Right -->
                    <div class="absolute right-0 top-20">
                        <svg class="w-24 h-28" viewBox="0 0 80 95" fill="none">
                            <!-- Shadow -->
                            <ellipse cx="40" cy="90" rx="28" ry="5" fill="#e5e7eb"/>
                            <!-- Cage Base -->
                            <rect x="12" y="68" width="56" height="12" rx="2" fill="#d4a574" stroke="#a67c52" stroke-width="1.5"/>
                            <!-- Cage Body -->
                            <path d="M16 68 L16 30 Q40 15 64 30 L64 68" stroke="#1f2937" stroke-width="1.8" fill="white"/>
                            <!-- Cage Top -->
                            <path d="M16 30 L40 10 L64 30" stroke="#1f2937" stroke-width="1.8" fill="none"/>
                            <!-- Bars -->
                            <line x1="28" y1="30" x2="28" y2="68" stroke="#1f2937" stroke-width="1"/>
                            <line x1="40" y1="18" x2="40" y2="68" stroke="#1f2937" stroke-width="1"/>
                            <line x1="52" y1="30" x2="52" y2="68" stroke="#1f2937" stroke-width="1"/>
                            <line x1="16" y1="42" x2="64" y2="42" stroke="#1f2937" stroke-width="1"/>
                            <line x1="16" y1="55" x2="64" y2="55" stroke="#1f2937" stroke-width="1"/>
                        </svg>
                    </div>
                    
                    <!-- Tangkringan / Perch Stand -->
                    <div class="absolute left-1/3 top-10">
                        <svg class="w-20 h-24" viewBox="0 0 60 70" fill="none">
                            <!-- Base -->
                            <ellipse cx="30" cy="65" rx="20" ry="5" fill="#d4a574" stroke="#a67c52" stroke-width="1.5"/>
                            <!-- Pole -->
                            <rect x="27" y="20" width="6" height="45" fill="#a67c52"/>
                            <!-- Top Perch -->
                            <rect x="10" y="15" width="40" height="6" rx="3" fill="#d4a574" stroke="#a67c52" stroke-width="1.5"/>
                            <!-- Middle Perch -->
                            <rect x="15" y="35" width="30" height="5" rx="2.5" fill="#d4a574" stroke="#a67c52" stroke-width="1"/>
                        </svg>
                    </div>
                    
                    <!-- Cover Kandang / Cage Cover -->
                    <div class="absolute right-1/4 top-5">
                        <svg class="w-16 h-20" viewBox="0 0 50 60" fill="none">
                            <!-- Folded Cover -->
                            <path d="M10 10 L40 10 L45 55 L5 55 Z" fill="#1f2937" stroke="#111827" stroke-width="1.5"/>
                            <path d="M10 10 L25 5 L40 10" fill="#374151" stroke="#111827" stroke-width="1"/>
                            <!-- Fold lines -->
                            <line x1="15" y1="15" x2="12" y2="50" stroke="#4b5563" stroke-width="0.8"/>
                            <line x1="25" y1="12" x2="25" y2="52" stroke="#4b5563" stroke-width="0.8"/>
                            <line x1="35" y1="15" x2="38" y2="50" stroke="#4b5563" stroke-width="0.8"/>
                        </svg>
                    </div>
                    
                    <!-- Feed Cup / Cepuk -->
                    <div class="absolute bottom-32 left-1/2">
                        <svg class="w-12 h-10" viewBox="0 0 40 32" fill="none">
                            <!-- Cup -->
                            <path d="M5 8 L8 28 L32 28 L35 8 Z" fill="white" stroke="#1f2937" stroke-width="1.5"/>
                            <!-- Rim -->
                            <ellipse cx="20" cy="8" rx="15" ry="4" fill="#f3f4f6" stroke="#1f2937" stroke-width="1.5"/>
                            <!-- Seeds inside -->
                            <ellipse cx="20" cy="18" rx="10" ry="3" fill="#d4a574"/>
                        </svg>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Jenis Produk Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-gray-900">Jenis Produk</h2>
            <div class="mt-4 w-20 h-1 bg-brand-600 mx-auto"></div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($categories as $index => $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
               class="group bg-[#F3F2EC] overflow-hidden border border-gray-200 hover:border-brand-600 transition-all duration-300 card-hover"
               data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                <!-- Image Placeholder -->
                <div class="aspect-[4/3] bg-gray-100 flex items-center justify-center">
                    <svg class="w-16 h-16 text-gray-300 group-hover:text-brand-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                
                <!-- Content -->
                <div class="p-5">
                    <h3 class="font-heading font-semibold text-lg text-gray-900 group-hover:text-brand-600 transition-colors">
                        {{ $category->name }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">{{ $category->products_count }} produk tersedia</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-20 bg-[#F3F2EC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <!-- Image Side -->
            <div class="relative" data-aos="fade-right">
                <div class="aspect-[4/3] bg-gray-100 overflow-hidden border border-gray-200 shadow-sm">
                    <div class="w-full h-full flex items-center justify-center">
                        <div class="text-center">
                            <svg class="w-20 h-20 mx-auto text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <p class="mt-4 text-gray-400 font-medium">Foto Workshop</p>
                        </div>
                    </div>
                </div>
                
                <!-- Stats Badge -->
                <div class="absolute -bottom-4 -right-4 lg:-bottom-6 lg:-right-6 bg-brand-600 text-white px-6 py-4 shadow-xl" data-aos="zoom-in" data-aos-delay="300">
                    <div class="text-center">
                        <span class="block text-2xl font-heading font-bold">5+</span>
                        <span class="text-xs text-brand-200">Tahun Pengalaman</span>
                    </div>
                </div>
            </div>
            
            <!-- Text Side -->
            <div data-aos="fade-left">
                <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Tentang Kami</span>
                <h2 class="mt-3 text-2xl md:text-3xl font-heading font-bold text-gray-900 leading-tight">
                    Produsen Aksesoris Burung Berkualitas, Terpercaya, Pengiriman Tepat Waktu
                </h2>
                
                <div class="mt-6 space-y-4 text-gray-600 leading-relaxed text-sm md:text-base">
                    <p>
                        <strong class="text-gray-900">{{ config('mujijaya.name') }}</strong> berdiri sebagai produsen dengan fokus di bidang aksesoris burung. Beralamat di <strong class="text-gray-900">{{ config('mujijaya.contact.address') }}</strong>.
                    </p>
                    <p>
                        Kami menawarkan kerja sama dalam pembuatan berbagai aksesoris burung untuk kebutuhan Anda. {{ config('mujijaya.name') }} telah dipercaya oleh banyak pecinta burung dan toko-toko di wilayah Jawa Tengah, Jawa Timur, Jawa Barat, dan Yogyakarta.
                    </p>
                </div>
                
                <a href="{{ route('about') }}" 
                   class="mt-8 inline-flex items-center gap-2 text-brand-600 font-semibold hover:text-brand-800 transition-colors">
                    Lihat Selengkapnya
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
@if($featuredProducts->count() > 0)
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end gap-4 mb-12" data-aos="fade-up">
            <div>
                <span class="text-brand-600 font-semibold text-sm uppercase tracking-wider">Koleksi Terbaik</span>
                <h2 class="mt-2 text-3xl md:text-4xl font-heading font-bold text-gray-900">Produk Unggulan</h2>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-brand-600 font-semibold hover:text-brand-800 transition-colors">
                Lihat Semua
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredProducts->take(3) as $index => $product)
                <div data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                    @include('components.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Order Steps Section -->
<section class="py-20 bg-brand-600 text-white relative overflow-hidden">
    <!-- Decorative Pattern -->
    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 30px 30px;"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-brand-200 font-semibold text-sm uppercase tracking-wider">Proses Pemesanan</span>
            <h2 class="mt-2 text-3xl md:text-4xl font-heading font-bold text-white">Cara Order</h2>
        </div>
        
        <!-- Timeline -->
        <div class="relative">
            <!-- Connection Line -->
            <div class="hidden md:block absolute top-12 left-0 right-0 h-0.5 bg-white/20"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 md:gap-4">
                <!-- Step 1 -->
                <div class="relative flex flex-col items-center text-center group" data-aos="fade-up" data-aos-delay="100">
                    <div class="relative z-10 w-24 h-24 bg-brand-700 border-2 border-brand-400 group-hover:bg-white group-hover:border-white transition-all duration-300 flex flex-col items-center justify-center shadow-lg transform group-hover:-translate-y-2">
                        <span class="absolute -top-3 -right-3 w-8 h-8 bg-brand-500 text-white border-2 border-brand-700 flex items-center justify-center text-sm font-bold shadow-md">1</span>
                        <svg class="w-10 h-10 text-white group-hover:text-brand-800 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-heading font-bold text-white">Chat WhatsApp</h3>
                    <p class="mt-2 text-brand-200 text-sm max-w-[180px]">Hubungi kami via WhatsApp untuk diskusi produk</p>
                </div>
                
                <!-- Step 2 -->
                <div class="relative flex flex-col items-center text-center group" data-aos="fade-up" data-aos-delay="200">
                    <div class="relative z-10 w-24 h-24 bg-brand-700 border-2 border-brand-400 group-hover:bg-white group-hover:border-white transition-all duration-300 flex flex-col items-center justify-center shadow-lg transform group-hover:-translate-y-2">
                        <span class="absolute -top-3 -right-3 w-8 h-8 bg-brand-500 text-white border-2 border-brand-700 flex items-center justify-center text-sm font-bold shadow-md">2</span>
                        <svg class="w-10 h-10 text-white group-hover:text-brand-800 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-heading font-bold text-white">Konfirmasi Order</h3>
                    <p class="mt-2 text-brand-200 text-sm max-w-[180px]">Tentukan jenis, jumlah, dan detail pesanan</p>
                </div>
                
                <!-- Step 3 -->
                <div class="relative flex flex-col items-center text-center group" data-aos="fade-up" data-aos-delay="300">
                    <div class="relative z-10 w-24 h-24 bg-brand-700 border-2 border-brand-400 group-hover:bg-white group-hover:border-white transition-all duration-300 flex flex-col items-center justify-center shadow-lg transform group-hover:-translate-y-2">
                        <span class="absolute -top-3 -right-3 w-8 h-8 bg-brand-500 text-white border-2 border-brand-700 flex items-center justify-center text-sm font-bold shadow-md">3</span>
                        <svg class="w-10 h-10 text-white group-hover:text-brand-800 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-heading font-bold text-white">Proses Produksi</h3>
                    <p class="mt-2 text-brand-200 text-sm max-w-[180px]">Kami produksi dengan teliti dan berkualitas</p>
                </div>
                
                <!-- Step 4 -->
                <div class="relative flex flex-col items-center text-center group" data-aos="fade-up" data-aos-delay="400">
                    <div class="relative z-10 w-24 h-24 bg-brand-700 border-2 border-brand-400 group-hover:bg-white group-hover:border-white transition-all duration-300 flex flex-col items-center justify-center shadow-lg transform group-hover:-translate-y-2">
                        <span class="absolute -top-3 -right-3 w-8 h-8 bg-brand-500 text-white border-2 border-brand-700 flex items-center justify-center text-sm font-bold shadow-md">4</span>
                        <svg class="w-10 h-10 text-white group-hover:text-brand-800 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                        </svg>
                    </div>
                    <h3 class="mt-6 text-lg font-heading font-bold text-white">Pengiriman</h3>
                    <p class="mt-2 text-brand-200 text-sm max-w-[180px]">Barang dikirim dengan packing aman</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-20 bg-[#F3F2EC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Title (Standardized Green) -->
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-heading font-bold text-gray-900">Kenapa Memilih Kami?</h2>
            <!-- Changed separator line to brand-600 to match footer -->
            <div class="mt-4 w-24 h-1 bg-brand-600 mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="flex flex-col items-center text-center bg-gray-50 p-8 transition-all hover:shadow-lg" data-aos="fade-up" data-aos-delay="100">
                <!-- Icon: Simple Black as per reference -->
                <div class="mb-6 scale-110">
                    <svg class="w-12 h-12 text-gray-900" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" stroke="none"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 font-heading">Produk Berkualitas & Tahan Lama</h3>
                <p class="text-gray-600 leading-relaxed text-sm font-body">Setiap produk dibuat dari bahan pilihan yang kuat dan awet, seperti tangkringan kayu berkualitas serta cover kandang tahan cuaca.</p>
            </div>

            <!-- Feature 2 -->
            <div class="flex flex-col items-center text-center bg-gray-50 p-8 transition-all hover:shadow-lg" data-aos="fade-up" data-aos-delay="200">
                <div class="mb-6 scale-110">
                    <svg class="w-12 h-12 text-gray-900" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 font-heading">Harga Terjangkau & Kompetitif</h3>
                <p class="text-gray-600 leading-relaxed text-sm font-body">Menawarkan produk berkualitas dengan harga yang ramah di kantong, cocok untuk penghobi burung, komunitas, hingga reseller.</p>
            </div>

            <!-- Feature 3 -->
            <div class="flex flex-col items-center text-center bg-gray-50 p-8 transition-all hover:shadow-lg" data-aos="fade-up" data-aos-delay="300">
                <div class="mb-6 scale-110">
                    <svg class="w-12 h-12 text-gray-900" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 font-heading">Desain Custom & Beragam</h3>
                <p class="text-gray-600 leading-relaxed text-sm font-body">Menyediakan berbagai desain menarik untuk aksesoris burung, kaos komunitas, dan cover kandang yang bisa disesuaikan.</p>
            </div>

            <!-- Feature 4 -->
            <div class="flex flex-col items-center text-center bg-gray-50 p-8 transition-all hover:shadow-lg" data-aos="fade-up" data-aos-delay="400">
                <div class="mb-6 scale-110">
                    <svg class="w-12 h-12 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 font-heading">Melayani Grosir & Eceran</h3>
                <p class="text-gray-600 leading-relaxed text-sm font-body">Bisa membeli satuan atau dalam jumlah besar dengan harga khusus untuk toko burung, komunitas, atau event perlombaan.</p>
            </div>

            <!-- Feature 5 -->
            <div class="flex flex-col items-center text-center bg-gray-50 p-8 transition-all hover:shadow-lg" data-aos="fade-up" data-aos-delay="500">
                <div class="mb-6 scale-110">
                    <svg class="w-12 h-12 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 font-heading">Pengiriman Cepat & Aman</h3>
                <p class="text-gray-600 leading-relaxed text-sm font-body">Melayani pengiriman ke seluruh Indonesia dengan packing yang rapi dan aman agar produk sampai dalam kondisi terbaik.</p>
            </div>

            <!-- Feature 6 -->
            <div class="flex flex-col items-center text-center bg-gray-50 p-8 transition-all hover:shadow-lg" data-aos="fade-up" data-aos-delay="600">
                <div class="mb-6 scale-110">
                    <svg class="w-12 h-12 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3 font-heading">Pelayanan Ramah & Responsif</h3>
                <p class="text-gray-600 leading-relaxed text-sm font-body">Tim kami siap membantu dan memberikan rekomendasi terbaik sesuai kebutuhan pelanggan.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-[#F3F2EC] border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12 flex flex-col md:flex-row md:items-end md:justify-between gap-6" data-aos="fade-up">
            <div>
                <span class="text-brand-600 font-bold text-sm uppercase tracking-wider">Testimoni</span>
                <h2 class="mt-2 text-3xl md:text-4xl font-heading font-bold text-gray-900">Kata Mereka Tentang Kami</h2>
            </div>
            <div class="flex gap-2">
                <button id="testi-prev" class="w-12 h-12 border border-gray-200 flex items-center justify-center hover:bg-brand-600 hover:text-white hover:border-brand-600 transition-all">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button id="testi-next" class="w-12 h-12 border border-gray-200 flex items-center justify-center hover:bg-brand-600 hover:text-white hover:border-brand-600 transition-all">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Clean Slider -->
        <div class="overflow-hidden" data-aos="fade-up">
            <div id="testi-track" class="flex gap-6 transition-transform duration-500 ease-out">
                @php
                $testimonials = [
                    ['name' => 'Budi "Gacor"', 'role' => 'Kicau Mania Smg', 'text' => 'Gokil sih tangkringannya! Burung gue jadi anteng, ga licin. Auto juara latber kemarin! 😎'],
                    ['name' => 'Mas Tio', 'role' => 'Juragan Lovebird', 'text' => 'Cover kandangnya kece badai. Bahannya adem, burung ga kepanasan pas dijemur tipis-tipis.'],
                    ['name' => 'Bang Jago', 'role' => 'Pemain Murai', 'text' => 'Udah langganan lama, rapi banget garapannya. Muji Jaya emang ga ada obat! 🔥'],
                    ['name' => 'Rian Kacer', 'role' => 'Komunitas Kacer', 'text' => 'Respon admin gercep, pengiriman sat set. Barang sampe dengan aman sentosa.'],
                    ['name' => 'Pak De Slamet', 'role' => 'Penghobi Lawas', 'text' => 'Mantap surantap. Kayu jatinya beneran tua, kokoh banget buat burung gede.'],
                    ['name' => 'Dani Ciblek', 'role' => 'Masteran Jogja', 'text' => 'Kecil-kecil cabe rawit, aksesoris kecilnya detail banget. Suka sama finishingnya!'],
                    ['name' => 'Om Hary', 'role' => 'Breeder Kenari', 'text' => 'Buat breeding cocok banget nih tangkringannya. Burung nyaman, produksi lancar jaya.'],
                    ['name' => 'Mbak Yuni', 'role' => 'Kicau Maniawati', 'text' => 'Jarang-jarang nemu produsen yang ramah gini. Konsultasi diladenin sampe paham. ❤️'],
                    ['name' => 'Sultan Anis', 'role' => 'Kolektor Merah', 'text' => 'Mewah banget look-nya. Dipake kontes nasional ga malu-maluin. Keren parah! ✨'],
                    ['name' => 'Cak Imin', 'role' => 'Bakul Sangkar', 'text' => 'Stok buat toko selalu ambil di sini. Harga bersahabat, kualitas pejabat.'],
                    ['name' => 'Rio "Speed"', 'role' => 'Gantangan Solo', 'text' => 'Pengiriman cepet banget woi! Pesen pagi, besok udah sampe. Salut sama pelayanannya.'],
                    ['name' => 'Doni Cucak', 'role' => 'Team Hore', 'text' => 'Finishing halusnya kebangetan. Burung jadi betah, gacor terus seharian.'],
                    ['name' => 'Eko Branjangan', 'role' => 'Komunitas B.M.', 'text' => 'Tangkringan batu apung-nya juara! Kuku burung jadi rapi, ga perlu potong rutin.'],
                ];
                @endphp
                
                @foreach($testimonials as $t)
                <div class="min-w-[300px] md:min-w-[400px] bg-gray-50 border border-gray-100 p-8 hover:border-brand-200 transition-colors">
                    <div class="flex items-center gap-1 mb-4">
                        @for($i=0; $i<5; $i++) <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> @endfor
                    </div>
                    <p class="text-gray-600 text-[15px] leading-relaxed mb-6">"{{ $t['text'] }}"</p>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-brand-100 flex items-center justify-center font-bold text-brand-600 text-sm">
                            {{ substr($t['name'], 0, 1) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-sm">{{ $t['name'] }}</h4>
                            <span class="text-xs text-gray-500">{{ $t['role'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-brand-600 font-bold text-sm uppercase tracking-wider">FAQ</span>
            <h2 class="mt-2 text-3xl md:text-4xl font-heading font-bold text-gray-900">Pertanyaan Populer</h2>
        </div>
        
        <div class="space-y-4" data-aos="fade-up" data-aos-delay="100">
            @if(isset($faqs))
                @foreach($faqs as $index => $faq)
                <div class="bg-[#F3F2EC] border border-gray-100 overflow-hidden hover:border-brand-200 transition-colors">
                    <button class="faq-toggle w-full px-6 py-5 flex items-center justify-between text-left focus:outline-none">
                        <span class="font-bold text-gray-900 pr-8">{{ $faq['question'] }}</span>
                        <span class="icon transition-transform duration-300">
                            <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-content hidden px-6 pb-6 pt-0">
                        <p class="text-gray-600 leading-relaxed">{{ $faq['answer'] }}</p>
                    </div>
                </div>
                @endforeach
            @endif
            
            <div class="text-center mt-8">
                <a href="{{ route('faq') }}" class="text-brand-600 font-semibold hover:text-brand-600 hover:underline">Lihat Lebih Banyak Pertanyaan &rarr;</a>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Testimonial Cleaner Slider
    const track = document.getElementById('testi-track');
    const prevBtn = document.getElementById('testi-prev');
    const nextBtn = document.getElementById('testi-next');
    const cards = track ? track.querySelectorAll('div') : []; // Select default divs in track
    const cardWidth = 400 + 24; // Width + gap
    
    if (track) {
        let scrollPos = 0;
        
        nextBtn.addEventListener('click', () => {
             const maxScroll = track.scrollWidth - track.clientWidth;
             scrollPos = Math.min(scrollPos + cardWidth, maxScroll);
             track.style.transform = `translateX(-${scrollPos}px)`;
        });
        
        prevBtn.addEventListener('click', () => {
             scrollPos = Math.max(scrollPos - cardWidth, 0);
             track.style.transform = `translateX(-${scrollPos}px)`;
        });
    }

    // FAQ Accordion
    const faqs = document.querySelectorAll('.faq-toggle');
    faqs.forEach(faq => {
        faq.addEventListener('click', () => {
            const content = faq.nextElementSibling;
            const icon = faq.querySelector('.icon');
            
            // Toggle current
            const isHidden = content.classList.contains('hidden');
            
            // Close all others
            document.querySelectorAll('.faq-content').forEach(c => c.classList.add('hidden'));
            document.querySelectorAll('.faq-toggle .icon').forEach(i => i.style.transform = 'rotate(0deg)');
            
            if (isHidden) {
                content.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            }
        });
    });
</script>
@endpush

<!-- CTA Section -->
<section class="py-20 bg-[#F3F2EC] border-t border-gray-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <h2 class="text-3xl md:text-4xl font-heading font-bold text-brand-600 mb-4">
            Tertarik dengan Produk Kami?
        </h2>
        <p class="text-gray-600 text-lg mb-10 max-w-2xl mx-auto">
            Konsultasikan kebutuhan aksesoris burung Anda dengan kami. Kami siap membantu Anda mendapatkan produk terbaik untuk burung kesayangan.
        </p>
        
        @php
            $whatsappNumber = config('mujijaya.contact.whatsapp');
            $message = urlencode('Halo ' . config('mujijaya.name') . ', saya ingin bertanya tentang pemesanan produk custom.');
            $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$message}";
        @endphp
        
        <a href="{{ $whatsappLink }}" 
           target="_blank"
           rel="noopener"
           class="inline-flex items-center gap-3 px-10 py-5 bg-brand-600 text-white font-bold text-lg hover:bg-brand-600 transition-all shadow-xl hover:shadow-2xl hover:-translate-y-1">
            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            Hubungi Kami Sekarang
        </a>
    </div>
</section>
@endsection
