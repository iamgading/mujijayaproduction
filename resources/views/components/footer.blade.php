<footer class="bg-gray-900 border-t border-gray-800 text-gray-400">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Company Info -->
            <div>
                <a href="{{ route('home') }}" class="inline-block mb-6 group">
                    <div class="flex flex-col leading-none">
                        <span class="text-white font-black text-2xl tracking-tighter uppercase font-sans">
                            MUJI JAYA
                        </span>
                        <span class="text-[#8B0000] text-[10px] font-bold tracking-[0.2em] uppercase mt-1 inline-block w-fit">
                            PRODUCTION
                        </span>
                    </div>
                </a>

                <p class="text-gray-400 leading-relaxed mb-6 text-sm">
                    {{ config('mujijaya.tagline') }}. Menyediakan berbagai aksesoris burung berkualitas dengan harga terjangkau.
                </p>
                
                <!-- Social Media -->
                <div class="flex items-center gap-3">
                    @if(config('mujijaya.social.instagram'))
                    <a href="{{ config('mujijaya.social.instagram') }}"
                       target="_blank"
                       rel="noopener"
                       class="w-10 h-10 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:bg-[#0C2C55] hover:text-white transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    @endif

                    @if(config('mujijaya.social.facebook'))
                    <a href="{{ config('mujijaya.social.facebook') }}"
                       target="_blank"
                       rel="noopener"
                       class="w-10 h-10 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:bg-[#0C2C55] hover:text-white transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    @endif

                    @if(config('mujijaya.social.tiktok'))
                    <a href="{{ config('mujijaya.social.tiktok') }}"
                       target="_blank"
                       rel="noopener"
                       class="w-10 h-10 bg-gray-800 rounded flex items-center justify-center text-gray-400 hover:bg-[#0C2C55] hover:text-white transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/>
                        </svg>
                    </a>
                    @endif
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-bold text-white mb-6">Menu</h3>
                <ul class="space-y-4 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-400 hover:text-white hover:pl-2 transition-all">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ route('products.index') }}" class="text-gray-400 hover:text-white hover:pl-2 transition-all">Produk</a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="text-gray-400 hover:text-white hover:pl-2 transition-all">Tentang Kami</a>
                    </li>
                    <li>
                        <a href="{{ route('blog') }}" class="text-gray-400 hover:text-white hover:pl-2 transition-all">Artikel</a>
                    </li>
                    <li>
                        <a href="{{ route('contact.index') }}" class="text-gray-400 hover:text-white hover:pl-2 transition-all">Hubungi Kami</a>
                    </li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div>
                <h3 class="text-lg font-bold text-white mb-6">Kontak</h3>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-[#0C2C55] mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="text-gray-400">{{ config('mujijaya.contact.full_address') }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-[#0C2C55] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <a href="tel:{{ config('mujijaya.contact.phone') }}" class="text-gray-400 hover:text-white transition-colors">
                            {{ config('mujijaya.contact.phone') }}
                        </a>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-[#0C2C55] flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <a href="mailto:{{ config('mujijaya.contact.email') }}" class="text-gray-400 hover:text-white transition-colors">
                            {{ config('mujijaya.contact.email') }}
                        </a>
                    </li>
                </ul>
                
                <!-- Embedded Map -->
                <div class="mt-6 w-full h-40 rounded-lg overflow-hidden border border-gray-700">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126438.33806394334!2d111.40059535000001!3d-7.404835650000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e79e6022e3612af%3A0x3027a76e352bea0!2sKabupaten%20Ngawi%2C%20Jawa%20Timur!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <!-- Operational Hours -->
            <div>
                <h3 class="text-lg font-bold text-white mb-6">Jam Operasional</h3>
                <div class="bg-gray-800 p-5 rounded border border-gray-700">
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Senin - Jumat</span>
                            <span class="text-white font-medium">08.00 - 17.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Sabtu</span>
                            <span class="text-white font-medium">08.00 - 15.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-400">Minggu</span>
                            <span class="text-red-500">Tutup</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bottom Bar -->
    <div class="border-t border-gray-800 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-500 text-xs">
                    &copy; {{ date('Y') }} {{ config('mujijaya.name') }}. All rights reserved.
                </p>
                <p class="text-gray-500 text-xs">
                    Proudly powered by Love & Passion
                </p>
            </div>
        </div>
    </div>
</footer>
