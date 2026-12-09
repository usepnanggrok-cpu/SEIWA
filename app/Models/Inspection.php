<?php

/**
 * File: app/Models/Inspection.php
 * Fungsi: Model transaksi inspeksi Quality Control
 * Deskripsi: Entitas utama yang menyimpan data lot, spesifikasi vanbelt, kuantitas OK/NG, dan status alur Kanban.
 */

namespace App\Models;

use App\Services\StockSyncService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Inspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'production_record_id',
        'inspection_code',
        'part_number',
        'product_name',
        'type_model',
        'customer',
        'lot_number',
        'production_date',
        'production_line',
        'shift',
        'quantity',
        'inspector_id',
        'inspection_date',
        'deadline',
        'priority',
        'status',
        'progress',
        'ok_quantity',
        'ng_quantity',
        'defect',
        'reject_reason',
        'reject_action',
        'verification_status',
        'verified_by',
        'verified_at',
        'verification_notes',
        'notes',
        'created_by',
    ];

    protected static function booted(): void
    {
        static::saved(function (Inspection $inspection) {
            StockSyncService::syncWarehouseStock($inspection);
            StockSyncService::syncDiscardedStock($inspection);
        });

        static::deleted(function (Inspection $inspection) {
            WarehouseStock::where('inspection_id', $inspection->id)->delete();
            DiscardedStock::where('inspection_id', $inspection->id)->delete();
        });
    }

    protected function casts(): array
    {
        return [
            'production_date' => 'date',
            'inspection_date' => 'date',
            'deadline' => 'date',
            'verified_at' => 'datetime',
            'quantity' => 'integer',
            'progress' => 'integer',
            'ok_quantity' => 'integer',
            'ng_quantity' => 'integer',
        ];
    }

    public function productionRecord(): BelongsTo
    {
        return $this->belongsTo(ProductionRecord::class, 'production_record_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspector_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(InspectionPhoto::class);
    }

    public function discardedStock(): HasOne
    {
        return $this->hasOne(DiscardedStock::class);
    }

    public function warehouseStock(): HasOne
    {
        return $this->hasOne(WarehouseStock::class);
    }

    /**
     * Check if inspection is overdue
     */
    public function isOverdue(): bool
    {
        if (! $this->deadline || in_array($this->status, ['Lulus', 'Ditolak'])) {
            return false;
        }

        return $this->deadline->isPast() && ! $this->deadline->isToday();
    }

    /**
     * Total items inspected (OK + NG)
     */
    public function getTotalInspectedAttribute(): int
    {
        return ($this->ok_quantity ?? 0) + ($this->ng_quantity ?? 0);
    }

    /**
     * OK percentage (Yield based on Total Produksi)
     */
    public function getOkPercentageAttribute(): float
    {
        return $this->quantity > 0 ? round((($this->ok_quantity ?? 0) / $this->quantity) * 100, 1) : 0.0;
    }

    /**
     * NG percentage (Reject rate based on Total Produksi)
     */
    public function getNgPercentageAttribute(): float
    {
        return $this->quantity > 0 ? round((($this->ng_quantity ?? 0) / $this->quantity) * 100, 1) : 0.0;
    }

    /**
     * Belum Diperiksa quantity = Total Produksi - OK - NG
     */
    public function getUninspectedQuantityAttribute(): int
    {
        return max(0, (int) $this->quantity - (int) ($this->ok_quantity ?? 0) - (int) ($this->ng_quantity ?? 0));
    }

    /**
     * Pass Rate (%) = (Total OK / Total Produksi) * 100%
     */
    public function getPassRateAttribute(): float
    {
        return $this->getOkPercentageAttribute();
    }

    /**
     * Reject Rate (%) = (Total NG / Total Produksi) * 100%
     */
    public function getRejectRateAttribute(): float
    {
        return $this->getNgPercentageAttribute();
    }

    /**
     * Belum Diperiksa Rate (%) = (Belum Diperiksa / Total Produksi) * 100%
     */
    public function getUninspectedRateAttribute(): float
    {
        return $this->quantity > 0 ? round(($this->uninspected_quantity / $this->quantity) * 100, 1) : 0.0;
    }

    public function getDefectTypeAttribute(): ?string
    {
        return $this->defect;
    }

    /**
     * Helper to get priority badge classes
     */
    public function getPriorityBadgeClassAttribute(): string
    {
        return match ($this->priority) {
            'Rendah' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Sedang' => 'bg-amber-50 text-amber-700 border-amber-200',
            'Tinggi' => 'bg-rose-50 text-rose-700 border-rose-200',
            'Kritis' => 'bg-red-700 text-white border-red-800',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    /**
     * Helper to get status badge classes
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Masuk' => 'bg-blue-50 text-blue-700 border-blue-200',
            'Inspeksi' => 'bg-sky-50 text-sky-700 border-sky-200',
            'Pengujian' => 'bg-purple-50 text-purple-700 border-purple-200',
            'Review' => 'bg-amber-50 text-amber-700 border-amber-200',
            'Lulus' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    /**
     * Helper to get verification status badge
     */
    public function getVerificationBadgeClassAttribute(): string
    {
        return match ($this->verification_status) {
            'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-300',
            'rejected' => 'bg-rose-50 text-rose-700 border-rose-300',
            default => 'bg-amber-50 text-amber-700 border-amber-300',
        };
    }
}
