<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Inspection;
use App\Models\MasterDefect;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\User;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    public function index(Request $request)
    {
        $inspections = $this->reportService->getFilteredInspections($request);
        $summary = $this->reportService->computeSummary($inspections);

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
        $inspections = $this->reportService->getFilteredInspections($request);

        if ($inspections->isEmpty()) {
            return back()->with('error', 'Tidak ada data inspeksi yang sesuai untuk dibuat laporan.');
        }

        $summary = $this->reportService->computeSummary($inspections);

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
        $inspections = $this->reportService->getFilteredInspections($request);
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
}
