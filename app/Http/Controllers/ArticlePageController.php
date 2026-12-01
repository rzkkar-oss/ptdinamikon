<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticlePageController extends Controller
{
    public function index()
    {
        return view('pages.articles.index', ['articles' => Article::whereNotNull('published_at')->where('published_at', '<=', now())->latest('published_at')->paginate(9)]);
    }

    public function show(Article $article)
    {
        abort_unless($article->published_at && $article->published_at->lte(now()), 404);
        return view('pages.articles.show', compact('article'));
    }
}
