@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<div class="container mx-auto max-w-4xl" x-data="productForm()">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Produk</h1>
            <p class="text-sm text-gray-500">Perbarui informasi produk: <span class="font-semibold">{{ $product->name }}</span></p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left Column: Main Info -->
            <div class="md:col-span-2 space-y-6">
                <!-- Basic Info Card -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4 border-b pb-2">Informasi Dasar</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-200 focus:border-orange-500 outline-none transition-all" required>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-gray-400 font-normal text-xs">(Opsional)</span></label>
                                <select name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-200 focus:border-orange-500 outline-none bg-white">
                                    <option value="">Pilih Kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) <span class="text-red-500">*</span></label>
                                <input type="number" name="price" value="{{ old('price', $product->price) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-200 focus:border-orange-500 outline-none transition-all" required>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
                            <textarea name="short_description" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-200 focus:border-orange-500 outline-none transition-all">{{ old('short_description', $product->short_description) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap <span class="text-gray-400 font-normal text-xs">(Opsional)</span></label>
                            <textarea name="description" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-200 focus:border-orange-500 outline-none transition-all">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Features & Specs -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4 border-b pb-2">Fitur & Spesifikasi <span class="text-gray-400 font-normal text-xs ml-1">(Opsional)</span></h3>
                    
                    <!-- Features (List) -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Fitur Utama</label>
                        <template x-for="(feature, index) in features" :key="index">
                            <div class="flex gap-2 mb-2">
                                <input type="text" :name="'features[]'" x-model="features[index]" class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:border-orange-500 outline-none" placeholder="Fitur...">
                                <button type="button" @click="removeFeature(index)" class="text-red-500 hover:text-red-700 p-2">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        </template>
                        <button type="button" @click="addFeature()" class="text-sm text-blue-600 hover:underline flex items-center mt-2">
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            Tambah Fitur
                        </button>
                    </div>

                    <!-- Specs (Key-Value) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Spesifikasi Detail</label>
                        <template x-for="(spec, index) in specifications" :key="index">
                            <div class="flex gap-2 mb-2">
                                <input type="text" :name="'specifications[' + index + '][key]'" x-model="spec.key" class="w-1/3 px-3 py-2 border border-gray-300 rounded-md text-sm focus:border-orange-500 outline-none" placeholder="Label">
                                <input type="text" :name="'specifications[' + index + '][value]'" x-model="spec.value" class="flex-1 px-3 py-2 border border-gray-300 rounded-md text-sm focus:border-orange-500 outline-none" placeholder="Nilai">
                                <button type="button" @click="removeSpec(index)" class="text-red-500 hover:text-red-700 p-2">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        </template>
                        <button type="button" @click="addSpec()" class="text-sm text-blue-600 hover:underline flex items-center mt-2">
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            Tambah Spesifikasi
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Column: Image & Settings -->
            <div class="space-y-6">
                <!-- Image Upload -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4 border-b pb-2">Gambar Produk</h3>
                    
                    <div class="w-full aspect-square bg-gray-100 rounded-lg border-2 border-dashed border-gray-300 flex flex-col items-center justify-center relative overflow-hidden group hover:border-orange-400 transition-colors">
                        <img x-show="imageUrl" :src="imageUrl" class="absolute inset-0 w-full h-full object-cover">
                        
                        <div x-show="!imageUrl" class="flex flex-col items-center text-gray-400">
                            <svg class="w-12 h-12 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-sm">Klik untuk ganti</span>
                        </div>
                        
                        <input type="file" name="image" @change="fileChosen" class="absolute inset-0 opacity-0 cursor-pointer" accept="image/*">
                    </div>
                    <p class="text-xs text-gray-500 mt-2 text-center">Biarkan kosong jika tidak ingin mengganti gambar.</p>
                </div>

                <!-- Gallery Management -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 mt-4">
                    <h3 class="font-semibold text-gray-800 mb-4 border-b pb-2">Galeri Foto</h3>
                    
                    <!-- Existing Images -->
                    @if($product->images->count() > 0)
                        <div class="grid grid-cols-2 gap-2 mb-4">
                            @foreach($product->images as $img)
                                <div class="relative group">
                                    <div class="aspect-square rounded overflow-hidden border border-gray-200">
                                        <img src="{{ $img->image_url }}" class="w-full h-full object-cover">
                                    </div>
                                    <label class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center cursor-pointer transition-opacity">
                                        <input type="checkbox" name="deleted_images[]" value="{{ $img->id }}" class="w-5 h-5 text-red-600 rounded focus:ring-red-500">
                                        <span class="text-white text-xs ml-2 font-bold">Hapus</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-500 mb-4">Centang gambar untuk menghapusnya saat disimpan.</p>
                    @endif

                    <!-- Upload New -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Upload Foto Baru</label>
                        <input type="file" name="gallery[]" multiple class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 transition-colors" accept="image/*">
                        <p class="text-xs text-gray-500">Bisa upload banyak foto sekaligus (Max 2MB per foto).</p>
                    </div>
                </div>

                <!-- Settings -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4 border-b pb-2">Pengaturan</h3>
                    
                    <div class="space-y-4">
                        <label class="flex items-center space-x-3 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                            <input type="checkbox" name="is_active" value="1" class="w-5 h-5 text-orange-600 rounded focus:ring-orange-500" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <div>
                                <span class="block font-medium text-gray-800 text-sm">Aktifkan Produk</span>
                                <span class="block text-xs text-gray-500">Produk akan tampil di website</span>
                            </div>
                        </label>

                        <label class="flex items-center space-x-3 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                            <input type="checkbox" name="is_featured" value="1" class="w-5 h-5 text-orange-600 rounded focus:ring-orange-500" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                            <div>
                                <span class="block font-medium text-gray-800 text-sm">Produk Unggulan</span>
                                <span class="block text-xs text-gray-500">Tampilkan di section khusus</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-[#BB3E00] text-white font-bold py-3 rounded-lg shadow-lg hover:bg-[#993300] hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                    Update Produk
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function productForm() {
        return {
            imageUrl: '{{ $product->image ? asset("storage/" . $product->image) : "" }}',
            features: {!! json_encode($product->features ?? []) !!},
            specifications: {!! json_encode($product->specifications ?? []) !!},

            addFeature() { this.features.push(''); },
            removeFeature(index) { this.features.splice(index, 1); },
            
            addSpec() { this.specifications.push({ key: '', value: '' }); },
            removeSpec(index) { this.specifications.splice(index, 1); },

            fileChosen(event) {
                this.fileToDataUrl(event, src => this.imageUrl = src);
            },
            fileToDataUrl(event, callback) {
                if (!event.target.files.length) return;
                let file = event.target.files[0];
                let reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = e => callback(e.target.result);
            }
        }
    }
</script>
@endpush
@endsection
