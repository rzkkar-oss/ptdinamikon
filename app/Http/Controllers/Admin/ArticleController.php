<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesPhotos;
use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    use ManagesPhotos;

    public function index() { return view('admin.articles.index', ['articles' => Article::withCount('photos')->latest()->paginate(12)]); }
    public function create() { return view('admin.articles.form', ['article' => new Article]); }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) $data['image_path'] = $request->file('image')->store('articles', 'public');
        $article = Article::create($data);
        $this->syncPhotos($request, $article, 'articles');
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }
    public function edit(Article $article) { return view('admin.articles.form', ['article' => $article->load('photos')]); }
    public function update(Request $request, Article $article)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            if ($article->image_path) Storage::disk(config('filesystems.upload_disk', 'public'))->delete($article->image_path);
            $data['image_path'] = $request->file('image')->store('articles', 'public');
        }
        $article->update($data);
        $this->syncPhotos($request, $article, 'articles');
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
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'min:10'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ] + $this->photoRules());

        return array_intersect_key($validated, array_flip(['title', 'excerpt', 'body', 'published_at']));
    }
}
