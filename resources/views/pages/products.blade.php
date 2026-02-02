@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<!-- Page Header -->
<section class="relative bg-brand-950 py-20 overflow-hidden">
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
            <span class="inline-block text-gray-400 font-semibold text-sm uppercase tracking-wider mb-4">Produk Kami</span>
            <h1 class="text-4xl md:text-5xl font-heading font-bold text-white leading-tight">Katalog Produk</h1>
            <p class="mt-6 text-xl text-gray-400 leading-relaxed">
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
                   class="px-5 py-2.5 text-sm font-semibold transition-all {{ $activeCategory === 'all' ? 'bg-brand-950 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Semua Produk
                </a>
                @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                   class="px-5 py-2.5 text-sm font-semibold transition-all {{ $activeCategory === $category->slug ? 'bg-brand-950 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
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
            <div class="w-24 h-24 mx-auto bg-gray-100 flex items-center justify-center mb-6">
                <svg class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
            </div>
            <h3 class="text-2xl font-heading font-semibold text-gray-700 mb-3">Belum Ada Produk</h3>
            <p class="text-gray-500 mb-6">Produk untuk kategori ini belum tersedia.</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-brand-600 font-semibold hover:text-gray-600 transition-colors">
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
