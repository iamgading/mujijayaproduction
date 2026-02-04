@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<!-- Page Header - BnR Indonesia Style -->
<section class="relative py-20 bg-brand-600 overflow-hidden">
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
            <span class="inline-block text-brand-200 font-semibold text-sm uppercase tracking-wider mb-4">Produk Kami</span>
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-heading font-bold text-white leading-tight">Katalog Produk</h1>
            <p class="mt-6 text-lg text-white/90 leading-relaxed max-w-2xl mx-auto">
                Temukan berbagai aksesoris burung berkualitas dari {{ config('mujijaya.name') }}
            </p>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="py-16 bg-[#F3F2EC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Category Filter -->
        <div class="mb-12" data-aos="fade-up">
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" 
                   class="px-5 py-2.5 text-sm font-semibold rounded transition-all {{ $activeCategory === 'all' ? 'bg-brand-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Semua Produk
                </a>
                @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                   class="px-5 py-2.5 text-sm font-semibold rounded transition-all {{ $activeCategory === $category->slug ? 'bg-brand-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    {{ $category->name }}
                    <span class="ml-1 opacity-75">({{ $category->products_count }})</span>
                </a>
                @endforeach
            </div>
        </div>
        
        <!-- Products Grid -->
        @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($products as $index => $product)
                <div data-aos="fade-up" data-aos-delay="{{ (($index % 4) + 1) * 50 }}">
                    @include('components.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-16 flex justify-center" data-aos="fade-up">
            {{ $products->appends(request()->query())->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-20" data-aos="fade-up">
            <div class="w-24 h-24 mx-auto bg-gray-100 rounded flex items-center justify-center mb-6">
                <svg class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <h3 class="text-2xl font-heading font-semibold text-gray-700 mb-3">Belum Ada Produk</h3>
            <p class="text-gray-500 mb-6">Produk untuk kategori ini belum tersedia.</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-brand-600 font-semibold hover:text-brand-700 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                </svg>
                Lihat Semua Produk
            </a>
        </div>
        @endif
    </div>
</section>
@endsection
