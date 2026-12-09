<?php

/**
 * File: app/Models/ProductionRecord.php
 * Fungsi: Model pencatatan produksi harian
 * Deskripsi: Menyimpan riwayat agregat jumlah produksi per shift, lini, dan part number untuk evaluasi berkala.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'production_date',
        'part_id',
        'part_number',
        'product_name',
        'line_id',
        'production_line',
        'shift',
        'lot_number',
        'quantity',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'production_date' => 'date',
            'quantity' => 'integer',
        ];
    }

    public function part(): BelongsTo
    {
        return $this->belongsTo(MasterPart::class, 'part_id');
    }

    public function line(): BelongsTo
    {
        return $this->belongsTo(MasterLine::class, 'line_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class, 'production_record_id');
    }

    /**
     * Total items inspected across all linked inspections
     */
    public function getTotalInspectedAttribute(): int
    {
        return (int) $this->inspections->sum(fn ($i) => ($i->ok_quantity ?? 0) + ($i->ng_quantity ?? 0));
    }

    /**
     * Total OK quantity
     */
    public function getTotalOkAttribute(): int
    {
        return (int) $this->inspections->sum('ok_quantity');
    }

    /**
     * Total NG quantity
     */
    public function getTotalNgAttribute(): int
    {
        return (int) $this->inspections->sum('ng_quantity');
    }

    /**
     * Uninspected quantity (Belum Diperiksa)
     * Formula: Total Produksi - Total Sudah Diperiksa
     */
    public function getUninspectedAttribute(): int
    {
        return max(0, $this->quantity - $this->total_inspected);
    }

    /**
     * Pass Rate percentage based on Total Produksi
     * Formula: (Total OK / Total Produksi) * 100%
     */
    public function getPassRateAttribute(): float
    {
        if ($this->quantity <= 0) {
            return 0.0;
        }

        return round(($this->total_ok / $this->quantity) * 100, 1);
    }

    /**
     * Reject Rate percentage based on Total Produksi
     * Formula: (Total NG / Total Produksi) * 100%
     */
    public function getRejectRateAttribute(): float
    {
        if ($this->quantity <= 0) {
            return 0.0;
        }

        return round(($this->total_ng / $this->quantity) * 100, 1);
    }

    /**
     * Belum Diperiksa Rate percentage based on Total Produksi
     * Formula: (Total Belum Diperiksa / Total Produksi) * 100%
     */
    public function getUninspectedRateAttribute(): float
    {
        if ($this->quantity <= 0) {
            return 0.0;
        }

        return round(($this->uninspected / $this->quantity) * 100, 1);
    }
}
