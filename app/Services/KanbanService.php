<?php

/**
 * File: app/Services/KanbanService.php
 * Fungsi: Service logika papan Kanban
 * Deskripsi: Mengatur alur perpindahan kolom status kartu Kanban dan kalkulasi jumlah kartu per kolom.
 */

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Inspection;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class KanbanService
{
    public const COLUMNS = [
        'Masuk' => ['title' => 'MASUK', 'color' => 'blue', 'border' => 'border-blue-500', 'bg_badge' => 'bg-blue-100 text-blue-800'],
        'Inspeksi' => ['title' => 'INSPEKSI', 'color' => 'sky', 'border' => 'border-sky-500', 'bg_badge' => 'bg-sky-100 text-sky-800'],
        'Pengujian' => ['title' => 'PENGUJIAN', 'color' => 'purple', 'border' => 'border-purple-500', 'bg_badge' => 'bg-purple-100 text-purple-800'],
        'Review' => ['title' => 'REVIEW', 'color' => 'amber', 'border' => 'border-amber-500', 'bg_badge' => 'bg-amber-100 text-amber-800'],
        'Lulus' => ['title' => 'LULUS', 'color' => 'emerald', 'border' => 'border-emerald-500', 'bg_badge' => 'bg-emerald-100 text-emerald-800'],
        'Ditolak' => ['title' => 'DITOLAK', 'color' => 'rose', 'border' => 'border-rose-500', 'bg_badge' => 'bg-rose-100 text-rose-800'],
    ];

    /**
     * Group given collection of inspections into Kanban columns
     */
    public function buildColumns(Collection $allInspections): array
    {
        $columns = [];
        foreach (self::COLUMNS as $statusKey => $meta) {
            $items = $allInspections->where('status', $statusKey);
            $columns[$statusKey] = [
                'key' => $statusKey,
                'title' => $meta['title'],
                'color' => $meta['color'],
                'count' => $items->count(),
                'items' => $items,
            ];
        }

        return $columns;
    }

    /**
     * Apply status transition rules on inspection
     */
    public function updateInspectionStatus(Inspection $inspection, string $newStatus): Inspection
    {
        $oldStatus = $inspection->status;
        $totalInspected = (int) ($inspection->ok_quantity ?? 0) + (int) ($inspection->ng_quantity ?? 0);

        if ($newStatus === 'Lulus' && $totalInspected < $inspection->quantity) {
            $remaining = $inspection->quantity - $totalInspected;
            throw new \InvalidArgumentException("Semua stok harus diperiksa sebelum status dapat diubah menjadi Lulus. Masih tersisa {$remaining} pcs yang belum diperiksa.");
        }

        $inspection->status = $newStatus;

        if ($newStatus === 'Ditolak' && $inspection->ng_quantity === 0) {
            $inspection->ng_quantity = $inspection->quantity;
            $inspection->defect = $inspection->defect ?: 'Visual Defect';
            $inspection->reject_reason = $inspection->reject_reason ?: 'Ditolak dalam tahap pemeriksaan';
            $inspection->reject_action = 'DIBUANG';
            $totalInspected = $inspection->quantity;
        }

        // Progress otomatis mengikuti data riil yang telah dikerjakan
        $inspection->progress = $inspection->quantity > 0
            ? min(100, (int) round(($totalInspected / $inspection->quantity) * 100))
            : 0;

        $inspection->save();

        // Sync Stocks
        StockSyncService::syncDiscardedStock($inspection);
        StockSyncService::syncWarehouseStock($inspection);

        ActivityLog::log(
            'update_kanban_status',
            "Mengubah status Kanban inspeksi {$inspection->inspection_code}: {$oldStatus} → {$newStatus}",
            'Inspection',
            $inspection->id,
            ['status' => $oldStatus],
            ['status' => $newStatus]
        );

        if ($oldStatus !== $newStatus && in_array($newStatus, ['Lulus', 'Ditolak'], true)) {
            $actorName = Auth::user()?->name ?? 'Sistem';
            $isPassed = $newStatus === 'Lulus';
            $title = $isPassed ? 'Status Inspeksi Lulus' : 'Status Inspeksi Ditolak';
            $msg = "Inspeksi {$inspection->inspection_code} ({$inspection->part_number}) dipindahkan ke status {$newStatus} oleh {$actorName}.";
            Notification::notifyInspectionStatus($inspection, $title, $msg, $isPassed ? 'verified' : 'reject');
        }

        return $inspection;
    }

    /**
     * Compute column counts for given user visibility
     */
    public function getColumnCounts(?User $user = null): array
    {
        $counts = [];
        foreach (array_keys(self::COLUMNS) as $colKey) {
            $query = Inspection::where('status', $colKey);
            if ($user && ! $user->isAdmin()) {
                $query->where(function ($q) use ($user) {
                    $q->where('inspector_id', $user->id)
                        ->orWhere('created_by', $user->id);
                });
            }
            $counts[$colKey] = $query->count();
        }

        return $counts;
    }
}
