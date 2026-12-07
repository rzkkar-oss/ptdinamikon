<?php

namespace App\Models\Concerns;

use App\Models\Photo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Model dengan foto utama (kolom image_path) plus foto tambahan (tabel photos).
 */
trait HasPhotos
{
    public static function bootHasPhotos(): void
    {
        static::deleting(function ($model): void {
            // each->delete() memicu event Photo::deleting sehingga berkasnya ikut terhapus.
            $model->photos()->get()->each->delete();
        });
    }

    public function photos(): MorphMany
    {
        return $this->morphMany(Photo::class, 'photoable')->orderBy('position')->orderBy('id');
    }

    /**
     * Semua URL foto untuk slider: foto utama lebih dulu, lalu foto tambahan.
     *
     * @return list<string>
     */
    public function getSliderUrlsAttribute(): array
    {
        $urls = [];
        if ($this->image_url) {
            $urls[] = $this->image_url;
        }
        foreach ($this->photos as $photo) {
            $urls[] = $photo->url;
        }

        return $urls;
    }
}
