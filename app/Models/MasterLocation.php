<?php

/**
 * File: app/Models/MasterLocation.php
 * Fungsi: Model master data lokasi gudang
 * Deskripsi: Menyimpan data rak, zona, dan area penyimpanan produk di gudang.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_code',
        'location_name',
        'status',
    ];
}
