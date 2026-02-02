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
<body class="bg-[#F3F2EC] min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white p-8 shadow-lg">
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-[#BB3E00]">Admin Login</h1>
                <p class="text-gray-600 mt-2">{{ config('mujijaya.name') }}</p>
            </div>

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 mb-4 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none"
                           required>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password"
                           name="password"
                           class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none"
                           required>
                </div>

                <button type="submit"
                        class="w-full bg-[#BB3E00] text-white py-2 font-semibold hover:bg-[#993300] transition-colors">
                    Login
                </button>
            </form>

            <div class="mt-6 text-center text-sm text-gray-500">
                <a href="{{ route('home') }}" class="text-[#BB3E00] hover:underline">
                    &larr; Kembali ke Website
                </a>
            </div>
        </div>

        <div class="mt-4 text-center text-xs text-gray-400">
            Default: admin@mujijaya.com / admin123
        </div>
    </div>
</body>
</html>
