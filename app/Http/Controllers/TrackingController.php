<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Inspection;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\ProductionRecord;
use App\Models\SystemSetting;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TrackingController extends Controller
{
    /**
     * Dashboard Tracking V-Belt
     */
    public function index(Request $request)
    {
        $data = $this->buildTrackingData($request);

        // Dropdowns for filters
        $lines = MasterLine::where('status', 'active')->pluck('line_name');
        if ($lines->isEmpty()) {
            $lines = ProductionRecord::select('production_line')->distinct()->pluck('production_line');
        }
        $parts = MasterPart::where('status', 'active')->get();
        $inspectors = User::orderBy('name')->get();

        $shifts = ['Shift 1', 'Shift 2', 'Shift 3'];
        $lots = ProductionRecord::orderByDesc('production_date')->pluck('lot_number')->unique()->values();

        return view('tracking.index', array_merge($data, [
            'lines' => $lines,
            'parts' => $parts,
            'inspectors' => $inspectors,
            'shifts' => $shifts,
            'lots' => $lots,
        ]));
    }

    /**
     * API Data endpoint for real-time AJAX updates
     */
    public function apiData(Request $request)
    {
        $data = $this->buildTrackingData($request);

        return response()->json([
            'success' => true,
            'kpi' => $data['kpi'],
            'alert_reject' => $data['alertReject'],
            'reject_threshold' => $data['rejectThreshold'],
            'trend_chart' => $data['trendChart'],
            'donut_chart' => $data['donutChart'],
            'line_chart' => $data['lineChart'],
            'defect_chart' => $data['defectChart'],
            'daily_summary' => $data['todaySummary'],
            'comparison' => $data['comparison'],
            'period_label' => $data['periodLabel'],
            'timestamp' => now()->translatedFormat('d M Y H:i:s'),
        ]);
    }

    /**
     * Store new daily production record
     */
    public function storeProduction(Request $request)
    {
        $validated = $request->validate([
            'production_date' => 'required|date',
            'part_number' => 'required|string|max:100',
            'production_line' => 'required|string|max:100',
            'shift' => 'nullable|string|max:50',
            'lot_number' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ], [
            'production_date.required' => 'Tanggal produksi wajib diisi.',
            'part_number.required' => 'Part number wajib dipilih.',
            'production_line.required' => 'Line produksi wajib dipilih.',
            'lot_number.required' => 'Nomor lot produksi wajib diisi.',
            'quantity.required' => 'Jumlah produksi wajib diisi.',
            'quantity.min' => 'Jumlah produksi minimal 1 pcs dan tidak boleh negatif.',
        ]);

        $part = MasterPart::where('part_number', $validated['part_number'])->first();
        $line = MasterLine::where('line_name', $validated['production_line'])->first();
        $shift = $validated['shift'] ?? 'Shift 1';

        $prodRecord = ProductionRecord::updateOrCreate(
            [
                'production_date' => $validated['production_date'],
                'part_number' => $validated['part_number'],
                'production_line' => $validated['production_line'],
                'lot_number' => $validated['lot_number'],
            ],
            [
                'part_id' => $part?->id,
                'product_name' => $part?->product_name ?? $validated['part_number'],
                'line_id' => $line?->id,
                'shift' => $shift,
                'quantity' => $validated['quantity'],
                'notes' => $validated['notes'],
                'created_by' => Auth::id(),
            ]
        );

        // Auto-link any matching inspections
        Inspection::where('lot_number', $validated['lot_number'])
            ->whereNull('production_record_id')
            ->update([
                'production_record_id' => $prodRecord->id,
                'shift' => $shift,
            ]);

        ActivityLog::log(
            'create_production_record',
            "Mencatat data produksi: {$prodRecord->quantity} pcs {$prodRecord->part_number} (Lot: {$prodRecord->lot_number}, {$prodRecord->production_line}, {$prodRecord->shift})",
            'ProductionRecord',
            $prodRecord->id,
            null,
            ['lot' => $prodRecord->lot_number, 'qty' => $prodRecord->quantity, 'shift' => $prodRecord->shift]
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data produksi berhasil dicatat.',
                'record' => $prodRecord,
            ]);
        }

        return redirect()->route('tracking.index')
            ->with('success', "Data produksi {$prodRecord->part_number} ({$prodRecord->lot_number}) berhasil disimpan.");
    }

    /**
     * Get reject details for modal inspection breakdown
     */
    public function rejectDetails(Request $request)
    {
        $query = Inspection::with(['inspector', 'discardedStock'])
            ->where('ng_quantity', '>', 0);

        if ($request->filled('date')) {
            $query->whereDate('inspection_date', $request->date);
        }
        if ($request->filled('part_number')) {
            $query->where('part_number', $request->part_number);
        }
        if ($request->filled('line')) {
            $query->where('production_line', $request->line);
        }
        if ($request->filled('shift')) {
            $query->where('shift', $request->shift);
        }
        if ($request->filled('lot_number')) {
            $query->where('lot_number', $request->lot_number);
        }

        $items = $query->latest('inspection_date')->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'inspection_code' => $item->inspection_code,
                'part_number' => $item->part_number,
                'product_name' => $item->product_name,
                'lot_number' => $item->lot_number,
                'production_line' => $item->production_line,
                'shift' => $item->shift ?? 'Shift 1',
                'ng_quantity' => $item->ng_quantity,
                'defect' => $item->defect ?? '-',
                'reject_reason' => $item->reject_reason ?? 'Tidak memenuhi standar spesifikasi QC',
                'reject_action' => $item->reject_action ?? 'DIBUANG',
                'inspector' => $item->inspector->name ?? 'Inspector QC',
                'inspection_date' => $item->inspection_date ? $item->inspection_date->format('d M Y') : '-',
                'has_discarded_stock' => $item->discardedStock !== null,
                'discarded_url' => route('discarded-stocks.index', ['search' => $item->lot_number]),
            ];
        });

        return response()->json([
            'success' => true,
            'count' => $items->count(),
            'total_reject' => $items->sum('ng_quantity'),
            'items' => $items,
        ]);
    }

    /**
     * Get Lot modal details (Section 13)
     */
    public function lotDetails(Request $request)
    {
        $lotNumber = $request->get('lot_number');
        if (! $lotNumber) {
            return response()->json(['success' => false, 'message' => 'Lot number wajib disertakan.'], 400);
        }

        $prod = ProductionRecord::where('lot_number', $lotNumber)->first();
        $inspections = Inspection::with(['inspector'])->where('lot_number', $lotNumber)->get();

        $totalOk = (int) $inspections->sum('ok_quantity');
        $totalNg = (int) $inspections->sum('ng_quantity');
        $totalInspected = $totalOk + $totalNg;
        $qty = $prod ? (int) $prod->quantity : (int) $inspections->sum('quantity');
        $uninspected = max(0, $qty - $totalOk - $totalNg);
        $passRate = $qty > 0 ? round(($totalOk / $qty) * 100, 2) : 0.0;
        $rejectRate = $qty > 0 ? round(($totalNg / $qty) * 100, 2) : 0.0;
        $uninspectedRate = $qty > 0 ? round(($uninspected / $qty) * 100, 2) : 0.0;

        $defects = $inspections->where('ng_quantity', '>', 0)->pluck('defect')->filter()->unique()->values()->all();
        $inspectors = $inspections->map(fn ($i) => $i->inspector?->name)->filter()->unique()->values()->all();

        $status = 'Dalam Proses';
        if ($totalInspected >= $qty && $qty > 0) {
            $status = 'Selesai';
        } elseif ($totalInspected > 0) {
            $status = 'Sedang Inspeksi';
        } elseif ($prod) {
            $status = 'Menunggu QC';
        }

        $firstIns = $inspections->first();
        $prodDate = $prod?->production_date ? Carbon::parse($prod->production_date)->format('d M Y') : ($firstIns?->production_date ? Carbon::parse($firstIns->production_date)->format('d M Y') : '-');
        $partNumber = $prod?->part_number ?? $firstIns?->part_number ?? '-';
        $productName = $prod?->product_name ?? $firstIns?->product_name ?? '-';
        $line = $prod?->production_line ?? $firstIns?->production_line ?? '-';
        $shift = $prod?->shift ?? $firstIns?->shift ?? 'Shift 1';

        return response()->json([
            'success' => true,
            'lot_number' => $lotNumber,
            'production_date' => $prodDate,
            'part_number' => $partNumber,
            'product_name' => $productName,
            'production_line' => $line,
            'shift' => $shift,
            'total_production' => $qty,
            'total_inspected' => $totalInspected,
            'total_ok' => $totalOk,
            'total_ng' => $totalNg,
            'uninspected' => $uninspected,
            'pass_rate' => $passRate,
            'reject_rate' => $rejectRate,
            'status' => $status,
            'defects' => count($defects) > 0 ? implode(', ', $defects) : 'Tidak ada defect',
            'inspectors' => count($inspectors) > 0 ? implode(', ', $inspectors) : '-',
            'inspections_count' => $inspections->count(),
            'inspections' => $inspections->map(function ($i) {
                return [
                    'code' => $i->inspection_code,
                    'date' => $i->inspection_date ? Carbon::parse($i->inspection_date)->format('d/m/Y') : '-',
                    'ok' => $i->ok_quantity,
                    'ng' => $i->ng_quantity,
                    'defect' => $i->defect ?? '-',
                    'inspector' => $i->inspector?->name ?? 'Inspector QC',
                    'status' => $i->status,
                ];
            }),
        ]);
    }

    /**
     * Export Tracking Report to PDF
     */
    public function exportPdf(Request $request)
    {
        $data = $this->buildTrackingData($request);

        $pdf = Pdf::loadView('tracking.pdf', $data)
            ->setPaper('a4', 'landscape')
            ->setOption('isRemoteEnabled', true);

        $filename = 'Laporan-Tracking-VBelt-'.now()->format('Ymd-His').'.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export Tracking Report to Excel/CSV
     */
    public function exportExcel(Request $request)
    {
        return $this->exportCsv($request);
    }

    /**
     * Export Tracking Report to CSV
     */
    public function exportCsv(Request $request)
    {
        $data = $this->buildTrackingData($request, false);
        $records = $data['records'];

        $filename = 'Tracking-VBelt-'.now()->format('Ymd-His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return new StreamedResponse(function () use ($records, $data) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM

            // Company Title
            fputcsv($handle, ['SEIWA - MITSUBOSHI QC VANBELT']);
            fputcsv($handle, ['QUALITY CONTROL PRODUCTION TRACKING REPORT']);
            fputcsv($handle, ['Periode', $data['periodLabel']]);
            fputcsv($handle, ['Tanggal Cetak', now()->translatedFormat('d F Y H:i:s')]);
            fputcsv($handle, ['Dicetak Oleh', Auth::user()?->name ?? 'System']);
            fputcsv($handle, []);

            // KPI Summary
            fputcsv($handle, ['RINGKASAN KPI TRACKING']);
            fputcsv($handle, ['Total Produksi (pcs)', $data['kpi']['total_production']]);
            fputcsv($handle, ['Sudah Diperiksa (pcs)', $data['kpi']['total_inspected']]);
            fputcsv($handle, ['Lulus / OK (pcs)', $data['kpi']['total_ok']]);
            fputcsv($handle, ['Reject / NG (pcs)', $data['kpi']['total_ng']]);
            fputcsv($handle, ['Belum Diperiksa (pcs)', $data['kpi']['uninspected']]);
            fputcsv($handle, ['Pass Rate (%)', $data['kpi']['pass_rate'].'%']);
            fputcsv($handle, ['Reject Rate (%)', $data['kpi']['reject_rate'].'%']);
            fputcsv($handle, []);

            // Detailed Table
            fputcsv($handle, [
                'No',
                'Tanggal',
                'Nomor Part',
                'Nama Produk',
                'Line Produksi',
                'Shift',
                'Nomor Lot',
                'Total Produksi (pcs)',
                'Sudah Diperiksa (pcs)',
                'Lulus (pcs)',
                'Reject (pcs)',
                'Belum Diperiksa (pcs)',
                'Pass Rate (%)',
                'Reject Rate (%)',
                'Status',
            ]);

            foreach ($records as $index => $row) {
                fputcsv($handle, [
                    $index + 1,
                    Carbon::parse($row->production_date)->format('d/m/Y'),
                    $row->part_number,
                    $row->product_name ?? '-',
                    $row->production_line,
                    $row->shift ?? 'Shift 1',
                    $row->lot_number,
                    $row->quantity,
                    $row->row_inspected,
                    $row->row_ok,
                    $row->row_ng,
                    $row->row_uninspected,
                    $row->row_pass_rate.'%',
                    $row->row_reject_rate.'%',
                    $row->row_status ?? 'Selesai',
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, [
                'TOTAL',
                '', '', '', '', '', '',
                $data['kpi']['total_production'],
                $data['kpi']['total_inspected'],
                $data['kpi']['total_ok'],
                $data['kpi']['total_ng'],
                $data['kpi']['uninspected'],
                $data['kpi']['pass_rate'].'%',
                $data['kpi']['reject_rate'].'%',
                '',
            ]);

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Core Data Aggregator for Tracking KPI, Charts, and Records
     */
    private function buildTrackingData(Request $request, bool $paginate = true): array
    {
        // 1. Timezone & Current Date
        $tz = 'Asia/Jakarta';
        $today = Carbon::today($tz);
        $yesterday = $today->copy()->subDay();

        $dateParam = $request->get('date');
        $period = $request->get('period');
        $startDateParam = $request->get('start') ?? $request->get('start_date');
        $endDateParam = $request->get('end') ?? $request->get('end_date');

        $activePeriod = 'today';
        $startDate = null;
        $endDate = null;
        $isAllTime = false;

        if ($dateParam === 'today' || $period === 'today') {
            $activePeriod = 'today';
            $startDate = $today->copy();
            $endDate = $today->copy();
            $periodLabel = 'Hari Ini ('.$today->translatedFormat('d F Y').')';
        } elseif ($dateParam === 'yesterday' || $period === 'yesterday') {
            $activePeriod = 'yesterday';
            $startDate = $yesterday->copy();
            $endDate = $yesterday->copy();
            $periodLabel = 'Kemarin ('.$yesterday->translatedFormat('d F Y').')';
        } elseif ($dateParam === 'all' || $period === 'all') {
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
        } elseif ($startDateParam && $endDateParam) {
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

        // 6. Section 8: Perbandingan Hari Ini vs Kemarin
        $compTodayProd = $todayProd;
        $compTodayOk = $todayOk;
        $compTodayNg = $todayNg;
        $compTodayInspected = $todayInspected;
        $compTodayRejectRate = $todayRejectRate;

        $yesterdayProd = (int) ProductionRecord::whereDate('production_date', $yesterday)->sum('quantity');
        $yesterdayOk = (int) Inspection::whereDate('production_date', $yesterday)->sum('ok_quantity');
        $yesterdayNg = (int) Inspection::whereDate('production_date', $yesterday)->sum('ng_quantity');
        $yesterdayInspected = $yesterdayOk + $yesterdayNg;
        $yesterdayRejectRate = $yesterdayProd > 0 ? round(($yesterdayNg / $yesterdayProd) * 100, 2) : 0.0;

        $calcDiff = function ($todayVal, $yestVal) {
            $diff = $todayVal - $yestVal;
            $percent = $yestVal > 0 ? round(($diff / $yestVal) * 100, 1) : ($todayVal > 0 ? 100.0 : 0.0);
            $direction = $diff > 0 ? 'up' : ($diff < 0 ? 'down' : 'same');

            return [
                'diff' => $diff,
                'percent' => abs($percent),
                'direction' => $direction,
            ];
        };

        $comparison = [
            'today_date' => $today->translatedFormat('d M Y'),
            'yesterday_date' => $yesterday->translatedFormat('d M Y'),
            'production' => [
                'today' => $compTodayProd,
                'yesterday' => $yesterdayProd,
                'stat' => $calcDiff($compTodayProd, $yesterdayProd),
            ],
            'ok' => [
                'today' => $compTodayOk,
                'yesterday' => $yesterdayOk,
                'stat' => $calcDiff($compTodayOk, $yesterdayOk),
            ],
            'reject' => [
                'today' => $compTodayNg,
                'yesterday' => $yesterdayNg,
                'stat' => $calcDiff($compTodayNg, $yesterdayNg),
            ],
            'reject_rate' => [
                'today' => $compTodayRejectRate,
                'yesterday' => $yesterdayRejectRate,
                'diff' => round($compTodayRejectRate - $yesterdayRejectRate, 2),
                'direction' => $compTodayRejectRate > $yesterdayRejectRate ? 'up' : ($compTodayRejectRate < $yesterdayRejectRate ? 'down' : 'same'),
            ],
        ];

        // 7. Chart 1: Produksi Harian Sesuai Filter
        $trendDates = [];
        $trendProd = [];
        $trendOk = [];
        $trendNg = [];
        $trendUninspected = [];

        if ($startDate->equalTo($endDate)) {
            // Single date view: show hourly or shift breakdown if single day!
            // To provide maximum insight on single day (Hari Ini or Kemarin):
            $shiftsList = ['Shift 1', 'Shift 2', 'Shift 3'];
            foreach ($shiftsList as $sName) {
                $sProd = (int) ProductionRecord::whereDate('production_date', $startDate->toDateString())
                    ->where('shift', $sName)
                    ->when($filterLine, fn ($q) => $q->where('production_line', $filterLine))
                    ->when($filterPart, fn ($q) => $q->where('part_number', $filterPart))
                    ->when($filterLot, fn ($q) => $q->where('lot_number', $filterLot))
                    ->sum('quantity');

                $sOk = (int) Inspection::whereDate('production_date', $startDate->toDateString())
                    ->where('shift', $sName)
                    ->when($filterLine, fn ($q) => $q->where('production_line', $filterLine))
                    ->when($filterPart, fn ($q) => $q->where('part_number', $filterPart))
                    ->when($filterLot, fn ($q) => $q->where('lot_number', $filterLot))
                    ->when($filterInspector, fn ($q) => $q->where('inspector_id', $filterInspector))
                    ->sum('ok_quantity');

                $sNg = (int) Inspection::whereDate('production_date', $startDate->toDateString())
                    ->where('shift', $sName)
                    ->when($filterLine, fn ($q) => $q->where('production_line', $filterLine))
                    ->when($filterPart, fn ($q) => $q->where('part_number', $filterPart))
                    ->when($filterLot, fn ($q) => $q->where('lot_number', $filterLot))
                    ->when($filterInspector, fn ($q) => $q->where('inspector_id', $filterInspector))
                    ->sum('ng_quantity');

                $sInspected = $sOk + $sNg;
                $sUnins = max(0, $sProd - $sInspected);

                $trendDates[] = $sName;
                $trendProd[] = $sProd;
                $trendOk[] = $sOk;
                $trendNg[] = $sNg;
                $trendUninspected[] = $sUnins;
            }
        } else {
            // Multi-day view: timeline per day
            $current = $startDate->copy();
            // Cap at 31 points to keep chart performant
            $stepDays = 1;
            $diffDays = $startDate->diffInDays($endDate);
            if ($diffDays > 31) {
                $stepDays = (int) ceil($diffDays / 30);
            }

            while ($current->lte($endDate)) {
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

                $trendDates[] = $current->format('d M');
                $trendProd[] = $dProd;
                $trendOk[] = $dOk;
                $trendNg[] = $dNg;
                $trendUninspected[] = $dUninspected;

                $current->addDays($stepDays);
            }
        }

        $trendChart = [
            'labels' => $trendDates,
            'production' => $trendProd,
            'ok' => $trendOk,
            'ng' => $trendNg,
            'uninspected' => $trendUninspected,
            'is_shift_breakdown' => $startDate->equalTo($endDate),
        ];

        // 8. Chart 2: Perbandingan OK vs Reject
        $donutChart = [
            'labels' => ['Lulus (OK)', 'Reject (NG)'],
            'data' => [$totalOk, $totalNg],
            'pass_rate' => $passRate,
            'reject_rate' => $rejectRate,
            'total_inspected' => $totalInspected,
        ];

        // 9. Chart 3: Reject per Line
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

        // 10. Chart 4: Jenis Defect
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

        // 11. Detail Tracking Table Records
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
