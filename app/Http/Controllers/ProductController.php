<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();
        
        $query = Product::with('category')->active();

        // Filter by category
        if ($request->has('category') && $request->category !== 'all') {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        $products = $query->orderBy('is_featured', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $activeCategory = $request->category ?? 'all';

        return view('pages.products', compact('products', 'categories', 'activeCategory'));
    }

    public function show($slug)
    {
        // 1. Try to find in DB first
        $product = Product::with(['category', 'images'])->active()->where('slug', $slug)->first();

        // 2. If not found in DB, check for Static Products (Hardcoded for Demo)
        if (!$product) {
            $staticProducts = [
                'sangkar-murai-ebod-decal' => [
                    'name' => 'Sangkar Murai Ebod Decal',
                    'price' => 950000,
                    'description' => 'Sangkar Murai berkualitas tinggi dengan desain decal yang detail dan presisi. Menggunakan bahan rangka kokoh standar kompetisi.',
                    'image' => 'images/products/EBOD.png',
                    'category_name' => 'Sangkar Murai',
                ],
                'sangkar-murai-bnr-water-decal-reborn' => [
                    'name' => 'Sangkar Murai BnR Water Decal Reborn',
                    'price' => 1600000,
                    'description' => 'Edisi Reborn dari BnR dengan teknologi Water Decal terbaru. Finishing halus, tahan cuaca, dan memberikan kesan mewah di arena lomba.',
                    'image' => 'images/products/BNR.jpg',
                    'category_name' => 'Sangkar Murai',
                ],
                'sangkar-murai-sorsem-premium' => [
                    'name' => 'Sangkar Murai SORSEM Premium',
                    'price' => 2000000,
                    'description' => 'Sangkar premium SORSEM dengan detail ukiran halus dan material pilihan. Pilihan tepat untuk burung juara.',
                    'image' => 'images/products/SORSEM.png',
                    'category_name' => 'Sangkar Murai',
                ],
                'sangkar-smr-premium' => [
                    'name' => 'Sangkar SMR Premium',
                    'price' => 2600000,
                    'description' => 'Kualitas tertinggi dari lini SMR. Desain ergonomis, ruji presisi, dan finishing kelas atas untuk performa maksimal.',
                    'image' => 'images/products/SMR.png',
                    'category_name' => 'Sangkar Murai',
                ],
            ];

            if (isset($staticProducts[$slug])) {
                $data = $staticProducts[$slug];
                // Create dummy object
                $product = new Product();
                $product->id = rand(100, 999);
                $product->name = $data['name'];
                $product->slug = $slug;
                $product->price = $data['price'];
                $product->description = $data['description'];
                $product->image = $data['image'];
                $product->is_active = true;
                
                // Mock Category Relation
                $category = new Category();
                $category->name = $data['category_name'];
                $category->slug = \Illuminate\Support\Str::slug($data['category_name']);
                $product->setRelation('category', $category);

                // No related products for static items for now, or just empty
                $relatedProducts = collect();
            } else {
                abort(404);
            }
        } else {
            // Found in DB, get related
            $relatedProducts = Product::with('category')
                ->active()
                ->where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->limit(4)
                ->get();
        }

        return view('pages.product-detail', compact('product', 'relatedProducts'));
    }
}
