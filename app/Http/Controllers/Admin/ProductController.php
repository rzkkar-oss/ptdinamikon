<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index() { return view('admin.products.index', ['products' => Product::orderBy('name')->paginate(12)]); }
    public function create() { return view('admin.products.form', ['product' => new Product]); }
    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) $data['image_path'] = $request->file('image')->store('products', 'public');
        Product::create($data + ['slug' => $this->uniqueSlug($data['name'])]);
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }
    public function edit(Product $product) { return view('admin.products.form', compact('product')); }
    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            if ($product->image_path) Storage::disk(config('filesystems.upload_disk', 'public'))->delete($product->image_path);
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }
        $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }
    public function destroy(Product $product)
    {
        if ($product->image_path) Storage::disk(config('filesystems.upload_disk', 'public'))->delete($product->image_path);
        $product->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'category' => ['required', Rule::in(array_keys(Product::CATEGORIES))],
            'summary' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'features_text' => ['nullable', 'string', 'max:2000'],
            'icon' => ['required', 'string', 'max:100'],
            'is_featured' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
        $features = preg_split('/\r\n|\r|\n/', trim($data['features_text'] ?? ''), -1, PREG_SPLIT_NO_EMPTY);
        unset($data['features_text'], $data['image']);
        $data['features'] = array_values(array_filter(array_map('trim', $features)));
        $data['is_featured'] = $request->boolean('is_featured');
        return $data;
    }
    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk'; $slug = $base; $n = 2;
        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) $slug = $base.'-'.$n++;
        return $slug;
    }
}
