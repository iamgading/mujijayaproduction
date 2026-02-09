<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->paginate(10);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'category' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
            'author' => 'nullable|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        $data = $validated;
        $data['slug'] = Str::slug($data['title']);
        $data['author'] = $validated['author'] ?? 'Tim Muji Jaya';
        
        // Handling unique slug
        if (Article::where('slug', $data['slug'])->exists()) {
            $data['slug'] .= '-' . time();
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        $data['is_published'] = $request->has('is_published');
        if ($data['is_published']) {
            $data['published_at'] = now();
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diterbitkan!');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'category' => 'required',
            'content' => 'required',
            'image' => 'nullable|image|max:2048',
            'author' => 'nullable|max:255',
            'is_published' => 'nullable|boolean',
        ]);

        $data = $validated;
        $data['slug'] = Str::slug($data['title']);
        
        if ($data['slug'] !== $article->slug && Article::where('slug', $data['slug'])->where('id', '!=', $article->id)->exists()) {
            $data['slug'] .= '-' . time();
        }

        if ($request->hasFile('image')) {
            if ($article->image && Storage::disk('public')->exists($article->image)) {
                Storage::disk('public')->delete($article->image);
            }
            $data['image'] = $request->file('image')->store('articles', 'public');
        } else {
            unset($data['image']);
        }

        $data['is_published'] = $request->has('is_published');
        // Update published_at only if it was not published before and now it is
        if ($data['is_published'] && !$article->is_published) {
            $data['published_at'] = now();
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    public function destroy(Article $article)
    {
        if ($article->image && Storage::disk('public')->exists($article->image)) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus!');
    }
}
