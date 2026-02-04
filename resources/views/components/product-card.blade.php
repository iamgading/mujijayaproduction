@props(['product'])

<!-- Simple Product Card -->
<div class="group flex flex-col items-center text-center">
    <!-- Image Area -->
    <div class="relative aspect-[4/5] w-full bg-gray-50 rounded-lg overflow-hidden border border-gray-100 mb-4 h-[300px]">
        <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500 ease-in-out bg-white"
                     loading="lazy">
            @else
                <div class="w-full h-full flex items-center justify-center bg-gray-50">
                    <svg class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
            @endif
        </a>
    </div>

    <!-- Product Info -->
    <h3 class="text-[#0C2C55] font-bold text-lg mb-1 line-clamp-2 px-2 hover:text-[#8B0000] transition-colors">
        <a href="{{ route('products.show', $product->slug) }}">
            {{ $product->name }}
        </a>
    </h3>
    
    <div class="text-gray-500 text-sm font-medium">
        Rp{{ number_format($product->price, 0, ',', '.') }}
    </div>
</div>
