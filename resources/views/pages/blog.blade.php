@extends('layouts.app')

@section('title', 'Artikel & Tips')

@section('content')
<!-- Page Header -->
<section class="relative bg-brand-600 py-20 overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl" data-aos="fade-up">
            <span class="inline-block text-brand-300 font-semibold text-sm uppercase tracking-wider mb-4">Blog</span>
            <h1 class="text-4xl md:text-5xl font-heading font-bold text-white leading-tight">Artikel & Tips</h1>
            <p class="mt-6 text-xl text-gray-300 leading-relaxed">
                Tips perawatan burung, panduan memilih aksesoris, dan informasi seputar dunia burung ocehan
            </p>
        </div>
    </div>
</section>

<!-- Category Filter -->
<section class="py-6 bg-[#F3F2EC] border-b border-gray-100 sticky top-20 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-3" id="blog-filters">
            @foreach($categories as $category)
            <button class="filter-btn px-5 py-2.5 text-sm font-semibold transition-all {{ $loop->first ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}" data-filter="{{ $category === 'Semua' ? 'all' : Str::slug($category) }}">
                {{ $category }}
            </button>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Article -->
@php $featuredArticle = collect($articles)->where('featured', true)->first(); @endphp
@if($featuredArticle)
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('blog.show', $featuredArticle['slug']) }}" class="block group" data-aos="fade-up">
            <div class="grid lg:grid-cols-2 gap-8 bg-white overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300">
                <!-- Image -->
                <div class="aspect-video lg:aspect-auto bg-gradient-to-br from-brand-100 to-brand-200 flex items-center justify-center">
                    <svg class="w-24 h-24 text-brand-400 group-hover:scale-110 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
                
                <!-- Content -->
                <div class="p-8 lg:p-12 flex flex-col justify-center">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-3 py-1 bg-brand-100 text-brand-700 text-xs font-semibold">{{ $featuredArticle['category'] }}</span>
                        <span class="text-gray-400 text-sm">{{ $featuredArticle['date'] }}</span>
                    </div>
                    
                    <h2 class="text-2xl lg:text-3xl font-heading font-bold text-gray-900 group-hover:text-brand-600 transition-colors">
                        {{ $featuredArticle['title'] }}
                    </h2>
                    
                    <p class="mt-4 text-gray-600 leading-relaxed">
                        {{ $featuredArticle['excerpt'] }}
                    </p>
                    
                    <div class="mt-6 flex items-center gap-4">
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            {{ $featuredArticle['author'] }}
                        </div>
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $featuredArticle['read_time'] }} baca
                        </div>
                    </div>
                    
                    <div class="mt-8">
                        <span class="inline-flex items-center gap-2 text-brand-600 font-semibold group-hover:gap-3 transition-all">
                            Baca Selengkapnya
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
        </a>
    </div>
</section>
@endif

<!-- All Articles -->
<section class="py-16 bg-[#F3F2EC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <h2 class="text-2xl font-heading font-bold text-gray-900">Semua Artikel</h2>
            <span class="text-sm text-gray-500">{{ count($articles) }} artikel</span>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $index => $article)
            <article class="article-card group bg-white overflow-hidden border border-gray-100 hover:border-brand-200 hover:shadow-lg transition-all duration-300" 
                     data-category="{{ Str::slug($article['category']) }}"
                     data-aos="fade-up" 
                     data-aos-delay="{{ ($index % 3) * 100 }}">
                <!-- Image -->
                <div class="aspect-video bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center relative overflow-hidden">
                    <svg class="w-12 h-12 text-gray-300 group-hover:scale-110 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    
                    <!-- Category Badge -->
                    <span class="absolute top-4 left-4 px-3 py-1 bg-white/90 backdrop-blur-sm text-brand-700 text-xs font-semibold">
                        {{ $article['category'] }}
                    </span>
                </div>
                
                <!-- Content -->
                <div class="p-6">
                    <div class="flex items-center gap-3 text-sm text-gray-500 mb-3">
                        <span>{{ $article['date'] }}</span>
                        <span class="w-1 h-1 bg-gray-300"></span>
                        <span>{{ $article['read_time'] }} baca</span>
                    </div>
                    
                    <h3 class="font-heading font-bold text-gray-900 group-hover:text-brand-600 transition-colors line-clamp-2">
                        <a href="{{ route('blog.show', $article['slug']) }}">
                            {{ $article['title'] }}
                        </a>
                    </h3>
                    
                    <p class="mt-3 text-gray-600 text-sm leading-relaxed line-clamp-2">
                        {{ $article['excerpt'] }}
                    </p>
                    
                    <a href="{{ route('blog.show', $article['slug']) }}" class="mt-5 inline-flex items-center gap-2 text-sm text-brand-600 font-semibold hover:gap-3 transition-all">
                        Baca Artikel
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

<!-- Newsletter CTA -->
<section class="py-16 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <div class="w-16 h-16 bg-brand-100 flex items-center justify-center mx-auto mb-6">
            <svg class="w-8 h-8 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>
        
        <h2 class="text-2xl md:text-3xl font-heading font-bold text-gray-900 mb-4">
            Dapatkan Tips Terbaru
        </h2>
        <p class="text-gray-600 text-lg mb-8">
            Ikuti update artikel dan promo menarik dari Muji Jaya melalui WhatsApp
        </p>
        
        @php
            $whatsappNumber = config('mujijaya.contact.whatsapp');
            $message = urlencode('Halo ' . config('mujijaya.name') . ', saya ingin update tips dan promo terbaru.');
            $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$message}";
        @endphp
        
        <a href="{{ $whatsappLink }}" 
           target="_blank"
           rel="noopener"
           class="btn-primary inline-flex items-center justify-center gap-3 px-8 py-4 text-white font-semibold text-lg">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
            Join Update via WhatsApp
        </a>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Category Filter
    const filterBtns = document.querySelectorAll('.filter-btn');
    const articleCards = document.querySelectorAll('.article-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Update active state
            filterBtns.forEach(b => {
                b.classList.remove('bg-brand-600', 'text-white');
                b.classList.add('bg-gray-100', 'text-gray-700');
            });
            btn.classList.add('bg-brand-600', 'text-white');
            btn.classList.remove('bg-gray-100', 'text-gray-700');

            const filter = btn.dataset.filter;

            // Filter articles
            articleCards.forEach(card => {
                if (filter === 'all' || card.dataset.category === filter) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
</script>
@endpush
