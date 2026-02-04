<!-- Main Navigation -->
<nav id="main-nav" class="bg-gray-100/80 backdrop-blur-md fixed top-0 left-0 right-0 z-50 transition-all duration-300 border-b border-gray-200 font-sans">
    <div id="navbar-content" class="max-w-[1440px] mx-auto px-6 lg:px-12 transition-opacity duration-300">
        <div class="flex justify-between items-center h-20">
            <!-- Left: Logo Area (Text Based since image is broken) -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <!-- Removed broken image as requested -->
                <div class="flex flex-col leading-none">
                    <span class="text-[#0C2C55] font-black text-2xl tracking-tighter uppercase font-sans">
                        MUJI JAYA
                    </span>
                    <span class="text-[#8B0000] text-[10px] font-bold tracking-[0.2em] uppercase">
                        PRODUCTION
                    </span>
                </div>
            </a>

            <!-- Center: Menu Items (BnR Style) -->
            <div class="hidden lg:flex items-center gap-8">
                <!-- Beranda -->
                <a href="{{ route('home') }}" class="relative text-[15px] font-medium transition-colors pb-1 {{ request()->routeIs('home') ? 'text-[#0C2C55] font-bold' : 'text-gray-600 hover:text-[#0C2C55]' }} group">
                    Beranda
                    <span class="absolute bottom-0 left-0 h-[2px] bg-[#8B0000] transition-all duration-300 {{ request()->routeIs('home') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                
                <!-- Tentang Kami -->
                <a href="{{ route('about') }}" class="relative text-[15px] font-medium transition-colors pb-1 {{ request()->routeIs('about') ? 'text-[#0C2C55] font-bold' : 'text-gray-600 hover:text-[#0C2C55]' }} group">
                    Tentang Kami
                    <span class="absolute bottom-0 left-0 h-[2px] bg-[#8B0000] transition-all duration-300 {{ request()->routeIs('about') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                
                <!-- Produk -->
                <a href="{{ route('products.index') }}" class="relative text-[15px] font-medium transition-colors pb-1 {{ request()->routeIs('products.*') ? 'text-[#0C2C55] font-bold' : 'text-gray-600 hover:text-[#0C2C55]' }} group">
                    Produk
                    <span class="absolute bottom-0 left-0 h-[2px] bg-[#8B0000] transition-all duration-300 {{ request()->routeIs('products.*') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>

                <!-- Tips & Artikel -->
                <a href="{{ route('blog') }}" class="relative text-[15px] font-medium transition-colors pb-1 {{ request()->routeIs('blog*') ? 'text-[#0C2C55] font-bold' : 'text-gray-600 hover:text-[#0C2C55]' }} group">
                    Tips & Artikel
                    <span class="absolute bottom-0 left-0 h-[2px] bg-[#8B0000] transition-all duration-300 {{ request()->routeIs('blog*') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
                
                <!-- Kontak Kami -->
                <a href="{{ route('contact.index') }}" class="relative text-[15px] font-medium transition-colors pb-1 {{ request()->routeIs('contact.*') ? 'text-[#0C2C55] font-bold' : 'text-gray-600 hover:text-[#0C2C55]' }} group">
                    Kontak Kami
                    <span class="absolute bottom-0 left-0 h-[2px] bg-[#8B0000] transition-all duration-300 {{ request()->routeIs('contact.*') ? 'w-full' : 'w-0 group-hover:w-full' }}"></span>
                </a>
            </div>

            <!-- Right: Actions -->
            <div class="flex items-center gap-6">
                 <!-- Shopping Bag Icon (Visual only) -->
                 <div class="relative hidden sm:block">
                    <svg class="w-6 h-6 text-gray-700 hover:text-[#0C2C55] cursor-pointer transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full">0</span>
                </div>

                <!-- Admin Button (Red like Ref) -->
                <a href="{{ route('admin.login') }}" class="hidden sm:inline-flex items-center justify-center px-6 py-2 bg-[#8B0000] text-white font-bold text-sm rounded hover:bg-[#a00000] transition-colors shadow-sm">
                    Admin MJP
                </a>

                <!-- Mobile Menu Button (Enhanced Visibility) -->
                <button id="mobile-menu-button" class="lg:hidden p-2 bg-white rounded-lg text-[#0C2C55] hover:bg-gray-50 hover:text-[#8B0000] transition-colors shadow-md border border-gray-200 relative z-[60]">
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
                     <span class="text-[#0C2C55] font-black text-lg tracking-tighter uppercase font-sans">
                        MUJI JAYA
                    </span>
                    <span class="text-[#8B0000] text-[9px] font-bold tracking-[0.2em] uppercase">
                        PRODUCTION
                    </span>
                </div>
                
                <div class="flex items-center gap-3">
                    <!-- Admin Button in Header -->
                    <a href="{{ route('admin.login') }}" class="px-3 py-1 bg-[#8B0000] text-white text-[10px] font-bold uppercase tracking-wider rounded-full hover:bg-[#a00000] transition-colors shadow-sm">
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
                <a href="{{ route('home') }}" class="block px-2 py-3 border-b border-gray-50 text-base font-bold {{ request()->routeIs('home') ? 'text-[#0C2C55]' : 'text-gray-600 hover:text-[#0C2C55]' }} transition-all">
                    Beranda
                </a>
                <a href="{{ route('about') }}" class="block px-2 py-3 border-b border-gray-50 text-base font-bold {{ request()->routeIs('about') ? 'text-[#0C2C55]' : 'text-gray-600 hover:text-[#0C2C55]' }} transition-all">
                    Tentang Kami
                </a>
                <a href="{{ route('products.index') }}" class="block px-2 py-3 border-b border-gray-50 text-base font-bold {{ request()->routeIs('products.*') ? 'text-[#0C2C55]' : 'text-gray-600 hover:text-[#0C2C55]' }} transition-all">
                    Produk
                </a>
                <a href="{{ route('blog') }}" class="block px-2 py-3 border-b border-gray-50 text-base font-bold {{ request()->routeIs('blog*') ? 'text-[#0C2C55]' : 'text-gray-600 hover:text-[#0C2C55]' }} transition-all">
                    Tips & Artikel
                </a>
                <a href="{{ route('contact.index') }}" class="block px-2 py-3 border-b border-gray-50 text-base font-bold {{ request()->routeIs('contact.*') ? 'text-[#0C2C55]' : 'text-gray-600 hover:text-[#0C2C55]' }} transition-all">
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
