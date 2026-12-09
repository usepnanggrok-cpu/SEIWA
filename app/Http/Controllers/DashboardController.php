<?php

/**
 * File: app/Http/Controllers/DashboardController.php
 * Fungsi: Controller dashboard utama
 * Deskripsi: Menyajikan ringkasan metrik statistik QC, grafik alur Kanban, dan data performa untuk Admin dan User.
 */

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Inspection;
use App\Models\MasterLocation;
use App\Models\ProductionRecord;
use App\Models\User;
use App\Models\WarehouseStock;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return $this->adminDashboard($request);
        } else {
            return $this->userDashboard($user, $request);
        }
    }

    private function adminDashboard(Request $request)
    {
        $today = Carbon::today();

        // 1. KPI Aggregations (Single consolidated query for performance)
        $inspAgg = Inspection::selectRaw("
            COUNT(*) as total_inspections,
            COALESCE(SUM(quantity), 0) as inspection_qty,
            COALESCE(SUM(ok_quantity), 0) as total_ok,
            COALESCE(SUM(ng_quantity), 0) as total_ng,
            SUM(CASE WHEN status IN ('Lulus', 'Ditolak') THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN status NOT IN ('Lulus', 'Ditolak') THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN deadline < ? AND status NOT IN ('Lulus', 'Ditolak') THEN 1 ELSE 0 END) as `overdue`,
            SUM(CASE WHEN priority IN ('Tinggi', 'Kritis') THEN 1 ELSE 0 END) as `high_priority_count`
        ", [$today->toDateString()])->first();

        $totalInspections = (int) ($inspAgg->total_inspections ?? 0);
        $prodRecordQty = (int) ProductionRecord::sum('quantity');
        $inspectionQty = (int) ($inspAgg->inspection_qty ?? 0);
        $totalQuantity = max($prodRecordQty, $inspectionQty);

        $totalOk = (int) ($inspAgg->total_ok ?? 0);
        $totalNg = (int) ($inspAgg->total_ng ?? 0);

        // Belum Diperiksa (pcs) = Total Produksi - Total OK - Total Reject
        $totalBelumDiperiksa = max(0, $totalQuantity - $totalOk - $totalNg);

        // Seluruh persentase menggunakan denominator yang sama (Total Produksi)
        $passRate = $totalQuantity > 0 ? round(($totalOk / $totalQuantity) * 100, 1) : 0;
        $rejectRate = $totalQuantity > 0 ? round(($totalNg / $totalQuantity) * 100, 1) : 0;
        $belumDiperiksaRate = $totalQuantity > 0 ? round(($totalBelumDiperiksa / $totalQuantity) * 100, 1) : 0;

        $stats = [
            'total_inspections' => $totalInspections,
            'total_quantity' => $totalQuantity,
            'total_ok' => $totalOk,
            'total_ng' => $totalNg,
            'uninspected' => $totalBelumDiperiksa,
            'pass_rate' => $passRate,
            'reject_rate' => $rejectRate,
            'uninspected_rate' => $belumDiperiksaRate,
            'completed' => (int) ($inspAgg->completed ?? 0),
            'pending' => (int) ($inspAgg->pending ?? 0),
            'overdue' => (int) ($inspAgg->overdue ?? 0),
            'high_priority' => (int) ($inspAgg->high_priority_count ?? 0),
        ];

        // 2. Donut Chart Data (Hasil QC: Lulus vs Reject)
        $qcDistribution = [
            'ok' => $totalOk,
            'ng' => $totalNg,
            'ok_rate' => $passRate,
            'ng_rate' => $rejectRate,
        ];

        // 3. Line Chart Data: QC Trend (Dates, OK, NG) with Filter
        $trendPeriod = $request->get('trend_period', '30days');
        $trendMonth = $request->get('trend_month'); // Format 'YYYY-MM'
        $trendMonthsList = Inspection::whereNotNull('inspection_date')
            ->selectRaw("DATE_FORMAT(inspection_date, '%Y-%m') as ym")
            ->distinct()
            ->orderByDesc('ym')
            ->pluck('ym')
            ->toArray();
        $trendQuery = Inspection::query();

        if ($request->filled('trend_month')) {
            $trendPeriod = 'month';
            [$tYear, $tMonth] = explode('-', $trendMonth);
            $trendQuery->whereYear('inspection_date', (int) $tYear)
                ->whereMonth('inspection_date', (int) $tMonth);
        } elseif ($trendPeriod === 'today') {
            $trendQuery->whereDate('inspection_date', $today);
        } elseif ($trendPeriod === '7days') {
            $trendQuery->where('inspection_date', '>=', $today->copy()->subDays(7));
        } elseif ($trendPeriod === '30days') {
            $trendQuery->where('inspection_date', '>=', $today->copy()->subDays(30));
        } elseif ($trendPeriod === 'this_month') {
            $trendQuery->whereMonth('inspection_date', $today->month)->whereYear('inspection_date', $today->year);
        } elseif ($trendPeriod === 'last_month') {
            $lastM = $today->copy()->subMonth();
            $trendQuery->whereMonth('inspection_date', $lastM->month)->whereYear('inspection_date', $lastM->year);
        } elseif ($trendPeriod === 'all') {
            // No date filter, show full history
        } elseif ($trendPeriod === 'custom' && $request->filled('trend_start') && $request->filled('trend_end')) {
            $trendQuery->whereBetween('inspection_date', [$request->trend_start, $request->trend_end]);
        }

        $trendRaw = $trendQuery->whereNotNull('inspection_date')
            ->selectRaw('inspection_date, SUM(ok_quantity) as total_ok, SUM(ng_quantity) as total_ng')
            ->groupBy('inspection_date')
            ->orderBy('inspection_date', 'asc')
            ->get();

        $trendLabels = $trendRaw->map(fn ($r) => Carbon::parse($r->inspection_date)->format('d M'))->toArray();
        $trendOkData = $trendRaw->pluck('total_ok')->toArray();
        $trendNgData = $trendRaw->pluck('total_ng')->toArray();

        // 4. Pareto Defect Analysis (Top 6 concise sorted from most frequent to least frequent)
        $paretoDefects = Inspection::selectRaw('defect, SUM(ng_quantity) as total_defect')
            ->whereNotNull('defect')
            ->where('defect', '!=', '')
            ->where('ng_quantity', '>', 0)
            ->groupBy('defect')
            ->orderByDesc('total_defect')
            ->take(6)
            ->get();

        $paretoLabels = $paretoDefects->pluck('defect')->toArray();
        $paretoValues = $paretoDefects->pluck('total_defect')->toArray();

        // 5. Reject Rate per Line Produksi
        $linesRaw = Inspection::selectRaw('production_line, SUM(quantity) as line_qty, SUM(ng_quantity) as line_ng')
            ->groupBy('production_line')
            ->get();

        $lineLabels = [];
        $lineRejectRates = [];
        foreach ($linesRaw as $lr) {
            $rate = $lr->line_qty > 0 ? round(($lr->line_ng / $lr->line_qty) * 100, 1) : 0;
            $lineLabels[] = $lr->production_line;
            $lineRejectRates[] = $rate;
        }

        // 6. Reject Rate per Part Number
        $partsRaw = Inspection::selectRaw('part_number, SUM(quantity) as part_qty, SUM(ng_quantity) as part_ng')
            ->groupBy('part_number')
            ->orderByDesc('part_ng')
            ->take(6)
            ->get();

        $partLabels = [];
        $partRejectRates = [];
        foreach ($partsRaw as $pr) {
            $rate = $pr->part_qty > 0 ? round(($pr->part_ng / $pr->part_qty) * 100, 1) : 0;
            $partLabels[] = $pr->part_number;
            $partRejectRates[] = $rate;
        }

        // 7. Recent Data
        $recentInspections = Inspection::with(['inspector'])
            ->latest()
            ->take(5)
            ->get();

        $recentRejects = Inspection::with(['inspector'])
            ->where('ng_quantity', '>', 0)
            ->latest('updated_at')
            ->take(5)
            ->get();

        $recentActivities = ActivityLog::with('user')
            ->latest('created_at')
            ->take(6)
            ->get();

        // 8. Pendataan Stok Gudang (Consolidated query for performance)
        $whAgg = WarehouseStock::selectRaw("
            COUNT(*) as total_items,
            COALESCE(SUM(available_stock), 0) as total_stock,
            COALESCE(SUM(quantity), 0) as total_incoming,
            COALESCE(SUM(CASE WHEN status = 'Lulus' THEN available_stock ELSE 0 END), 0) as lulus_ready,
            COALESCE(SUM(CASE WHEN status IN ('Reject', 'Karantina') THEN available_stock ELSE 0 END), 0) as karantina
        ")->first();

        $warehouseStats = [
            'total_stock' => (int) ($whAgg->total_stock ?? 0),
            'total_incoming' => (int) ($whAgg->total_incoming ?? 0),
            'lulus_ready' => (int) ($whAgg->lulus_ready ?? 0),
            'karantina' => (int) ($whAgg->karantina ?? 0),
            'total_items' => (int) ($whAgg->total_items ?? 0),
            'locations_count' => MasterLocation::where('status', 'active')->count(),
        ];

        $recentWarehouseStocks = WarehouseStock::with(['inspection', 'creator'])
            ->latest('entry_date')
            ->take(6)
            ->get();

        // 9. Pemantauan Produksi Harian (Tabel & Diagram Produksi Harian)
        $dailyRecords = ProductionRecord::selectRaw('production_date, count(id) as total_lots, sum(quantity) as total_qty')
            ->groupBy('production_date')
            ->orderBy('production_date', 'asc')
            ->get();

        $dailyInspections = Inspection::selectRaw('inspection_date, sum(quantity) as insp_qty, sum(ok_quantity) as total_ok, sum(ng_quantity) as total_ng')
            ->whereNotNull('inspection_date')
            ->groupBy('inspection_date')
            ->get()
            ->keyBy(fn ($item) => Carbon::parse($item->inspection_date)->toDateString());

        $dailySummaryList = [];
        foreach ($dailyRecords as $rec) {
            $dateStr = Carbon::parse($rec->production_date)->toDateString();
            $insp = $dailyInspections->get($dateStr);
            $qty = (int) $rec->total_qty;
            $ok = $insp ? (int) $insp->total_ok : 0;
            $ng = $insp ? (int) $insp->total_ng : 0;
            $inspected = $ok + $ng;
            $uninspected = max(0, $qty - $inspected);
            $passRate = $inspected > 0 ? round(($ok / $inspected) * 100, 1) : ($qty > 0 && $ok > 0 ? round(($ok / $qty) * 100, 1) : 0);
            
            if ($inspected === 0) {
                $status = 'Menunggu QC';
            } elseif ($passRate >= 95) {
                $status = 'Sangat Baik';
            } elseif ($passRate >= 85) {
                $status = 'Optimal';
            } else {
                $status = 'Perlu Evaluasi';
            }

            $dailySummaryList[] = [
                'raw_date' => $dateStr,
                'date_label' => Carbon::parse($rec->production_date)->translatedFormat('d M Y'),
                'total_lots' => (int) $rec->total_lots,
                'total_qty' => $qty,
                'inspected_qty' => $inspected,
                'ok_qty' => $ok,
                'ng_qty' => $ng,
                'uninspected_qty' => $uninspected,
                'pass_rate' => $passRate,
                'status' => $status,
            ];
        }

        $dailyProductionSummary = array_slice(array_reverse($dailySummaryList), 0, 10);
        $chartSlice = array_slice($dailySummaryList, -10);
        $dailyChartLabels = array_map(fn ($d) => Carbon::parse($d['raw_date'])->format('d M'), $chartSlice);
        $dailyChartProd = array_map(fn ($d) => $d['total_qty'], $chartSlice);
        $dailyChartOk = array_map(fn ($d) => $d['ok_qty'], $chartSlice);
        $dailyChartNg = array_map(fn ($d) => $d['ng_qty'], $chartSlice);

        return view('dashboard.admin', compact(
            'stats',
            'qcDistribution',
            'trendLabels',
            'trendOkData',
            'trendNgData',
            'trendPeriod',
            'trendMonth',
            'trendMonthsList',
            'paretoLabels',
            'paretoValues',
            'lineLabels',
            'lineRejectRates',
            'partLabels',
            'partRejectRates',
            'recentInspections',
            'recentRejects',
            'recentActivities',
            'warehouseStats',
            'recentWarehouseStocks',
            'dailyProductionSummary',
            'dailyChartLabels',
            'dailyChartProd',
            'dailyChartOk',
            'dailyChartNg'
        ));
    }

    private function userDashboard(User $user, Request $request)
    {
        $today = Carbon::today();
        $myInspectionsQuery = Inspection::where('inspector_id', $user->id);

        $userAgg = (clone $myInspectionsQuery)
            ->selectRaw("
                COUNT(*) as total,
                COALESCE(SUM(quantity), 0) as total_quantity,
                COALESCE(SUM(ok_quantity), 0) as total_ok,
                COALESCE(SUM(ng_quantity), 0) as total_ng,
                SUM(CASE WHEN status NOT IN ('Lulus', 'Ditolak') THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN deadline < ? AND status NOT IN ('Lulus', 'Ditolak') THEN 1 ELSE 0 END) as overdue,
                SUM(CASE WHEN status = 'Lulus' THEN 1 ELSE 0 END) as lulus,
                SUM(CASE WHEN status = 'Ditolak' THEN 1 ELSE 0 END) as ditolak
            ", [$today->toDateString()])
            ->first();

        $totalMy = (int) ($userAgg->total ?? 0);
        $totalQty = (int) ($userAgg->total_quantity ?? 0);
        $totalOk = (int) ($userAgg->total_ok ?? 0);
        $totalNg = (int) ($userAgg->total_ng ?? 0);
        $totalBelumDiperiksa = max(0, $totalQty - $totalOk - $totalNg);

        $passRate = $totalQty > 0 ? round(($totalOk / $totalQty) * 100, 1) : 0;
        $rejectRate = $totalQty > 0 ? round(($totalNg / $totalQty) * 100, 1) : 0;
        $belumDiperiksaRate = $totalQty > 0 ? round(($totalBelumDiperiksa / $totalQty) * 100, 1) : 0;

        $stats = [
            'total' => $totalMy,
            'total_quantity' => $totalQty,
            'ok_quantity' => $totalOk,
            'ng_quantity' => $totalNg,
            'uninspected' => $totalBelumDiperiksa,
            'pass_rate' => $passRate,
            'reject_rate' => $rejectRate,
            'uninspected_rate' => $belumDiperiksaRate,
            'pending' => (int) ($userAgg->pending ?? 0),
            'overdue' => (int) ($userAgg->overdue ?? 0),
            'lulus' => (int) ($userAgg->lulus ?? 0),
            'ditolak' => (int) ($userAgg->ditolak ?? 0),
        ];

        // Pendataan Gudang untuk User/Inspector
        $warehouseStats = [
            'total_stock' => (int) WarehouseStock::sum('available_stock'),
            'lulus_ready' => (int) WarehouseStock::where('status', 'Lulus')->sum('available_stock'),
            'my_passed_stock' => (int) WarehouseStock::whereHas('inspection', function ($q) use ($user) {
                $q->where('inspector_id', $user->id);
            })->sum('available_stock'),
        ];

        // Active tasks assigned to user
        $myTasks = (clone $myInspectionsQuery)
            ->whereNotIn('status', ['Lulus', 'Ditolak'])
            ->orderByRaw("FIELD(priority, 'Kritis', 'Tinggi', 'Sedang', 'Rendah')")
            ->orderBy('deadline', 'asc')
            ->take(6)
            ->get();

        // Recent inspections for user
        $recentInspections = (clone $myInspectionsQuery)
            ->latest()
            ->take(5)
            ->get();

        // Upcoming schedule / deadlines
        $upcomingDeadlines = (clone $myInspectionsQuery)
            ->whereNotNull('deadline')
            ->whereNotIn('status', ['Lulus', 'Ditolak'])
            ->orderBy('deadline', 'asc')
            ->take(5)
            ->get();

        return view('dashboard.user', compact('stats', 'warehouseStats', 'myTasks', 'recentInspections', 'upcomingDeadlines'));
    }

    public function exportPdf(Request $request)
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('reports.pdf', $request->query());
        }

        // Inspector personal inspections export
        $inspections = Inspection::where('inspector_id', $user->id)
            ->with(['inspector'])
            ->latest('inspection_date')
            ->get();

        if ($inspections->isEmpty()) {
            return back()->with('error', 'Tidak ada data inspeksi yang dapat dicetak.');
        }

        $totalQty = $inspections->sum('quantity');
        $totalOk = $inspections->sum('ok_quantity');
        $totalNg = $inspections->sum('ng_quantity');

        $passRate = $totalQty > 0 ? round(($totalOk / $totalQty) * 100, 1) : 0;
        $rejectRate = $totalQty > 0 ? round(($totalNg / $totalQty) * 100, 1) : 0;

        $summary = [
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

        $filterParams = [
            'start_date' => null,
            'end_date' => null,
            'production_line' => null,
            'inspector_id' => $user->id,
            'status' => null,
            'defect' => null,
        ];

        $generatedAt = now()->translatedFormat('d F Y H:i:s');
        $generatedBy = $user->name.' (Inspector)';

        ActivityLog::log('generate_pdf', "Inspector {$user->name} mencetak laporan PDF tugas pribadi ({$inspections->count()} data)", 'Inspection');

        $pdf = Pdf::loadView('reports.pdf', compact('inspections', 'summary', 'filterParams', 'generatedAt', 'generatedBy'))
            ->setOption('isPhpEnabled', true)
            ->setOption('isRemoteEnabled', true)
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-qc-inspector-'.date('YmdHis').'.pdf');
    }
}
