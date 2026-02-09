@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<!-- Page Header - Black BG -->
<section class="relative py-20 bg-black overflow-hidden">
    {{-- Decorative Wave Pattern Left --}}
    <div class="absolute left-0 top-0 bottom-0 w-1/3 pointer-events-none opacity-20">
        <svg class="w-full h-full" viewBox="0 0 200 400" fill="none" stroke="white" stroke-width="0.5" preserveAspectRatio="none">
            @for($i = 0; $i < 15; $i++)
            <path d="M{{ -50 + $i * 20 }} 0 Q{{ 50 + $i * 15 }} {{ 100 + $i * 10 }} {{ -30 + $i * 18 }} 200 Q{{ 80 + $i * 12 }} {{ 300 + $i * 8 }} {{ -50 + $i * 20 }} 400" stroke-linecap="round"/>
            @endfor
        </svg>
    </div>
    
    {{-- Decorative Wave Pattern Right --}}
    <div class="absolute right-0 top-0 bottom-0 w-1/3 pointer-events-none opacity-20">
        <svg class="w-full h-full" viewBox="0 0 200 400" fill="none" stroke="white" stroke-width="0.5" preserveAspectRatio="none">
            @for($i = 0; $i < 15; $i++)
            <path d="M{{ 250 - $i * 20 }} 0 Q{{ 150 - $i * 15 }} {{ 100 + $i * 10 }} {{ 230 - $i * 18 }} 200 Q{{ 120 - $i * 12 }} {{ 300 + $i * 8 }} {{ 250 - $i * 20 }} 400" stroke-linecap="round"/>
            @endfor
        </svg>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
            <span class="inline-block text-gray-300 font-semibold text-sm uppercase tracking-wider mb-4">Profil Perusahaan</span>
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-black text-white leading-tight uppercase tracking-tight">
                Tentang MUJI JAYA
            </h1>
            <p class="mt-6 text-lg text-white/90 leading-relaxed max-w-2xl mx-auto">
                Mengenal lebih dekat toko aksesoris burung terpercaya dari Kudus, Jawa Tengah.
            </p>
        </div>
    </div>
</section>

<!-- About Content -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <!-- Image Side - Logo -->
            <div class="relative" data-aos="fade-right">
                <div class="aspect-[4/3] bg-gray-50 overflow-hidden border border-gray-200 rounded-lg flex items-center justify-center">
                    <img src="{{ asset('img/LOGOMMK.png') }}" alt="Muji Jaya Logo" class="w-3/4 h-auto object-contain">
                </div>
            </div>
            
            <!-- Text Side -->
            <div data-aos="fade-left">
                <span class="text-gray-500 font-semibold text-sm uppercase tracking-wider">Sejarah Kami</span>
                <h2 class="mt-3 text-2xl md:text-3xl font-bold text-gray-900 leading-tight">
                    Berawal dari Hobi, Berkembang Menjadi Usaha
                </h2>
                
                <div class="mt-6 space-y-4 text-gray-600 leading-relaxed">
                    <p>
                        <strong class="text-gray-900">{{ config('mujijaya.name') }}</strong> adalah toko aksesoris burung yang berlokasi di <strong class="text-gray-900">Kudus, Jawa Tengah</strong>. Kami telah berpengalaman dalam menyediakan berbagai macam kebutuhan untuk burung kesayangan Anda.
                    </p>
                    <p>
                        Berawal dari hobi memelihara burung, kami memahami kebutuhan para pecinta burung akan aksesoris yang berkualitas namun tetap terjangkau. Dengan semangat tersebut, kami hadir untuk menyediakan produk-produk terbaik dari berbagai brand ternama.
                    </p>
                    <p>
                        Setiap produk yang kami jual dipilih dengan teliti dari bahan-bahan pilihan. Kami berkomitmen untuk memberikan yang terbaik bagi pelanggan dan tentunya untuk burung-burung kesayangan Anda.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan Kami Section - Same as Kenapa Pilih Kami in Home -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-aos="fade-up">
            <span class="text-gray-500 font-semibold text-sm uppercase tracking-wider">Keunggulan Kami</span>
            <h2 class="mt-2 text-3xl md:text-4xl font-bold text-gray-900">Kenapa Memilih Kami?</h2>
            <div class="mt-4 w-24 h-1 bg-black mx-auto rounded"></div>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Card 1: Produk Kualitas -->
            <div class="bg-white p-6 md:p-8 rounded-xl text-center hover:shadow-lg transition-shadow duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                <div class="flex justify-center mb-4 md:mb-6">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-gray-100 rounded-full text-black flex items-center justify-center">
                        <svg class="w-8 h-8 md:w-10 md:h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-3">Produk Kualitas</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Setiap produk dibuat dari bahan pilihan yang kuat, awet, dan terjamin kualitasnya.
                </p>
            </div>
            
            <!-- Card 2: Harga Kompetitif -->
            <div class="bg-white p-6 md:p-8 rounded-xl text-center hover:shadow-lg transition-shadow duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <div class="flex justify-center mb-4 md:mb-6">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-gray-100 rounded-full text-black flex items-center justify-center">
                        <svg class="w-8 h-8 md:w-10 md:h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-3">Harga Kompetitif</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Harga terjangkau tanpa mengorbankan kualitas, cocok untuk penghobi hingga reseller.
                </p>
            </div>
            
            <!-- Card 3: Pelayanan Ramah -->
            <div class="bg-white p-6 md:p-8 rounded-xl text-center hover:shadow-lg transition-shadow duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                <div class="flex justify-center mb-4 md:mb-6">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-gray-100 rounded-full text-black flex items-center justify-center">
                        <svg class="w-8 h-8 md:w-10 md:h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-3">Pelayanan Ramah</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Tim kami siap membantu dan memberikan rekomendasi terbaik.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Location Section - Black BG -->
<section class="py-20 bg-black" style="background-color: #000000 !important;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14" data-aos="fade-up">
            <span class="text-gray-400 font-semibold text-sm uppercase tracking-wider">Lokasi Kami</span>
            <h2 class="mt-2 text-3xl md:text-4xl font-bold text-white">Kunjungi Toko Kami</h2>
            <p class="mt-4 text-gray-300 max-w-2xl mx-auto">Kecamatan Bae, Panjang, Kabupaten Kudus, Jawa Tengah</p>
        </div>
        
        <!-- Map -->
        <div class="bg-gray-800 overflow-hidden shadow-2xl border border-gray-700 rounded-xl" data-aos="zoom-in">
            <div class="aspect-[21/9] relative">
                 <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d41101.972133798445!2d110.81156622734949!3d-6.800949291860162!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70db00752cd94d%3A0x785228d5ee6a3d78!2sMujijaya%20Sangkar%20Kudus%20NEW!5e0!3m2!1sid!2sid!4v1770562396871!5m2!1sid!2sid" 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    class="absolute inset-0 w-full h-full">
                </iframe>
            </div>
        </div>
        
        <!-- Address Card -->
        <div class="mt-8 text-center" data-aos="fade-up">
            <div class="inline-flex items-center gap-3 bg-gray-900 px-6 py-4 rounded-full border border-gray-700">
                <svg class="w-5 h-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="text-white font-medium">6R8X+FV Panjang, Kec. Bae, Kabupaten Kudus, Jawa Tengah</span>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section - White BG -->
<section class="py-20 bg-white" style="background-color: #ffffff !important;">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="zoom-in">
        <h2 class="text-3xl md:text-4xl font-bold text-black mb-4">
            Tertarik dengan Produk Kami?
        </h2>
        <p class="text-gray-600 text-lg mb-10 max-w-2xl mx-auto">
            Jangan ragu untuk menghubungi kami. Kami siap membantu Anda menemukan produk yang tepat untuk burung kesayangan.
        </p>
        
        <!-- Buttons - Same style as Hero buttons -->
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('products.index') }}" 
               class="hero-btn inline-flex items-center justify-center gap-2 px-10 py-4 font-bold text-sm uppercase tracking-wide transition-all duration-300 rounded-full"
               style="background-color: #000000 !important; color: #ffffff !important; border: 1px solid #000000 !important;">
                Lihat Produk
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
            <a href="{{ route('contact.index') }}" 
               class="hero-btn inline-flex items-center justify-center gap-2 px-10 py-4 font-bold text-sm uppercase tracking-wide transition-all duration-300 rounded-full"
               style="background-color: #ffffff !important; color: #000000 !important; border: 1px solid #000000 !important;">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<style>
    /* Simple Hover Effect - Silver Shadow Only */
    .hero-btn {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    .hero-btn:hover {
        box-shadow: 0 4px 12px rgba(192, 192, 192, 0.5);
    }
</style>
@endsection
