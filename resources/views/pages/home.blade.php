@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
{{-- HERO SECTION --}}
<section class="min-h-[90vh] bg-white relative overflow-hidden font-sans flex flex-col justify-center items-center pt-24 pb-36 md:py-44 lg:py-52">
    {{-- Background Pattern --}}
    <div class="absolute inset-0 opacity-[0.02]" style="background-image: radial-gradient(#000000 1px, transparent 1px); background-size: 24px 24px;"></div>
    
    {{-- Large Watermark Text (Subtle Background) --}}
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none select-none overflow-hidden opacity-[0.03]">
        <span class="text-[25vw] font-black text-black tracking-tighter whitespace-nowrap blur-sm transform scale-105" style="font-family: 'Inter', sans-serif;">
            MUJI JAYA
        </span>
    </div>

    {{-- Main Content --}}
    <div class="relative z-10 w-full max-w-[1240px] mx-auto px-6 flex flex-col md:flex-row items-center md:items-center md:justify-between gap-6 md:gap-12">
        
        {{-- Left Column: Brand & Text --}}
        <div class="w-full md:w-3/5 text-center md:text-left flex flex-col items-center md:items-start">
            {{-- Badge --}}
            <div class="mb-6" data-aos="fade-down">
                <span class="inline-block px-4 py-1.5 bg-white border border-black text-black text-[10px] md:text-xs font-bold tracking-widest uppercase shadow-sm" style="background-color: #ffffff !important; border: 1px solid #000000 !important; color: #000000 !important; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;">
                    #1 Pilihan Kicau Mania Indonesia
                </span>
            </div>
            
            {{-- Brand Name --}}
            <div class="mb-6 space-y-2 w-full" data-aos="fade-up" data-aos-delay="100">
                <h1 class="text-6xl md:text-7xl lg:text-8xl font-black text-black leading-none tracking-tight font-sans">
                    MUJI JAYA
                </h1>
                <h2 class="text-5xl md:text-6xl lg:text-7xl font-black text-transparent leading-none tracking-tight font-sans" style="-webkit-text-stroke: 1.5px #000000;">
                    PRODUCTION
                </h2>
            </div>
            
            {{-- Description --}}
            <div class="mb-4 md:mb-0 max-w-lg mx-auto md:ml-0 md:mr-auto" data-aos="fade-up" data-aos-delay="200">
                <p class="text-gray-500 text-sm md:text-base leading-relaxed font-sans">
                    Menyediakan beragam aksesoris burung berkualitas, khususnya untuk Burung Murai. Toko terpercaya dengan koleksi lengkap dan harga bersaing untuk kepuasan kicau mania.
                </p>
            </div>
        </div>

        {{-- Right Column: Buttons --}}
        <div class="w-full md:w-2/5 flex flex-col items-center md:items-end justify-center self-center" data-aos="fade-left" data-aos-delay="300">
            <div class="w-full max-w-sm flex flex-col gap-4">
                {{-- Secondary Button (Black) - Tentang Kami --}}
                <a href="{{ route('about') }}"
                   class="hero-btn w-full inline-flex items-center justify-center px-10 py-4 font-bold text-sm uppercase tracking-wide transition-all duration-300 rounded-full"
                   style="background-color: #000000 !important; color: #ffffff !important; border: 1px solid #000000 !important;">
                    Tentang Kami
                </a>

                {{-- Primary Button (White/Outline) - Produk --}}
                <a href="{{ route('products.index') }}"
                   class="hero-btn w-full inline-flex items-center justify-center gap-2 px-10 py-4 font-bold text-sm uppercase tracking-wide transition-all duration-300 rounded-full"
                   style="background-color: #ffffff !important; color: #000000 !important; border: 1px solid #000000 !important;">
                    <svg class="w-4 h-4 text-current" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    Produk Kami
                </a>
            </div>
        </div>

    </div>
</section>

{{-- SEKILAS TENTANG SECTION --}}
<section class="relative py-24 bg-black overflow-hidden font-sans" style="background-color: #000000 !important; color: #ffffff !important;">
    {{-- Decorative Wave Patterns - Positioned at edges, thinner lines --}}
    <div class="absolute left-0 top-0 bottom-0 w-32 pointer-events-none opacity-15">
        <svg class="w-full h-full" viewBox="0 0 100 400" fill="none" preserveAspectRatio="none">
            <path d="M0,0 Q40,100 10,200 T0,400" stroke="white" stroke-width="0.5" fill="none"/>
            <path d="M20,0 Q60,100 30,200 T20,400" stroke="white" stroke-width="0.5" fill="none"/>
            <path d="M40,0 Q80,100 50,200 T40,400" stroke="white" stroke-width="0.5" fill="none"/>
        </svg>
    </div>
    <div class="absolute right-0 top-0 bottom-0 w-32 pointer-events-none opacity-15 rotate-180">
        <svg class="w-full h-full" viewBox="0 0 100 400" fill="none" preserveAspectRatio="none">
            <path d="M0,0 Q40,100 10,200 T0,400" stroke="white" stroke-width="0.5" fill="none"/>
            <path d="M20,0 Q60,100 30,200 T20,400" stroke="white" stroke-width="0.5" fill="none"/>
            <path d="M40,0 Q80,100 50,200 T40,400" stroke="white" stroke-width="0.5" fill="none"/>
        </svg>
    </div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center" data-aos="fade-up">
        <div class="mb-4">
            <span class="text-gray-300 text-xl md:text-2xl font-light tracking-wide block mb-2">Sekilas tentang</span>
            <h2 class="text-5xl md:text-7xl font-black text-white tracking-tight uppercase">
                MUJI JAYA
            </h2>
            <h3 class="text-3xl md:text-5xl font-black text-transparent tracking-widest uppercase -mt-2" style="-webkit-text-stroke: 1.5px #ffffff;">
                PRODUCTION
            </h3>
        </div>
        
        <p class="text-gray-300 text-lg md:text-xl leading-relaxed max-w-3xl mx-auto font-light mt-8">
            <strong class="font-bold text-white">{{ config('mujijaya.name') }}</strong> adalah penyedia aksesoris burung terpercaya yang telah menjadi andalan para kicau mania. Kami menjual koleksi lengkap sangkar, tangkringan, krodong, dan berbagai perlengkapan burung berkualitas dari brand-brand ternama.
        </p>
    </div>
</section>

{{-- KATALOG UNGGULAN SECTION --}}
<section class="py-20 bg-white font-sans">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
        <!-- Header (Centered) -->
        <div class="text-center mb-12">
            <div data-aos="fade-up">
                <span class="text-black font-bold text-sm tracking-widest uppercase mb-2 block">Katalog</span>
                <h2 class="text-4xl font-extrabold text-black font-sans tracking-tight">Produk Unggulan</h2>
            </div>
        </div>
        
        <!-- Grid 4 Columns (Static Update) -->
        <!-- Grid Dynamic from DB -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-8 mb-12">
            @foreach($featuredProducts as $product)
            <div data-aos="fade-up" data-aos-delay="{{ ($loop->index + 1) * 100 }}">
                <a href="{{ route('products.show', $product->slug) }}" class="block bg-white rounded-lg border border-gray-100 overflow-hidden hover:shadow-lg transition-all group h-full flex flex-col">
                    <div class="relative aspect-square bg-gray-50 overflow-hidden">
                        <img src="{{ $product->image_url }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             loading="lazy">
                    </div>
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="font-bold text-black text-sm md:text-base line-clamp-2 mb-2 group-hover:underline transition-all flex-grow">{{ $product->name }}</h3>
                        <p class="text-black font-bold text-lg">{{ $product->formatted_price }}</p>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        </div>

        <!-- View More Button (Bottom Center) -->
        <div class="text-center" data-aos="fade-up">
            <a href="{{ route('products.index') }}" class="hero-btn inline-flex items-center justify-center gap-2 px-8 py-3 bg-white border border-black text-black font-bold text-base rounded-full transition-all group">
                Lihat Produk Lainnya
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- HUBUNGI ADMIN / CARA PEMESANAN SECTION - Black BG, White Cards --}}
<section class="py-16 bg-black font-sans" style="background-color: #000000 !important;">
    <div class="max-w-[1200px] mx-auto px-6 lg:px-12">
        <!-- Header -->
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-gray-400 font-medium text-sm tracking-widest uppercase mb-3 block">Cara Pemesanan</span>
            <h2 class="text-2xl md:text-3xl font-bold text-white">
                Beberapa Cara untuk Memesan Produk Kami
            </h2>
        </div>
        
        <!-- 3 Cards - White BG with Black Text -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <!-- Card 1: Telepon / WhatsApp -->
            <div class="bg-white p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-black text-lg mb-2">Melalui Telepon atau WhatsApp</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Hubungi langsung via telepon atau WhatsApp untuk konsultasi dan pemesanan.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Card 2: Formulir Online -->
            <div class="bg-white p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-black text-lg mb-2">Marketplace Online</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Pesan via Tokopedia, Shopee & marketplace lainnya dengan aman dan mudah.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Card 3: Kunjungan Langsung -->
            <div class="bg-white p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-black text-lg mb-2">Kunjungan Langsung</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Datang langsung ke toko kami di Kudus, Jawa Tengah untuk melihat produk.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Single CTA Button - Green WA -->
        <div class="text-center" data-aos="fade-up" data-aos-delay="400">
            <a href="https://wa.me/{{ config('mujijaya.contact.whatsapp') }}" target="_blank" 
               class="hero-btn inline-flex items-center gap-2 px-10 py-4 text-white font-bold text-base rounded-full transition-all" style="background-color: #25D366 !important;">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Hubungi via WhatsApp
            </a>
        </div>
    </div>
</section>

{{-- KENAPA MEMILIH KAMI SECTION - Cards with subtle gray BG --}}
<section class="py-20 bg-white font-sans" style="background-color: #ffffff !important;">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 font-sans">Kenapa Memilih Kami?</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-8">
            <!-- Card 1: Produk Kualitas -->
            <div class="bg-gray-50 p-6 md:p-8 rounded-xl text-center hover:shadow-lg transition-shadow duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                <div class="flex justify-center mb-4 md:mb-6">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-white rounded-full text-black flex items-center justify-center shadow-sm">
                        <svg class="w-8 h-8 md:w-10 md:h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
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
            <div class="bg-gray-50 p-6 md:p-8 rounded-xl text-center hover:shadow-lg transition-shadow duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <div class="flex justify-center mb-4 md:mb-6">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-white rounded-full text-black flex items-center justify-center shadow-sm">
                        <svg class="w-8 h-8 md:w-10 md:h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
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
            <div class="bg-gray-50 p-6 md:p-8 rounded-xl text-center hover:shadow-lg transition-shadow duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                <div class="flex justify-center mb-4 md:mb-6">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-white rounded-full text-black flex items-center justify-center shadow-sm">
                        <svg class="w-8 h-8 md:w-10 md:h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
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

{{-- TESTIMONIALS SECTION - Rounded nav buttons, always visible --}}
<section class="py-20 bg-white font-sans overflow-hidden" style="background-color: #ffffff !important;">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
        <!-- Header & Nav (Centered as requested) -->
        <div class="text-center mb-12" data-aos="fade-up">
            <span class="text-black font-bold text-sm tracking-widest uppercase mb-2 block">Testimoni</span>
            <h2 class="text-4xl font-extrabold text-black font-sans tracking-tight">Apa Kata Mereka?</h2>
        </div>
        
        <!-- Slider Container -->
        <div class="relative">
             <!-- Nav Buttons - Rounded, Always visible -->
             <button id="prevTestimonial" class="absolute left-0 top-1/2 -translate-y-1/2 -ml-2 md:-ml-5 z-10 w-10 h-10 md:w-12 md:h-12 bg-black text-white hidden md:flex items-center justify-center hover:bg-gray-800 transition-all shadow-md rounded-full" style="background-color: #000000 !important; color: #ffffff !important;">
                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="stroke: #ffffff !important;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button id="nextTestimonial" class="absolute right-0 top-1/2 -translate-y-1/2 -mr-2 md:-mr-5 z-10 w-10 h-10 md:w-12 md:h-12 bg-black text-white hidden md:flex items-center justify-center hover:bg-gray-800 transition-all shadow-md rounded-full" style="background-color: #000000 !important; color: #ffffff !important;">
                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="stroke: #ffffff !important;">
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

            <!-- Mobile Navigation Buttons - Rounded -->
            <div class="flex justify-center gap-4 mt-6 md:hidden">
                <button id="prevTestimonialMobile" class="w-10 h-10 bg-black text-white flex items-center justify-center hover:bg-gray-800 transition-all shadow-sm rounded-full" style="background-color: #000000 !important; color: #ffffff !important;">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="stroke: #ffffff !important;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <button id="nextTestimonialMobile" class="w-10 h-10 bg-black text-white flex items-center justify-center hover:bg-gray-800 transition-all shadow-sm rounded-full" style="background-color: #000000 !important; color: #ffffff !important;">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="stroke: #ffffff !important;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</section>

{{-- UNIFIED CTA & FAQ SECTION --}}
<section class="py-24 bg-white font-sans" style="background-color: #ffffff !important;">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left Column: CTA Branding Card -->
            <div class="lg:col-span-5 h-full" data-aos="fade-right">
                <div class="border border-black p-8 md:p-12 rounded-3xl h-full flex flex-col justify-center sticky top-24">
                    <div class="flex flex-col leading-none mb-8">
                        <span class="text-black font-black text-5xl md:text-6xl tracking-tighter uppercase font-sans">
                            MUJI JAYA
                        </span>
                        <span class="text-black/80 text-sm font-bold tracking-[0.3em] uppercase mt-2">
                            PRODUCTION
                        </span>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-6 font-sans">
                        Siap Memenuhi Kebutuhan Kicau Mania
                    </h3>
                    
                    <p class="text-gray-600 text-lg mb-10 leading-relaxed font-sans">
                        Ingin melihat koleksi sangkar terbaik kami secara langsung? Silakan datang ke workshop kami atau hubungi via WhatsApp untuk info stok terbaru.
                    </p>
                    
                    <div>
                        <a href="https://wa.me/{{ config('mujijaya.contact.whatsapp') }}" target="_blank" class="hero-btn inline-flex items-center gap-3 px-8 py-4 text-white font-bold text-lg rounded-full transition-all hover:bg-green-600" style="background-color: #25D366 !important;">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Hubungi via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Right Column: FAQ Card -->
            <div class="lg:col-span-7" data-aos="fade-left">
                <div class="border border-black p-8 md:p-12 rounded-3xl h-full bg-white">
                    <div class="mb-8 border-b border-black/10 pb-6">
                        <span class="text-black font-black tracking-widest uppercase text-sm bg-gray-100 px-3 py-1 rounded-full">FAQ</span>
                        <h2 class="text-3xl md:text-4xl font-black text-black mt-4 font-sans tracking-tight">PERTANYAAN UMUM</h2>
                    </div>

                    <div class="flex flex-col gap-4">
                        @php
                        $faqs = [
                            [
                                'q' => 'Dimana lokasi toko offline Muji Jaya?',
                                'a' => 'Lokasi kami berada di Kecamatan Bae, Panjang, Kabupaten Kudus, Jawa Tengah. Silakan cari "Mujijaya Sangkar Kudus NEW" di Google Maps untuk melihat lokasi tepatnya.'
                            ],
                            [
                                'q' => 'Apakah barang di toko selalu ready stock?',
                                'a' => 'Sebagian besar produk Best Seller kami usahakan selalu ready di toko. Namun agar lebih pasti sebelum datang, kami sarankan konfirmasi stok via WhatsApp.'
                            ],
                            [
                                'q' => 'Apakah bisa melihat langsung kualitas barangnya?',
                                'a' => 'Sangat bisa! Kami justru menyarankan Anda datang langsung ke toko untuk melihat detail pengerjaan dan merasakan kualitas bahan sangkar kami secara langsung.'
                            ],
                            [
                                'q' => 'Mengapa memilih sangkar dari Muji Jaya?',
                                'a' => 'Kami menggunakan bahan kayu berkualitas premium dengan pengerjaan detail dan rapi. Selain itu, model sangkar kami selalu mengikuti tren terbaru di dunia kicau mania.'
                            ]
                        ];
                        @endphp

                        @foreach($faqs as $index => $faq)
                        <div class="group border-b border-gray-200 last:border-0">
                            <button class="w-full flex items-center justify-between py-6 text-left transition-colors focus:outline-none" onclick="toggleFaq(this)">
                                <span class="font-bold text-lg text-gray-800 group-hover:text-black transition-colors font-sans">{{ $faq['q'] }}</span>
                                <div class="w-8 h-8 rounded-full bg-black/5 flex items-center justify-center group-hover:bg-black group-hover:text-white transition-all duration-300 flex-shrink-0 ml-4">
                                    <svg class="w-4 h-4 transform transition-transform duration-300 faq-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </button>
                            <div class="hidden pb-6 text-gray-600 leading-relaxed pr-8 font-sans">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                        @endforeach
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
    
    /* Simple Hover Effect - Silver Shadow Only */
    .hero-btn {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    .hero-btn:hover {
        box-shadow: 0 4px 12px rgba(192, 192, 192, 0.5);
    }
    
    /* FAQ Icon Rotation */
    .faq-icon.rotate {
        transform: rotate(180deg);
    }
</style>

<script>
    // FAQ Toggle function embedded
    function toggleFaq(button) {
        const content = button.nextElementSibling;
        const icon = button.querySelector('.faq-icon');
        
        if (content.classList.contains('hidden')) {
            content.classList.remove('hidden');
            if(icon) icon.classList.add('rotate');
        } else {
            content.classList.add('hidden');
            if(icon) icon.classList.remove('rotate');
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
