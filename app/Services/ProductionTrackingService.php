<?php

/**
 * File: app/Services/ProductionTrackingService.php
 * Fungsi: Service kalkulasi komparasi tracking produksi
 * Deskripsi: Menghitung statistik total produksi, pass rate, reject rate, serta perbandingan periode (hari/minggu/bulan).
 */

namespace App\Services;

use App\Models\Inspection;
use App\Models\MasterLine;
use App\Models\ProductionRecord;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductionTrackingService
{
    /**
     * Build aggregated tracking data including KPIs, comparison stats, charts, and table records.
     */
    public function buildTrackingData(Request $request, bool $paginate = true): array
    {
        // 1. Timezone & Current Date
        $tz = 'Asia/Jakarta';
        $today = Carbon::today($tz);
        $yesterday = $today->copy()->subDay();

        $dateParam = $request->get('date');
        $period = $request->get('period');
        $startDateParam = $request->get('start_date') ?? $request->get('start');
        $endDateParam = $request->get('end_date') ?? $request->get('end');

        $activePeriod = 'today';
        $startDate = null;
        $endDate = null;
        $isAllTime = false;

        $hasCustomDates = !empty($startDateParam) && !empty($endDateParam);
        $isQuickDateToday = ($period === 'today' || $dateParam === 'today');
        $isQuickDateYesterday = ($period === 'yesterday' || $dateParam === 'yesterday');
        $isQuickDateAll = ($period === 'all' || $dateParam === 'all');

        if ($hasCustomDates && ($period === 'custom' || (!$isQuickDateToday && !$isQuickDateYesterday && !$isQuickDateAll) || ($startDateParam !== $today->toDateString() || $endDateParam !== $today->toDateString()))) {
            $activePeriod = 'custom';
            $startDate = Carbon::parse($startDateParam, $tz);
            $endDate = Carbon::parse($endDateParam, $tz);
            if ($startDate->equalTo($endDate)) {
                $periodLabel = $startDate->translatedFormat('d F Y');
            } else {
                $periodLabel = $startDate->translatedFormat('d M Y').' - '.$endDate->translatedFormat('d M Y');
            }
        } elseif ($isQuickDateToday) {
            $activePeriod = 'today';
            $startDate = $today->copy();
            $endDate = $today->copy();
            $periodLabel = 'Hari Ini ('.$today->translatedFormat('d F Y').')';
        } elseif ($isQuickDateYesterday) {
            $activePeriod = 'yesterday';
            $startDate = $yesterday->copy();
            $endDate = $yesterday->copy();
            $periodLabel = 'Kemarin ('.$yesterday->translatedFormat('d F Y').')';
        } elseif ($isQuickDateAll) {
            $activePeriod = 'all';
            $isAllTime = true;
            $minDate = ProductionRecord::min('production_date') ?? '2026-01-01';
            $maxDate = ProductionRecord::max('production_date') ?? $today->toDateString();
            $startDate = Carbon::parse($minDate, $tz);
            $endDate = Carbon::parse($maxDate, $tz);
            $periodLabel = 'Semua Waktu ('.$startDate->translatedFormat('d M Y').' - '.$endDate->translatedFormat('d M Y').')';
        } elseif ($dateParam && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateParam)) {
            $activePeriod = 'custom';
            $parsedDate = Carbon::parse($dateParam, $tz);
            $startDate = $parsedDate->copy();
            $endDate = $parsedDate->copy();
            $periodLabel = $parsedDate->translatedFormat('d F Y');
        } elseif ($hasCustomDates) {
            $activePeriod = 'custom';
            $startDate = Carbon::parse($startDateParam, $tz);
            $endDate = Carbon::parse($endDateParam, $tz);
            if ($startDate->equalTo($endDate)) {
                $periodLabel = $startDate->translatedFormat('d F Y');
            } else {
                $periodLabel = $startDate->translatedFormat('d M Y').' - '.$endDate->translatedFormat('d M Y');
            }
        } elseif ($period === '7days') {
            $activePeriod = '7days';
            $startDate = $today->copy()->subDays(6);
            $endDate = $today->copy();
            $periodLabel = '7 Hari Terakhir ('.$startDate->translatedFormat('d M').' - '.$endDate->translatedFormat('d M Y').')';
        } elseif ($period === '30days') {
            $activePeriod = '30days';
            $startDate = $today->copy()->subDays(29);
            $endDate = $today->copy();
            $periodLabel = '30 Hari Terakhir ('.$startDate->translatedFormat('d M').' - '.$endDate->translatedFormat('d M Y').')';
        } elseif ($period === 'this_month') {
            $activePeriod = 'this_month';
            $startDate = $today->copy()->startOfMonth();
            $endDate = $today->copy()->endOfMonth();
            $periodLabel = 'Bulan Ini ('.$today->translatedFormat('F Y').')';
        } else {
            // Default Filter: HARI INI
            $activePeriod = 'today';
            $startDate = $today->copy();
            $endDate = $today->copy();
            $periodLabel = 'Produksi Hari Ini ('.$today->translatedFormat('d F Y').')';
        }

        $filterLine = $request->get('line', '');
        $filterShift = $request->get('shift', '');
        $filterPart = $request->get('part_number', '');
        $filterLot = $request->get('lot_number', '');
        $filterInspector = $request->get('inspector_id', '');
        $search = $request->get('search', '');

        // 2. Base Query for Production Records
        $prodQuery = ProductionRecord::query();
        if (! $isAllTime) {
            $prodQuery->whereBetween('production_date', [$startDate->toDateString(), $endDate->toDateString()]);
        }
        if ($filterLine) {
            $prodQuery->where('production_line', $filterLine);
        }
        if ($filterShift) {
            $prodQuery->where('shift', $filterShift);
        }
        if ($filterPart) {
            $prodQuery->where('part_number', $filterPart);
        }
        if ($filterLot) {
            $prodQuery->where('lot_number', $filterLot);
        }
        if ($search) {
            $prodQuery->where(function ($q) use ($search) {
                $q->where('part_number', 'like', "%{$search}%")
                    ->orWhere('lot_number', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%");
            });
        }

        // 3. Base Query for Inspections
        $inspQuery = Inspection::query();
        if (! $isAllTime) {
            $inspQuery->whereBetween('production_date', [$startDate->toDateString(), $endDate->toDateString()]);
        }
        if ($filterLine) {
            $inspQuery->where('production_line', $filterLine);
        }
        if ($filterShift) {
            $inspQuery->where('shift', $filterShift);
        }
        if ($filterPart) {
            $inspQuery->where('part_number', $filterPart);
        }
        if ($filterLot) {
            $inspQuery->where('lot_number', $filterLot);
        }
        if ($filterInspector) {
            $inspQuery->where('inspector_id', $filterInspector);
        }
        if ($search) {
            $inspQuery->where(function ($q) use ($search) {
                $q->where('part_number', 'like', "%{$search}%")
                    ->orWhere('lot_number', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%");
            });
        }

        // 4. Calculate Aggregate KPIs
        $totalProduction = (int) $prodQuery->sum('quantity');
        $totalOk = (int) $inspQuery->sum('ok_quantity');
        $totalNg = (int) $inspQuery->sum('ng_quantity');
        $totalInspected = $totalOk + $totalNg;

        $uninspected = max(0, $totalProduction - $totalOk - $totalNg);
        $passRate = $totalProduction > 0 ? round(($totalOk / $totalProduction) * 100, 2) : 0.0;
        $rejectRate = $totalProduction > 0 ? round(($totalNg / $totalProduction) * 100, 2) : 0.0;
        $uninspectedPercentage = $totalProduction > 0 ? round(($uninspected / $totalProduction) * 100, 2) : 0.0;
        $inspectedPercentage = $totalProduction > 0 ? round(($totalInspected / $totalProduction) * 100, 2) : 0.0;

        $rejectThreshold = (float) SystemSetting::get('reject_rate_threshold', 3.0);
        $alertReject = ($totalProduction > 0 && $rejectRate > $rejectThreshold);

        $kpi = [
            'total_production' => $totalProduction,
            'total_inspected' => $totalInspected,
            'total_ok' => $totalOk,
            'total_ng' => $totalNg,
            'uninspected' => $uninspected,
            'pass_rate' => $passRate,
            'reject_rate' => $rejectRate,
            'inspected_percentage' => $inspectedPercentage,
            'uninspected_percentage' => $uninspectedPercentage,
        ];

        // 5. Today Summary
        $todayProd = (int) ProductionRecord::whereDate('production_date', $today)->sum('quantity');
        $todayOk = (int) Inspection::whereDate('production_date', $today)->sum('ok_quantity');
        $todayNg = (int) Inspection::whereDate('production_date', $today)->sum('ng_quantity');
        $todayInspected = $todayOk + $todayNg;
        $todayUninspected = max(0, $todayProd - $todayOk - $todayNg);
        $todayPassRate = $todayProd > 0 ? round(($todayOk / $todayProd) * 100, 2) : 0.0;
        $todayRejectRate = $todayProd > 0 ? round(($todayNg / $todayProd) * 100, 2) : 0.0;
        $todayUninspectedRate = $todayProd > 0 ? round(($todayUninspected / $todayProd) * 100, 2) : 0.0;

        $todaySummary = [
            'date' => $today->translatedFormat('d F Y'),
            'total_production' => $todayProd,
            'total_inspected' => $todayInspected,
            'total_ok' => $todayOk,
            'total_ng' => $todayNg,
            'uninspected' => $todayUninspected,
            'pass_rate' => $todayPassRate,
            'reject_rate' => $todayRejectRate,
            'uninspected_rate' => $todayUninspectedRate,
        ];

        // 6. Comparison (Daily, Weekly, Monthly)
        $compareMode = $request->get('compare_mode', 'daily');
        if (! in_array($compareMode, ['daily', 'weekly', 'monthly'])) {
            $compareMode = 'daily';
        }

        $calcDiff = function ($currentVal, $prevVal) {
            $diff = $currentVal - $prevVal;
            $percent = $prevVal > 0 ? round(($diff / $prevVal) * 100, 1) : ($currentVal > 0 ? 100.0 : 0.0);
            $direction = $diff > 0 ? 'up' : ($diff < 0 ? 'down' : 'same');

            return [
                'diff' => $diff,
                'percent' => abs($percent),
                'direction' => $direction,
            ];
        };

        $buildComparisonItem = function ($currStart, $currEnd, $prevStart, $prevEnd, $title, $subtitle, $currLabel, $prevLabel) use ($calcDiff) {
            $currProd = (int) ProductionRecord::whereBetween('production_date', [$currStart->toDateString(), $currEnd->toDateString()])->sum('quantity');
            $currOk = (int) Inspection::whereBetween('production_date', [$currStart->toDateString(), $currEnd->toDateString()])->sum('ok_quantity');
            $currNg = (int) Inspection::whereBetween('production_date', [$currStart->toDateString(), $currEnd->toDateString()])->sum('ng_quantity');
            $currInspected = $currOk + $currNg;
            $currRejectRate = $currProd > 0 ? round(($currNg / $currProd) * 100, 2) : 0.0;

            $prevProd = (int) ProductionRecord::whereBetween('production_date', [$prevStart->toDateString(), $prevEnd->toDateString()])->sum('quantity');
            $prevOk = (int) Inspection::whereBetween('production_date', [$prevStart->toDateString(), $prevEnd->toDateString()])->sum('ok_quantity');
            $prevNg = (int) Inspection::whereBetween('production_date', [$prevStart->toDateString(), $prevEnd->toDateString()])->sum('ng_quantity');
            $prevInspected = $prevOk + $prevNg;
            $prevRejectRate = $prevProd > 0 ? round(($prevNg / $prevProd) * 100, 2) : 0.0;

            return [
                'title' => $title,
                'subtitle' => $subtitle,
                'current_label' => $currLabel,
                'previous_label' => $prevLabel,
                'today_date' => $currLabel,
                'yesterday_date' => $prevLabel,
                'production' => [
                    'current' => $currProd,
                    'previous' => $prevProd,
                    'today' => $currProd,
                    'yesterday' => $prevProd,
                    'stat' => $calcDiff($currProd, $prevProd),
                ],
                'ok' => [
                    'current' => $currOk,
                    'previous' => $prevOk,
                    'today' => $currOk,
                    'yesterday' => $prevOk,
                    'stat' => $calcDiff($currOk, $prevOk),
                ],
                'reject' => [
                    'current' => $currNg,
                    'previous' => $prevNg,
                    'today' => $currNg,
                    'yesterday' => $prevNg,
                    'stat' => $calcDiff($currNg, $prevNg),
                ],
                'reject_rate' => [
                    'current' => $currRejectRate,
                    'previous' => $prevRejectRate,
                    'today' => $currRejectRate,
                    'yesterday' => $prevRejectRate,
                    'diff' => round($currRejectRate - $prevRejectRate, 2),
                    'direction' => $currRejectRate > $prevRejectRate ? 'up' : ($currRejectRate < $prevRejectRate ? 'down' : 'same'),
                ],
            ];
        };

        // 1. Daily: Hari Ini vs Kemarin
        $dailyComparison = $buildComparisonItem(
            $today,
            $today,
            $yesterday,
            $yesterday,
            'Perbandingan Produksi: Hari Ini vs Kemarin',
            'Evaluasi performa output dan kualitas antar dua hari kerja berturut-turut',
            $today->translatedFormat('d M Y'),
            $yesterday->translatedFormat('d M Y')
        );

        // 2. Weekly: Minggu Ini vs Minggu Kemarin
        $startThisWeek = $today->copy()->startOfWeek();
        $endThisWeek = $today->copy()->endOfWeek();
        $startLastWeek = $today->copy()->subWeek()->startOfWeek();
        $endLastWeek = $today->copy()->subWeek()->endOfWeek();
        $weeklyComparison = $buildComparisonItem(
            $startThisWeek,
            $endThisWeek,
            $startLastWeek,
            $endLastWeek,
            'Perbandingan Produksi: Minggu Ini vs Minggu Kemarin',
            'Evaluasi performa output dan kualitas antar dua minggu berturut-turut',
            $startThisWeek->translatedFormat('d M').' - '.$endThisWeek->translatedFormat('d M Y'),
            $startLastWeek->translatedFormat('d M').' - '.$endLastWeek->translatedFormat('d M Y')
        );

        // 3. Monthly: Bulan Ini vs Bulan Kemarin
        $startThisMonth = $today->copy()->startOfMonth();
        $endThisMonth = $today->copy()->endOfMonth();
        $startLastMonth = $today->copy()->subMonth()->startOfMonth();
        $endLastMonth = $today->copy()->subMonth()->endOfMonth();
        $monthlyComparison = $buildComparisonItem(
            $startThisMonth,
            $endThisMonth,
            $startLastMonth,
            $endLastMonth,
            'Perbandingan Produksi: Bulan Ini vs Bulan Kemarin',
            'Evaluasi performa output dan kualitas antar dua bulan berturut-turut',
            $today->translatedFormat('F Y'),
            $today->copy()->subMonth()->translatedFormat('F Y')
        );

        $modes = [
            'daily' => $dailyComparison,
            'weekly' => $weeklyComparison,
            'monthly' => $monthlyComparison,
        ];

        $comparison = $modes[$compareMode];
        $comparison['current_mode'] = $compareMode;
        $comparison['modes'] = $modes;

        // 7. Trend Chart (Tampilan Timeline Harian Tanpa Shift)
        $trendDates = [];
        $trendProd = [];
        $trendOk = [];
        $trendNg = [];
        $trendUninspected = [];

        $trendStart = $startDate->copy();
        $trendEnd = $endDate->copy();

        // Jika satu hari dipilih, tampilkan tren 7 hari terakhir agar diagram memiliki konteks harian
        if ($trendStart->equalTo($trendEnd)) {
            $trendStart = $trendStart->copy()->subDays(6);
        }

        $current = $trendStart->copy();
        $stepDays = 1;
        $diffDays = $trendStart->diffInDays($trendEnd);
        if ($diffDays > 31) {
            $stepDays = (int) ceil($diffDays / 30);
        }

        while ($current->lte($trendEnd)) {
            $cDateStr = $current->toDateString();
            $dProd = (int) ProductionRecord::whereDate('production_date', $cDateStr)
                ->when($filterLine, fn ($q) => $q->where('production_line', $filterLine))
                ->when($filterShift, fn ($q) => $q->where('shift', $filterShift))
                ->when($filterPart, fn ($q) => $q->where('part_number', $filterPart))
                ->when($filterLot, fn ($q) => $q->where('lot_number', $filterLot))
                ->sum('quantity');

            $dOk = (int) Inspection::whereDate('production_date', $cDateStr)
                ->when($filterLine, fn ($q) => $q->where('production_line', $filterLine))
                ->when($filterShift, fn ($q) => $q->where('shift', $filterShift))
                ->when($filterPart, fn ($q) => $q->where('part_number', $filterPart))
                ->when($filterLot, fn ($q) => $q->where('lot_number', $filterLot))
                ->when($filterInspector, fn ($q) => $q->where('inspector_id', $filterInspector))
                ->sum('ok_quantity');

            $dNg = (int) Inspection::whereDate('production_date', $cDateStr)
                ->when($filterLine, fn ($q) => $q->where('production_line', $filterLine))
                ->when($filterShift, fn ($q) => $q->where('shift', $filterShift))
                ->when($filterPart, fn ($q) => $q->where('part_number', $filterPart))
                ->when($filterLot, fn ($q) => $q->where('lot_number', $filterLot))
                ->when($filterInspector, fn ($q) => $q->where('inspector_id', $filterInspector))
                ->sum('ng_quantity');

            $dInspected = $dOk + $dNg;
            $dUninspected = max(0, $dProd - $dInspected);

            $trendDates[] = $current->translatedFormat('d M');
            $trendProd[] = $dProd;
            $trendOk[] = $dOk;
            $trendNg[] = $dNg;
            $trendUninspected[] = $dUninspected;

            $current->addDays($stepDays);
        }

        $trendChart = [
            'labels' => $trendDates,
            'production' => $trendProd,
            'ok' => $trendOk,
            'ng' => $trendNg,
            'uninspected' => $trendUninspected,
            'is_shift_breakdown' => false,
        ];

        // 8. Donut Chart
        $donutChart = [
            'labels' => ['Lulus (OK)', 'Reject (NG)'],
            'data' => [$totalOk, $totalNg],
            'pass_rate' => $passRate,
            'reject_rate' => $rejectRate,
            'total_inspected' => $totalInspected,
        ];

        // 9. Reject per Line Chart
        $lineStatsQuery = Inspection::select('production_line', DB::raw('SUM(ng_quantity) as total_ng'))
            ->when(! $isAllTime, fn ($q) => $q->whereBetween('production_date', [$startDate->toDateString(), $endDate->toDateString()]))
            ->when($filterShift, fn ($q) => $q->where('shift', $filterShift))
            ->when($filterPart, fn ($q) => $q->where('part_number', $filterPart))
            ->when($filterLot, fn ($q) => $q->where('lot_number', $filterLot))
            ->groupBy('production_line')
            ->orderBy('production_line');

        $lineStats = $lineStatsQuery->get();

        $allMasterLines = MasterLine::where('status', 'active')->pluck('line_name')->toArray();
        if (empty($allMasterLines)) {
            $allMasterLines = ['Line 1', 'Line 2', 'Line 3', 'Line 4', 'Line 5'];
        }

        $lineLabels = [];
        $lineValues = [];
        foreach ($allMasterLines as $lName) {
            $found = $lineStats->firstWhere('production_line', $lName);
            $lineLabels[] = $lName;
            $lineValues[] = (int) ($found ? $found->total_ng : 0);
        }

        $lineChart = [
            'labels' => $lineLabels,
            'data' => $lineValues,
        ];

        // 10. Defect Chart
        $defectStats = Inspection::select('defect', DB::raw('SUM(ng_quantity) as total_ng'))
            ->when(! $isAllTime, fn ($q) => $q->whereBetween('production_date', [$startDate->toDateString(), $endDate->toDateString()]))
            ->when($filterLine, fn ($q) => $q->where('production_line', $filterLine))
            ->when($filterShift, fn ($q) => $q->where('shift', $filterShift))
            ->when($filterPart, fn ($q) => $q->where('part_number', $filterPart))
            ->when($filterLot, fn ($q) => $q->where('lot_number', $filterLot))
            ->whereNotNull('defect')
            ->where('ng_quantity', '>', 0)
            ->groupBy('defect')
            ->orderByDesc('total_ng')
            ->take(5)
            ->get();

        $defectChart = [
            'labels' => $defectStats->pluck('defect')->toArray(),
            'data' => $defectStats->pluck('total_ng')->map(fn ($v) => (int) $v)->toArray(),
        ];

        // 11. Table Records
        $recordsQuery = ProductionRecord::with(['inspections.inspector'])
            ->when(! $isAllTime, fn ($q) => $q->whereBetween('production_date', [$startDate->toDateString(), $endDate->toDateString()]))
            ->when($filterLine, fn ($q) => $q->where('production_line', $filterLine))
            ->when($filterShift, fn ($q) => $q->where('shift', $filterShift))
            ->when($filterPart, fn ($q) => $q->where('part_number', $filterPart))
            ->when($filterLot, fn ($q) => $q->where('lot_number', $filterLot))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('part_number', 'like', "%{$search}%")
                        ->orWhere('lot_number', 'like', "%{$search}%")
                        ->orWhere('product_name', 'like', "%{$search}%");
                });
            });

        $recordsQuery->orderByDesc('production_date')->orderBy('lot_number');

        if ($paginate) {
            $rawRecords = $recordsQuery->paginate(15)->withQueryString();
        } else {
            $rawRecords = $recordsQuery->get();
        }

        $computeRow = function ($rec) {
            $ok = (int) $rec->inspections->sum('ok_quantity');
            $ng = (int) $rec->inspections->sum('ng_quantity');
            $inspected = $ok + $ng;
            $uninspected = max(0, $rec->quantity - $ok - $ng);
            $passRate = $rec->quantity > 0 ? round(($ok / $rec->quantity) * 100, 2) : 0.0;
            $rejectRate = $rec->quantity > 0 ? round(($ng / $rec->quantity) * 100, 2) : 0.0;
            $uninspectedRate = $rec->quantity > 0 ? round(($uninspected / $rec->quantity) * 100, 2) : 0.0;

            $status = 'Dalam Proses';
            if ($inspected >= $rec->quantity && $rec->quantity > 0) {
                $status = 'Selesai';
            } elseif ($inspected > 0) {
                $status = 'Sedang Inspeksi';
            } else {
                $status = 'Menunggu QC';
            }

            $rec->row_ok = $ok;
            $rec->row_ng = $ng;
            $rec->row_inspected = $inspected;
            $rec->row_uninspected = $uninspected;
            $rec->row_pass_rate = $passRate;
            $rec->row_reject_rate = $rejectRate;
            $rec->row_uninspected_rate = $uninspectedRate;
            $rec->row_status = $status;

            return $rec;
        };

        $processedRecords = $paginate ? $rawRecords->through($computeRow) : $rawRecords->map($computeRow);

        // 12. Summary per Part
        $partBreakdown = ProductionRecord::select('part_number', 'product_name', DB::raw('SUM(quantity) as total_prod'))
            ->when(! $isAllTime, fn ($q) => $q->whereBetween('production_date', [$startDate->toDateString(), $endDate->toDateString()]))
            ->when($filterLine, fn ($q) => $q->where('production_line', $filterLine))
            ->when($filterShift, fn ($q) => $q->where('shift', $filterShift))
            ->groupBy('part_number', 'product_name')
            ->get()
            ->map(function ($p) use ($startDate, $endDate, $isAllTime, $filterLine, $filterShift) {
                $ins = Inspection::where('part_number', $p->part_number)
                    ->when(! $isAllTime, fn ($q) => $q->whereBetween('production_date', [$startDate->toDateString(), $endDate->toDateString()]))
                    ->when($filterLine, fn ($q) => $q->where('production_line', $filterLine))
                    ->when($filterShift, fn ($q) => $q->where('shift', $filterShift))
                    ->get();

                $ok = (int) $ins->sum('ok_quantity');
                $ng = (int) $ins->sum('ng_quantity');
                $inspected = $ok + $ng;
                $uninspected = max(0, $p->total_prod - $ok - $ng);
                $p->total_ok = $ok;
                $p->total_ng = $ng;
                $p->total_inspected = $inspected;
                $p->uninspected = $uninspected;
                $p->pass_rate = $p->total_prod > 0 ? round(($ok / $p->total_prod) * 100, 2) : 0.0;
                $p->reject_rate = $p->total_prod > 0 ? round(($ng / $p->total_prod) * 100, 2) : 0.0;
                $p->uninspected_rate = $p->total_prod > 0 ? round(($uninspected / $p->total_prod) * 100, 2) : 0.0;

                return $p;
            });

        return [
            'kpi' => $kpi,
            'records' => $processedRecords,
            'todaySummary' => $todaySummary,
            'comparison' => $comparison,
            'trendChart' => $trendChart,
            'donutChart' => $donutChart,
            'lineChart' => $lineChart,
            'defectChart' => $defectChart,
            'partBreakdown' => $partBreakdown,
            'alertReject' => $alertReject,
            'rejectThreshold' => $rejectThreshold,
            'period' => $activePeriod,
            'dateParam' => $dateParam,
            'periodLabel' => $periodLabel,
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
            'filterLine' => $filterLine,
            'filterShift' => $filterShift,
            'filterPart' => $filterPart,
            'filterLot' => $filterLot,
            'filterInspector' => $filterInspector,
            'search' => $search,
            'todayDate' => $today->toDateString(),
            'yesterdayDate' => $yesterday->toDateString(),
        ];
    }
}
