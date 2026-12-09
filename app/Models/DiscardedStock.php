<?php

/**
 * File: app/Models/DiscardedStock.php
 * Fungsi: Model data stok reject/scrap
 * Deskripsi: Mewakili entitas produk vanbelt yang tidak lolos QC dan dialokasikan untuk pembuangan/daur ulang.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscardedStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'inspection_id',
        'part_id',
        'part_number',
        'product_name',
        'lot_number',
        'line_id',
        'production_line',
        'quantity',
        'defect_id',
        'defect_name',
        'reject_reason',
        'action',
        'inspector_id',
        'discarded_date',
        'created_by',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'discarded_date' => 'date',
    ];

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class);
    }

    public function part(): BelongsTo
    {
        return $this->belongsTo(MasterPart::class, 'part_id');
    }

    public function line(): BelongsTo
    {
        return $this->belongsTo(MasterLine::class, 'line_id');
    }

    public function defect(): BelongsTo
    {
        return $this->belongsTo(MasterDefect::class, 'defect_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getDefectTypeAttribute(): ?string
    {
        return $this->defect_name;
    }

    public function getReasonAttribute(): ?string
    {
        return $this->reject_reason;
    }
}
