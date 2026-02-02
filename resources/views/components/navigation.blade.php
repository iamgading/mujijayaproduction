<!-- Top Welcome Bar -->
<div class="bg-brand-600 text-white text-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-center items-center py-2">
            <span class="font-bold text-center">Selamat Datang di Murai Muria Kudus</span>
        </div>
    </div>
</div>

<!-- Main Navigation -->
<nav id="main-nav" class="bg-[#FFFFFF] sticky top-0 z-50 transition-all duration-300 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group" id="logo-trigger">
                <img src="{{ asset('img/logo.png') }}" alt="{{ config('mujijaya.name') }}" class="h-14 w-auto object-contain group-hover:scale-105 transition-transform">
            </a>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center gap-8">
                <a href="{{ route('home') }}" class="nav-link text-black font-bold py-2 {{ request()->routeIs('home') ? 'active' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('about') }}" class="nav-link text-black font-bold py-2 {{ request()->routeIs('about') ? 'active' : '' }}">
                    Tentang Kami
                </a>
                <a href="{{ route('products.index') }}" class="nav-link text-black font-bold py-2 {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    Produk
                </a>
                <a href="{{ route('blog') }}" class="nav-link text-black font-bold py-2 {{ request()->routeIs('blog*') ? 'active' : '' }}">
                    Artikel
                </a>
                <a href="{{ route('contact.index') }}" class="nav-link text-black font-bold py-2 {{ request()->routeIs('contact.*') ? 'active' : '' }}">
                    Kontak Kami
                </a>
            </div>

            <!-- CTA Button Desktop -->
            <div class="hidden lg:block">
                @php
                    $whatsappNumber = config('mujijaya.contact.whatsapp');
                    $message = urlencode('Halo ' . config('mujijaya.name') . ', saya tertarik dengan produk Anda.');
                    $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$message}";
                @endphp
                <a href="{{ $whatsappLink }}"
                   target="_blank"
                   rel="noopener"
                   class="btn-primary inline-flex items-center gap-2 px-5 py-2.5 text-white font-semibold">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Chat Sekarang
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-button" class="lg:hidden p-2 hover:bg-gray-100 transition-colors">
                <svg id="menu-icon" class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="close-icon" class="w-6 h-6 text-black hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden lg:hidden bg-[#FFFFFF] border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 py-4 space-y-3">
            <a href="{{ route('home') }}" class="block py-2 text-black font-bold {{ request()->routeIs('home') ? 'text-[#BB3E00]' : '' }}">
                Beranda
            </a>
            <a href="{{ route('about') }}" class="block py-2 text-black font-bold {{ request()->routeIs('about') ? 'text-[#BB3E00]' : '' }}">
                Tentang Kami
            </a>
            <a href="{{ route('products.index') }}" class="block py-2 text-black font-bold {{ request()->routeIs('products.*') ? 'text-[#BB3E00]' : '' }}">
                Produk
            </a>
            <a href="{{ route('blog') }}" class="block py-2 text-black font-bold {{ request()->routeIs('blog*') ? 'text-[#BB3E00]' : '' }}">
                Artikel
            </a>
            <a href="{{ route('contact.index') }}" class="block py-2 text-black font-bold {{ request()->routeIs('contact.*') ? 'text-[#BB3E00]' : '' }}">
                Kontak Kami
            </a>

            @php
                $whatsappNumber = config('mujijaya.contact.whatsapp');
                $message = urlencode('Halo ' . config('mujijaya.name') . ', saya tertarik dengan produk Anda.');
                $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$message}";
            @endphp
            <a href="{{ $whatsappLink }}"
               target="_blank"
               rel="noopener"
               class="block w-full text-center py-3 bg-brand-600 text-white font-semibold mt-4">
                Chat via WhatsApp
            </a>
        </div>
    </div>
</nav>

<style>
/* Smooth underline animation - left to right */
.nav-link {
    position: relative;
}

.nav-link::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background: #BB3E00;
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.nav-link:hover::before,
.nav-link.active::before {
    transform: scaleX(1);
}
</style>

<script>
// Mobile Menu Toggle
const mobileMenuButton = document.getElementById('mobile-menu-button');
const mobileMenu = document.getElementById('mobile-menu');
const menuIcon = document.getElementById('menu-icon');
const closeIcon = document.getElementById('close-icon');

if (mobileMenuButton) {
    mobileMenuButton.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
        menuIcon.classList.toggle('hidden');
        closeIcon.classList.toggle('hidden');
    });
}

// Close mobile menu when clicking outside
document.addEventListener('click', function(e) {
    if (mobileMenu && !mobileMenu.contains(e.target) && !mobileMenuButton.contains(e.target)) {
        mobileMenu.classList.add('hidden');
        menuIcon.classList.remove('hidden');
        closeIcon.classList.add('hidden');
    }
});

// Klik Logo 5x untuk akses admin
let logoClickCount = 0;
let logoClickTimer = null;
const logoTrigger = document.getElementById('logo-trigger');

if (logoTrigger) {
    logoTrigger.addEventListener('click', function(e) {
        e.preventDefault();

        logoClickCount++;

        // Klik 3x - Tampilkan notif "Klik 2x lagi untuk buka admin panel"
        if (logoClickCount === 3) {
            showToast('Klik 2x lagi untuk buka admin panel');
        }

        // Reset timer setiap klik
        clearTimeout(logoClickTimer);
        logoClickTimer = setTimeout(() => {
            logoClickCount = 0;
        }, 2000); // Reset dalam 2 detik

        // Klik 5x - Buka admin panel
        if (logoClickCount === 5) {
            @if(auth()->check() && auth()->user()->role === 'admin')
                window.location.href = '{{ route("admin.dashboard") }}';
            @else
                window.location.href = '{{ route("admin.login") }}';
            @endif
        }
    });
}

// Fungsi Toast Notification
function showToast(message) {
    // Hapus toast lama jika ada
    const existingToast = document.querySelector('.admin-toast');
    if (existingToast) {
        existingToast.remove();
    }

    // Buat toast baru
    const toast = document.createElement('div');
    toast.className = 'admin-toast fixed top-20 left-1/2 transform -translate-x-1/2 bg-[#BB3E00] text-white px-6 py-3 shadow-lg z-50 text-sm font-semibold';
    toast.textContent = message;

    document.body.appendChild(toast);

    // Hilangkan toast setelah 3 detik
    setTimeout(() => {
        toast.remove();
    }, 3000);
}
</script>
