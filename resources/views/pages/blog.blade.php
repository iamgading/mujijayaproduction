@extends('layouts.app')

@section('title', 'Artikel & Tips')

@section('content')
<!-- Header -->
<div class="bg-[#0C2C55] py-20 font-sans">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 text-center">
        <h1 class="text-3xl md:text-5xl font-black text-white mb-4">Artikel & Tips</h1>
        <p class="text-gray-300 max-w-2xl mx-auto text-lg">
            Informasi menarik seputar perawatan burung, tips lomba, dan edukasi lainnya dari Muji Jaya.
        </p>
    </div>
</div>

<!-- Blog Content -->
<section class="py-16 bg-gray-50 min-h-screen font-sans">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        
        <!-- Featured Article (First Item) -->
        @if(count($articles) > 0)
            @php $featured = $articles[0]; @endphp
            <div class="mb-16 rounded-2xl overflow-hidden bg-white shadow-lg grid md:grid-cols-2 group">
                <div class="bg-gray-200 h-64 md:h-auto overflow-hidden relative">
                    {{-- Placeholder Image --}}
                    <div class="absolute inset-0 bg-[#0C2C55]/10 flex items-center justify-center text-[#0C2C55]/20">
                        <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M19 5v14H5V5h14m0-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/><path d="M14 17H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                    </div>
                </div>
                <div class="p-8 md:p-12 flex flex-col justify-center">
                    <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
                        <span class="px-3 py-1 bg-[#0C2C55]/10 text-[#0C2C55] rounded-full font-bold text-xs uppercase">{{ $featured['category'] }}</span>
                        <span>{{ $featured['date'] }}</span>
                    </div>
                    <a href="{{ route('blog.show', $featured['slug']) }}">
                        <h2 class="text-3xl font-black text-gray-900 mb-4 group-hover:text-[#8B0000] transition-colors">{{ $featured['title'] }}</h2>
                    </a>
                    <p class="text-gray-600 mb-6 line-clamp-3">{{ $featured['excerpt'] }}</p>
                    <div class="flex items-center justify-between mt-auto">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-gray-200"></div>
                            <span class="text-sm font-semibold text-gray-900">{{ $featured['author'] }}</span>
                        </div>
                        <a href="{{ route('blog.show', $featured['slug']) }}" class="text-[#8B0000] font-bold text-sm hover:underline">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Articles Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach(array_slice($articles, 1) as $article)
                <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow group flex flex-col h-full border border-gray-100">
                    <div class="h-48 bg-gray-100 relative overflow-hidden">
                        {{-- Placeholder Image --}}
                        <div class="absolute inset-0 bg-[#0C2C55]/5 flex items-center justify-center text-[#0C2C55]/20">
                            <svg class="w-16 h-16" fill="currentColor" viewBox="0 0 24 24"><path d="M14 17H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                        </div>
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center gap-3 text-xs text-gray-500 mb-3">
                            <span class="font-bold text-[#0C2C55]">{{ $article['category'] }}</span>
                            <span>&bull;</span>
                            <span>{{ $article['date'] }}</span>
                        </div>
                        <a href="{{ route('blog.show', $article['slug']) }}" class="block mb-3">
                            <h3 class="text-xl font-bold text-gray-900 leading-tight group-hover:text-[#8B0000] transition-colors line-clamp-2">
                                {{ $article['title'] }}
                            </h3>
                        </a>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $article['excerpt'] }}</p>
                        <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-xs text-gray-500">{{ $article['read_time'] }} baca</span>
                            <a href="{{ route('blog.show', $article['slug']) }}" class="text-[#0C2C55] hover:text-[#8B0000] font-semibold text-sm">Baca &rarr;</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

    </div>
</section>
@endsection
