<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GalleryItem extends Model
{
    protected $fillable = ['title', 'caption', 'image_path'];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::disk(config('filesystems.upload_disk', 'public'))->url($this->image_path) : null;
    }
}
