<?php

/**
 * File: app/Services/QualityControlService.php
 * Fungsi: Service analisis Quality Control
 * Deskripsi: Menghitung persentase kelulusan, tingkat cacat, dan menentukan kepatuhan terhadap standar mutu.
 */

namespace App\Services;

use App\Models\Inspection;
use App\Models\ProductionRecord;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class QualityControlService
{
    /**
     * Compute Quality Control KPI statistics for Dashboard
     */
    public function getDashboardMetrics(?User $user = null): array
    {
        $inspQuery = Inspection::query();
        if ($user && ! $user->isAdmin()) {
            $inspQuery->where(function ($q) use ($user) {
                $q->where('inspector_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        $totalInspections = (int) $inspQuery->count();
        $totalProduction = (int) ProductionRecord::sum('quantity');
        if ($totalProduction <= 0) {
            $totalProduction = (int) $inspQuery->sum('quantity');
        }

        $totalOk = (int) $inspQuery->sum('ok_quantity');
        $totalNg = (int) $inspQuery->sum('ng_quantity');
        $totalInspected = $totalOk + $totalNg;

        $uninspected = max(0, $totalProduction - $totalInspected);
        $passRate = $totalProduction > 0 ? round(($totalOk / $totalProduction) * 100, 1) : 0;
        $rejectRate = $totalProduction > 0 ? round(($totalNg / $totalProduction) * 100, 1) : 0;

        $today = Carbon::today('Asia/Jakarta');
        $overdueCount = (int) (clone $inspQuery)
            ->whereNotIn('status', ['Lulus', 'Ditolak'])
            ->whereNotNull('deadline')
            ->whereDate('deadline', '<', $today)
            ->count();

        return [
            'total_inspections' => $totalInspections,
            'total_production' => $totalProduction,
            'total_ok' => $totalOk,
            'total_ng' => $totalNg,
            'total_inspected' => $totalInspected,
            'uninspected' => $uninspected,
            'pass_rate' => $passRate,
            'reject_rate' => $rejectRate,
            'overdue_count' => $overdueCount,
        ];
    }

    /**
     * Get monthly QC trends (OK vs NG)
     */
    public function getMonthlyQcTrends(int $months = 6): array
    {
        $startDate = Carbon::now('Asia/Jakarta')->subMonths($months - 1)->startOfMonth();

        $records = Inspection::select(
            DB::raw("DATE_FORMAT(inspection_date, '%Y-%m') as ym"),
            DB::raw('SUM(ok_quantity) as total_ok'),
            DB::raw('SUM(ng_quantity) as total_ng')
        )
            ->where('inspection_date', '>=', $startDate)
            ->groupBy('ym')
            ->orderBy('ym', 'asc')
            ->get();

        $labels = [];
        $okData = [];
        $ngData = [];

        foreach ($records as $r) {
            $labels[] = Carbon::createFromFormat('Y-m', $r->ym)->translatedFormat('M Y');
            $okData[] = (int) $r->total_ok;
            $ngData[] = (int) $r->total_ng;
        }

        return [
            'labels' => $labels,
            'ok' => $okData,
            'ng' => $ngData,
        ];
    }
}
