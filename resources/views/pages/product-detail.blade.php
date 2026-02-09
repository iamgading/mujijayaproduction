@extends('layouts.app')

@section('title', $product->name)
@section('meta_description', Str::limit(strip_tags($product->description), 150))
@section('meta_image', $imageSrc ?? $product->image_url)

@section('content')
<!-- Breadcrumb -->
<section class="bg-gray-50 py-4 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center text-sm text-gray-600 flex-wrap gap-2">
            <a href="{{ route('home') }}" class="hover:text-black transition-colors">Beranda</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="{{ route('products.index') }}" class="hover:text-black transition-colors">Produk</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            @if($product->category)
            <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-black transition-colors">{{ $product->category->name }}</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            @endif
            <span class="text-gray-900 font-medium">{{ $product->name }}</span>
        </nav>
    </div>
</section>

<!-- Product Detail -->
<section class="py-12 bg-[#F3F2EC]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white p-6 md:p-10 rounded-2xl shadow-sm border border-gray-100">
            <!-- Product Info (Full Width) -->
            <div class="flex flex-col h-full" data-aos="fade-up">
                <!-- Back Button -->
                <div class="mb-6">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-50 border border-gray-200 text-gray-700 rounded-lg hover:bg-black hover:text-white transition-all text-sm font-semibold">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke Katalog
                    </a>
                </div>

                <!-- Category Badge -->
                @if($product->category)
                <div class="mb-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-black/5 text-black text-xs font-bold uppercase tracking-wider border border-black/10">
                        {{ $product->category->name }}
                    </span>
                </div>
                @endif
                
                <!-- Name -->
                <h1 class="text-3xl md:text-5xl font-black text-black tracking-tight leading-tight mb-4">
                    {{ $product->name }}
                </h1>
                
                <!-- Price -->
                <div class="mb-8 pb-8 border-b border-gray-200">
                    <p class="text-sm text-gray-500 mb-1 font-medium uppercase tracking-wide">Harga Spesial</p>
                    @if($product->price)
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-black text-black">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    @else
                    <span class="text-2xl font-bold text-black">Hubungi Admin</span>
                    @endif
                </div>

                <!-- Description -->
                <div class="mb-8">
                    <h3 class="font-heading font-semibold text-gray-900 mb-3 block">Deskripsi Produk</h3>
                    <div class="text-gray-600 leading-relaxed prose prose-sm max-w-none">
                        {!! nl2br(e($product->description)) !!}
                    </div>
                </div>

                <!-- Features (New) -->
                @if($product->features && is_array($product->features) && count($product->features) > 0)
                <div class="mb-8">
                    <h3 class="font-heading font-semibold text-gray-900 mb-4">Fitur Unggulan</h3>
                    <ul class="space-y-2">
                        @foreach($product->features as $feature)
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-gray-700">{{ $feature }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Specifications Table -->
                @if($product->specifications && is_array($product->specifications) && count($product->specifications) > 0)
                <div class="mb-8">
                    <h3 class="font-heading font-semibold text-gray-900 mb-4">Spesifikasi</h3>
                    <div class="bg-gray-50 overflow-hidden border border-gray-100 rounded-lg">
                        <table class="w-full text-sm text-left">
                            <tbody class="divide-y divide-gray-100">
                                @foreach($product->specifications as $key => $spec)
                                    @if(is_array($spec) && isset($spec['key']) && isset($spec['value']))
                                        {{-- New Format: [['key' => '...', 'value' => '...']] --}}
                                        <tr class="hover:bg-gray-100">
                                            <td class="px-4 py-3 font-medium text-gray-600 w-1/3">{{ $spec['key'] }}</td>
                                            <td class="px-4 py-3 text-gray-900">{{ $spec['value'] }}</td>
                                        </tr>
                                    @elseif(!is_array($spec))
                                        {{-- Old/Static Format: ['Label' => 'Value'] --}}
                                        <tr class="hover:bg-gray-100">
                                            <td class="px-4 py-3 font-medium text-gray-600 w-1/3">{{ $key }}</td>
                                            <td class="px-4 py-3 text-gray-900">{{ $spec }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
                
                <!-- Order Buttons -->
                <div class="mt-10">
                    <a href="{{ $product->whatsapp_link }}" 
                       target="_blank"
                       rel="noopener"
                       class="flex items-center justify-center gap-3 w-full px-6 py-4 bg-[#25D366] text-white font-bold text-lg rounded-full hover:bg-[#128C7E] hover:-translate-y-1 transition-all shadow-md">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        Beli via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>

<!-- Related Products -->
@if($relatedProducts->count() > 0)
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10" data-aos="fade-up">
            <div>
                <span class="text-black font-semibold text-sm uppercase tracking-wider">Produk Serupa</span>
                <h2 class="mt-1 text-2xl md:text-3xl font-heading font-bold text-gray-900">Anda Mungkin Suka</h2>
            </div>
            <a href="{{ route('products.index') }}" class="hidden sm:inline-flex items-center gap-2 text-black font-semibold hover:underline transition-colors">
                Lihat Semua
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($relatedProducts as $index => $related)
                <div data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                    @include('components.product-card', ['product' => $related])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection


