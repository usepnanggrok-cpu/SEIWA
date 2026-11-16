<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DiscardedStock;
use App\Models\MasterDefect;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\User;
use App\Services\DiscardedStockService;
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
        return $this->exportCsv($request, 'xls');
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
