<?php

/**
 * File: app/Models/MasterDefect.php
 * Fungsi: Model master data kategori defect
 * Deskripsi: Menyimpan daftar jenis cacat produk vanbelt beserta standar tindakan penanganannya.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterDefect extends Model
{
    use HasFactory;

    protected $fillable = [
        'defect_code',
        'defect_name',
        'category',
        'status',
    ];
}
