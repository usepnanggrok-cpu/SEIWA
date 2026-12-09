<?php

/**
 * File: app/Models/MasterPart.php
 * Fungsi: Model master data part V-Belt
 * Deskripsi: Menyimpan katalog nomor part, nama produk, spesifikasi, dan tipe vanbelt.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterPart extends Model
{
    use HasFactory;

    protected $fillable = [
        'part_number',
        'product_name',
        'type',
        'photo',
        'specification',
        'customer',
        'status',
    ];

    /**
     * Get the full URL for the product template photo.
     * Returns null-safe URL or null if no photo set.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        return asset($this->photo);
    }

    /**
     * Check if this part has a product template photo.
     */
    public function hasPhoto(): bool
    {
        return ! empty($this->photo);
    }
}
