@extends('layouts.app')

@section('title', $article['title'])

@section('content')
<!-- Breadcrumb -->
<section class="bg-gray-50 py-4">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center gap-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-brand-600 transition-colors">Beranda</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="{{ route('blog') }}" class="text-gray-500 hover:text-brand-600 transition-colors">Artikel</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-gray-900 font-medium truncate">{{ Str::limit($article['title'], 40) }}</span>
        </nav>
    </div>
</section>

<!-- Article Header -->
<section class="py-12 bg-[#F3F2EC]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <span class="inline-block px-4 py-1.5 bg-brand-100 text-brand-700 text-sm font-semibold mb-6">
            {{ $article['category'] }}
        </span>
        
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-heading font-bold text-gray-900 leading-tight">
            {{ $article['title'] }}
        </h1>
        
        <div class="mt-8 flex flex-wrap items-center justify-center gap-6 text-gray-500">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-brand-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <span class="font-medium text-gray-700">{{ $article['author'] }}</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span>{{ $article['date'] }}</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ $article['read_time'] }} baca</span>
            </div>
        </div>
    </div>
</section>

<!-- Featured Image -->
<section class="pb-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" data-aos="zoom-in">
        <div class="aspect-video bg-gradient-to-br from-brand-100 to-brand-200 flex items-center justify-center shadow-lg">
            <svg class="w-24 h-24 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
    </div>
</section>

<!-- Article Content -->
<section class="py-12 bg-[#F3F2EC]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <article class="prose prose-lg max-w-none" data-aos="fade-up">
            <style>
                .prose h2 {
                    font-family: 'Outfit', system-ui, sans-serif;
                    font-weight: 700;
                    color: #1f2937;
                    margin-top: 2.5rem;
                    margin-bottom: 1rem;
                }
                .prose p {
                    color: #4b5563;
                    line-height: 1.8;
                    margin-bottom: 1.5rem;
                }
                .prose .lead {
                    font-size: 1.25rem;
                    color: #374151;
                    font-weight: 500;
                    border-left: 4px solid #1B4332;
                    padding-left: 1.5rem;
                    margin-bottom: 2rem;
                }
                .prose blockquote {
                    background: #f9fafb;
                    border-left: 4px solid #1B4332;
                    padding: 1.5rem 2rem;
                    margin: 2rem 0;
                    border-radius: 0 1rem 1rem 0;
                    font-style: italic;
                    color: #374151;
                }
                .prose ul, .prose ol {
                    margin: 1.5rem 0;
                    padding-left: 1.5rem;
                }
                .prose li {
                    color: #4b5563;
                    margin-bottom: 0.5rem;
                }
            </style>
            
            {!! $article['content'] !!}
        </article>
        
        <!-- Share Buttons -->
        <div class="mt-12 pt-8 border-t border-gray-200" data-aos="fade-up">
            <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-4">Bagikan Artikel</h3>
            <div class="flex items-center gap-3">
                @php
                    $shareUrl = urlencode(request()->url());
                    $shareTitle = urlencode($article['title']);
                @endphp
                
                <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" 
                   target="_blank"
                   rel="noopener"
                   class="w-11 h-11 bg-green-500 flex items-center justify-center text-white hover:bg-green-600 transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    </svg>
                </a>
                
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}"
                   target="_blank"
                   rel="noopener"
                   class="w-11 h-11 bg-blue-600 flex items-center justify-center text-white hover:bg-blue-700 transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>
                
                <a href="https://twitter.com/intent/tweet?text={{ $shareTitle }}&url={{ $shareUrl }}"
                   target="_blank"
                   rel="noopener"
                   class="w-11 h-11 bg-gray-900 flex items-center justify-center text-white hover:bg-gray-800 transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                    </svg>
                </a>
                
                <button onclick="navigator.clipboard.writeText(window.location.href); alert('Link berhasil disalin!');"
                        class="w-11 h-11 bg-gray-200 flex items-center justify-center text-gray-700 hover:bg-gray-300 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Related Articles -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-heading font-bold text-gray-900 mb-10" data-aos="fade-up">Artikel Terkait</h2>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($relatedArticles as $index => $related)
            <article class="group bg-white overflow-hidden border border-gray-100 hover:border-brand-200 hover:shadow-lg transition-all duration-300" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <!-- Image -->
                <div class="aspect-video bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                    <svg class="w-10 h-10 text-gray-300 group-hover:scale-110 transition-transform duration-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
                
                <!-- Content -->
                <div class="p-6">
                    <div class="flex items-center gap-3 text-sm text-gray-500 mb-3">
                        <span class="text-brand-600 font-medium">{{ $related['category'] }}</span>
                        <span class="w-1 h-1 bg-gray-300"></span>
                        <span>{{ $related['date'] }}</span>
                    </div>
                    
                    <h3 class="font-heading font-bold text-gray-900 group-hover:text-brand-600 transition-colors">
                        <a href="{{ route('blog.show', $related['slug']) }}">
                            {{ $related['title'] }}
                        </a>
                    </h3>
                    
                    <a href="{{ route('blog.show', $related['slug']) }}" class="mt-4 inline-flex items-center gap-2 text-sm text-brand-600 font-semibold hover:gap-3 transition-all">
                        Baca Artikel
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
        
        <div class="text-center mt-12" data-aos="fade-up">
            <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 px-6 py-3 border-2 border-gray-300 text-gray-700 font-semibold hover:border-brand-600 hover:text-brand-600 transition-all">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Lihat Semua Artikel
            </a>
        </div>
    </div>
</section>
@endsection
