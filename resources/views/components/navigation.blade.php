<!-- Main Navigation -->
<nav id="main-nav" class="bg-white fixed top-0 left-0 right-0 z-50 transition-all duration-300 border-b border-gray-200 font-sans shadow-sm" style="background-color: #ffffff !important;">
    <div id="navbar-content" class="max-w-[1440px] mx-auto px-6 lg:px-12 transition-opacity duration-300">
        <div class="flex justify-between items-center h-20">
            <!-- Left: Logo Area -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('img/LOGOMMK.png') }}" alt="Muji Jaya Logo" class="h-14 w-auto object-contain">
            </a>

            <!-- Center: Menu Items (BnR Style) -->
            <div class="hidden lg:flex items-center gap-8">
                <!-- Beranda -->
                <a href="{{ route('home') }}" class="relative text-[15px] font-medium transition-colors pb-1 {{ request()->routeIs('home') ? 'text-black font-bold' : 'text-gray-600 hover:text-black' }} group">
                    Beranda
                    <span class="absolute bottom-0 left-0 h-[2px] bg-black transition-all duration-300 {{ request()->routeIs('home') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                
                <!-- Tentang Kami -->
                <a href="{{ route('about') }}" class="relative text-[15px] font-medium transition-colors pb-1 {{ request()->routeIs('about') ? 'text-black font-bold' : 'text-gray-600 hover:text-black' }} group">
                    Tentang Kami
                    <span class="absolute bottom-0 left-0 h-[2px] bg-black transition-all duration-300 {{ request()->routeIs('about') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                
                <!-- Produk -->
                <a href="{{ route('products.index') }}" class="relative text-[15px] font-medium transition-colors pb-1 {{ request()->routeIs('products.*') ? 'text-black font-bold' : 'text-gray-600 hover:text-black' }} group">
                    Produk
                    <span class="absolute bottom-0 left-0 h-[2px] bg-black transition-all duration-300 {{ request()->routeIs('products.*') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>

                
                <!-- Kontak Kami -->
                <a href="{{ route('contact.index') }}" class="relative text-[15px] font-medium transition-colors pb-1 {{ request()->routeIs('contact.*') ? 'text-black font-bold' : 'text-gray-600 hover:text-black' }} group">
                    Kontak Kami
                    <span class="absolute bottom-0 left-0 h-[2px] bg-black transition-all duration-300 {{ request()->routeIs('contact.*') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
            </div>

            <!-- Right: Actions -->
            <div class="flex items-center gap-6">
            <!-- Admin Button (Green WA) -->
                @php
                    $whatsappNumber = config('mujijaya.contact.whatsapp');
                    $message = urlencode('Halo Muji Jaya, saya ingin bertanya tentang produk Anda.');
                @endphp
                <a href="https://wa.me/{{ $whatsappNumber }}?text={{ $message }}" target="_blank" rel="noopener" class="hidden sm:inline-flex items-center justify-center gap-2 px-5 py-2.5 text-white font-bold text-sm rounded-full transition-all duration-300 nav-admin-btn" style="background-color: #25D366 !important; color: #ffffff !important;">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    ADMIN MJP
                </a>
                
                <style>
                    .nav-admin-btn {
                        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
                    }
                    .nav-admin-btn:hover {
                        box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
                    }
                </style>

                <!-- Mobile Menu Button (Enhanced Visibility) -->
                <button id="mobile-menu-button" class="lg:hidden p-2 bg-white text-black hover:bg-gray-50 hover:text-gray-600 transition-colors shadow-md border border-gray-200 relative z-[60] rounded-full">
                    <svg id="menu-icon" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="close-icon" class="w-7 h-7 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Overlay (Off-canvas) -->
    <!-- Wrapper: Fixed, covers entire screen, z-index highest -->
    <div id="mobile-menu-wrapper" class="fixed inset-0 z-[100] pointer-events-none flex justify-end font-sans">
        <!-- Backdrop: Dark overlay -->
        <div id="mobile-menu-backdrop" class="absolute inset-0 bg-black/60 opacity-0 transition-opacity duration-300 ease-in-out" aria-hidden="true"></div>
        
        <!-- Menu Panel: Right side, slides in -->
        <div id="mobile-menu-panel" class="relative w-[85%] max-w-[320px] bg-white h-[100dvh] shadow-2xl flex flex-col translate-x-full transition-transform duration-300 ease-in-out transform border-l border-gray-100">
            <!-- Mobile Header -->
            <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between bg-white shrink-0">
                <div class="flex flex-col leading-none">
                     <span class="text-black font-black text-lg tracking-tighter uppercase font-sans">
                        MUJI JAYA
                    </span>
                    <span class="text-black text-[9px] font-bold tracking-[0.2em] uppercase">
                        PRODUCTION
                    </span>
                </div>
                
                <div class="flex items-center gap-3">
                    <!-- Admin Button in Header (Green WA) -->
                    <a href="https://wa.me/{{ config('mujijaya.contact.whatsapp') }}?text={{ urlencode('Halo Muji Jaya, saya ingin bertanya.') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 px-3 py-1 text-white text-[10px] font-bold uppercase tracking-wider transition-colors shadow-sm rounded" style="background-color: #25D366 !important;">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/></svg>
                        Admin
                    </a>
                    
                    <!-- Close Button -->
                    <button id="close-menu-button" class="p-1 text-gray-400 hover:text-red-600 transition-colors rounded-full hover:bg-gray-50 focus:outline-none">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Links -->
            <div class="flex-1 overflow-y-auto py-4 px-6 space-y-1">
                <a href="{{ route('home') }}" class="block px-2 py-3 border-b border-gray-50 text-base font-bold {{ request()->routeIs('home') ? 'text-black' : 'text-gray-600 hover:text-black' }} transition-all">
                    Beranda
                </a>
                <a href="{{ route('about') }}" class="block px-2 py-3 border-b border-gray-50 text-base font-bold {{ request()->routeIs('about') ? 'text-black' : 'text-gray-600 hover:text-black' }} transition-all">
                    Tentang Kami
                </a>
                <a href="{{ route('products.index') }}" class="block px-2 py-3 border-b border-gray-50 text-base font-bold {{ request()->routeIs('products.*') ? 'text-black' : 'text-gray-600 hover:text-black' }} transition-all">
                    Produk
                </a>

                <a href="{{ route('contact.index') }}" class="block px-2 py-3 border-b border-gray-50 text-base font-bold {{ request()->routeIs('contact.*') ? 'text-black' : 'text-gray-600 hover:text-black' }} transition-all">
                    Kontak Kami
                </a>
            </div>
            
            <!-- Mobile Footer (Clean, just copyright) -->
            <div class="p-6 border-t border-gray-50 bg-white text-center shrink-0">
                <p class="text-[10px] text-gray-300 uppercase tracking-widest font-semibold flex flex-col items-center gap-2">
                    <span class="w-8 h-[2px] bg-gray-100 block"></span>
                    © {{ date('Y') }} {{ config('mujijaya.name') }}
                </p>
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const closeMenuButton = document.getElementById('close-menu-button');
        const mobileMenuWrapper = document.getElementById('mobile-menu-wrapper');
        const mobileMenuBackdrop = document.getElementById('mobile-menu-backdrop');
        const mobileMenuPanel = document.getElementById('mobile-menu-panel');
        const navbarContent = document.getElementById('navbar-content'); // Get navbar content

        function openMenu() {
            if(!mobileMenuWrapper || !mobileMenuPanel) return;
            
            // Show menu
            mobileMenuWrapper.classList.remove('pointer-events-none');
            requestAnimationFrame(() => {
                mobileMenuBackdrop.classList.remove('opacity-0');
                mobileMenuPanel.classList.remove('translate-x-full');
            });

            // Hide Navbar Content
            if(navbarContent) {
                navbarContent.classList.add('opacity-0', 'pointer-events-none');
            }
        }

        function closeMenu() {
            if(!mobileMenuWrapper || !mobileMenuPanel) return;
            
            // Hide menu
            mobileMenuBackdrop.classList.add('opacity-0');
            mobileMenuPanel.classList.add('translate-x-full');
            
            // Show Navbar Content
            if(navbarContent) {
                navbarContent.classList.remove('opacity-0', 'pointer-events-none');
            }

            // Wait for transition to finish
            setTimeout(() => {
                mobileMenuWrapper.classList.add('pointer-events-none');
            }, 300);
        }

        if (mobileMenuButton) mobileMenuButton.addEventListener('click', openMenu);
        if (closeMenuButton) closeMenuButton.addEventListener('click', closeMenu);
        if (mobileMenuBackdrop) mobileMenuBackdrop.addEventListener('click', closeMenu);
    });
</script>
