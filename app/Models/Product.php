<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    /**
     * Kategori produk. Kunci disimpan di database (kolom `category`).
     */
    public const CATEGORIES = [
        'diagnostik' => [
            'label' => 'Diagnostik & Pemantauan',
            'icon'  => 'bi-heart-pulse',
            'desc'  => 'Alat ukur dan pemantauan kondisi pasien untuk pemeriksaan sehari-hari.',
        ],
        'terapi-pernapasan' => [
            'label' => 'Terapi & Pernapasan',
            'icon'  => 'bi-lungs',
            'desc'  => 'Perangkat pendukung terapi pernapasan dan oksigen.',
        ],
        'perabot-mobilitas' => [
            'label' => 'Perabot & Mobilitas',
            'icon'  => 'bi-person-wheelchair',
            'desc'  => 'Perabot medis dan alat bantu mobilitas pasien.',
        ],
        'habis-pakai' => [
            'label' => 'Habis Pakai & Proteksi',
            'icon'  => 'bi-shield-check',
            'desc'  => 'Perlengkapan habis pakai dan alat pelindung diri.',
        ],
    ];

    protected $fillable = [
        'name',
        'slug',
        'category',
        'summary',
        'description',
        'features',
        'icon',
        'is_featured',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'features'    => 'array',
            'is_featured' => 'boolean',
        ];
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category]['label'] ?? ucfirst($this->category);
    }

    /**
     * URL gambar produk, atau null jika belum ada (tampilan akan memakai ikon).
     *
     * Aturan: taruh file di public/images/products/ dengan nama sama seperti
     * slug produk, mis. public/images/products/nebulizer.jpg
     * Format yang dikenali: webp, jpg, jpeg, png.
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image_path) {
            return Storage::disk(config('filesystems.upload_disk', 'public'))->url($this->image_path);
        }

            foreach (glob(public_path('images/products/*')) ?: [] as $file) {
            $info = pathinfo($file);
            if (strtolower($info['filename']) === strtolower($this->slug)
                && in_array(strtolower($info['extension'] ?? ''), ['webp', 'jpg', 'jpeg', 'png'], true)) {
                return asset('images/products/'.$info['basename']);
            }
        }

        return null;
    }
}
