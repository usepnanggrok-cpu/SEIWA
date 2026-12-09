<?php

/**
 * File: app/Http/Controllers/DiscardedStockController.php
 * Fungsi: Controller stok reject/dibuang
 * Deskripsi: Mengelola pencatatan, detail, dan ekspor PDF data scrap/afkir hasil sortiran QC.
 */

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DiscardedStock;
use App\Models\MasterDefect;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\User;
use App\Services\DiscardedStockService;
use App\Services\ExcelXmlBuilder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DiscardedStockController extends Controller
{
    public function __construct(
        protected DiscardedStockService $discardedStockService
    ) {}

    public function index(Request $request)
    {
        $items = $this->discardedStockService->getFilteredStocks($request);
        $kpi = $this->discardedStockService->getKpi($request);
        $charts = $this->discardedStockService->getChartsData($request);

        $parts = MasterPart::where('status', 'active')->get();
        $lines = MasterLine::where('status', 'active')->pluck('line_name');
        if ($lines->isEmpty()) {
            $lines = DiscardedStock::select('production_line')->distinct()->pluck('production_line');
        }
        $defects = MasterDefect::where('status', 'active')->get();
        $inspectors = User::orderBy('name')->get();

        return view('discarded-stocks.index', array_merge([
            'items' => $items,
            'kpi' => $kpi,
            'parts' => $parts,
            'lines' => $lines,
            'defects' => $defects,
            'inspectors' => $inspectors,
        ], $charts));
    }

    public function show($id)
    {
        $item = DiscardedStock::with(['inspection.photos', 'part', 'line', 'defect', 'inspector', 'creator'])->findOrFail($id);

        $activityLogs = ActivityLog::where('subject_type', 'DiscardedStock')
            ->where('subject_id', $item->id)
            ->orWhere(function ($q) use ($item) {
                $q->where('subject_type', 'Inspection')
                    ->where('subject_id', $item->inspection_id);
            })
            ->latest()
            ->take(6)
            ->get();

        return view('discarded-stocks.show', compact('item', 'activityLogs'));
    }

    public function exportPdf(Request $request)
    {
        $stocks = $this->discardedStockService->getAllFilteredStocks($request);
        $items = $stocks;
        $totalQty = (int) $stocks->sum('quantity');
        $totalRecords = $stocks->count();
        $partCount = $stocks->pluck('part_number')->unique()->count();
        $defectCount = $stocks->pluck('defect_name')->filter()->unique()->count();

        $pdf = Pdf::loadView('discarded-stocks.pdf', compact('stocks', 'items', 'totalQty', 'totalRecords', 'partCount', 'defectCount'))
            ->setOption('isPhpEnabled', true)
            ->setOption('isRemoteEnabled', true)
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-stok-dibuang-'.date('YmdHis').'.pdf');
    }

    public function exportExcel(Request $request)
    {
        $items = $this->discardedStockService->getAllFilteredStocks($request);
        $filename = 'stok-dibuang-'.date('Ymd_His').'.xls';
        $totalQty = (int) $items->sum('quantity');

        $columns = [
            ['title' => 'No', 'width' => 36],
            ['title' => 'Kode Inspeksi', 'width' => 105],
            ['title' => 'Nomor Part', 'width' => 90],
            ['title' => 'Nama Produk', 'width' => 170],
            ['title' => 'Nomor Lot', 'width' => 88],
            ['title' => 'Line', 'width' => 70],
            ['title' => 'Qty Reject', 'width' => 82],
            ['title' => 'Jenis Defect', 'width' => 135],
            ['title' => 'Alasan Reject', 'width' => 170],
            ['title' => 'Tindakan', 'width' => 78],
            ['title' => 'Inspector', 'width' => 110],
            ['title' => 'Tgl Dibuang', 'width' => 88],
        ];

        $metaItems = [
            ['label' => 'Waktu Cetak', 'value' => now()->translatedFormat('d F Y H:i:s'), 'span' => 6],
            ['label' => 'Dicetak Oleh', 'value' => auth()->user()?->name ?? 'System', 'span' => 6],
        ];

        $kpiItems = [
            ['label' => 'TOTAL RECORD REJECT', 'value' => number_format($items->count()).' Batch', 'style' => 'KpiValNavy', 'span' => 4],
            ['label' => 'TOTAL BARANG DIBUANG', 'value' => number_format($totalQty).' pcs', 'style' => 'KpiValNg', 'span' => 4],
            ['label' => 'KEBIJAKAN QC', 'value' => 'DIBUANG (SCRAP)', 'style' => 'KpiValWarn', 'span' => 4],
        ];

        $rows = [];
        foreach ($items as $idx => $row) {
            $alt = $idx % 2 === 1 ? 'Alt' : '';
            $rows[] = [
                ['value' => $idx + 1, 'type' => 'Number', 'style' => 'CellCenter'.$alt],
                ['value' => $row->inspection->inspection_code ?? '-', 'style' => 'CellCode'.$alt],
                ['value' => $row->part_number, 'style' => 'CellLeftBold'.$alt],
                ['value' => $row->product_name, 'style' => 'CellLeft'.$alt],
                ['value' => $row->lot_number, 'style' => 'CellCenter'.$alt],
                ['value' => $row->production_line, 'style' => 'CellCenter'.$alt],
                ['value' => (int) $row->quantity, 'type' => 'Number', 'style' => 'CellNg'.$alt],
                ['value' => $row->defect_name ?? '-', 'style' => 'CellLeft'.$alt],
                ['value' => $row->reject_reason ?? '-', 'style' => 'CellLeft'.$alt],
                ['value' => $row->action ?? 'DIBUANG', 'style' => 'BadgeNg'],
                ['value' => $row->inspector->name ?? '-', 'style' => 'CellLeft'.$alt],
                ['value' => $row->discarded_date ? $row->discarded_date->format('d/m/Y') : '-', 'style' => 'CellCenter'.$alt],
            ];
        }

        $totalRow = [
            ['value' => 'TOTAL BARANG DIBUANG', 'style' => 'TotalNg', 'merge' => 6],
            ['value' => $totalQty, 'type' => 'Number', 'style' => 'TotalNg'],
            ['value' => '', 'style' => 'TotalNg', 'merge' => 5],
        ];

        $xml = ExcelXmlBuilder::build(
            'Data Reject Scrap',
            'PT. SEIWA INDONESIA - LAPORAN DATA REJECT / STOK DIBUANG (QC SCRAP)',
            $metaItems,
            $kpiItems,
            $columns,
            $rows,
            $totalRow,
            'HeaderRed'
        );

        return response($xml, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public function exportCsv(Request $request, string $ext = 'csv'): StreamedResponse
    {
        $items = $this->discardedStockService->getAllFilteredStocks($request);
        $filename = 'stok-dibuang-'.date('Ymd_His').".{$ext}";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($items) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, ['PT. SEIWA INDONESIA - QC VANBELT']);
            fputcsv($file, ['LAPORAN DATA REJECT / STOK DIBUANG (QC SCRAP)']);
            fputcsv($file, ['Waktu Cetak', now()->translatedFormat('d F Y H:i:s')]);
            fputcsv($file, ['Dicetak Oleh', auth()->user()?->name ?? 'System']);
            fputcsv($file, ['Total Barang Dibuang', $items->sum('quantity').' pcs', 'Total Record', $items->count()]);
            fputcsv($file, []);

            fputcsv($file, [
                'No',
                'Kode Inspeksi',
                'Nomor Part',
                'Nama Produk',
                'Nomor Lot',
                'Line Produksi',
                'Jumlah Reject (pcs)',
                'Jenis Defect',
                'Alasan Reject',
                'Tindakan',
                'Inspector',
                'Tanggal Dibuang',
            ]);

            foreach ($items as $idx => $row) {
                fputcsv($file, [
                    $idx + 1,
                    $row->inspection->inspection_code ?? '-',
                    $row->part_number,
                    $row->product_name,
                    $row->lot_number,
                    $row->production_line,
                    $row->quantity,
                    $row->defect_name ?? '-',
                    $row->reject_reason ?? '-',
                    $row->action,
                    $row->inspector->name ?? '-',
                    $row->discarded_date ? $row->discarded_date->format('d/m/Y') : '-',
                ]);
            }

            fputcsv($file, []);
            fputcsv($file, ['TOTAL BARANG DIBUANG', '', '', '', '', '', $items->sum('quantity').' pcs']);

            fclose($file);
        }, 200, $headers);
    }
}
