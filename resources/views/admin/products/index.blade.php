@extends('admin.layouts.app')

@section('title', 'Kelola Produk')

@section('content')
<main class="flex-1 p-8">
    <div class="mb-8 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-900">Kelola Produk</h1>
        <a href="{{ route('admin.products.create') }}"
           class="bg-[#BB3E00] text-white px-4 py-2 hover:bg-[#993300] transition-colors">
            + Tambah Produk
        </a>
    </div>

    <div class="bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gambar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Featured</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($products as $product)
                    <tr>
                        <td class="px-6 py-4">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover">
                            @else
                                <div class="w-16 h-16 bg-gray-200 flex items-center justify-center text-gray-400 text-xs">No img</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 font-medium">{{ $product->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $product->category->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            @if($product->price)
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if($product->is_featured)
                                <span class="px-2 py-1 bg-green-100 text-green-700 text-xs">Ya</span>
                            @else
                                <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs">Tidak</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="text-[#BB3E00] hover:underline">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:underline"
                                            onclick="return confirm('Yakin hapus produk ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-200">
            {{ $products->appends(request()->query())->links() }}
        </div>
    </div>
</main>
@endsection
