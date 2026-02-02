<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | {{ config('mujijaya.name') }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        heading: ['Outfit', 'system-ui', 'sans-serif'],
                        body: ['DM Sans', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <style>
        * { font-family: 'DM Sans', system-ui, sans-serif; }
        h1, h2, h3 { font-family: 'Outfit', system-ui, sans-serif; }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="text-center max-w-xl mx-auto">
        <!-- 404 Illustration -->
        <div class="animate-float mb-8">
            <svg class="w-64 h-64 mx-auto text-brand-600" viewBox="0 0 200 200" fill="none">
                <!-- Bird Cage -->
                <ellipse cx="100" cy="180" rx="60" ry="10" fill="currentColor" opacity="0.1"/>
                <path d="M60 60 L100 30 L140 60" stroke="currentColor" stroke-width="4" fill="none"/>
                <path d="M60 60 L60 150 Q100 170 140 150 L140 60" stroke="currentColor" stroke-width="4" fill="none"/>
                <line x1="60" y1="90" x2="140" y2="90" stroke="currentColor" stroke-width="2"/>
                <line x1="60" y1="120" x2="140" y2="120" stroke="currentColor" stroke-width="2"/>
                <line x1="80" y1="60" x2="80" y2="150" stroke="currentColor" stroke-width="2"/>
                <line x1="100" y1="30" x2="100" y2="150" stroke="currentColor" stroke-width="2"/>
                <line x1="120" y1="60" x2="120" y2="150" stroke="currentColor" stroke-width="2"/>
                <!-- Open Door -->
                <rect x="85" y="130" width="30" height="35" fill="#f9fafb" stroke="currentColor" stroke-width="2"/>
                <circle cx="110" cy="147" r="3" fill="currentColor"/>
                <!-- Bird Flying Out -->
                <path d="M150 80 Q160 70 170 80 Q160 75 150 80" stroke="currentColor" stroke-width="2" fill="none"/>
                <circle cx="175" cy="75" r="5" fill="currentColor"/>
            </svg>
        </div>
        
        <!-- Error Code -->
        <h1 class="text-8xl md:text-9xl font-heading font-bold text-brand-600 mb-4">404</h1>
        
        <!-- Error Message -->
        <h2 class="text-2xl md:text-3xl font-heading font-semibold text-gray-800 mb-4">Halaman Tidak Ditemukan</h2>
        <p class="text-gray-600 mb-8 leading-relaxed">
            Ups! Sepertinya burungnya sudah terbang ke tempat lain. Halaman yang Anda cari tidak ada atau sudah dipindahkan.
        </p>
        
        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ url('/') }}" 
               class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-brand-600 text-white font-semibold hover:bg-brand-800 transition-all shadow-lg">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Kembali ke Beranda
            </a>
            <a href="{{ url('/produk') }}" 
               class="inline-flex items-center justify-center gap-2 px-8 py-4 border-2 border-gray-300 text-gray-700 font-semibold hover:border-black hover:text-brand-600 transition-all">
                Lihat Produk
            </a>
        </div>
        
        <!-- Contact Info -->
        <p class="mt-12 text-sm text-gray-500">
            Butuh bantuan? 
            <a href="https://wa.me/{{ config('mujijaya.contact.whatsapp') }}" class="text-brand-600 hover:underline">Hubungi kami via WhatsApp</a>
        </p>
    </div>
</body>
</html>
