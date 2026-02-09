@extends('layouts.app')

@section('title', $article['title'])
@section('meta_description', $article->excerpt)
@section('meta_image', $article->image_url)

@section('content')
<!-- Progress Bar -->
<div class="fixed top-0 left-0 w-full h-1 z-50">
    <div class="h-full bg-black width-0" id="readingProgress"></div>
</div>

<article class="font-sans min-h-screen bg-white">
    <!-- Header / Cover -->
    <header class="bg-black py-20 md:py-32 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(white 1px, transparent 1px); background-size: 24px 24px;"></div>
        <div class="max-w-4xl mx-auto px-6 relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/10 text-white rounded-full text-sm font-semibold mb-6 backdrop-blur-sm">
                <span>{{ $article['category'] }}</span>
                <span>&bull;</span>
                <span>{{ $article['read_time'] }} baca</span>
            </div>
            <h1 class="text-3xl md:text-5xl lg:text-6xl font-black text-white leading-tight mb-8">
                {{ $article['title'] }}
            </h1>
            <div class="flex items-center justify-center gap-4 text-white/80">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-white/20 rounded-full"></div>
                    <div class="text-left">
                        <p class="font-bold text-white text-sm">{{ $article['author'] }}</p>
                        <p class="text-xs">{{ $article['date'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Content -->
    <div class="max-w-3xl mx-auto px-6 py-16">
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 mb-8 overflow-x-auto whitespace-nowrap">
            <a href="{{ route('home') }}" class="hover:text-black">Beranda</a>
            <span class="mx-2">/</span>
            <a href="{{ route('blog') }}" class="hover:text-black">Artikel</a>
            <span class="mx-2">/</span>
            <span class="text-gray-900 truncate">{{ Str::limit($article['title'], 30) }}</span>
        </nav>

        <div class="prose prose-lg prose-headings:font-bold prose-headings:text-black prose-a:text-black max-w-none">
            {!! $article['content'] !!}
        </div>

        <!-- Share & Tags -->
        <div class="mt-12 pt-8 border-t border-gray-100">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-gray-600 font-semibold">Bagikan artikel ini:</div>
                <div class="flex gap-2">
                    <button class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition-colors">
                        <span class="sr-only">Facebook</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                    </button>
                    <button class="w-10 h-10 rounded-full bg-sky-500 text-white flex items-center justify-center hover:bg-sky-600 transition-colors">
                        <span class="sr-only">Twitter</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
                    </button>
                    <button class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center hover:bg-green-600 transition-colors">
                        <span class="sr-only">WhatsApp</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.017-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    </button>
                    <button class="w-10 h-10 rounded-full bg-gray-600 text-white flex items-center justify-center hover:bg-gray-700 transition-colors" onclick="navigator.clipboard.writeText(window.location.href); alert('Link disalin!')">
                        <span class="sr-only">Copy Link</span>
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Related Articles -->
        @if(isset($relatedArticles) && count($relatedArticles) > 0)
            <div class="mt-16">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Artikel Terkait</h3>
                <div class="grid md:grid-cols-2 gap-6">
                    @foreach($relatedArticles as $related)
                        <a href="{{ route('blog.show', $related['slug']) }}" class="block p-6 border border-gray-100 rounded-xl hover:bg-gray-50 hover:border-black transition-all group">
                            <span class="text-xs font-bold text-black">{{ $related['category'] }}</span>
                            <h4 class="text-lg font-bold text-gray-900 mt-2 group-hover:underline">{{ $related['title'] }}</h4>
                            <span class="text-xs text-gray-400 mt-4 block">{{ $related['date'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
        
        <!-- Back Button -->
        <div class="mt-12 text-center">
            <a href="{{ route('blog') }}" class="inline-block px-8 py-3 bg-gray-100 text-gray-700 font-semibold rounded-full hover:bg-gray-200 transition-colors">
                &larr; Kembali ke Artikel
            </a>
        </div>
    </div>
</article>

<script>
    // Simple reading progress bar
    window.onscroll = function() {
        var winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        var height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        var scrolled = (winScroll / height) * 100;
        document.getElementById("readingProgress").style.width = scrolled + "%";
    };
</script>
@endsection
