<?php

/**
 * File: app/Models/WarehouseStock.php
 * Fungsi: Model inventaris stok gudang
 * Deskripsi: Menyimpan data kuantitas stok vanbelt siap distribusi beserta referensi lot dan lokasinya.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarehouseStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_code',
        'inspection_id',
        'part_number',
        'product_name',
        'lot_number',
        'quantity',
        'available_stock',
        'status',
        'location',
        'entry_date',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'available_stock' => 'integer',
        'entry_date' => 'date',
    ];

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Lulus' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Reject' => 'bg-rose-50 text-rose-700 border-rose-200',
            'Karantina' => 'bg-amber-50 text-amber-700 border-amber-200',
            'Dipindahkan' => 'bg-blue-50 text-blue-700 border-blue-200',
            'Keluar' => 'bg-slate-100 text-slate-700 border-slate-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
