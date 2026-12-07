<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

/**
 * Foto tambahan milik galeri atau artikel (untuk slider).
 */
class Photo extends Model
{
    protected $fillable = ['photoable_type', 'photoable_id', 'path', 'position'];

    protected static function booted(): void
    {
        // Menghapus baris foto ikut menghapus berkasnya dari penyimpanan.
        static::deleting(function (Photo $photo): void {
            if ($photo->path) {
                Storage::disk(static::disk())->delete($photo->path);
            }
        });
    }

    public static function disk(): string
    {
        return config('filesystems.upload_disk', 'public');
    }

    public function photoable(): MorphTo
    {
        return $this->morphTo();
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk(static::disk())->url($this->path);
    }
}
