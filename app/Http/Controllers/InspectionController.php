<?php

/**
 * File: app/Http/Controllers/InspectionController.php
 * Fungsi: Controller transaksi inspeksi QC
 * Deskripsi: Menangani proses CRUD inspeksi, upload foto bukti defect, cetak label batch, dan verifikasi kelulusan.
 */

namespace App\Http\Controllers;

use App\Http\Requests\Inspection\StoreInspectionRequest;
use App\Http\Requests\Inspection\UpdateInspectionRequest;
use App\Models\ActivityLog;
use App\Models\DiscardedStock;
use App\Models\Inspection;
use App\Models\InspectionPhoto;
use App\Models\MasterDefect;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\Notification;
use App\Models\User;
use App\Models\WarehouseStock;
use App\Services\InspectionService;
use App\Services\QrCodeService;
use App\Services\StockSyncService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;

class InspectionController extends Controller
{
    public function __construct(
        protected InspectionService $inspectionService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Inspection::with(['inspector', 'creator', 'verifier']);

        // Scope by authorization: user only sees their own assigned or created
        if (! $user->isAdmin()) {
            $query->where(function ($q) use ($user) {
                $q->where('inspector_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        // Search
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
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('inspector_id')) {
            $query->where('inspector_id', $request->inspector_id);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('production_line')) {
            $query->where('production_line', $request->production_line);
        }

        if ($request->filled('part_number')) {
            $query->where('part_number', $request->part_number);
        }

        if ($request->filled('verification_status')) {
            $query->where('verification_status', $request->verification_status);
        }

        // Hasil QC Filter (Semua, Lulus, Reject)
        if ($request->filled('qc_result')) {
            if ($request->qc_result === 'Lulus') {
                $query->where('status', 'Lulus');
            } elseif ($request->qc_result === 'Reject') {
                $query->where('ng_quantity', '>', 0);
            }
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
        } elseif ($request->filled('date')) {
            $query->whereDate('inspection_date', $request->date);
        }

        $inspections = $query->latest('inspection_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // Metrics for summary bar
        $statsQuery = Inspection::query();
        if (! $user->isAdmin()) {
            $statsQuery->where(function ($q) use ($user) {
                $q->where('inspector_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }
        $stats = [
            'total' => (clone $statsQuery)->count(),
            'lulus' => (clone $statsQuery)->where('status', 'Lulus')->count(),
            'ditolak' => (clone $statsQuery)->where('status', 'Ditolak')->count(),
            'proses' => (clone $statsQuery)->whereNotIn('status', ['Lulus', 'Ditolak'])->count(),
        ];

        // Dropdown values
        $inspectors = User::where('status', 'active')->orderBy('name')->get();
        $lines = MasterLine::where('status', 'active')->pluck('line_name');
        if ($lines->isEmpty()) {
            $lines = collect(['Line 1', 'Line 2', 'Line 3', 'Line 4']);
        }
        $parts = MasterPart::where('status', 'active')->get();
        $statuses = ['Masuk', 'Inspeksi', 'Pengujian', 'Review', 'Lulus', 'Ditolak'];
        $priorities = ['Rendah', 'Sedang', 'Tinggi', 'Kritis'];

        return view('inspections.index', compact('inspections', 'stats', 'inspectors', 'lines', 'parts', 'statuses', 'priorities'));
    }

    public function create(Request $request)
    {
        $inspectors = User::where('status', 'active')->orderBy('name')->get();
        $lines = MasterLine::where('status', 'active')->pluck('line_name');
        if ($lines->isEmpty()) {
            $lines = collect(['Line 1', 'Line 2', 'Line 3', 'Line 4']);
        }
        $priorities = ['Rendah', 'Sedang', 'Tinggi', 'Kritis'];
        $statuses = ['Masuk', 'Inspeksi', 'Pengujian', 'Review', 'Lulus', 'Ditolak'];
        $defaultStatus = $request->get('status', 'Masuk');

        $masterParts = MasterPart::where('status', 'active')->get();
        $masterDefects = MasterDefect::where('status', 'active')->get();

        return view('inspections.create', compact('inspectors', 'lines', 'priorities', 'statuses', 'defaultStatus', 'masterParts', 'masterDefects'));
    }

    public function store(StoreInspectionRequest $request)
    {
        $validated = $request->validated();

        if (empty($validated['defect']) && ! empty($request->defect_type)) {
            $validated['defect'] = $request->defect_type;
        }

        $qty = (int) $validated['quantity'];
        $okQty = (int) ($validated['ok_quantity'] ?? 0);
        $ngQty = (int) ($validated['ng_quantity'] ?? 0);
        $inspectedTotal = $okQty + $ngQty;

        $prodRecord = $this->inspectionService->getOrCreateProductionRecord($validated, Auth::id());

        $validated['production_record_id'] = $prodRecord->id;
        $validated['inspection_code'] = $this->inspectionService->generateInspectionCode();
        $validated['created_by'] = Auth::id();
        $validated['status'] = $validated['status'] ?? 'Masuk';
        $validated['progress'] = $qty > 0 ? min(100, (int) round(($inspectedTotal / $qty) * 100)) : 0;
        $validated['ok_quantity'] = $okQty;
        $validated['ng_quantity'] = $ngQty;
        $validated['reject_action'] = $validated['reject_action'] ?? 'DIBUANG';
        $validated['verification_status'] = 'pending';

        $inspection = Inspection::create($validated);

        // Sync Stocks
        StockSyncService::syncDiscardedStock($inspection);
        StockSyncService::syncWarehouseStock($inspection);

        // Audit Trail
        ActivityLog::log(
            'create_inspection',
            "Membuat inspeksi baru: {$inspection->inspection_code} ({$inspection->part_number})",
            'Inspection',
            $inspection->id,
            null,
            ['code' => $inspection->inspection_code, 'qty' => $inspection->quantity]
        );

        // Handle Photo Uploads if provided
        if ($request->hasFile('photos')) {
            $this->inspectionService->handlePhotosUpload(
                $request->file('photos'),
                $inspection,
                $request->input('photo_type', 'hasil'),
                Auth::id()
            );
        }

        return redirect()->route('kanban.index')
            ->with('success', 'Inspeksi '.$inspection->inspection_code.' berhasil ditambahkan.');
    }

    public function show($id)
    {
        $inspection = Inspection::with(['inspector', 'creator', 'verifier', 'photos.uploader', 'discardedStock', 'warehouseStock'])->findOrFail($id);

        Gate::authorize('view', $inspection);

        // Generate SVG QR Code
        $qrCodeSvg = QrCodeService::generateSvg($inspection->inspection_code, 150);

        return view('inspections.show', compact('inspection', 'qrCodeSvg'));
    }

    public function edit($id)
    {
        $inspection = Inspection::with(['photos'])->findOrFail($id);

        Gate::authorize('update', $inspection);

        $inspectors = User::where('status', 'active')->orderBy('name')->get();
        $lines = MasterLine::where('status', 'active')->pluck('line_name');
        if ($lines->isEmpty()) {
            $lines = collect(['Line 1', 'Line 2', 'Line 3', 'Line 4']);
        }
        $priorities = ['Rendah', 'Sedang', 'Tinggi', 'Kritis'];
        $statuses = ['Masuk', 'Inspeksi', 'Pengujian', 'Review', 'Lulus', 'Ditolak'];
        $masterParts = MasterPart::where('status', 'active')->get();
        $masterDefects = MasterDefect::where('status', 'active')->get();

        return view('inspections.edit', compact('inspection', 'inspectors', 'lines', 'priorities', 'statuses', 'masterParts', 'masterDefects'));
    }

    public function update(UpdateInspectionRequest $request, $id)
    {
        $inspection = Inspection::findOrFail($id);

        Gate::authorize('update', $inspection);

        $validated = $request->validated();

        if (empty($validated['defect']) && ! empty($request->defect_type)) {
            $validated['defect'] = $request->defect_type;
        }

        $oldOk = $inspection->ok_quantity;
        $oldNg = $inspection->ng_quantity;
        $oldStatus = $inspection->status;

        $qty = (int) $validated['quantity'];
        $okQty = (int) ($validated['ok_quantity'] ?? 0);
        $ngQty = (int) ($validated['ng_quantity'] ?? 0);
        $inspectedTotal = $okQty + $ngQty;
        $validated['progress'] = $qty > 0 ? min(100, (int) round(($inspectedTotal / $qty) * 100)) : 0;

        $validated['reject_action'] = $validated['reject_action'] ?? 'DIBUANG';

        if (! $inspection->production_record_id) {
            $prodRecord = $this->inspectionService->getOrCreateProductionRecord(
                array_merge($inspection->toArray(), $validated),
                Auth::id()
            );
            $validated['production_record_id'] = $prodRecord->id;
        }

        $inspection->update($validated);

        // Sync Stocks
        StockSyncService::syncDiscardedStock($inspection);
        StockSyncService::syncWarehouseStock($inspection);

        // Notify if status changed to Lulus or Ditolak
        if ($oldStatus !== $inspection->status && in_array($inspection->status, ['Lulus', 'Ditolak'], true)) {
            $actorName = Auth::user()->name;
            $isPassed = $inspection->status === 'Lulus';
            $title = $isPassed ? 'Status Inspeksi Lulus' : 'Status Inspeksi Ditolak';
            $msg = "Inspeksi {$inspection->inspection_code} ({$inspection->part_number}) diperbarui ke status {$inspection->status} oleh {$actorName}.";
            Notification::notifyInspectionStatus($inspection, $title, $msg, $isPassed ? 'verified' : 'reject');
        }

        // Audit Trail
        ActivityLog::log(
            'update_inspection',
            "Memperbarui inspeksi {$inspection->inspection_code} ({$inspection->part_number})",
            'Inspection',
            $inspection->id,
            ['status' => $oldStatus, 'ok_quantity' => $oldOk, 'ng_quantity' => $oldNg],
            ['status' => $inspection->status, 'ok_quantity' => $inspection->ok_quantity, 'ng_quantity' => $inspection->ng_quantity]
        );

        if ($request->hasFile('photos')) {
            $this->inspectionService->handlePhotosUpload(
                $request->file('photos'),
                $inspection,
                $request->input('photo_type', 'hasil'),
                Auth::id()
            );
        }

        return redirect()->route('inspections.show', $inspection->id)
            ->with('success', "Inspeksi {$inspection->inspection_code} berhasil diperbarui.");
    }

    public function verify(Request $request, $id)
    {
        $inspection = Inspection::findOrFail($id);

        if (! Auth::user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang berwenang melakukan verifikasi inspeksi.');
        }

        $status = $request->verification_status;
        $rules = [
            'verification_status' => 'required|in:approved,rejected',
            'verification_notes' => $status === 'rejected' ? 'required|string|max:1000' : 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ];

        $request->validate($rules, [
            'verification_notes.required' => 'Alasan penolakan wajib diisi saat menolak verifikasi.',
        ]);

        $notes = $request->input('verification_notes') ?? $request->input('notes');

        $updateData = [
            'verification_status' => $status,
            'verification_notes' => $notes,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ];

        if ($status === 'approved') {
            $updateData['status'] = 'Lulus';
            if (($inspection->ok_quantity ?? 0) === 0 && ($inspection->ng_quantity ?? 0) === 0) {
                $updateData['ok_quantity'] = $inspection->quantity;
            }
            $updateData['progress'] = 100;
        } elseif ($status === 'rejected') {
            $updateData['status'] = 'Ditolak';
            $updateData['reject_reason'] = $notes ?: ($inspection->reject_reason ?: 'Ditolak verifikasi mutu');
            $updateData['reject_action'] = 'DIBUANG';
            if (($inspection->ng_quantity ?? 0) === 0) {
                $updateData['ng_quantity'] = $inspection->quantity;
                $updateData['ok_quantity'] = 0;
            }
            $updateData['progress'] = 100;
        }

        $inspection->update($updateData);

        // Sync Stocks: Gudang & Stok Dibuang
        StockSyncService::syncWarehouseStock($inspection);
        StockSyncService::syncDiscardedStock($inspection);

        $statusLabel = $status === 'approved' ? 'DISETUJUI' : 'DITOLAK';
        $logDescription = "Melakukan verifikasi inspeksi {$inspection->inspection_code}: {$statusLabel}";
        if ($status === 'rejected' && $notes) {
            $logDescription .= " (Alasan: {$notes})";
        }

        ActivityLog::log(
            'verify_inspection',
            $logDescription,
            'Inspection',
            $inspection->id,
            null,
            ['verification_status' => $status, 'verification_notes' => $notes, 'verified_by' => Auth::user()->name]
        );

        $notifMessage = "Inspeksi {$inspection->inspection_code} telah ".($status === 'approved' ? 'disetujui (Lulus)' : 'ditolak').' oleh Admin '.Auth::user()->name;
        if ($status === 'rejected' && $notes) {
            $notifMessage .= ". Alasan: {$notes}";
        }

        // Create unread notifications for Admin(s) and Inspector
        Notification::notifyInspectionStatus(
            $inspection,
            $status === 'approved' ? 'Verifikasi Inspeksi Lulus (Disetujui)' : 'Verifikasi Inspeksi Ditolak',
            $notifMessage,
            $status === 'approved' ? 'verified' : 'reject'
        );

        return back()->with('success', 'Status verifikasi berhasil disimpan.');
    }

    public function uploadPhoto(Request $request, $id)
    {
        $inspection = Inspection::findOrFail($id);
        Gate::authorize('update', $inspection);

        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'file_type' => 'required|in:barang,defect,label,hasil',
            'caption' => 'nullable|string|max:255',
        ]);

        $file = $request->file('photo');
        $filename = 'insp_'.$inspection->id.'_'.time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
        $file->move(public_path('uploads/inspections'), $filename);

        $photo = InspectionPhoto::create([
            'inspection_id' => $inspection->id,
            'file_path' => 'uploads/inspections/'.$filename,
            'file_type' => $request->file_type,
            'caption' => $request->caption,
            'uploaded_by' => Auth::id(),
        ]);

        ActivityLog::log(
            'upload_photo',
            "Mengunggah bukti foto ({$request->file_type}) untuk inspeksi {$inspection->inspection_code}",
            'Inspection',
            $inspection->id
        );

        return back()->with('success', 'Bukti foto berhasil diunggah.');
    }

    public function destroyPhoto($id, $photoId)
    {
        $photo = InspectionPhoto::where('inspection_id', $id)->findOrFail($photoId);

        // Only Admin can delete photos
        if (! Auth::user()->isAdmin()) {
            abort(403, 'Hanya Administrator yang dapat menghapus bukti foto inspeksi.');
        }

        if (File::exists(public_path($photo->file_path))) {
            File::delete(public_path($photo->file_path));
        }

        $photo->delete();

        ActivityLog::log('delete_photo', "Menghapus foto inspeksi ID {$photoId}", 'Inspection', $id);

        return back()->with('success', 'Foto berhasil dihapus.');
    }

    public function printLabel($id)
    {
        $inspection = Inspection::with(['inspector'])->findOrFail($id);
        $qrCodeSvg = QrCodeService::generateSvg($inspection->inspection_code, 120);

        return view('inspections.label', compact('inspection', 'qrCodeSvg'));
    }

    public function destroy($id)
    {
        $inspection = Inspection::findOrFail($id);
        Gate::authorize('delete', $inspection);

        $code = $inspection->inspection_code;
        WarehouseStock::where('inspection_id', $inspection->id)->delete();
        DiscardedStock::where('inspection_id', $inspection->id)->delete();
        $inspection->delete();

        ActivityLog::log('delete_inspection', "Menghapus inspeksi: {$code}", 'Inspection', $id);

        return redirect()->route('inspections.index')
            ->with('success', "Inspeksi {$code} berhasil dihapus.");
    }
}
