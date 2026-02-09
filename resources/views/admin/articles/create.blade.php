@extends('layouts.admin')

@section('title', 'Tulis Artikel')

@section('content')
<div class="container mx-auto max-w-4xl" x-data="articleForm()">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tulis Artikel Baru</h1>
            <p class="text-sm text-gray-500">Buat konten menarik untuk pengunjung</p>
        </div>
        <a href="{{ route('admin.articles.index') }}" class="text-gray-500 hover:text-gray-700 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>

    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left Column: Main Content -->
            <div class="md:col-span-2 space-y-6">
                <!-- Title & Content -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Artikel <span class="text-red-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-200 focus:border-orange-500 outline-none transition-all" placeholder="Judul yang menarik..." required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Konten Artikel <span class="text-red-500">*</span></label>
                            <textarea name="content" rows="15" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-200 focus:border-orange-500 outline-none transition-all" placeholder="Tulis artikel anda disini..." required>{{ old('content') }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Gunakan tag HTML sederhana untuk format (seperti &lt;p&gt;, &lt;h2&gt;, &lt;b&gt;).</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Settings & Meta -->
            <div class="space-y-6">
                <!-- Publish Settings -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4 border-b pb-2">Pengaturan</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                            <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-200 focus:border-orange-500 outline-none bg-white" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Tips & Trik" {{ old('category') == 'Tips & Trik' ? 'selected' : '' }}>Tips & Trik</option>
                                <option value="Perawatan" {{ old('category') == 'Perawatan' ? 'selected' : '' }}>Perawatan</option>
                                <option value="Edukasi" {{ old('category') == 'Edukasi' ? 'selected' : '' }}>Edukasi</option>
                                <option value="Berita" {{ old('category') == 'Berita' ? 'selected' : '' }}>Berita</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
                            <input type="text" name="author" value="{{ old('author', 'Tim Muji Jaya') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-200 focus:border-orange-500 outline-none transition-all">
                        </div>

                        <label class="flex items-center space-x-3 p-3 border rounded-lg hover:bg-gray-50 cursor-pointer transition-colors mt-4">
                            <input type="checkbox" name="is_published" value="1" class="w-5 h-5 text-orange-600 rounded focus:ring-orange-500" checked>
                            <div>
                                <span class="block font-medium text-gray-800 text-sm">Langsung Terbit</span>
                                <span class="block text-xs text-gray-500">Artikel akan tampil di website</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Image Upload -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="font-semibold text-gray-800 mb-4 border-b pb-2">Gambar Sampul</h3>
                    
                    <div class="w-full aspect-video bg-gray-100 rounded-lg border-2 border-dashed border-gray-300 flex flex-col items-center justify-center relative overflow-hidden group hover:border-orange-400 transition-colors">
                        <img x-show="imageUrl" :src="imageUrl" class="absolute inset-0 w-full h-full object-cover">
                        
                        <div x-show="!imageUrl" class="flex flex-col items-center text-gray-400">
                            <svg class="w-12 h-12 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-sm">Upload Gambar</span>
                        </div>
                        
                        <input type="file" name="image" @change="fileChosen" class="absolute inset-0 opacity-0 cursor-pointer" accept="image/*">
                    </div>
                    <p class="text-xs text-gray-500 mt-2 text-center">Format: JPG, PNG, WEBP (Max 2MB)</p>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-[#BB3E00] text-white font-bold py-3 rounded-lg shadow-lg hover:bg-[#993300] hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                    Terbitkan Artikel
                </button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function articleForm() {
        return {
            imageUrl: null,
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
