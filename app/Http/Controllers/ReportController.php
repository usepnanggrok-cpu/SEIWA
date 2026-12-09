<?php

/**
 * File: app/Http/Controllers/ReportController.php
 * Fungsi: Controller pelaporan dan rekap inspeksi Quality Control
 * Deskripsi: Menangani visualisasi filter laporan QC, pembuatan rekapitulasi data, serta ekspor laporan ke format PDF, Excel, dan CSV.
 */

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Inspection;
use App\Models\MasterDefect;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\User;
use App\Services\ExcelXmlBuilder;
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

        $orientation = in_array($request->get('orientation'), ['portrait', 'landscape']) ? $request->get('orientation') : 'landscape';
        $isPrint = $request->get('action') === 'print';

        $generatedAt = now()->translatedFormat('d F Y H:i:s');
        $generatedBy = Auth::user()?->name ?? 'System';

        ActivityLog::log('generate_pdf', "Menghasilkan Laporan PDF Inspeksi QC ({$inspections->count()} data)", 'Inspection');

        $pdf = Pdf::loadView('reports.pdf', compact('inspections', 'summary', 'filterParams', 'generatedAt', 'generatedBy', 'orientation', 'isPrint'))
            ->setOption('isPhpEnabled', true)
            ->setOption('isRemoteEnabled', true)
            ->setPaper('a4', $orientation);

        $filename = 'laporan-qc-vanbelt-'.date('YmdHis').'.pdf';

        if ($isPrint || $request->get('action') === 'stream') {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $inspections = $this->reportService->getFilteredInspections($request);
        $summary = $this->reportService->computeSummary($inspections);
        $filename = 'laporan-qc-'.date('Ymd_His').'.xls';

        ActivityLog::log('export_report', "Mengekspor laporan QC ({$inspections->count()} data) ke Excel (.xls)", 'Inspection');

        $columns = [
            ['title' => 'No', 'width' => 36],
            ['title' => 'Kode Inspeksi', 'width' => 105],
            ['title' => 'Nomor Part', 'width' => 90],
            ['title' => 'Nama Produk / Tipe Belt', 'width' => 170],
            ['title' => 'Nomor Lot', 'width' => 88],
            ['title' => 'Line', 'width' => 65],
            ['title' => 'Qty Produksi', 'width' => 78],
            ['title' => 'OK (Lulus)', 'width' => 78],
            ['title' => 'Reject (NG)', 'width' => 78],
            ['title' => 'Pass Rate', 'width' => 68],
            ['title' => 'Reject Rate', 'width' => 68],
            ['title' => 'Status', 'width' => 72],
            ['title' => 'Jenis Defect', 'width' => 135],
            ['title' => 'Alasan Reject', 'width' => 165],
            ['title' => 'Tindakan', 'width' => 72],
            ['title' => 'Inspector', 'width' => 110],
            ['title' => 'Verifikasi', 'width' => 75],
            ['title' => 'Tgl Uji', 'width' => 82],
        ];

        $metaItems = [
            ['label' => 'Waktu Cetak', 'value' => now()->translatedFormat('d F Y H:i:s'), 'span' => 6],
            ['label' => 'Dicetak Oleh', 'value' => Auth::user()?->name ?? 'System', 'span' => 6],
            ['label' => 'Periode Data', 'value' => ($request->start_date || $request->end_date) ? (($request->start_date ?: 'Awal').' s/d '.($request->end_date ?: 'Sekarang')) : 'Semua Periode (Akumulatif)', 'span' => 6],
        ];

        $kpiItems = [
            ['label' => 'TOTAL BATCH LOT', 'value' => number_format($summary['total']).' Lot', 'style' => 'KpiValNavy', 'span' => 3],
            ['label' => 'TOTAL ITEM DIUJI', 'value' => number_format($summary['total_qty']).' pcs', 'style' => 'KpiValNavy', 'span' => 3],
            ['label' => 'TOTAL LULUS (OK)', 'value' => number_format($summary['total_ok']).' pcs', 'style' => 'KpiValOk', 'span' => 3],
            ['label' => 'TOTAL REJECT (NG)', 'value' => number_format($summary['total_ng']).' pcs', 'style' => 'KpiValNg', 'span' => 3],
            ['label' => 'PASS RATE (YIELD)', 'value' => $summary['pass_rate'].'%', 'style' => 'KpiValOk', 'span' => 3],
            ['label' => 'REJECT RATE', 'value' => $summary['reject_rate'].'%', 'style' => 'KpiValNg', 'span' => 3],
        ];

        $rows = [];
        foreach ($inspections as $idx => $row) {
            $alt = $idx % 2 === 1 ? 'Alt' : '';
            $isApproved = $row->status === 'Lulus' || ($row->status !== 'Ditolak' && $row->verification_status === 'approved');
            $statusStyle = $row->status === 'Lulus' ? 'BadgeOk' : ($row->status === 'Ditolak' ? 'BadgeNg' : 'BadgeWarn');

            $rows[] = [
                ['value' => $idx + 1, 'type' => 'Number', 'style' => 'CellCenter'.$alt],
                ['value' => $row->inspection_code, 'style' => 'CellCode'.$alt],
                ['value' => $row->part_number, 'style' => 'CellLeftBold'.$alt],
                ['value' => $row->product_name, 'style' => 'CellLeft'.$alt],
                ['value' => $row->lot_number, 'style' => 'CellCenter'.$alt],
                ['value' => $row->production_line, 'style' => 'CellCenter'.$alt],
                ['value' => (int) $row->quantity, 'type' => 'Number', 'style' => 'CellNum'.$alt],
                ['value' => (int) $row->ok_quantity, 'type' => 'Number', 'style' => 'CellOk'.$alt],
                ['value' => (int) $row->ng_quantity, 'type' => 'Number', 'style' => 'CellNg'.$alt],
                ['value' => $row->ok_percentage.'%', 'style' => 'CellPct'.$alt],
                ['value' => $row->ng_percentage.'%', 'style' => 'CellPct'.$alt],
                ['value' => $row->status, 'style' => $statusStyle],
                ['value' => $row->defect ?? '-', 'style' => 'CellLeft'.$alt],
                ['value' => $row->reject_reason ?? '-', 'style' => 'CellLeft'.$alt],
                ['value' => $row->reject_action ?? ($row->ng_quantity > 0 ? 'DIBUANG' : '-'), 'style' => 'CellCenter'.$alt],
                ['value' => $row->inspector->name ?? '-', 'style' => 'CellLeft'.$alt],
                ['value' => $isApproved ? 'Approved' : 'Rejected', 'style' => $isApproved ? 'BadgeOk' : 'BadgeNg'],
                ['value' => $row->inspection_date ? $row->inspection_date->format('d/m/Y') : '-', 'style' => 'CellCenter'.$alt],
            ];
        }

        $totalRow = [
            ['value' => 'TOTAL AKUMULASI', 'style' => 'TotalNavy', 'merge' => 6],
            ['value' => (int) $inspections->sum('quantity'), 'type' => 'Number', 'style' => 'TotalNavy'],
            ['value' => (int) $inspections->sum('ok_quantity'), 'type' => 'Number', 'style' => 'TotalOk'],
            ['value' => (int) $inspections->sum('ng_quantity'), 'type' => 'Number', 'style' => 'TotalNg'],
            ['value' => $summary['pass_rate'].'%', 'style' => 'TotalPct'],
            ['value' => $summary['reject_rate'].'%', 'style' => 'TotalNg'],
            ['value' => '', 'style' => 'TotalNavy', 'merge' => 7],
        ];

        $xml = ExcelXmlBuilder::build(
            'Laporan QC Vanbelt',
            'PT. SEIWA INDONESIA - LAPORAN INSPEKSI MUTU QC VANBELT (JIS K 6323)',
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

    public function exportCsv(Request $request, string $ext = 'csv'): StreamedResponse
    {
        $inspections = $this->reportService->getFilteredInspections($request);
        $summary = $this->reportService->computeSummary($inspections);
        $filename = 'laporan-qc-'.date('Ymd_His').".{$ext}";

        ActivityLog::log('export_report', "Mengekspor laporan QC ({$inspections->count()} data) ke {$ext}", 'Inspection');

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        return response()->stream(function () use ($inspections, $summary) {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header Info & Ringkasan KPI Laporan
            fputcsv($f, ['PT. SEIWA INDONESIA - QC VANBELT']);
            fputcsv($f, ['LAPORAN REKAPITULASI INSPEKSI MUTU QUALITY CONTROL']);
            fputcsv($f, ['Waktu Cetak', now()->translatedFormat('d F Y H:i:s')]);
            fputcsv($f, ['Dicetak Oleh', Auth::user()?->name ?? 'System']);
            fputcsv($f, ['Ringkasan', "Total Batch: {$summary['total']}", "Lulus OK: {$summary['total_ok']} pcs ({$summary['pass_rate']}%)", "Reject NG: {$summary['total_ng']} pcs ({$summary['reject_rate']}%)"]);
            fputcsv($f, []);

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
                $isApproved = $row->status === 'Lulus' || ($row->status !== 'Ditolak' && $row->verification_status === 'approved');
                $verifLabel = $isApproved ? 'Approved' : 'Rejected';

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
                    $verifLabel,
                    $row->inspection_date ? $row->inspection_date->format('d/m/Y') : '-',
                ]);
            }

            fputcsv($f, []);
            fputcsv($f, [
                'TOTAL', '', '', '', '', '',
                $inspections->sum('quantity'),
                $inspections->sum('ok_quantity'),
                $inspections->sum('ng_quantity'),
                $summary['pass_rate'].'%',
                $summary['reject_rate'].'%',
            ]);

            fclose($f);
        }, 200, $headers);
    }
}
