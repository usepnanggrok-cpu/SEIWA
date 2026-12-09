<?php

/**
 * File: app/Http/Controllers/KanbanController.php
 * Fungsi: Controller papan Kanban
 * Deskripsi: Mengatur antarmuka visual alur Kanban board, pemindahan kartu status secara real-time, dan ekspor kartu inspeksi.
 */

namespace App\Http\Controllers;

use App\Http\Requests\Kanban\UpdateKanbanStatusRequest;
use App\Models\ActivityLog;
use App\Models\Inspection;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\User;
use App\Repositories\InspectionRepository;
use App\Services\KanbanService;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class KanbanController extends Controller
{
    public const COLUMNS = KanbanService::COLUMNS;

    public function __construct(
        protected KanbanService $kanbanService,
        protected InspectionRepository $inspectionRepository
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();

        $allInspections = $this->inspectionRepository->getForKanban($user, [
            'line' => $request->line,
            'inspector_id' => $request->inspector_id,
            'status' => $request->status,
            'priority' => $request->priority,
            'search' => $request->search,
        ]);

        $columns = $this->kanbanService->buildColumns($allInspections);

        // Available filter options
        $lines = MasterLine::where('status', 'active')->pluck('line_name');
        if ($lines->isEmpty()) {
            $lines = Inspection::select('production_line')->distinct()->pluck('production_line');
        }
        $inspectors = User::orderBy('name')->get();
        $priorities = ['Rendah', 'Sedang', 'Tinggi', 'Kritis'];
        $statuses = array_keys(self::COLUMNS);

        return view('kanban.index', compact('columns', 'lines', 'inspectors', 'priorities', 'statuses'));
    }

    public function updateStatus(UpdateKanbanStatusRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $inspection = Inspection::findOrFail($validated['inspection_id']);

        // Authorization check
        Gate::authorize('updateStatus', $inspection);

        if ($validated['status'] === 'Lulus') {
            $totalInspected = (int) ($inspection->ok_quantity ?? 0) + (int) ($inspection->ng_quantity ?? 0);
            if ($totalInspected < $inspection->quantity) {
                $remaining = $inspection->quantity - $totalInspected;

                return response()->json([
                    'success' => false,
                    'message' => "Tidak dapat memindahkan ke status Lulus: belum semua stok diperiksa (masih tersisa {$remaining} pcs belum diperiksa).",
                ], 422);
            }
        }

        $inspection = $this->kanbanService->updateInspectionStatus($inspection, $validated['status']);
        $counts = $this->kanbanService->getColumnCounts(Auth::user());

        return response()->json([
            'success' => true,
            'message' => 'Status inspeksi berhasil diperbarui.',
            'inspection' => $inspection->fresh(['inspector']),
            'counts' => $counts,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $user = Auth::user();

        $allInspections = $this->inspectionRepository->getForKanban($user, [
            'line' => $request->line,
            'inspector_id' => $request->inspector_id,
            'status' => $request->status,
            'priority' => $request->priority,
            'search' => $request->search,
        ]);

        if ($allInspections->isEmpty()) {
            return back()->with('error', 'Tidak ada data inspeksi yang sesuai kriteria filter untuk diekspor ke PDF.');
        }

        $columns = [];
        foreach (self::COLUMNS as $statusKey => $meta) {
            $items = $allInspections->where('status', $statusKey);
            $columns[$statusKey] = [
                'key' => $statusKey,
                'title' => $meta['title'],
                'count' => $items->count(),
                'items' => $items->values(),
            ];
        }

        $masterParts = MasterPart::whereNotNull('photo')->get()->keyBy('part_number');

        $filterParams = [
            'line' => $request->line,
            'inspector_id' => $request->inspector_id,
            'inspector_name' => $request->filled('inspector_id')
                ? (User::find($request->inspector_id)?->name ?? '-')
                : null,
            'status' => $request->status,
            'priority' => $request->priority,
            'search' => $request->search,
        ];

        $generatedAt = now()->translatedFormat('d F Y H:i:s');
        $generatedBy = $user->name;

        ActivityLog::log(
            'export_kanban_pdf',
            "Mengekspor Kanban Board ke PDF ({$allInspections->count()} inspeksi)",
            'Inspection'
        );

        $pdf = Pdf::loadView('kanban.pdf', compact(
            'columns',
            'filterParams',
            'generatedAt',
            'generatedBy',
            'masterParts'
        ))
            ->setOption('isPhpEnabled', true)
            ->setOption('isRemoteEnabled', true)
            ->setPaper('a4', 'landscape');

        return $pdf->download('kanban-board-qc-'.date('YmdHis').'.pdf');
    }

    /**
     * Export single kanban item card to PDF with full details, barcode/QR code, and product sample.
     */
    public function exportItemPdf($id)
    {
        $inspection = Inspection::with(['inspector', 'creator', 'verifier', 'photos.uploader'])->findOrFail($id);

        Gate::authorize('view', $inspection);

        $qrCodeSvg = QrCodeService::generateSvg($inspection->inspection_code, 120);
        $masterPart = MasterPart::where('part_number', $inspection->part_number)->first();

        $samplePhotoPath = null;
        if ($masterPart && $masterPart->photo && file_exists(public_path('storage/'.$masterPart->photo))) {
            $samplePhotoPath = public_path('storage/'.$masterPart->photo);
        } elseif (file_exists(public_path('images/vbelts/vbelt_real_loop.jpg'))) {
            $samplePhotoPath = public_path('images/vbelts/vbelt_real_loop.jpg');
        }

        $samplePhotoBase64 = null;
        if ($samplePhotoPath && file_exists($samplePhotoPath)) {
            $type = pathinfo($samplePhotoPath, PATHINFO_EXTENSION);
            $data = file_get_contents($samplePhotoPath);
            $samplePhotoBase64 = 'data:image/'.$type.';base64,'.base64_encode($data);
        }

        $logoBase64 = null;
        $logoPath = file_exists(public_path('images/seiwa-print-logo.svg'))
            ? public_path('images/seiwa-print-logo.svg')
            : public_path('images/mitsuboshi-print-logo.svg');
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/svg+xml;base64,'.base64_encode(file_get_contents($logoPath));
        }

        ActivityLog::log(
            'export_kanban_item_pdf',
            "Mengekspor kartu detail Kanban ke PDF: {$inspection->inspection_code} ({$inspection->part_number})",
            'Inspection',
            $inspection->id
        );

        $pdf = Pdf::loadView('kanban.item-pdf', compact(
            'inspection',
            'masterPart',
            'qrCodeSvg',
            'samplePhotoBase64',
            'logoBase64'
        ))
            ->setOption('isPhpEnabled', true)
            ->setOption('isRemoteEnabled', true)
            ->setPaper('a4', 'portrait');

        return $pdf->download('kanban-card-'.$inspection->inspection_code.'-'.date('YmdHis').'.pdf');
    }
}
