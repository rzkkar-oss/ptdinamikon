<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $featured   = Product::where('is_featured', true)->orderBy('id')->take(6)->get();
        $categories = Product::CATEGORIES;

        return view('pages.home', compact('featured', 'categories'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact(Request $request)
    {
        // Jika datang dari tombol "Minta Penawaran" di halaman produk.
        $selected = Product::where('slug', $request->query('produk'))->first();

        return view('pages.contact', compact('selected'));
    }
}
