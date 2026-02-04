@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="min-h-[85vh] bg-white relative overflow-hidden font-sans flex flex-col justify-center items-center pt-24">
    {{-- Background Pattern --}}
    <div class="absolute inset-0 opacity-[0.02]" style="background-image: radial-gradient(#0C2C55 1px, transparent 1px); background-size: 24px 24px;"></div>
    
    {{-- Large Watermark Text (Subtle Background) --}}
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none select-none overflow-hidden opacity-[0.03]">
        <span class="text-[25vw] font-black text-[#0C2C55] tracking-tighter whitespace-nowrap blur-sm transform scale-105" style="font-family: 'Inter', sans-serif;">
            MUJI JAYA
        </span>
    </div>

    {{-- Main Content --}}
    <div class="relative z-10 w-full max-w-[1200px] mx-auto px-6 flex flex-col items-center">
        
        {{-- Text Content Wrapper --}}
        <div class="w-full max-w-xl text-center mb-16">
            {{-- Badge --}}
            <div class="mb-6" data-aos="fade-down">
                <span class="inline-block px-4 py-1.5 bg-white border border-[#0C2C55] text-[#0C2C55] text-[10px] md:text-xs font-bold tracking-widest uppercase rounded shadow-sm">
                    #1 Aksesoris Burung Terpercaya
                </span>
            </div>
            
            {{-- Brand Name (Typography Match) --}}
            <div class="mb-6 space-y-2" data-aos="fade-up" data-aos-delay="100">
                <h1 class="text-6xl md:text-7xl font-black text-[#0C2C55] leading-none tracking-tight font-sans">
                    MUJI JAYA
                </h1>
                <h2 class="text-5xl md:text-6xl font-black text-transparent leading-none tracking-tight font-sans" style="-webkit-text-stroke: 1.5px #0C2C55;">
                    PRODUCTION
                </h2>
            </div>
            
            {{-- Description --}}
            <div class="mb-8 max-w-sm mx-auto" data-aos="fade-up" data-aos-delay="200">
                <p class="text-gray-500 text-sm md:text-base leading-relaxed font-sans">
                    Menyediakan kebutuhan aksesoris burung berkualitas dengan pengerjaan presisi untuk kepuasan penghobi.
                </p>
            </div>
            
            {{-- CTA Buttons - Compact & Flattened Style --}}
            <div class="flex flex-col gap-3 max-w-sm mx-auto w-full" data-aos="fade-up" data-aos-delay="300">
                {{-- Secondary Button (Navy) - Tentang Kami --}}
                <a href="{{ route('about') }}"
                   class="w-full inline-flex items-center justify-center px-6 py-3 bg-[#0C2C55] text-white font-bold text-sm uppercase tracking-wide rounded-lg hover:bg-[#0a254a] transition-all shadow hover:shadow-md">
                    Tentang Kami
                </a>

                {{-- Primary Button (White/Outline) - Produk --}}
                <a href="{{ route('products.index') }}"
                   class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 bg-white border border-gray-300 text-[#0C2C55] font-bold text-sm uppercase tracking-wide rounded-lg hover:border-[#0C2C55] hover:bg-gray-50 transition-all shadow-sm group">
                    <svg class="w-4 h-4 text-[#0C2C55] group-hover:-translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Produk Kami
                </a>
            </div>
        </div>

    </div>
</section>

<!-- About Banner Section -->
<section class="relative py-24 bg-[#0C2C55] overflow-hidden font-sans">
    {{-- Decorative Accent Pattern --}}
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-white/10 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-[#8B0000]/30 rounded-full translate-x-1/3 translate-y-1/3"></div>
        <div class="absolute top-1/2 left-1/4 w-40 h-40 border border-white/20 rounded-full"></div>
    </div>
    {{-- Decorative Wave Patterns (Desktop & Mobile) --}}
    <div class="absolute left-0 top-0 bottom-0 w-1/3 md:w-1/4 pointer-events-none opacity-20">
        <svg class="w-full h-full" viewBox="0 0 200 400" fill="none" preserveAspectRatio="none">
            <path d="M0,0 Q80,100 20,200 T0,400" stroke="white" stroke-width="1.5" fill="none"/>
            <path d="M30,0 Q110,100 50,200 T30,400" stroke="white" stroke-width="0.8" fill="none"/>
        </svg>
    </div>
    <div class="absolute right-0 top-0 bottom-0 w-1/3 md:w-1/4 pointer-events-none opacity-20 rotate-180">
        <svg class="w-full h-full" viewBox="0 0 200 400" fill="none" preserveAspectRatio="none">
            <path d="M0,0 Q80,100 20,200 T0,400" stroke="white" stroke-width="1.5" fill="none"/>
            <path d="M30,0 Q110,100 50,200 T30,400" stroke="white" stroke-width="0.8" fill="none"/>
        </svg>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center" data-aos="fade-up">
        <div class="mb-4">
            <span class="text-white/80 text-xl md:text-2xl font-light tracking-wide block mb-2">Sekilas tentang</span>
            <h2 class="text-5xl md:text-7xl font-black text-white tracking-tight uppercase">
                MUJI JAYA
            </h2>
        </div>
        
        <p class="text-white/80 text-lg md:text-xl leading-relaxed max-w-3xl mx-auto font-light mt-8">
            <strong class="font-bold text-white">{{ config('mujijaya.name') }}</strong> adalah produsen aksesoris burung yang telah lama menjadi pilihan utama pecinta burung di seluruh negeri. Berdiri dengan misi untuk menciptakan sangkar dan aksesoris yang tidak hanya indah secara estetika, tetapi juga nyaman dan aman.
        </p>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-20 bg-white font-sans">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
        <!-- Header (Centered) -->
        <div class="text-center mb-12">
            <div data-aos="fade-up">
                <span class="text-[#0C2C55] font-bold text-sm tracking-widest uppercase mb-2 block">Katalog</span>
                <h2 class="text-4xl font-extrabold text-gray-900 font-sans tracking-tight">Produk Unggulan</h2>
            </div>
        </div>
        
        <!-- Grid 4 Columns (Static Update) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <!-- Product 1: Ebod -->
            <div data-aos="fade-up" data-aos-delay="100">
                <a href="{{ route('products.show', 'sangkar-murai-ebod-decal') }}" class="block bg-white rounded-lg border border-gray-100 overflow-hidden hover:shadow-lg transition-all group">
                    <div class="relative aspect-square bg-gray-50 overflow-hidden">
                        <img src="{{ asset('images/products/EBOD.png') }}" alt="Sangkar Murai Ebod Decal" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-gray-900 text-sm md:text-base line-clamp-2 mb-2 group-hover:text-[#0C2C55] transition-colors">Sangkar Murai Ebod Decal</h3>
                        <p class="text-[#8B0000] font-bold text-lg">Rp 950.000</p>
                    </div>
                </a>
            </div>

            <!-- Product 2: BnR -->
            <div data-aos="fade-up" data-aos-delay="200">
                <a href="{{ route('products.show', 'sangkar-murai-bnr-water-decal-reborn') }}" class="block bg-white rounded-lg border border-gray-100 overflow-hidden hover:shadow-lg transition-all group">
                    <div class="relative aspect-square bg-gray-50 overflow-hidden">
                        <img src="{{ asset('images/products/BNR.jpg') }}" alt="Sangkar Murai BnR Water Decal Reborn" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-gray-900 text-sm md:text-base line-clamp-2 mb-2 group-hover:text-[#0C2C55] transition-colors">Sangkar Murai BnR Water Decal Reborn</h3>
                        <p class="text-[#8B0000] font-bold text-lg">Rp 1.600.000</p>
                    </div>
                </a>
            </div>

            <!-- Product 3: SORSEM -->
            <div data-aos="fade-up" data-aos-delay="300">
                <a href="{{ route('products.show', 'sangkar-murai-sorsem-premium') }}" class="block bg-white rounded-lg border border-gray-100 overflow-hidden hover:shadow-lg transition-all group">
                    <div class="relative aspect-square bg-gray-50 overflow-hidden">
                        <img src="{{ asset('images/products/SORSEM.png') }}" alt="Sangkar Murai SORSEM Premium" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-gray-900 text-sm md:text-base line-clamp-2 mb-2 group-hover:text-[#0C2C55] transition-colors">Sangkar Murai SORSEM Premium</h3>
                        <p class="text-[#8B0000] font-bold text-lg">Rp 2.000.000</p>
                    </div>
                </a>
            </div>

            <!-- Product 4: SMR -->
            <div data-aos="fade-up" data-aos-delay="400">
                <a href="{{ route('products.show', 'sangkar-smr-premium') }}" class="block bg-white rounded-lg border border-gray-100 overflow-hidden hover:shadow-lg transition-all group">
                    <div class="relative aspect-square bg-gray-50 overflow-hidden">
                        <img src="{{ asset('images/products/SMR.png') }}" alt="Sangkar SMR Premium" class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-gray-900 text-sm md:text-base line-clamp-2 mb-2 group-hover:text-[#0C2C55] transition-colors">Sangkar SMR Premium</h3>
                        <p class="text-[#8B0000] font-bold text-lg">Rp 2.600.000</p>
                    </div>
                </a>
            </div>
        </div>
        <!-- Force Update: {{ date('Y-m-d H:i:s') }} -->

        <!-- View More Button (Bottom Center) -->
        <div class="text-center" data-aos="fade-up">
            <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center gap-2 px-8 py-3 bg-white border border-gray-200 text-[#0C2C55] font-bold text-base hover:bg-gray-50 hover:text-[#8B0000] hover:border-[#8B0000] transition-all rounded shadow-sm group">
                Lihat Selengkapnya
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-[#8B0000]">
    <div class="max-w-5xl mx-auto px-6 lg:px-12">
        <div class="flex flex-col md:flex-row items-center justify-between gap-12 text-center md:text-left">
            <!-- Left: Logo & Button -->
            <div data-aos="fade-right">
                <!-- Logo Layout -->
                <div class="flex flex-col leading-none mb-6 items-center md:items-start">
                    <span class="text-white font-black text-4xl tracking-tighter uppercase font-sans">
                        MUJI JAYA
                    </span>
                    <span class="text-white/80 text-sm font-bold tracking-[0.3em] uppercase mt-1">
                        PRODUCTION
                    </span>
                </div>
                
                <p class="text-white/80 text-lg mb-6 max-w-md">
                    Siap membantu kebutuhan aksesoris burung Anda. Hubungi kami sekarang!
                </p>
                
                <a href="https://wa.me/{{ config('mujijaya.contact.phone') }}" target="_blank" class="inline-flex items-center gap-2 px-8 py-3 bg-[#25D366] text-white font-bold text-lg rounded-full hover:bg-[#1fb355] transition-all shadow-lg transform hover:-translate-y-1">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    Order via WhatsApp
                </a>
            </div>
            
            <!-- Right: Decorative Element (Shopping/Communication Icon) -->
            <div class="flex-shrink-0 w-48 md:w-64 flex justify-center opacity-30" data-aos="fade-left">
                <svg class="w-full h-auto max-w-[150px]" viewBox="0 0 100 100" fill="none">
                    {{-- Shopping Bag Icon --}}
                    <rect x="20" y="30" width="60" height="55" rx="5" stroke="white" stroke-width="2" fill="none"/>
                    <path d="M35 30 V25 Q35 15 50 15 Q65 15 65 25 V30" stroke="white" stroke-width="2" fill="none"/>
                    <circle cx="38" cy="50" r="3" fill="white"/>
                    <circle cx="62" cy="50" r="3" fill="white"/>
                    <path d="M40 65 Q50 72 60 65" stroke="white" stroke-width="2" fill="none"/>
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-20 bg-gray-50 font-sans">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 font-sans">Kenapa Memilih Kami?</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-8">
            <!-- Card 1: Produk Kualitas -->
            <div class="bg-white p-6 md:p-8 rounded-lg text-center hover:shadow-lg transition-shadow duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                <div class="flex justify-center mb-4 md:mb-6">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-[#0C2C55]/10 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 md:w-10 md:h-10 text-[#0C2C55]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-3 font-sans">Produk Kualitas</h3>
                <p class="text-gray-600 text-sm leading-relaxed font-sans">
                    Setiap produk dibuat dari bahan pilihan yang kuat, awet, dan terjamin kualitasnya.
                </p>
            </div>
            
            <!-- Card 2: Harga Kompetitif -->
            <div class="bg-white p-6 md:p-8 rounded-lg text-center hover:shadow-lg transition-shadow duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <div class="flex justify-center mb-4 md:mb-6">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-[#0C2C55]/10 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 md:w-10 md:h-10 text-[#0C2C55]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-3 font-sans">Harga Kompetitif</h3>
                <p class="text-gray-600 text-sm leading-relaxed font-sans">
                    Harga terjangkau tanpa mengorbankan kualitas, cocok untuk penghobi hingga reseller.
                </p>
            </div>
            
            <!-- Card 3: Pelayanan Ramah -->
            <div class="bg-white p-6 md:p-8 rounded-lg text-center hover:shadow-lg transition-shadow duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                <div class="flex justify-center mb-4 md:mb-6">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-[#0C2C55]/10 rounded-full flex items-center justify-center">
                        <svg class="w-8 h-8 md:w-10 md:h-10 text-[#0C2C55]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-3 font-sans">Pelayanan Ramah</h3>
                <p class="text-gray-600 text-sm leading-relaxed font-sans">
                    Tim kami siap membantu dan memberikan rekomendasi terbaik.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-gray-50 font-sans overflow-hidden">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
        <!-- Header & Nav (Centered as requested) -->
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-[#8B0000] font-bold text-sm tracking-widest uppercase mb-2 block">Testimoni</span>
            <h2 class="text-4xl font-extrabold text-gray-900 font-sans tracking-tight">Apa Kata Mereka?</h2>
        </div>
        
        <!-- Slider Container -->
        <div class="relative group">
             <!-- Nav Buttons - Absolute Overlay on Desktop -->
             <button id="prevTestimonial" class="absolute left-0 top-1/2 -translate-y-1/2 -ml-5 z-10 w-12 h-12 rounded-full bg-white border border-gray-200 text-gray-700 hidden md:flex items-center justify-center hover:bg-[#8B0000] hover:text-white hover:border-[#8B0000] transition-all shadow-md opacity-0 group-hover:opacity-100">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button id="nextTestimonial" class="absolute right-0 top-1/2 -translate-y-1/2 -mr-5 z-10 w-12 h-12 rounded-full bg-white border border-gray-200 text-gray-700 hidden md:flex items-center justify-center hover:bg-[#8B0000] hover:text-white hover:border-[#8B0000] transition-all shadow-md opacity-0 group-hover:opacity-100">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <div id="testimonialSlider" class="flex gap-6 overflow-x-auto pb-8 snap-x snap-mandatory scrollbar-hide -mx-4 px-4 scroll-smooth">
                @foreach($testimonials as $testimonial)
                <div class="min-w-[85%] md:min-w-[40%] lg:min-w-[32%] bg-white p-8 rounded-2xl shadow-sm border border-gray-100 snap-center flex flex-col h-full hover:shadow-md transition-shadow duration-300">
                    <!-- Header: Name & Stars -->
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 font-sans">{{ $testimonial['name'] }}</h3>
                            <span class="text-xs text-gray-400 font-sans block mt-1">{{ $testimonial['location'] }}</span>
                        </div>
                        <div class="flex text-yellow-400">
                            @for($i=0; $i < ($testimonial['rating'] ?? 5); $i++)
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <p class="text-gray-600 text-[15px] leading-relaxed font-sans flex-grow border-t border-gray-50 pt-4">
                        "{{ $testimonial['content'] }}"
                    </p>
                </div>
                @endforeach
            </div>

            <!-- Mobile Navigation Buttons -->
            <div class="flex justify-center gap-4 mt-6 md:hidden">
                <button id="prevTestimonialMobile" class="w-10 h-10 rounded-full bg-white border border-gray-200 text-gray-600 flex items-center justify-center hover:bg-[#8B0000] hover:text-white hover:border-[#8B0000] transition-all shadow-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button id="nextTestimonialMobile" class="w-10 h-10 rounded-full bg-white border border-gray-200 text-gray-600 flex items-center justify-center hover:bg-[#8B0000] hover:text-white hover:border-[#8B0000] transition-all shadow-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Articles Section (Compact List) -->
<section class="py-12 bg-gray-50 font-sans">
    <div class="max-w-4xl mx-auto px-6">
        <!-- Header -->
        <div class="text-center mb-8" data-aos="fade-up">
            <h2 class="text-2xl font-bold text-gray-900 font-sans">Artikel & Tips</h2>
        </div>
        
        <!-- Compact Articles List -->
        <div class="flex flex-col gap-3">
            <!-- Article 1 -->
            <a href="{{ route('blog.show', 'tips-memilih-tangkringan-yang-tepat') }}" class="flex items-center gap-4 bg-white p-4 rounded-lg border border-gray-100 hover:shadow-md hover:border-[#8B0000]/30 transition-all group" data-aos="fade-up" data-aos-delay="100">
                <div class="w-14 h-14 flex-shrink-0 bg-gradient-to-br from-[#0C2C55] to-[#1a4b8c] rounded-lg flex items-center justify-center">
                    <svg class="w-7 h-7 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-[#8B0000] transition-colors truncate">Tips Memilih Tangkringan yang Tepat</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Tips & Trik</p>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-[#8B0000] group-hover:translate-x-1 transition-all flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            
            <!-- Article 2 -->
            <a href="{{ route('blog.show', 'cara-merawat-cover-kandang-agar-awet') }}" class="flex items-center gap-4 bg-white p-4 rounded-lg border border-gray-100 hover:shadow-md hover:border-[#8B0000]/30 transition-all group" data-aos="fade-up" data-aos-delay="200">
                <div class="w-14 h-14 flex-shrink-0 bg-gradient-to-br from-[#8B0000] to-[#a52a2a] rounded-lg flex items-center justify-center">
                    <svg class="w-7 h-7 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-[#8B0000] transition-colors truncate">Cara Merawat Cover Kandang Agar Awet</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Perawatan</p>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-[#8B0000] group-hover:translate-x-1 transition-all flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            
            <!-- Article 3 -->
            <a href="{{ route('blog.show', 'mengenal-jenis-kayu-untuk-tangkringan') }}" class="flex items-center gap-4 bg-white p-4 rounded-lg border border-gray-100 hover:shadow-md hover:border-[#8B0000]/30 transition-all group" data-aos="fade-up" data-aos-delay="300">
                <div class="w-14 h-14 flex-shrink-0 bg-gradient-to-br from-gray-600 to-gray-800 rounded-lg flex items-center justify-center">
                    <svg class="w-7 h-7 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-bold text-gray-900 group-hover:text-[#8B0000] transition-colors truncate">Mengenal Jenis Kayu untuk Tangkringan</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Edukasi</p>
                </div>
                <svg class="w-5 h-5 text-gray-400 group-hover:text-[#8B0000] group-hover:translate-x-1 transition-all flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Cara Pemesanan Section (Sesuai Referensi) -->
<section class="py-16 bg-white font-sans">
    <div class="max-w-[1200px] mx-auto px-6 lg:px-12">
        <!-- Header -->
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-xl md:text-2xl font-bold text-gray-900">
                Hubungi admin / link marketplace untuk melakukan pemesanan layanan.
            </h2>
        </div>
        
        <!-- 3 Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <!-- Card 1: Telepon / WhatsApp -->
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center shadow-sm flex-shrink-0">
                        <svg class="w-6 h-6 text-[#0C2C55]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2">Melalui Telepon atau WhatsApp</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Calon pelanggan dapat langsung menghubungi nomor telepon atau WhatsApp yang tersedia untuk konsultasi dan informasi lebih lanjut.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Card 2: Formulir Online -->
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center shadow-sm flex-shrink-0">
                        <svg class="w-6 h-6 text-[#0C2C55]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2">Mengisi Formulir Pemesanan Online</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Pemesanan dapat dilakukan melalui website resmi dengan mengisi formulir, melalui Tokopedia, Shopee & marketplace lainnya.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Card 3: Kunjungan Langsung -->
            <div class="bg-gray-50 p-6 rounded-xl border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center shadow-sm flex-shrink-0">
                        <svg class="w-6 h-6 text-[#0C2C55]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2">Kunjungan Langsung ke Workshop</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Anda juga dapat order produk kami secara offline di workshop kami yang beralamat di Kudus, Jawa Tengah.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4" data-aos="fade-up" data-aos-delay="400">
            <a href="https://wa.me/{{ config('mujijaya.contact.whatsapp') }}" target="_blank" 
               class="inline-flex items-center gap-2 px-8 py-3 bg-[#25D366] text-white font-bold text-sm rounded-lg hover:bg-[#20BD5A] transition-all shadow-md">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                </svg>
                Konsultasi Sekarang
            </a>
            <a href="{{ route('contact.index') }}" 
               class="inline-flex items-center gap-2 px-8 py-3 bg-white border-2 border-[#25D366] text-[#25D366] font-bold text-sm rounded-lg hover:bg-[#25D366] hover:text-white transition-all">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654z"/>
                </svg>
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<!-- FAQ / Help Section -->
<section class="py-24 bg-white font-sans overflow-hidden border-t border-gray-100">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
        <div class="grid lg:grid-cols-2 gap-16 items-start">
            <!-- Left: Marketing Copy & Button -->
            <div data-aos="fade-right">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6 leading-tight">
                    FAQ Produk <span class="text-[#0C2C55]">MUJI JAYA</span>
                </h2>
            </div>
            
            <!-- Right: Accordion -->
            <div class="flex flex-col gap-4" data-aos="fade-left">
                <!-- Dropdown items with checked functional icons -->
                <div class="border border-gray-200 rounded-lg overflow-hidden group">
                    <button class="w-full flex items-center justify-between p-5 text-left bg-gray-50 hover:bg-gray-100 transition-colors focus:outline-none" onclick="toggleFaq(this)">
                        <span class="font-bold text-gray-900 text-lg pr-8">Apa saja produk yang dijual di MUJI JAYA?</span>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform group-focus-within:rotate-45" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                    <div class="hidden p-5 bg-white border-t border-gray-100 text-gray-600 leading-relaxed">
                        Kami memproduksi Sangkar Burung Premium, Aksesoris Kandang, Tangkringan, Krodong, hingga Kaos Komunitas Kicau Mania.
                    </div>
                </div>
                <div class="border border-gray-200 rounded-lg overflow-hidden group">
                    <button class="w-full flex items-center justify-between p-5 text-left bg-gray-50 hover:bg-gray-100 transition-colors focus:outline-none" onclick="toggleFaq(this)">
                        <span class="font-bold text-gray-900 text-lg pr-8">Apakah bisa pesan desain custom (Request Model)?</span>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform group-focus-within:rotate-45" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                    <div class="hidden p-5 bg-white border-t border-gray-100 text-gray-600 leading-relaxed">
                        Tentu bisa! Kami melayani pemesanan Custom sesuai keinginan Anda. Silakan konsultasi via WhatsApp admin kami.
                    </div>
                </div>
                <div class="border border-gray-200 rounded-lg overflow-hidden group">
                     <button class="w-full flex items-center justify-between p-5 text-left bg-gray-50 hover:bg-gray-100 transition-colors focus:outline-none" onclick="toggleFaq(this)">
                        <span class="font-bold text-gray-900 text-lg pr-8">Bagaimana cara menjadi Reseller?</span>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform group-focus-within:rotate-45" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                    <div class="hidden p-5 bg-white border-t border-gray-100 text-gray-600 leading-relaxed">
                        Untuk info reseller dan harga grosir, langsung hubungi kontak WhatsApp kami di halaman Kontak. Ada penawaran spesial!
                    </div>
                </div>
                 <div class="border border-gray-200 rounded-lg overflow-hidden group">
                     <button class="w-full flex items-center justify-between p-5 text-left bg-gray-50 hover:bg-gray-100 transition-colors focus:outline-none" onclick="toggleFaq(this)">
                        <span class="font-bold text-gray-900 text-lg pr-8">Apakah melayani pengiriman ke luar pulau?</span>
                        <svg class="w-5 h-5 text-gray-400 transform transition-transform group-focus-within:rotate-45" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </button>
                    <div class="hidden p-5 bg-white border-t border-gray-100 text-gray-600 leading-relaxed">
                        Ya, kami melayani pengiriman ke seluruh Indonesia menggunakan ekspedisi terpercaya dengan packing kayu yang aman.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<script>
    // FAQ Toggle function embedded
    function toggleFaq(button) {
        const content = button.nextElementSibling;
        const icon = button.querySelector('svg');
        
        if (content.classList.contains('hidden')) {
            content.classList.remove('hidden');
             if(icon) icon.classList.add('rotate-45');
        } else {
            content.classList.add('hidden');
             if(icon) icon.classList.remove('rotate-45');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const slider = document.getElementById('testimonialSlider');
        const prevBtn = document.getElementById('prevTestimonial');
        const nextBtn = document.getElementById('nextTestimonial');
        const prevBtnMobile = document.getElementById('prevTestimonialMobile');
        const nextBtnMobile = document.getElementById('nextTestimonialMobile');
        
        function scrollNext() {
            if(!slider) return;
            const itemWidth = slider.querySelector('div').offsetWidth;
            slider.scrollBy({ left: itemWidth + 24, behavior: 'smooth' });
        }
        
        function scrollPrev() {
            if(!slider) return;
            const itemWidth = slider.querySelector('div').offsetWidth;
            slider.scrollBy({ left: -(itemWidth + 24), behavior: 'smooth' });
        }
        
        if(nextBtn) nextBtn.addEventListener('click', scrollNext);
        if(prevBtn) prevBtn.addEventListener('click', scrollPrev);
        if(nextBtnMobile) nextBtnMobile.addEventListener('click', scrollNext);
        if(prevBtnMobile) prevBtnMobile.addEventListener('click', scrollPrev);
    });
</script>
@endsection
