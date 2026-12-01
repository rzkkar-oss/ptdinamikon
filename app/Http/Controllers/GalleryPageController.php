<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;

class GalleryPageController extends Controller
{
    public function index()
    {
        return view('pages.gallery', ['items' => GalleryItem::latest()->paginate(12)]);
    }
}
