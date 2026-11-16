<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Inspection;
use App\Models\MasterDefect;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $inspections = $this->getFilteredQuery($request)->get();

        $totalQty = $inspections->sum('quantity');
        $totalOk = $inspections->sum('ok_quantity');
        $totalNg = $inspections->sum('ng_quantity');

        // Summary stats
        $summary = [
            'total' => $inspections->count(),
            'lulus' => $inspections->where('status', 'Lulus')->count(),
            'ditolak' => $inspections->where('status', 'Ditolak')->count(),
            'proses' => $inspections->whereNotIn('status', ['Lulus', 'Ditolak'])->count(),
            'total_ok' => $totalOk,
            'total_ng' => $totalNg,
            'total_qty' => $totalQty,
            'pass_rate' => $totalQty > 0 ? round(($totalOk / $totalQty) * 100, 1) : 0,
            'reject_rate' => $totalQty > 0 ? round(($totalNg / $totalQty) * 100, 1) : 0,
        ];

        $lines = MasterLine::where('status', 'active')->pluck('line_name');
        if ($lines->isEmpty()) {
            $lines = Inspection::select('production_line')->distinct()->pluck('production_line');
        }
        $inspectors = User::orderBy('name')->get();
        $parts = MasterPart::where('status', 'active')->get();
        $defects = MasterDefect::where('status', 'active')->get();
        $statuses = ['Masuk', 'Inspeksi', 'Pengujian', 'Review', 'Lulus', 'Ditolak'];
        $priorities = ['Rendah', 'Sedang', 'Tinggi', 'Kritis'];

        return view('reports.index', compact(
            'inspections', 'summary', 'lines', 'inspectors', 'parts', 'defects', 'statuses', 'priorities'
        ));
    }

    public function generatePdf(Request $request)
    {
        $inspections = $this->getFilteredQuery($request)->get();

        if ($inspections->isEmpty()) {
            return back()->with('error', 'Tidak ada data inspeksi yang sesuai untuk dibuat laporan.');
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
            'search' => $request->search,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'date' => $request->date,
            'production_line' => $request->production_line,
            'inspector_id' => $request->inspector_id,
            'status' => $request->status,
            'priority' => $request->priority,
            'part_number' => $request->part_number,
            'defect' => $request->defect,
            'qc_result' => $request->qc_result,
        ];

        $generatedAt = now()->translatedFormat('d F Y H:i:s');
        $generatedBy = Auth::user()?->name ?? 'System';

        ActivityLog::log('generate_pdf', "Menghasilkan Laporan PDF Inspeksi QC ({$inspections->count()} data)", 'Inspection');

        $pdf = Pdf::loadView('reports.pdf', compact('inspections', 'summary', 'filterParams', 'generatedAt', 'generatedBy'))
            ->setOption('isPhpEnabled', true)
            ->setOption('isRemoteEnabled', true)
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-qc-vanbelt-'.date('YmdHis').'.pdf');
    }

    public function exportExcel(Request $request)
    {
        return $this->exportCsv($request, 'xls');
    }

    public function exportCsv(Request $request, string $ext = 'csv'): StreamedResponse
    {
        $inspections = $this->getFilteredQuery($request)->get();
        $filename = 'laporan-qc-'.date('Ymd_His').".{$ext}";

        ActivityLog::log('export_report', "Mengekspor laporan QC ({$inspections->count()} data) ke {$ext}", 'Inspection');

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($inspections) {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($f, [
                'No',
                'Kode Inspeksi',
                'Nomor Part',
                'Nama Produk',
                'Nomor Lot',
                'Line Produksi',
                'Jumlah Produksi',
                'Jumlah OK (Lulus)',
                'Jumlah Reject (NG)',
                'Pass Rate (%)',
                'Reject Rate (%)',
                'Status',
                'Jenis Defect',
                'Alasan Reject',
                'Tindakan',
                'Inspector',
                'Status Verifikasi',
                'Tanggal Inspeksi',
            ]);

            foreach ($inspections as $idx => $row) {
                fputcsv($f, [
                    $idx + 1,
                    $row->inspection_code,
                    $row->part_number,
                    $row->product_name,
                    $row->lot_number,
                    $row->production_line,
                    $row->quantity,
                    $row->ok_quantity,
                    $row->ng_quantity,
                    $row->ok_percentage.'%',
                    $row->ng_percentage.'%',
                    $row->status,
                    $row->defect ?? '-',
                    $row->reject_reason ?? '-',
                    $row->reject_action ?? ($row->ng_quantity > 0 ? 'DIBUANG' : '-'),
                    $row->inspector->name ?? '-',
                    strtoupper($row->verification_status ?? 'pending'),
                    $row->inspection_date ? $row->inspection_date->format('d/m/Y') : '-',
                ]);
            }

            fputcsv($f, []);
            fputcsv($f, [
                'TOTAL', '', '', '', '', '',
                $inspections->sum('quantity'),
                $inspections->sum('ok_quantity'),
                $inspections->sum('ng_quantity'),
            ]);

            fclose($f);
        }, 200, $headers);
    }

    private function getFilteredQuery(Request $request)
    {
        $query = Inspection::with(['inspector', 'photos']);

        $user = Auth::user();
        if ($user && ! $user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('inspector_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        // Specific IDs selection (bulk checkbox)
        if ($request->filled('ids')) {
            $ids = explode(',', $request->ids);

            return $query->whereIn('id', $ids);
        }

        // Search filter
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

        // Filters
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

        // Hasil QC Filter
        if ($request->filled('qc_result')) {
            if ($request->qc_result === 'Lulus') {
                $query->where('status', 'Lulus');
            } elseif ($request->qc_result === 'Reject') {
                $query->where('ng_quantity', '>', 0);
            }
        }

        // Direct date filter
        if ($request->filled('date')) {
            $query->whereDate('inspection_date', $request->date);
        }

        // Period filter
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
