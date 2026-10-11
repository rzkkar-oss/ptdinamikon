<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Product::CATEGORIES;
        $kategori   = $request->query('kategori');
        $q          = trim((string) $request->query('q', ''));

        if ($kategori !== null && ! array_key_exists($kategori, $categories)) {
            $kategori = null;
        }

        $products = Product::query()
            ->when($kategori, fn ($query) => $query->where('category', $kategori))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('summary', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('pages.products', compact('products', 'categories', 'kategori', 'q'));
    }

    public function show(Product $product)
    {
        $related = Product::where('category', $product->category)
            ->whereKeyNot($product->getKey())
            ->orderBy('name')
            ->take(3)
            ->get();

        return view('pages.product-detail', compact('product', 'related'));
    }
}
