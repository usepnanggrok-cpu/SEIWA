<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DiscardedStock;
use App\Models\MasterDefect;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DiscardedStockController extends Controller
{
    public function index(Request $request)
    {
        $query = DiscardedStock::with(['inspection', 'part', 'line', 'defect', 'inspector', 'creator']);

        // Search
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

        // Filters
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

        // Date filter
        $period = $request->get('period', 'all');
        $today = Carbon::today();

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

        // Clone query for stats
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

        $kpi = [
            'total_quantity' => (clone $statsBase)->sum('quantity'),
            'total_lots' => (clone $statsBase)->distinct('lot_number')->count('lot_number'),
            'total_parts' => (clone $statsBase)->distinct('part_number')->count('part_number'),
            'today_reject' => (clone $statsBase)->whereDate('discarded_date', $today)->sum('quantity'),
            'month_reject' => (clone $statsBase)->whereMonth('discarded_date', $today->month)->whereYear('discarded_date', $today->year)->sum('quantity'),
        ];

        // Charts Data
        // A. Trend Line Chart (with custom filter: period or specific month)
        $trendPeriod = $request->get('trend_period', '30days');
        $trendMonth = $request->get('trend_month'); // Format 'YYYY-MM'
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

        if ($request->filled('trend_month')) {
            $trendPeriod = 'month';
            [$tYear, $tMonth] = explode('-', $trendMonth);
            $trendQuery->whereYear('discarded_date', (int) $tYear)
                ->whereMonth('discarded_date', (int) $tMonth);
        } elseif ($trendPeriod === 'today') {
            $trendQuery->whereDate('discarded_date', $today);
        } elseif ($trendPeriod === '7days') {
            $trendQuery->where('discarded_date', '>=', $today->copy()->subDays(7));
        } elseif ($trendPeriod === '30days') {
            $trendQuery->where('discarded_date', '>=', $today->copy()->subDays(30));
        } elseif ($trendPeriod === 'this_month') {
            $trendQuery->whereMonth('discarded_date', $today->month)->whereYear('discarded_date', $today->year);
        } elseif ($trendPeriod === 'last_month') {
            $lastM = $today->copy()->subMonth();
            $trendQuery->whereMonth('discarded_date', $lastM->month)->whereYear('discarded_date', $lastM->year);
        } elseif ($trendPeriod === 'all') {
            // full history
        }

        $trendRaw = $trendQuery->whereNotNull('discarded_date')
            ->selectRaw('discarded_date, SUM(quantity) as total_qty')
            ->groupBy('discarded_date')
            ->orderBy('discarded_date', 'asc')
            ->get();

        $trendDates = $trendRaw->map(fn ($r) => Carbon::parse($r->discarded_date)->format('d M'))->toArray();
        $trendValues = $trendRaw->pluck('total_qty')->toArray();

        // B. Per Part Number Bar Chart
        $partData = DiscardedStock::selectRaw('part_number, SUM(quantity) as total_qty')
            ->groupBy('part_number')
            ->orderByDesc('total_qty')
            ->take(6)
            ->get();
        $partLabels = $partData->pluck('part_number')->toArray();
        $partValues = $partData->pluck('total_qty')->toArray();

        // C. Per Line Bar Chart
        $lineData = DiscardedStock::selectRaw('production_line, SUM(quantity) as total_qty')
            ->groupBy('production_line')
            ->orderByDesc('total_qty')
            ->get();
        $lineLabels = $lineData->pluck('production_line')->toArray();
        $lineValues = $lineData->pluck('total_qty')->toArray();

        // D. Defect Pareto Bar Chart
        $defectData = DiscardedStock::selectRaw('defect_name, SUM(quantity) as total_qty')
            ->whereNotNull('defect_name')
            ->groupBy('defect_name')
            ->orderByDesc('total_qty')
            ->take(7)
            ->get();
        $defectLabels = $defectData->pluck('defect_name')->toArray();
        $defectValues = $defectData->pluck('total_qty')->toArray();

        $items = $query->latest('discarded_date')->paginate(15)->withQueryString();

        // Dropdowns for filters
        $parts = MasterPart::where('status', 'active')->get();
        $lines = MasterLine::where('status', 'active')->get();
        $defects = MasterDefect::where('status', 'active')->get();
        $inspectors = User::orderBy('name')->get();

        return view('discarded-stocks.index', compact(
            'items',
            'kpi',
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
            'defectValues',
            'parts',
            'lines',
            'defects',
            'inspectors'
        ));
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
        $stocks = $this->getFilteredQuery($request)->get();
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
        $items = $this->getFilteredQuery($request)->get();
        $filename = 'stok-dibuang-'.date('Ymd_His').".{$ext}";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($items) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM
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

            // Summary row
            fputcsv($file, []);
            fputcsv($file, ['TOTAL BARANG DIBUANG', '', '', '', '', '', $items->sum('quantity').' pcs']);

            fclose($file);
        }, 200, $headers);
    }

    private function getFilteredQuery(Request $request)
    {
        $query = DiscardedStock::with(['inspection', 'inspector']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('part_number', 'like', "%{$search}%")
                    ->orWhere('lot_number', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('part_number')) {
            $query->where('part_number', $request->part_number);
        }

        if ($request->filled('production_line')) {
            $query->where('production_line', $request->production_line);
        }

        if ($request->filled('defect_name')) {
            $query->where('defect_name', $request->defect_name);
        }

        return $query->latest('discarded_date');
    }
}
