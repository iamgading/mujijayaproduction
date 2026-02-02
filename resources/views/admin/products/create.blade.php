@extends('admin.layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<main class="flex-1 p-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Tambah Produk</h1>
    </div>

    <div class="bg-white shadow-sm p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Produk *</label>
                <input type="text" name="name" class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none" required>
                @error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                <select name="category_id" class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Harga</label>
                <input type="number" name="price" class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Spesifikasi (JSON format)</label>
                <input type="text" name="specs[]" class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none" placeholder='["key": "value"]'>
                <p class="text-xs text-gray-500 mt-1">Format: Material, Ukuran, dll (pisahkan dengan koma)</p>
            </div>

            <div class="mb-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_featured" value="1" class="w-4 h-4 text-[#BB3E00]">
                    <span class="text-sm font-medium text-gray-700">Tampilkan sebagai produk unggulan</span>
                </label>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Produk</label>
                <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 focus:border-[#BB3E00] focus:outline-none">
                <p class="text-xs text-gray-500 mt-1">Maksimal 2MB (JPG, PNG)</p>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-[#BB3E00] text-white px-6 py-2 hover:bg-[#993300]">Simpan</button>
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2 border border-gray-300 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
</main>
@endsection
