<?php

namespace App\Models;

use App\Models\Concerns\HasPhotos;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class GalleryItem extends Model
{
    use HasPhotos;

    protected $fillable = ['title', 'caption', 'client_name', 'image_path'];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::disk(config('filesystems.upload_disk', 'public'))->url($this->image_path) : null;
    }
}
