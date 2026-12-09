<?php

/**
 * File: app/Http/Controllers/TrackingController.php
 * Fungsi: Controller tracking produksi V-Belt
 * Deskripsi: Memantau kuantitas output produksi harian, perbandingan performa antar periode (hari/minggu/bulan), dan ekspor data.
 */

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Inspection;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\ProductionRecord;
use App\Models\User;
use App\Services\ExcelXmlBuilder;
use App\Services\ProductionTrackingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TrackingController extends Controller
{
    public function __construct(
        protected ProductionTrackingService $trackingService
    ) {}

    /**
     * Dashboard Tracking V-Belt
     */
    public function index(Request $request): View
    {
        $data = $this->trackingService->buildTrackingData($request);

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
    public function apiData(Request $request): JsonResponse
    {
        $data = $this->trackingService->buildTrackingData($request);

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
    public function storeProduction(Request $request): JsonResponse|RedirectResponse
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
    public function rejectDetails(Request $request): JsonResponse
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
     * Get Lot modal details
     */
    public function lotDetails(Request $request): JsonResponse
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
        $data = $this->trackingService->buildTrackingData($request);

        $orientation = in_array($request->get('orientation'), ['portrait', 'landscape']) ? $request->get('orientation') : 'landscape';
        $isPrint = $request->get('action') === 'print';

        $data['orientation'] = $orientation;
        $data['isPrint'] = $isPrint;

        $pdf = Pdf::loadView('tracking.pdf', $data)
            ->setPaper('a4', $orientation)
            ->setOption('isPhpEnabled', true)
            ->setOption('isRemoteEnabled', true);

        $filename = 'Laporan-Tracking-VBelt-'.now()->format('Ymd-His').'.pdf';

        if ($isPrint || $request->get('action') === 'stream') {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    /**
     * Export Tracking Report to Excel (.xls native SpreadsheetML)
     */
    public function exportExcel(Request $request)
    {
        $data = $this->trackingService->buildTrackingData($request, false);
        $records = $data['records'];
        $filename = 'Tracking-VBelt-'.now()->format('Ymd-His').'.xls';

        $columns = [
            ['title' => 'No', 'width' => 36],
            ['title' => 'Tanggal', 'width' => 82],
            ['title' => 'Nomor Part', 'width' => 92],
            ['title' => 'Nama Produk', 'width' => 170],
            ['title' => 'Line', 'width' => 70],
            ['title' => 'Shift', 'width' => 65],
            ['title' => 'Nomor Lot', 'width' => 90],
            ['title' => 'Total Produksi', 'width' => 88],
            ['title' => 'Diperiksa', 'width' => 78],
            ['title' => 'Lulus (OK)', 'width' => 80],
            ['title' => 'Reject (NG)', 'width' => 80],
            ['title' => 'Belum Diperiksa', 'width' => 88],
            ['title' => 'Pass Rate', 'width' => 68],
            ['title' => 'Reject Rate', 'width' => 68],
            ['title' => 'Status', 'width' => 85],
        ];

        $metaItems = [
            ['label' => 'Periode', 'value' => $data['periodLabel'], 'span' => 5],
            ['label' => 'Waktu Cetak', 'value' => now()->translatedFormat('d F Y H:i:s'), 'span' => 5],
            ['label' => 'Dicetak Oleh', 'value' => Auth::user()?->name ?? 'System', 'span' => 5],
        ];

        $kpiItems = [
            ['label' => 'TOTAL PRODUKSI', 'value' => number_format($data['kpi']['total_production']).' pcs', 'style' => 'KpiValNavy', 'span' => 3],
            ['label' => 'SUDAH DIPERIKSA', 'value' => number_format($data['kpi']['total_inspected']).' pcs', 'style' => 'KpiValNavy', 'span' => 3],
            ['label' => 'LULUS (OK)', 'value' => number_format($data['kpi']['total_ok']).' pcs', 'style' => 'KpiValOk', 'span' => 3],
            ['label' => 'REJECT (NG)', 'value' => number_format($data['kpi']['total_ng']).' pcs', 'style' => 'KpiValNg', 'span' => 3],
            ['label' => 'PASS / REJECT RATE', 'value' => $data['kpi']['pass_rate'].'% / '.$data['kpi']['reject_rate'].'%', 'style' => 'KpiValOk', 'span' => 3],
        ];

        $rows = [];
        foreach ($records as $index => $row) {
            $alt = $index % 2 === 1 ? 'Alt' : '';
            $status = $row->row_status ?? 'Selesai';
            $statusStyle = $status === 'Selesai' ? 'BadgeOk' : ($status === 'Menunggu QC' ? 'BadgeWarn' : 'BadgeBlue');

            $rows[] = [
                ['value' => $index + 1, 'type' => 'Number', 'style' => 'CellCenter'.$alt],
                ['value' => Carbon::parse($row->production_date)->format('d/m/Y'), 'style' => 'CellCenter'.$alt],
                ['value' => $row->part_number, 'style' => 'CellCode'.$alt],
                ['value' => $row->product_name ?? '-', 'style' => 'CellLeft'.$alt],
                ['value' => $row->production_line, 'style' => 'CellCenter'.$alt],
                ['value' => $row->shift ?? 'Shift 1', 'style' => 'CellCenter'.$alt],
                ['value' => $row->lot_number, 'style' => 'CellCenter'.$alt],
                ['value' => (int) $row->quantity, 'type' => 'Number', 'style' => 'CellNum'.$alt],
                ['value' => (int) $row->row_inspected, 'type' => 'Number', 'style' => 'CellNum'.$alt],
                ['value' => (int) $row->row_ok, 'type' => 'Number', 'style' => 'CellOk'.$alt],
                ['value' => (int) $row->row_ng, 'type' => 'Number', 'style' => 'CellNg'.$alt],
                ['value' => (int) $row->row_uninspected, 'type' => 'Number', 'style' => 'CellWarn'.$alt],
                ['value' => $row->row_pass_rate.'%', 'style' => 'CellPct'.$alt],
                ['value' => $row->row_reject_rate.'%', 'style' => 'CellPct'.$alt],
                ['value' => $status, 'style' => $statusStyle],
            ];
        }

        $totalRow = [
            ['value' => 'TOTAL AKUMULASI', 'style' => 'TotalNavy', 'merge' => 7],
            ['value' => (int) $data['kpi']['total_production'], 'type' => 'Number', 'style' => 'TotalNavy'],
            ['value' => (int) $data['kpi']['total_inspected'], 'type' => 'Number', 'style' => 'TotalNavy'],
            ['value' => (int) $data['kpi']['total_ok'], 'type' => 'Number', 'style' => 'TotalOk'],
            ['value' => (int) $data['kpi']['total_ng'], 'type' => 'Number', 'style' => 'TotalNg'],
            ['value' => (int) $data['kpi']['uninspected'], 'type' => 'Number', 'style' => 'TotalWarn'],
            ['value' => $data['kpi']['pass_rate'].'%', 'style' => 'TotalPct'],
            ['value' => $data['kpi']['reject_rate'].'%', 'style' => 'TotalNg'],
            ['value' => '', 'style' => 'TotalNavy'],
        ];

        $xml = ExcelXmlBuilder::build(
            'Tracking Produksi',
            'PT. SEIWA INDONESIA - TRACKING PRODUKSI & HASIL QC V-BELT',
            $metaItems,
            $kpiItems,
            $columns,
            $rows,
            $totalRow,
            'HeaderNavy'
        );

        return response($xml, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Export Tracking Report to CSV
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->trackingService->buildTrackingData($request, false);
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
            fputcsv($handle, ['PT. SEIWA INDONESIA - QC VANBELT']);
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
}
