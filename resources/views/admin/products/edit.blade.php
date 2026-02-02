@extends('admin.layouts.app')

@section('title', 'Edit Produk')

@section('content')
<main class="flex-1 p-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Edit Produk</h1>
    </div>

    <div class="bg-white shadow-sm p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk *</label>
                <input type="text" name="name" value="{{ $product->name }}" class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none" required>
                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                <select name="category_id" class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none" required>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $category->id == $product->category_id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Harga</label>
                <input type="number" name="price" value="{{ $product->price }}" class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none">{{ $product->description }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Saat Ini:</label>
                @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover border border-gray-200">
                @else
                <p class="text-gray-500 text-sm">Belum ada gambar</p>
                @endif
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Ganti Gambar</label>
                <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none">
            </div>

            <div class="mb-6">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }} class="w-4 h-4 text-[#BB3E00]">
                    <span class="text-sm font-medium text-gray-700">Tampilkan sebagai produk unggulan</span>
                </label>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-[#BB3E00] text-white px-6 py-2 hover:bg-[#993300]">Update</button>
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2 border border-gray-300 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
</main>
@endsection
