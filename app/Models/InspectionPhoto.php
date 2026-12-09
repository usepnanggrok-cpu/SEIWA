<?php

/**
 * File: app/Models/InspectionPhoto.php
 * Fungsi: Model dokumentasi foto inspeksi
 * Deskripsi: Menyimpan path file foto bukti kondisi fisik defect atau barang hasil inspeksi.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'inspection_id',
        'file_path',
        'file_type',
        'caption',
        'uploaded_by',
    ];

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
