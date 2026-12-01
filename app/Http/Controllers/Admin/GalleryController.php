<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index() { return view('admin.gallery.index', ['items' => GalleryItem::latest()->paginate(12)]); }
    public function create() { return view('admin.gallery.form', ['item' => new GalleryItem]); }
    public function store(Request $request)
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:180'], 'caption' => ['nullable', 'string', 'max:500'], 'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']]);
        $data['image_path'] = $request->file('image')->store('gallery', 'public');
        GalleryItem::create($data);
        return redirect()->route('admin.gallery.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }
    public function edit(GalleryItem $gallery) { return view('admin.gallery.form', ['item' => $gallery]); }
    public function update(Request $request, GalleryItem $gallery)
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:180'], 'caption' => ['nullable', 'string', 'max:500'], 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']]);
        if ($request->hasFile('image')) {
            Storage::disk(config('filesystems.upload_disk', 'public'))->delete($gallery->image_path);
            $data['image_path'] = $request->file('image')->store('gallery', 'public');
        }
        $gallery->update($data);
        return redirect()->route('admin.gallery.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }
    public function destroy(GalleryItem $gallery)
    {
        Storage::disk(config('filesystems.upload_disk', 'public'))->delete($gallery->image_path);
        $gallery->delete();
        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
