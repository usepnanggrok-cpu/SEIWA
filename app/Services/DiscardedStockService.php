<?php

/**
 * File: app/Services/DiscardedStockService.php
 * Fungsi: Service manajemen stok dibuang
 * Deskripsi: Menangani logika bisnis pemindahan barang reject dari hasil inspeksi ke daftar scrap.
 */

namespace App\Services;

use App\Models\DiscardedStock;
use App\Models\MasterLine;
use App\Models\MasterPart;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiscardedStockService
{
    public function getFilteredStocks(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        return $this->buildQuery($request)->latest('discarded_date')->paginate($perPage)->withQueryString();
    }

    public function getAllFilteredStocks(Request $request): Collection
    {
        return $this->buildQuery($request)->latest('discarded_date')->get();
    }

    public function getKpi(Request $request): array
    {
        $statsBase = DiscardedStock::query();
        if ($request->filled('part_number')) {
            $statsBase->where('part_number', $request->part_number);
        }
        if ($request->filled('production_line')) {
            $statsBase->where('production_line', $request->production_line);
        }
        if ($request->filled('inspector_id')) {
            $statsBase->where('inspector_id', $request->inspector_id);
        }
        if ($request->filled('defect_name')) {
            $statsBase->where('defect_name', $request->defect_name);
        }

        $today = Carbon::today('Asia/Jakarta');

        return [
            'total_quantity' => (clone $statsBase)->sum('quantity'),
            'total_lots' => (clone $statsBase)->distinct('lot_number')->count('lot_number'),
            'total_parts' => (clone $statsBase)->distinct('part_number')->count('part_number'),
            'today_reject' => (clone $statsBase)->whereDate('discarded_date', $today)->sum('quantity'),
            'month_reject' => (clone $statsBase)->whereMonth('discarded_date', $today->month)->whereYear('discarded_date', $today->year)->sum('quantity'),
        ];
    }

    public function getChartsData(Request $request): array
    {
        $trendPeriod = $request->get('trend_period', '30days');
        $trendMonth = $request->get('trend_month');
        $trendMonthsList = DiscardedStock::whereNotNull('discarded_date')
            ->selectRaw("DATE_FORMAT(discarded_date, '%Y-%m') as ym")
            ->distinct()
            ->orderByDesc('ym')
            ->pluck('ym')
            ->toArray();

        $trendQuery = DiscardedStock::query();

        if ($request->filled('part_number')) {
            $trendQuery->where('part_number', $request->part_number);
        }
        if ($request->filled('production_line')) {
            $trendQuery->where('production_line', $request->production_line);
        }
        if ($request->filled('inspector_id')) {
            $trendQuery->where('inspector_id', $request->inspector_id);
        }
        if ($request->filled('defect_name')) {
            $trendQuery->where('defect_name', $request->defect_name);
        }

        $today = Carbon::today('Asia/Jakarta');

        if ($request->filled('trend_month')) {
            $trendPeriod = 'month';
            [$tYear, $tMonth] = explode('-', $trendMonth);
            $trendQuery->whereYear('discarded_date', $tYear)
                ->whereMonth('discarded_date', $tMonth);
        } else {
            if ($trendPeriod === '7days') {
                $trendQuery->where('discarded_date', '>=', $today->copy()->subDays(7));
            } elseif ($trendPeriod === '30days') {
                $trendQuery->where('discarded_date', '>=', $today->copy()->subDays(30));
            } elseif ($trendPeriod === 'this_month') {
                $trendQuery->whereMonth('discarded_date', $today->month)->whereYear('discarded_date', $today->year);
            }
        }

        $trendData = (clone $trendQuery)
            ->selectRaw('DATE(discarded_date) as date, SUM(quantity) as total_qty')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $trendDates = $trendData->map(fn ($r) => Carbon::parse($r->date)->format('d M'))->toArray();
        $trendValues = $trendData->pluck('total_qty')->map(fn ($v) => (int) $v)->toArray();

        // Summary per part
        $partStats = DiscardedStock::select('part_number', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('part_number')
            ->orderByDesc('total_qty')
            ->get();

        $allMasterParts = MasterPart::where('status', 'active')->pluck('part_number')->toArray();
        if (empty($allMasterParts)) {
            $allMasterParts = ['V-BELT-A45', 'V-BELT-A70', 'V-BELT-B80', 'V-BELT-C100', 'V-BELT-D120'];
        }

        $allPartStats = [];
        foreach ($allMasterParts as $pNum) {
            $found = $partStats->firstWhere('part_number', $pNum);
            $allPartStats[$pNum] = (int) ($found ? $found->total_qty : 0);
        }
        arsort($allPartStats);
        $partLabels = array_keys($allPartStats);
        $partValues = array_values($allPartStats);

        // Summary per line
        $lineStats = DiscardedStock::select('production_line', DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('production_line')
            ->orderBy('production_line')
            ->get();

        $allMasterLines = MasterLine::where('status', 'active')->pluck('line_name')->toArray();
        if (empty($allMasterLines)) {
            $allMasterLines = ['Line 1', 'Line 2', 'Line 3', 'Line 4', 'Line 5'];
        }

        $allLineStats = [];
        foreach ($allMasterLines as $lName) {
            $found = $lineStats->firstWhere('production_line', $lName);
            $allLineStats[$lName] = (int) ($found ? $found->total_qty : 0);
        }
        $lineLabels = array_keys($allLineStats);
        $lineValues = array_values($allLineStats);

        // Defect distribution (Top 6 Pareto defects for clean, readable chart)
        $defectStats = DiscardedStock::select('defect_name', DB::raw('SUM(quantity) as total_qty'))
            ->whereNotNull('defect_name')
            ->where('defect_name', '!=', '')
            ->groupBy('defect_name')
            ->orderByDesc('total_qty')
            ->take(6)
            ->get();

        $defectLabels = $defectStats->pluck('defect_name')->toArray();
        $defectValues = $defectStats->pluck('total_qty')->map(fn ($v) => (int) $v)->toArray();

        return compact(
            'trendDates',
            'trendValues',
            'trendPeriod',
            'trendMonth',
            'trendMonthsList',
            'partLabels',
            'partValues',
            'lineLabels',
            'lineValues',
            'defectLabels',
            'defectValues'
        );
    }

    public function buildQuery(Request $request): Builder
    {
        $query = DiscardedStock::with(['inspection', 'part', 'line', 'defect', 'inspector', 'creator']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('part_number', 'like', "%{$search}%")
                    ->orWhere('lot_number', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%")
                    ->orWhereHas('inspection', function ($iq) use ($search) {
                        $iq->where('inspection_code', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('part_number')) {
            $query->where('part_number', $request->part_number);
        }

        if ($request->filled('production_line')) {
            $query->where('production_line', $request->production_line);
        }

        if ($request->filled('inspector_id')) {
            $query->where('inspector_id', $request->inspector_id);
        }

        if ($request->filled('defect_name')) {
            $query->where('defect_name', $request->defect_name);
        }

        $period = $request->get('period', 'all');
        $today = Carbon::today('Asia/Jakarta');

        if ($period === 'today') {
            $query->whereDate('discarded_date', $today);
        } elseif ($period === '7days') {
            $query->where('discarded_date', '>=', $today->copy()->subDays(7));
        } elseif ($period === '30days') {
            $query->where('discarded_date', '>=', $today->copy()->subDays(30));
        } elseif ($period === 'this_month') {
            $query->whereMonth('discarded_date', $today->month)->whereYear('discarded_date', $today->year);
        } elseif ($period === 'custom' && $request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('discarded_date', [$request->start_date, $request->end_date]);
        }

        return $query;
    }
}
