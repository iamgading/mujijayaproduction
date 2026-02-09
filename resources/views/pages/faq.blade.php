@extends('layouts.app')

@section('title', 'FAQ - Pertanyaan Umum')

@section('content')
<!-- Page Header - BnR Indonesia Style -->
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
            <span class="inline-block text-gray-300 font-semibold text-sm uppercase tracking-wider mb-4">Bantuan</span>
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-heading font-bold text-white leading-tight">Pertanyaan Umum</h1>
            <p class="mt-6 text-lg text-white/90 leading-relaxed max-w-2xl mx-auto">
                Temukan jawaban untuk pertanyaan yang sering ditanyakan tentang produk dan layanan kami
            </p>
        </div>
    </div>
</section>

<!-- Search Bar -->
<section class="py-8 bg-gray-50 border-b border-gray-100 sticky top-20 z-40">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input type="text" 
                   id="faq-search" 
                   placeholder="Cari pertanyaan..." 
                   class="w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent transition-all text-gray-700">
        </div>
    </div>
</section>

<!-- Category Navigation -->
<section class="py-6 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-3 justify-center" id="category-nav">
            <button class="category-btn active px-5 py-2.5 text-sm font-semibold bg-black text-white rounded transition-all" data-category="all">
                Semua
            </button>
            @foreach($faqs as $faq)
            <button class="category-btn px-5 py-2.5 text-sm font-semibold bg-white border border-gray-200 text-gray-700 hover:border-black hover:text-black rounded transition-all" data-category="{{ Str::slug($faq['category']) }}">
                {{ $faq['category'] }}
            </button>
            @endforeach
        </div>
    </div>
</section>

<!-- FAQ Content -->
<section class="py-16 bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @foreach($faqs as $index => $faq)
        <div class="faq-category mb-12" data-category="{{ Str::slug($faq['category']) }}" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
            <!-- Category Header -->
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 bg-white rounded flex items-center justify-center border border-gray-200">
                    @if($faq['icon'] === 'shopping-cart')
                    <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    @elseif($faq['icon'] === 'truck')
                    <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                    </svg>
                    @elseif($faq['icon'] === 'package')
                    <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    @elseif($faq['icon'] === 'credit-card')
                    <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                    @elseif($faq['icon'] === 'users')
                    <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    @endif
                </div>
                <div>
                    <h2 class="text-xl font-heading font-bold text-gray-900">{{ $faq['category'] }}</h2>
                    <p class="text-sm text-gray-500">{{ count($faq['questions']) }} pertanyaan</p>
                </div>
            </div>
            
            <!-- Questions Accordion -->
            <div class="space-y-3">
                @foreach($faq['questions'] as $qIndex => $qa)
                <div class="faq-item bg-white border border-gray-100 rounded overflow-hidden hover:border-black transition-colors">
                    <button class="faq-toggle w-full px-6 py-5 flex items-center justify-between text-left">
                        <span class="font-semibold text-gray-900 pr-4">{{ $qa['question'] }}</span>
                        <span class="faq-icon flex-shrink-0 w-8 h-8 bg-gray-100 rounded flex items-center justify-center transition-all">
                            <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </button>
                    <div class="faq-content hidden px-6 pb-5">
                        <p class="text-gray-600 leading-relaxed">{{ $qa['answer'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
        
        <!-- No Results Message -->
        <div id="no-results" class="hidden text-center py-12">
            <div class="w-20 h-20 bg-gray-100 rounded flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak Ditemukan</h3>
            <p class="text-gray-600">Tidak ada pertanyaan yang cocok dengan pencarian Anda</p>
        </div>
    </div>
</section>

<!-- Still Have Questions CTA -->
<section class="py-16 bg-white">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <div class="bg-black p-10 md:p-12 relative overflow-hidden rounded">
            {{-- Decorative Wave Pattern --}}
            <div class="absolute left-0 top-0 bottom-0 w-1/3 pointer-events-none opacity-10">
                <svg class="w-full h-full" viewBox="0 0 200 400" fill="none" stroke="white" stroke-width="0.5" preserveAspectRatio="none">
                    @for($i = 0; $i < 12; $i++)
                    <path d="M{{ -50 + $i * 20 }} 0 Q{{ 50 + $i * 15 }} {{ 100 + $i * 10 }} {{ -30 + $i * 18 }} 200 Q{{ 80 + $i * 12 }} {{ 300 + $i * 8 }} {{ -50 + $i * 20 }} 400" stroke-linecap="round"/>
                    @endfor
                </svg>
            </div>
            <div class="absolute right-0 top-0 bottom-0 w-1/3 pointer-events-none opacity-10">
                <svg class="w-full h-full" viewBox="0 0 200 400" fill="none" stroke="white" stroke-width="0.5" preserveAspectRatio="none">
                    @for($i = 0; $i < 12; $i++)
                    <path d="M{{ 250 - $i * 20 }} 0 Q{{ 150 - $i * 15 }} {{ 100 + $i * 10 }} {{ 230 - $i * 18 }} 200 Q{{ 120 - $i * 12 }} {{ 300 + $i * 8 }} {{ 250 - $i * 20 }} 400" stroke-linecap="round"/>
                    @endfor
                </svg>
            </div>
            
            <div class="relative">
                <div class="w-16 h-16 bg-white/10 rounded flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                
                <h2 class="text-2xl md:text-3xl font-heading font-bold text-white mb-4">
                    Masih Ada Pertanyaan?
                </h2>
                <p class="text-gray-300 text-lg mb-8">
                    Tim kami siap membantu menjawab pertanyaan Anda
                </p>
                
                @php
                    $whatsappNumber = config('mujijaya.contact.whatsapp');
                    $message = urlencode('Halo ' . config('mujijaya.name') . ', saya ingin bertanya tentang:');
                    $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$message}";
                @endphp
                
                <a href="{{ $whatsappLink }}" 
                   target="_blank"
                   rel="noopener"
                   class="inline-flex items-center justify-center gap-3 px-8 py-4 bg-white text-black font-bold text-lg rounded hover:bg-gray-200 transition-all shadow-lg hover:shadow-xl">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // FAQ Accordion
    document.querySelectorAll('.faq-toggle').forEach(button => {
        button.addEventListener('click', () => {
            const content = button.nextElementSibling;
            const icon = button.querySelector('.faq-icon');
            
            // Close others in same category
            const parent = button.closest('.faq-category');
            parent.querySelectorAll('.faq-content').forEach(c => {
                if (c !== content) {
                    c.classList.add('hidden');
                    c.previousElementSibling.querySelector('.faq-icon').classList.remove('rotate-180', 'bg-black', 'text-white');
                }
            });
            
            // Toggle current
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
            icon.classList.toggle('bg-black');
            icon.classList.toggle('text-white');
        });
    });
    
    // Category Filter
    const categoryBtns = document.querySelectorAll('.category-btn');
    const faqCategories = document.querySelectorAll('.faq-category');
    
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            categoryBtns.forEach(b => {
                b.classList.remove('active', 'bg-black', 'text-white');
                b.classList.add('bg-white', 'border', 'border-gray-200', 'text-gray-700');
            });
            btn.classList.add('active', 'bg-black', 'text-white');
            btn.classList.remove('bg-white', 'border', 'border-gray-200', 'text-gray-700');
            
            const filter = btn.dataset.category;
            
            faqCategories.forEach(cat => {
                if (filter === 'all' || cat.dataset.category === filter) {
                    cat.style.display = 'block';
                } else {
                    cat.style.display = 'none';
                }
            });
        });
    });
    
    // Search
    const searchInput = document.getElementById('faq-search');
    const noResults = document.getElementById('no-results');
    
    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        let hasResults = false;
        
        document.querySelectorAll('.faq-item').forEach(item => {
            const question = item.querySelector('.faq-toggle span').textContent.toLowerCase();
            const answer = item.querySelector('.faq-content p').textContent.toLowerCase();
            
            if (question.includes(query) || answer.includes(query)) {
                item.style.display = 'block';
                hasResults = true;
            } else {
                item.style.display = 'none';
            }
        });
        
        // Show/hide no results message
        noResults.classList.toggle('hidden', hasResults || query === '');
        
        // Show all categories when searching
        if (query) {
            faqCategories.forEach(cat => {
                const visibleItems = cat.querySelectorAll('.faq-item[style="display: block;"]');
                cat.style.display = visibleItems.length > 0 ? 'block' : 'none';
            });
        } else {
            faqCategories.forEach(cat => cat.style.display = 'block');
        }
    });
</script>
@endpush
