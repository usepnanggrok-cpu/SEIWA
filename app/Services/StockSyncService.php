<?php

/**
 * File: app/Services/StockSyncService.php
 * Fungsi: Service sinkronisasi stok gudang
 * Deskripsi: Menghubungkan hasil inspeksi berstatus 'Lulus' secara otomatis ke sistem inventaris gudang.
 */

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\DiscardedStock;
use App\Models\Inspection;
use App\Models\MasterDefect;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\WarehouseStock;

class StockSyncService
{
    /**
     * Synchronize discarded stock based on inspection QC result
     */
    public static function syncDiscardedStock(Inspection $inspection, ?int $oldNgQuantity = null): void
    {
        $existing = DiscardedStock::where('inspection_id', $inspection->id)->first();

        // Condition: has reject and action is DIBUANG
        if ($inspection->ng_quantity > 0 && ($inspection->reject_action ?? 'DIBUANG') === 'DIBUANG') {
            $part = MasterPart::where('part_number', $inspection->part_number)->first();
            $line = MasterLine::where('line_name', $inspection->production_line)->first();
            $defect = $inspection->defect ? MasterDefect::where('defect_name', $inspection->defect)->first() : null;

            $data = [
                'part_id' => $part?->id,
                'part_number' => $inspection->part_number,
                'product_name' => $inspection->product_name,
                'lot_number' => $inspection->lot_number,
                'line_id' => $line?->id,
                'production_line' => $inspection->production_line,
                'quantity' => $inspection->ng_quantity,
                'defect_id' => $defect?->id,
                'defect_name' => $inspection->defect,
                'reject_reason' => $inspection->reject_reason,
                'action' => $inspection->reject_action ?? 'DIBUANG',
                'inspector_id' => $inspection->inspector_id,
                'discarded_date' => $inspection->inspection_date ?? now()->toDateString(),
                'created_by' => $inspection->created_by ?? auth()->id(),
            ];

            if ($existing) {
                $prevQty = $existing->quantity;
                if ($prevQty !== $inspection->ng_quantity) {
                    $existing->update($data);
                    ActivityLog::log(
                        'update_discarded_stock',
                        "Jumlah Data Reject {$inspection->inspection_code} berubah dari {$prevQty} pcs menjadi {$inspection->ng_quantity} pcs.",
                        'DiscardedStock',
                        $existing->id,
                        ['quantity' => $prevQty],
                        ['quantity' => $inspection->ng_quantity]
                    );
                } else {
                    $existing->update($data);
                }
            } else {
                $record = DiscardedStock::create(array_merge(['inspection_id' => $inspection->id], $data));
                ActivityLog::log(
                    'create_discarded_stock',
                    "{$inspection->ng_quantity} pcs {$inspection->part_number} masuk ke Data Reject dari {$inspection->inspection_code}.",
                    'DiscardedStock',
                    $record->id,
                    null,
                    ['quantity' => $inspection->ng_quantity, 'inspection_code' => $inspection->inspection_code]
                );
            }
        } else {
            // If reject is 0 or action not DIBUANG, remove existing record
            if ($existing) {
                $oldQty = $existing->quantity;
                $existing->delete();
                ActivityLog::log(
                    'delete_discarded_stock',
                    "Data Reject untuk {$inspection->inspection_code} dihapus karena reject diubah menjadi 0.",
                    'DiscardedStock',
                    $inspection->id,
                    ['quantity' => $oldQty],
                    null
                );
            }
        }
    }

    /**
     * Synchronize warehouse stock for passed items
     */
    public static function syncWarehouseStock(Inspection $inspection): void
    {
        $existing = WarehouseStock::where('inspection_id', $inspection->id)->first();

        if ($inspection->status === 'Lulus' && $inspection->ok_quantity > 0) {
            $itemCode = $existing ? $existing->item_code : 'GDG-'.str_replace('INS-', '', $inspection->inspection_code);

            $data = [
                'item_code' => $itemCode,
                'part_number' => $inspection->part_number,
                'product_name' => $inspection->product_name,
                'lot_number' => $inspection->lot_number,
                'quantity' => $inspection->ok_quantity,
                'available_stock' => $inspection->ok_quantity,
                'status' => 'Lulus',
                'location' => 'Gudang Utama',
                'entry_date' => $inspection->inspection_date ?? now()->toDateString(),
                'notes' => 'Otomatis masuk dari hasil inspeksi lulus '.$inspection->inspection_code,
                'created_by' => $inspection->created_by ?? auth()->id(),
            ];

            if ($existing) {
                $existing->update($data);
            } else {
                $ws = WarehouseStock::create(array_merge(['inspection_id' => $inspection->id], $data));
                ActivityLog::log(
                    'create_warehouse_stock',
                    "{$inspection->ok_quantity} pcs {$inspection->part_number} masuk ke Stok Gudang dari {$inspection->inspection_code}.",
                    'WarehouseStock',
                    $ws->id,
                    null,
                    ['quantity' => $inspection->ok_quantity]
                );
            }
        } elseif ($existing && ($inspection->status !== 'Lulus' || $inspection->ok_quantity <= 0)) {
            $oldCode = $existing->item_code;
            $oldQty = $existing->quantity;
            $existing->delete();
            ActivityLog::log(
                'delete_warehouse_stock',
                "Stok Gudang {$oldCode} ({$oldQty} pcs) dihapus otomatis karena inspeksi {$inspection->inspection_code} berstatus {$inspection->status}.",
                'WarehouseStock',
                $inspection->id
            );
        }
    }
}
