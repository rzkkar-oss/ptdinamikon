<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ManagesPhotos;
use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    use ManagesPhotos;

    public function index() { return view('admin.gallery.index', ['items' => GalleryItem::withCount('photos')->latest()->paginate(12)]); }
    public function create() { return view('admin.gallery.form', ['item' => new GalleryItem]); }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image_path'] = $request->file('image')->store('gallery', 'public');
        $item = GalleryItem::create($data);
        $this->syncPhotos($request, $item, 'gallery');

        return redirect()->route('admin.gallery.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(GalleryItem $gallery) { return view('admin.gallery.form', ['item' => $gallery->load('photos')]); }

    public function update(Request $request, GalleryItem $gallery)
    {
        $data = $this->validated($request, false);
        if ($request->hasFile('image')) {
            Storage::disk(config('filesystems.upload_disk', 'public'))->delete($gallery->image_path);
            $data['image_path'] = $request->file('image')->store('gallery', 'public');
        }
        $gallery->update($data);
        $this->syncPhotos($request, $gallery, 'gallery');

        return redirect()->route('admin.gallery.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(GalleryItem $gallery)
    {
        Storage::disk(config('filesystems.upload_disk', 'public'))->delete($gallery->image_path);
        $gallery->delete(); // foto tambahan ikut terhapus (lihat trait HasPhotos)

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function validated(Request $request, bool $creating): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'caption' => ['nullable', 'string', 'max:500'],
            'client_name' => ['nullable', 'string', 'max:150'],
            'image' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ] + $this->photoRules());

        return array_intersect_key($validated, array_flip(['title', 'caption', 'client_name']));
    }
}
