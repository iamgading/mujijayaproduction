<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', config('mujijaya.tagline') . ' - ' . config('mujijaya.description'))">
    <meta name="keywords" content="@yield('meta_keywords', 'aksesoris burung, tangkringan, cover kandang, kudus, jawa tengah')">
    
    <!-- Open Graph -->
    <meta property="og:title" content="@yield('title', config('mujijaya.name'))">
    <meta property="og:description" content="@yield('meta_description', config('mujijaya.description'))">
    <meta property="og:image" content="@yield('meta_image', asset('logo.png'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <title>@yield('title', config('mujijaya.name')) - {{ config('mujijaya.tagline') }}</title>
    
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Tailwind CSS via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        html {
            font-family: 'Inter', sans-serif !important;
            scroll-behavior: smooth;
        }
        
        body {
            width: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Force wrapper to contain everything */
        #app {
            overflow-x: hidden;
            width: 100%;
            position: relative;
        }
        
        /* Back to Top Button - Above WA button */
        .back-to-top {
            position: fixed;
            bottom: 90px;
            right: 30px;
            width: 45px;
            height: 45px;
            background: #000000; /* Black */
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: all 0.3s ease;
            z-index: 998;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .back-to-top:hover {
            background-color: #333333;
        }
        
        [data-aos] {
            pointer-events: auto !important;
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-white text-gray-900 font-sans overflow-x-hidden" style="background-color: #ffffff !important;">
    
    <!-- Navigation -->
    @include('components.navigation')
    
    <!-- Content Wrapper to prevent overflow causing scrollbars -->
    <div class="w-full overflow-x-hidden relative">
        <!-- Main Content -->
        <main class="pt-20">
            @yield('content')
        </main>
        
        <!-- Footer -->
        @include('components.footer')
    </div>
    
    <!-- WhatsApp Popup (Bottom - Below Back to Top) -->
    @include('components.whatsapp-popup')
    
    <!-- Back to Top Button (Above WA) -->
    <button class="back-to-top" id="back-to-top" aria-label="Kembali ke atas">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
        </svg>
    </button>
    
    <!-- AOS Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50,
        });
        
        // Back to Top Logic
        const backToTop = document.getElementById('back-to-top');

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });

        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
