<?php

/**
 * File: app/Services/WarehouseService.php
 * Fungsi: Service pengelolaan stok gudang
 * Deskripsi: Mengelola mutasi penambahan, pengurangan, dan rekonsiliasi data stok fisik vanbelt di gudang.
 */

namespace App\Services;

use App\Models\WarehouseStock;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class WarehouseService
{
    /**
     * Get paginated warehouse stock items according to filters
     */
    public function getFilteredStocks(Request $request, int $perPage = 15): LengthAwarePaginator
    {
        return $this->buildFilteredQuery($request)->latest('entry_date')->paginate($perPage)->withQueryString();
    }

    /**
     * Get all filtered stock records (for PDF and CSV export)
     */
    public function getAllFilteredStocks(Request $request): Collection
    {
        return $this->buildFilteredQuery($request)->latest('entry_date')->get();
    }

    /**
     * Calculate warehouse summary KPIs
     */
    public function getWarehouseKpi(): array
    {
        return [
            'total_stock' => (int) WarehouseStock::sum('quantity'),
            'available_stock' => (int) WarehouseStock::sum('available_stock'),
            'total_batches' => WarehouseStock::count(),
            'lulus_stock' => (int) WarehouseStock::where('status', 'Lulus')->sum('quantity'),
        ];
    }

    /**
     * Generate sequential item code GDG-YYMMDD-XXX
     */
    public function generateItemCode(): string
    {
        $prefix = 'GDG-'.date('ymd').'-';
        $latest = WarehouseStock::where('item_code', 'like', "{$prefix}%")->orderBy('id', 'desc')->first();
        $nextNum = $latest ? str_pad(((int) substr($latest->item_code, -3)) + 1, 3, '0', STR_PAD_LEFT) : '001';

        return $prefix.$nextNum;
    }

    /**
     * Build base query with standard warehouse filters
     */
    protected function buildFilteredQuery(Request $request)
    {
        $query = WarehouseStock::with(['inspection', 'creator']);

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

        return $query;
    }
}
