@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="container mx-auto">
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard Overview</h1>
        <p class="text-gray-600 mt-2">Selamat datang kembali, admin!</p>
    </div>
    
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Products Stat -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-orange-100 p-3 rounded-full text-orange-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <span class="text-3xl font-bold text-gray-800">{{ $stats['products'] ?? 0 }}</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Total Produk</h3>
        </div>

        <!-- Categories Stat -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-blue-100 p-3 rounded-full text-blue-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                </div>
                <span class="text-3xl font-bold text-gray-800">{{ $stats['categories'] ?? 0 }}</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Kategori</h3>
        </div>

        <!-- Contacts Stat -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-green-100 p-3 rounded-full text-green-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="text-3xl font-bold text-gray-800">{{ $stats['contacts'] ?? 0 }}</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Pesan Masuk</h3>
        </div>
        
        <!-- Users Stat -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-purple-100 p-3 rounded-full text-purple-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <span class="text-3xl font-bold text-gray-800">{{ $stats['users'] ?? 0 }}</span>
            </div>
            <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider">Admin Users</h3>
        </div>
    </div>

    <!-- Recent Activity / Items -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Products -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="font-bold text-gray-800">Produk Terbaru</h3>
                <a href="{{ route('admin.products.index') }}" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Lihat Semua</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentProducts as $product)
                <div class="p-4 flex items-center gap-4 hover:bg-gray-50 transition-colors">
                    <div class="w-12 h-12 bg-gray-200 rounded-lg overflow-hidden flex-shrink-0">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">No Img</div>
                        @endif
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 text-sm">{{ $product->name }}</h4>
                        <p class="text-xs text-gray-500">{{ $product->category->name ?? 'Uncategorized' }} • {{ $product->formatted_price }}</p>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-gray-500 text-sm">Belum ada produk.</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Contacts -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                <h3 class="font-bold text-gray-800">Pesan Masuk Terbaru</h3>
                <a href="#" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Lihat Semua</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentContacts as $contact)
                <div class="p-4 hover:bg-gray-50 transition-colors">
                    <div class="flex justify-between items-start mb-1">
                        <h4 class="font-semibold text-gray-800 text-sm">{{ $contact->name }}</h4>
                        <span class="text-xs text-gray-400">{{ $contact->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-600 line-clamp-1">{{ $contact->message }}</p>
                </div>
                @empty
                <div class="p-8 text-center text-gray-500 text-sm">Belum ada pesan masuk.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
