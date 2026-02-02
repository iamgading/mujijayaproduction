<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Terjadi Kesalahan | {{ config('mujijaya.name') }}</title>
    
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
        
        .animate-shake {
            animation: shake 0.5s ease-in-out infinite;
        }
        
        @keyframes shake {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-5deg); }
            75% { transform: rotate(5deg); }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="text-center max-w-xl mx-auto">
        <!-- 500 Illustration -->
        <div class="mb-8">
            <svg class="w-48 h-48 mx-auto text-brand-600 animate-shake" viewBox="0 0 200 200" fill="none">
                <!-- Tools/Wrench -->
                <circle cx="100" cy="100" r="70" stroke="currentColor" stroke-width="6" fill="none" stroke-dasharray="20 10"/>
                <path d="M80 80 L90 90 L85 95 L120 130 L130 120 L95 85 L100 80 L80 80Z" fill="currentColor"/>
                <path d="M120 70 L130 80 L125 85 L90 120 L80 110 L115 75 L110 70 L120 70Z" fill="currentColor" opacity="0.7"/>
                <!-- Exclamation -->
                <circle cx="100" cy="55" r="8" fill="currentColor"/>
                <rect x="96" y="70" width="8" height="35" rx="4" fill="currentColor"/>
            </svg>
        </div>
        
        <!-- Error Code -->
        <h1 class="text-8xl md:text-9xl font-heading font-bold text-brand-600 mb-4">500</h1>
        
        <!-- Error Message -->
        <h2 class="text-2xl md:text-3xl font-heading font-semibold text-gray-800 mb-4">Terjadi Kesalahan Server</h2>
        <p class="text-gray-600 mb-8 leading-relaxed">
            Maaf, sepertinya ada yang tidak beres di sisi kami. Tim kami sedang memperbaiki masalah ini. Silakan coba lagi dalam beberapa saat.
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
            <button onclick="location.reload()" 
                    class="inline-flex items-center justify-center gap-2 px-8 py-4 border-2 border-gray-300 text-gray-700 font-semibold hover:border-black hover:text-brand-600 transition-all">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Coba Lagi
            </button>
        </div>
        
        <!-- Contact Info -->
        <p class="mt-12 text-sm text-gray-500">
            Masalah berlanjut? 
            <a href="https://wa.me/{{ config('mujijaya.contact.whatsapp') }}" class="text-brand-600 hover:underline">Hubungi kami via WhatsApp</a>
        </p>
    </div>
</body>
</html>
