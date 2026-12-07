<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Photo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Unggah dan hapus foto tambahan (slider) untuk model yang memakai HasPhotos.
 */
trait ManagesPhotos
{
    /** Maksimal foto tambahan per sekali simpan. */
    protected const MAX_EXTRA_PHOTOS = 10;

    protected function photoRules(): array
    {
        return [
            'photos' => ['nullable', 'array', 'max:'.self::MAX_EXTRA_PHOTOS],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => ['integer'],
        ];
    }

    protected function syncPhotos(Request $request, Model $model, string $directory): void
    {
        // Hanya foto milik model ini yang bisa dihapus (id dari form tidak dipercaya begitu saja).
        $removeIds = array_map('intval', (array) $request->input('remove_photos', []));
        if ($removeIds !== []) {
            $model->photos()->whereIn('id', $removeIds)->get()->each->delete();
        }

        $position = (int) $model->photos()->reorder()->max('position');
        foreach ((array) $request->file('photos', []) as $file) {
            $model->photos()->create([
                'path' => $file->store($directory, Photo::disk()),
                'position' => ++$position,
            ]);
        }
    }
}
