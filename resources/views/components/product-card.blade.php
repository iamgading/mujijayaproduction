<!-- Product Card Component -->
<div class="group bg-[#F3F2EC] overflow-hidden border border-gray-200 hover:border-gray-400 transition-all duration-300 card-hover">
    <!-- Product Image -->
    <a href="{{ route('products.show', $product->slug) }}" class="block relative aspect-square bg-gray-100 overflow-hidden">
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" 
                 alt="{{ $product->name }}" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @else
            <div class="w-full h-full flex items-center justify-center">
                <svg class="w-16 h-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
        @endif
        
        <!-- Featured Badge -->
        @if($product->is_featured)
        <div class="absolute top-3 left-3">
            <span class="inline-flex items-center gap-1 bg-brand-600 text-white text-xs font-semibold px-3 py-1.5">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                Unggulan
            </span>
        </div>
        @endif
        
        <!-- Quick View Overlay -->
        <div class="absolute inset-0 bg-brand-950/0 group-hover:bg-brand-950/10 transition-colors duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
            <span class="bg-white text-gray-900 font-medium px-4 py-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                Lihat Detail
            </span>
        </div>
    </a>
    
    <!-- Product Info -->
    <div class="p-5">
        <!-- Category -->
        @if($product->category)
        <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $product->category->name }}</span>
        @endif
        
        <!-- Product Name -->
        <h3 class="mt-2">
            <a href="{{ route('products.show', $product->slug) }}" 
               class="text-lg font-heading font-semibold text-gray-900 hover:text-gray-600 transition-colors line-clamp-2">
                {{ $product->name }}
            </a>
        </h3>
        
        <!-- Description -->
        @if($product->short_description)
        <p class="mt-2 text-sm text-gray-500 line-clamp-2">{{ $product->short_description }}</p>
        @endif
        
        <!-- Price & CTA -->
        <div class="mt-4 flex items-center justify-between">
            @if($product->price)
            <div>
                <span class="text-xl font-bold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            </div>
            @else
            <span class="text-gray-600 font-medium">Hubungi Kami</span>
            @endif
            
            @php
                $whatsappNumber = config('mujijaya.contact.whatsapp');
                $message = urlencode('Halo, saya tertarik dengan produk ' . $product->name . '. Apakah produk ini tersedia?');
                $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$message}";
            @endphp
            
            <a href="{{ $whatsappLink }}" 
               target="_blank"
               rel="noopener"
               class="w-10 h-10 bg-brand-600 flex items-center justify-center text-white hover:bg-brand-700 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
            </a>
        </div>
    </div>
</div>
