<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index() { return view('admin.articles.index', ['articles' => Article::latest()->paginate(12)]); }
    public function create() { return view('admin.articles.form', ['article' => new Article]); }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) $data['image_path'] = $request->file('image')->store('articles', 'public');
        Article::create($data);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }
    public function edit(Article $article) { return view('admin.articles.form', compact('article')); }
    public function update(Request $request, Article $article)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            if ($article->image_path) Storage::disk(config('filesystems.upload_disk', 'public'))->delete($article->image_path);
            $data['image_path'] = $request->file('image')->store('articles', 'public');
        }
        $article->update($data);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }
    public function destroy(Article $article)
    {
        if ($article->image_path) Storage::disk(config('filesystems.upload_disk', 'public'))->delete($article->image_path);
        $article->delete();
        return back()->with('success', 'Artikel berhasil dihapus.');
    }
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'min:10'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }
}
