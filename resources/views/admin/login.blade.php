<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - {{ config('mujijaya.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif !important; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center font-sans text-gray-900 selection:bg-black selection:text-white">
    <div class="max-w-md w-full mx-4">
        {{-- Card Container --}}
        <div class="bg-white p-10 border border-gray-200 shadow-xl rounded-2xl relative overflow-hidden">
            {{-- Decorative Top Bar --}}
            <div class="absolute top-0 left-0 w-full h-1 bg-black"></div>

            {{-- Header --}}
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-12 h-12 bg-black text-white rounded-full mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold tracking-tight text-black">Admin Login</h1>
                <p class="text-gray-500 mt-2 text-sm uppercase tracking-widest font-medium">{{ config('mujijaya.name') }} PROD.</p>
            </div>

            @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 text-sm rounded-r" role="alert">
                <p class="font-bold">Error</p>
                <p>{{ $errors->first() }}</p>
            </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 uppercase tracking-wide">Username</label>
                    <input type="text"
                           name="username"
                           value="{{ old('username') }}"
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:bg-white focus:border-black focus:ring-1 focus:ring-black focus:outline-none transition-all duration-200"
                           placeholder="mujijaya"
                           required>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-sm font-semibold text-gray-700 uppercase tracking-wide">Password</label>
                    </div>
                    <input type="password"
                           name="password"
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:bg-white focus:border-black focus:ring-1 focus:ring-black focus:outline-none transition-all duration-200"
                           placeholder="••••••••"
                           required>
                </div>

                <button type="submit"
                        class="w-full bg-black text-white py-3.5 rounded-lg font-bold text-sm uppercase tracking-wider hover:bg-gray-800 hover:shadow-lg transform active:scale-[0.98] transition-all duration-200">
                    Masuk Dashboard
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-black transition-colors group">
                    <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
        
        <div class="mt-6 text-center">
            <p class="text-xs text-gray-400">&copy; {{ date('Y') }} {{ config('mujijaya.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
