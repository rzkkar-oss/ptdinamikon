<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Product;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'counts' => [
                'articles' => Article::count(),
                'products' => Product::count(),
                'gallery' => GalleryItem::count(),
                'messages' => ContactMessage::count(),
            ],
            'recentArticles' => Article::latest()->take(5)->get(),
        ]);
    }
}
