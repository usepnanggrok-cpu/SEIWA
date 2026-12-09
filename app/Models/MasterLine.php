<?php

/**
 * File: app/Models/MasterLine.php
 * Fungsi: Model master data lini produksi
 * Deskripsi: Menyimpan daftar nama dan kode jalur/mesin produksi vanbelt pada pabrik.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'line_code',
        'line_name',
        'status',
    ];
}
