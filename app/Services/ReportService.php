<?php

/**
 * File: app/Services/ReportService.php
 * Fungsi: Service agregasi laporan inspeksi
 * Deskripsi: Mengumpulkan, memfilter, dan menyusun data rekapitulasi inspeksi QC untuk ekspor dokumen.
 */

namespace App\Services;

use App\Models\Inspection;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportService
{
    /**
     * Build filtered inspection query for reporting
     */
    public function getFilteredInspections(Request $request): Collection
    {
        return $this->buildQuery($request)->get();
    }

    /**
     * Compute statistical summary for a collection of inspections
     */
    public function computeSummary(Collection $inspections): array
    {
        $totalQty = (int) $inspections->sum('quantity');
        $totalOk = (int) $inspections->sum('ok_quantity');
        $totalNg = (int) $inspections->sum('ng_quantity');

        $passRate = $totalQty > 0 ? round(($totalOk / $totalQty) * 100, 1) : 0;
        $rejectRate = $totalQty > 0 ? round(($totalNg / $totalQty) * 100, 1) : 0;

        return [
            'total' => $inspections->count(),
            'lulus' => $inspections->where('status', 'Lulus')->count(),
            'ditolak' => $inspections->where('status', 'Ditolak')->count(),
            'proses' => $inspections->whereNotIn('status', ['Lulus', 'Ditolak'])->count(),
            'total_ok' => $totalOk,
            'total_ng' => $totalNg,
            'total_qty' => $totalQty,
            'pass_rate' => $passRate,
            'reject_rate' => $rejectRate,
            'pct_ok' => $passRate,
            'pct_ng' => $rejectRate,
        ];
    }

    /**
     * Build base query for reports
     */
    public function buildQuery(Request $request)
    {
        $query = Inspection::with(['inspector', 'photos']);

        $user = Auth::user();
        if ($user && ! $user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('inspector_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        if ($request->filled('ids')) {
            $ids = explode(',', $request->ids);

            return $query->whereIn('id', $ids);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('inspection_code', 'like', "%{$search}%")
                    ->orWhere('part_number', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%")
                    ->orWhere('lot_number', 'like', "%{$search}%")
                    ->orWhere('customer', 'like', "%{$search}%");
            });
        }

        if ($request->filled('production_line')) {
            $query->where('production_line', $request->production_line);
        }
        if ($request->filled('inspector_id')) {
            $query->where('inspector_id', $request->inspector_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }
        if ($request->filled('part_number')) {
            $query->where('part_number', 'like', '%'.$request->part_number.'%');
        }
        if ($request->filled('defect')) {
            $query->where('defect', $request->defect);
        }
        if ($request->filled('verification_status')) {
            $query->where('verification_status', $request->verification_status);
        }

        if ($request->filled('qc_result')) {
            if ($request->qc_result === 'Lulus') {
                $query->where('status', 'Lulus');
            } elseif ($request->qc_result === 'Reject') {
                $query->where('ng_quantity', '>', 0);
            }
        }

        if ($request->filled('date')) {
            $query->whereDate('inspection_date', $request->date);
        }

        $period = $request->get('period');
        $today = Carbon::today();
        if ($period === 'today') {
            $query->whereDate('inspection_date', $today);
        } elseif ($period === '7days') {
            $query->where('inspection_date', '>=', $today->copy()->subDays(7));
        } elseif ($period === '30days') {
            $query->where('inspection_date', '>=', $today->copy()->subDays(30));
        } elseif ($period === 'this_month') {
            $query->whereMonth('inspection_date', $today->month)->whereYear('inspection_date', $today->year);
        } elseif ($period === 'custom' && $request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('inspection_date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->where('inspection_date', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->where('inspection_date', '<=', $request->end_date);
        }

        return $query->latest('inspection_date');
    }
}
