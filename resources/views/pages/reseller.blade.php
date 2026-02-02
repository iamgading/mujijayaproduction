@extends('layouts.app')

@section('title', 'Mitra & Reseller')

@section('content')
<!-- Page Header -->
<section class="relative bg-brand-600 py-20 overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 100 100" fill="none">
            <defs>
                <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                    <circle cx="5" cy="5" r="1" fill="white"/>
                </pattern>
            </defs>
            <rect width="100" height="100" fill="url(#grid)" />
        </svg>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="inline-block text-brand-300 font-semibold text-sm uppercase tracking-wider mb-4">Jaringan Distribusi</span>
            <h1 class="text-4xl md:text-5xl font-heading font-bold text-white leading-tight">Mitra & Reseller</h1>
            <p class="mt-6 text-xl text-gray-300 leading-relaxed">
                Temukan toko mitra resmi {{ config('mujijaya.name') }} di kota Anda
            </p>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="py-12 bg-[#F3F2EC] border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8" data-aos="fade-up">
            <div class="text-center">
                <div class="text-3xl md:text-4xl font-heading font-bold text-brand-600">{{ count($partners) }}+</div>
                <div class="text-gray-600 mt-1">Toko Mitra</div>
            </div>
            <div class="text-center">
                <div class="text-3xl md:text-4xl font-heading font-bold text-brand-600">{{ count($cities) }}</div>
                <div class="text-gray-600 mt-1">Kota</div>
            </div>
            <div class="text-center">
                <div class="text-3xl md:text-4xl font-heading font-bold text-brand-600">{{ count(array_filter($partners, fn($p) => $p['type'] === 'official')) }}</div>
                <div class="text-gray-600 mt-1">Official Partner</div>
            </div>
            <div class="text-center">
                <div class="text-3xl md:text-4xl font-heading font-bold text-brand-600">5+</div>
                <div class="text-gray-600 mt-1">Tahun Kerjasama</div>
            </div>
        </div>
    </div>
</section>

<!-- City Filter -->
<section class="py-6 bg-gray-50 sticky top-20 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-3" id="city-filters">
            <button class="filter-btn active px-5 py-2.5 text-sm font-semibold bg-brand-600 text-white transition-all" data-filter="all">
                Semua Kota
            </button>
            @foreach($cities as $city)
            <button class="filter-btn px-5 py-2.5 text-sm font-semibold bg-white border border-gray-200 text-gray-700 hover:border-brand-600 hover:text-brand-600 transition-all" data-filter="{{ Str::slug($city) }}">
                {{ $city }}
            </button>
            @endforeach
        </div>
    </div>
</section>

<!-- Partners Grid -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($partners as $index => $partner)
            <div class="partner-card bg-white p-6 border border-gray-100 hover:border-brand-200 hover:shadow-lg transition-all duration-300" 
                 data-city="{{ Str::slug($partner['city']) }}"
                 data-aos="fade-up" 
                 data-aos-delay="{{ ($index % 3) * 100 }}">
                
                <!-- Header -->
                <div class="flex items-start justify-between gap-4 mb-4">
                    <div>
                        <h3 class="font-heading font-bold text-gray-900 text-lg">{{ $partner['name'] }}</h3>
                        <p class="text-gray-500 text-sm">{{ $partner['city'] }}, {{ $partner['province'] }}</p>
                    </div>
                    @if($partner['type'] === 'official')
                    <span class="flex-shrink-0 px-3 py-1 bg-brand-100 text-brand-700 text-xs font-semibold">
                        Official
                    </span>
                    @else
                    <span class="flex-shrink-0 px-3 py-1 bg-gray-100 text-gray-600 text-xs font-semibold">
                        Reseller
                    </span>
                    @endif
                </div>
                
                <!-- Address -->
                <div class="flex items-start gap-3 mb-4">
                    <svg class="w-5 h-5 text-gray-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="text-gray-600 text-sm">{{ $partner['address'] }}</span>
                </div>
                
                <!-- Products -->
                <div class="flex flex-wrap gap-2 mb-5">
                    @foreach($partner['products'] as $product)
                    <span class="px-2.5 py-1 bg-gray-100 text-gray-600 text-xs">{{ $product }}</span>
                    @endforeach
                </div>
                
                <!-- Actions -->
                <div class="flex gap-3 pt-4 border-t border-gray-100">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $partner['phone']) }}" 
                       target="_blank"
                       rel="noopener"
                       class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 bg-brand-600 text-white text-sm font-semibold hover:bg-brand-800 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                        </svg>
                        Hubungi
                    </a>
                    <a href="https://maps.google.com/?q={{ urlencode($partner['address']) }}"
                       target="_blank"
                       rel="noopener"
                       class="flex items-center justify-center px-4 py-2.5 border border-gray-200 text-gray-700 text-sm font-semibold hover:border-brand-600 hover:text-brand-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Become Partner CTA -->
<section class="py-20 bg-[#F3F2EC]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="zoom-in">
        <div class="bg-brand-600 p-10 md:p-16 relative overflow-hidden">
            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 w-40 h-40 bg-brand-700 -translate-y-1/2 translate-x-1/2 opacity-50"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-brand-700 translate-y-1/2 -translate-x-1/2 opacity-50"></div>
            
            <div class="relative">
                <div class="w-16 h-16 bg-white/10 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                
                <h2 class="text-2xl md:text-3xl font-heading font-bold text-white mb-4">
                    Tertarik Menjadi Mitra?
                </h2>
                <p class="text-brand-200 text-lg mb-8 max-w-xl mx-auto">
                    Bergabunglah dengan jaringan mitra {{ config('mujijaya.name') }} dan dapatkan keuntungan khusus untuk reseller.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @php
                        $whatsappNumber = config('mujijaya.contact.whatsapp');
                        $message = urlencode('Halo ' . config('mujijaya.name') . ', saya tertarik untuk menjadi mitra/reseller produk Anda. Mohon informasi lebih lanjut.');
                        $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$message}";
                    @endphp
                    
                    <a href="{{ $whatsappLink }}" 
                       target="_blank"
                       rel="noopener"
                       class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-white text-brand-600 font-bold text-lg hover:bg-brand-50 transition-all shadow-lg hover:shadow-xl">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Daftar Jadi Mitra
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Benefits -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="text-2xl md:text-3xl font-heading font-bold text-gray-900">Keuntungan Menjadi Mitra</h2>
            <p class="mt-4 text-gray-600 max-w-2xl mx-auto">Bergabung dengan kami dan nikmati berbagai keuntungan eksklusif</p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 border border-gray-100" data-aos="fade-up" data-aos-delay="0">
                <div class="w-12 h-12 bg-brand-100 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-heading font-bold text-gray-900 mb-2">Harga Khusus</h3>
                <p class="text-gray-600 text-sm">Dapatkan harga grosir khusus untuk pembelian dalam jumlah besar</p>
            </div>
            
            <div class="bg-white p-6 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                <div class="w-12 h-12 bg-brand-100 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                </div>
                <h3 class="font-heading font-bold text-gray-900 mb-2">Produk Lengkap</h3>
                <p class="text-gray-600 text-sm">Akses ke seluruh katalog produk termasuk produk eksklusif mitra</p>
            </div>
            
            <div class="bg-white p-6 border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <div class="w-12 h-12 bg-brand-100 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <h3 class="font-heading font-bold text-gray-900 mb-2">Support Prioritas</h3>
                <p class="text-gray-600 text-sm">Layanan konsultasi dan support khusus langsung dari tim kami</p>
            </div>
            
            <div class="bg-white p-6 border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                <div class="w-12 h-12 bg-brand-100 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                    </svg>
                </div>
                <h3 class="font-heading font-bold text-gray-900 mb-2">Garansi Produk</h3>
                <p class="text-gray-600 text-sm">Jaminan kualitas dan garansi penukaran untuk produk cacat</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // City Filter
    const filterBtns = document.querySelectorAll('.filter-btn');
    const partnerCards = document.querySelectorAll('.partner-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Update active state
            filterBtns.forEach(b => {
                b.classList.remove('active', 'bg-brand-600', 'text-white');
                b.classList.add('bg-white', 'border', 'border-gray-200', 'text-gray-700');
            });
            btn.classList.add('active', 'bg-brand-600', 'text-white');
            btn.classList.remove('bg-white', 'border', 'border-gray-200', 'text-gray-700');

            const filter = btn.dataset.filter;

            // Filter partners
            partnerCards.forEach(card => {
                if (filter === 'all' || card.dataset.city === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
</script>
@endpush
