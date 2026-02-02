@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<!-- Page Header -->
<section class="relative bg-brand-600 py-20 overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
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
            <span class="inline-block text-brand-300 font-semibold text-sm uppercase tracking-wider mb-4">Showroom</span>
            <h1 class="text-4xl md:text-5xl font-heading font-bold text-white leading-tight">Galeri Produk</h1>
            <p class="mt-6 text-xl text-gray-300 leading-relaxed">
                Lihat koleksi lengkap produk dan proses produksi {{ config('mujijaya.name') }}
            </p>
        </div>
    </div>
</section>

<!-- Filter Tabs -->
<section class="py-8 bg-white border-b border-gray-100 sticky top-20 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-3" id="gallery-filters">
            <button class="filter-btn active px-5 py-2.5 text-sm font-semibold bg-brand-600 text-white transition-all" data-filter="all">
                Semua
            </button>
            @foreach($galleries as $gallery)
            <button class="filter-btn px-5 py-2.5 text-sm font-semibold bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all" data-filter="{{ Str::slug($gallery['category']) }}">
                {{ $gallery['category'] }}
            </button>
            @endforeach
        </div>
    </div>
</section>

<!-- Gallery Content -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @foreach($galleries as $index => $gallery)
        <div class="gallery-section mb-20 last:mb-0" data-category="{{ Str::slug($gallery['category']) }}" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-2xl md:text-3xl font-heading font-bold text-gray-900">{{ $gallery['category'] }}</h2>
                    <p class="mt-2 text-gray-600">{{ $gallery['description'] }}</p>
                </div>
                <span class="text-sm text-gray-500 font-medium">{{ count($gallery['images']) }} foto</span>
            </div>
            
            <!-- Images Grid - Masonry Style -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($gallery['images'] as $imgIndex => $image)
                <div class="gallery-item group relative overflow-hidden cursor-pointer {{ $imgIndex === 0 && $index === 0 ? 'md:col-span-2 md:row-span-2' : '' }}" 
                     data-aos="zoom-in" 
                     data-aos-delay="{{ $imgIndex * 50 }}">
                    <!-- Placeholder Image -->
                    <div class="aspect-square bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                        @if($image['type'] === 'product')
                        <svg class="w-16 h-16 text-gray-400 group-hover:scale-110 transition-transform duration-500" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.5">
                            <!-- Cage -->
                            <path d="M16 20 L32 8 L48 20"/>
                            <path d="M16 20 L16 50 Q32 58 48 50 L48 20"/>
                            <line x1="24" y1="20" x2="24" y2="50"/>
                            <line x1="32" y1="8" x2="32" y2="54"/>
                            <line x1="40" y1="20" x2="40" y2="50"/>
                            <line x1="16" y1="32" x2="48" y2="32"/>
                            <line x1="16" y1="44" x2="48" y2="44"/>
                        </svg>
                        @elseif($image['type'] === 'workshop')
                        <svg class="w-16 h-16 text-gray-400 group-hover:scale-110 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                        @else
                        <svg class="w-16 h-16 text-gray-400 group-hover:scale-110 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        @endif
                    </div>
                    
                    <!-- Hover Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-600/90 via-brand-600/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex flex-col justify-end p-4">
                        <h3 class="text-white font-semibold text-sm md:text-base transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            {{ $image['title'] }}
                        </h3>
                        <span class="text-brand-200 text-xs mt-1 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300 delay-75">
                            Klik untuk memperbesar
                        </span>
                    </div>
                    
                    <!-- Zoom Icon -->
                    <div class="absolute top-4 right-4 w-10 h-10 bg-white/20 backdrop-blur-sm flex items-center justify-center opacity-0 group-hover:opacity-100 transform scale-50 group-hover:scale-100 transition-all duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                        </svg>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- Download Katalog CTA -->
<section class="py-16 bg-[#F3F2EC]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-brand-600 p-10 md:p-16 text-center relative overflow-hidden" data-aos="zoom-in">
            <!-- Decorative Elements -->
            <div class="absolute top-0 right-0 w-40 h-40 bg-brand-700 -translate-y-1/2 translate-x-1/2 opacity-50"></div>
            <div class="absolute bottom-0 left-0 w-24 h-24 bg-brand-700 translate-y-1/2 -translate-x-1/2 opacity-50"></div>
            
            <div class="relative">
                <div class="w-16 h-16 bg-white/10 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                
                <h2 class="text-2xl md:text-3xl font-heading font-bold text-white mb-4">
                    Ingin Melihat Lebih Lengkap?
                </h2>
                <p class="text-brand-200 text-lg mb-8 max-w-xl mx-auto">
                    Download katalog produk lengkap kami dalam format PDF untuk referensi offline.
                </p>
                
                <a href="{{ asset('katalog-mujijaya.pdf') }}" 
                   target="_blank"
                   class="inline-flex items-center gap-3 px-8 py-4 bg-white text-brand-600 font-bold text-lg hover:bg-brand-50 transition-all shadow-lg hover:shadow-xl">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Download Katalog PDF
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <h2 class="text-2xl md:text-3xl font-heading font-bold text-gray-900 mb-4">
            Tertarik dengan Produk Kami?
        </h2>
        <p class="text-gray-600 text-lg mb-8 max-w-2xl mx-auto">
            Hubungi kami untuk informasi lebih lanjut atau pemesanan produk.
        </p>
        
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            @php
                $whatsappNumber = config('mujijaya.contact.whatsapp');
                $message = urlencode('Halo ' . config('mujijaya.name') . ', saya melihat galeri produk dan tertarik untuk bertanya.');
                $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$message}";
            @endphp
            
            <a href="{{ $whatsappLink }}" 
               target="_blank"
               rel="noopener"
               class="btn-primary inline-flex items-center justify-center gap-2 px-8 py-4 text-white font-semibold text-lg">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Hubungi via WhatsApp
            </a>
            <a href="{{ route('products.index') }}" 
               class="inline-flex items-center justify-center gap-2 px-8 py-4 border-2 border-gray-300 text-gray-700 font-semibold text-lg hover:border-brand-600 hover:text-brand-600 transition-all">
                Lihat Katalog Produk
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Gallery Filter
    const filterBtns = document.querySelectorAll('.filter-btn');
    const gallerySections = document.querySelectorAll('.gallery-section');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Update active state
            filterBtns.forEach(b => {
                b.classList.remove('active', 'bg-brand-600', 'text-white');
                b.classList.add('bg-gray-100', 'text-gray-700');
            });
            btn.classList.add('active', 'bg-brand-600', 'text-white');
            btn.classList.remove('bg-gray-100', 'text-gray-700');

            const filter = btn.dataset.filter;

            // Filter sections
            gallerySections.forEach(section => {
                if (filter === 'all' || section.dataset.category === filter) {
                    section.style.display = 'block';
                    section.classList.add('aos-animate');
                } else {
                    section.style.display = 'none';
                }
            });
        });
    });
</script>
@endpush
