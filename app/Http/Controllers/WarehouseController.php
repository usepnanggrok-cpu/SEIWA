<?php

namespace App\Http\Controllers;

use App\Http\Requests\Warehouse\StoreWarehouseStockRequest;
use App\Http\Requests\Warehouse\UpdateWarehouseStockRequest;
use App\Models\ActivityLog;
use App\Models\MasterLocation;
use App\Models\MasterPart;
use App\Models\WarehouseStock;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $query = WarehouseStock::with(['inspection', 'creator']);

        // Search
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('item_code', 'like', "%{$s}%")
                    ->orWhere('part_number', 'like', "%{$s}%")
                    ->orWhere('product_name', 'like', "%{$s}%")
                    ->orWhere('lot_number', 'like', "%{$s}%");
            });
        }

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('part_number')) {
            $query->where('part_number', $request->part_number);
        }

        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        if ($request->filled('date')) {
            $query->whereDate('entry_date', $request->date);
        }

        $items = $query->latest('entry_date')->paginate(15)->withQueryString();

        // Summary KPI
        $kpi = [
            'total_stock' => (int) WarehouseStock::sum('quantity'),
            'available_stock' => (int) WarehouseStock::sum('available_stock'),
            'total_batches' => WarehouseStock::count(),
            'lulus_stock' => (int) WarehouseStock::where('status', 'Lulus')->sum('quantity'),
        ];

        // Dropdowns
        $parts = MasterPart::where('status', 'active')->get();
        $locations = MasterLocation::where('status', 'active')->get();
        $statuses = ['Lulus', 'Reject', 'Karantina', 'Dipindahkan', 'Keluar'];

        return view('warehouse.index', compact('items', 'kpi', 'parts', 'locations', 'statuses'));
    }

    public function create()
    {
        $parts = MasterPart::where('status', 'active')->get();
        $locations = MasterLocation::where('status', 'active')->get();
        $statuses = ['Lulus', 'Reject', 'Karantina', 'Dipindahkan', 'Keluar'];

        return view('warehouse.create', compact('parts', 'locations', 'statuses'));
    }

    public function store(StoreWarehouseStockRequest $request)
    {
        $validated = $request->validated();

        $prefix = 'GDG-'.date('ymd').'-';
        $latest = WarehouseStock::where('item_code', 'like', "{$prefix}%")->orderBy('id', 'desc')->first();
        $nextNum = $latest ? str_pad(((int) substr($latest->item_code, -3)) + 1, 3, '0', STR_PAD_LEFT) : '001';

        $validated['item_code'] = $prefix.$nextNum;
        $validated['available_stock'] = $validated['available_stock'] ?? $validated['quantity'];
        $validated['created_by'] = Auth::id();

        $stock = WarehouseStock::create($validated);

        ActivityLog::log(
            'create_warehouse_stock',
            "Menambahkan barang ke gudang: {$stock->item_code} ({$stock->part_number}, {$stock->quantity} pcs)",
            'WarehouseStock',
            $stock->id
        );

        return redirect()->route('warehouse.index')->with('success', "Barang {$stock->item_code} berhasil ditambahkan ke gudang.");
    }

    public function show($id)
    {
        $item = WarehouseStock::with(['inspection', 'creator'])->findOrFail($id);
        $movementLogs = ActivityLog::where('subject_type', 'WarehouseStock')
            ->where('subject_id', $item->id)
            ->latest()
            ->get();

        return view('warehouse.show', compact('item', 'movementLogs'));
    }

    public function edit($id)
    {
        $item = WarehouseStock::findOrFail($id);
        $parts = MasterPart::where('status', 'active')->get();
        $locations = MasterLocation::where('status', 'active')->get();
        $statuses = ['Lulus', 'Reject', 'Karantina', 'Dipindahkan', 'Keluar'];

        return view('warehouse.edit', compact('item', 'parts', 'locations', 'statuses'));
    }

    public function update(UpdateWarehouseStockRequest $request, $id)
    {
        $item = WarehouseStock::findOrFail($id);
        $validated = $request->validated();

        $oldQty = $item->quantity;
        $oldStatus = $item->status;
        $item->update($validated);

        ActivityLog::log(
            'update_warehouse_stock',
            "Memperbarui data stok {$item->item_code}".
            ($oldQty !== $item->quantity ? " (stok: {$oldQty} → {$item->quantity})" : '').
            ($oldStatus !== $item->status ? " (status: {$oldStatus} → {$item->status})" : ''),
            'WarehouseStock',
            $item->id,
            ['quantity' => $oldQty, 'status' => $oldStatus],
            ['quantity' => $item->quantity, 'status' => $item->status]
        );

        return redirect()->route('warehouse.index')->with('success', "Data barang {$item->item_code} berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $item = WarehouseStock::findOrFail($id);
        $code = $item->item_code;
        $item->delete();

        ActivityLog::log('delete_warehouse_stock', "Menghapus barang gudang: {$code}", 'WarehouseStock', $id);

        return redirect()->route('warehouse.index')->with('success', "Barang {$code} berhasil dihapus dari data gudang.");
    }

    public function exportPdf(Request $request)
    {
        $query = WarehouseStock::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('item_code', 'like', "%{$s}%")
                    ->orWhere('part_number', 'like', "%{$s}%")
                    ->orWhere('product_name', 'like', "%{$s}%")
                    ->orWhere('lot_number', 'like', "%{$s}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('part_number')) {
            $query->where('part_number', $request->part_number);
        }
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }
        if ($request->filled('date')) {
            $query->whereDate('entry_date', $request->date);
        }

        $items = $query->latest('entry_date')->get();

        $kpi = [
            'total_items' => $items->count(),
            'total_stock' => $items->sum('quantity'),
            'available_stock' => $items->sum('available_stock'),
            'reject_karantina' => $items->whereIn('status', ['Reject', 'Karantina'])->sum('quantity'),
            'total_locations' => $items->pluck('location')->unique()->count(),
        ];

        $filterParams = [
            'status' => $request->status,
            'part_number' => $request->part_number,
            'location' => $request->location,
            'date' => $request->date,
        ];

        $generatedAt = now()->translatedFormat('d F Y H:i:s');
        $generatedBy = Auth::user()?->name ?? 'System';

        ActivityLog::log('export_warehouse_pdf', "Mengekspor data gudang ke PDF ({$items->count()} item)", 'WarehouseStock');

        $pdf = Pdf::loadView('warehouse.pdf', compact('items', 'kpi', 'filterParams', 'generatedAt', 'generatedBy'))
            ->setOption('isPhpEnabled', true)
            ->setOption('isRemoteEnabled', true)
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-stok-gudang-'.date('YmdHis').'.pdf');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $query = WarehouseStock::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('item_code', 'like', "%{$s}%")
                    ->orWhere('part_number', 'like', "%{$s}%")
                    ->orWhere('product_name', 'like', "%{$s}%")
                    ->orWhere('lot_number', 'like', "%{$s}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('part_number')) {
            $query->where('part_number', $request->part_number);
        }
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }
        if ($request->filled('date')) {
            $query->whereDate('entry_date', $request->date);
        }

        $items = $query->latest('entry_date')->get();

        ActivityLog::log('export_warehouse_csv', "Mengekspor data gudang ke CSV ({$items->count()} item)", 'WarehouseStock');

        $filename = 'stok-gudang-'.date('YmdHis').'.csv';

        return response()->streamDownload(function () use ($items) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8

            fputcsv($handle, [
                'Kode Barang', 'Nomor Part', 'Nama Produk', 'Nomor Lot',
                'Jumlah Total', 'Stok Tersedia', 'Status', 'Lokasi Rak',
                'Tanggal Masuk', 'Catatan',
            ]);

            foreach ($items as $item) {
                fputcsv($handle, [
                    $item->item_code,
                    $item->part_number,
                    $item->product_name,
                    $item->lot_number,
                    $item->quantity,
                    $item->available_stock,
                    $item->status,
                    $item->location,
                    $item->entry_date?->format('Y-m-d') ?? '-',
                    $item->notes ?? '-',
                ]);
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
