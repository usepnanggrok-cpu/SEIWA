<?php

/**
 * File: app/Http/Requests/Warehouse/StoreWarehouseStockRequest.php
 * Fungsi: Form Request penambahan stok gudang
 * Deskripsi: Memvalidasi data masuk stok gudang produk vanbelt yang telah lulus QC.
 */

namespace App\Http\Requests\Warehouse;

use Illuminate\Foundation\Http\FormRequest;

class StoreWarehouseStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'part_number' => 'required|string|max:100',
            'product_name' => 'required|string|max:255',
            'lot_number' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'available_stock' => 'nullable|integer|min:0',
            'status' => 'required|in:Lulus,Reject,Karantina,Dipindahkan,Keluar',
            'location' => 'required|string|max:100',
            'entry_date' => 'required|date',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'part_number.required' => 'Nomor part wajib diisi.',
            'product_name.required' => 'Nama produk wajib diisi.',
            'lot_number.required' => 'Nomor lot wajib diisi.',
            'quantity.required' => 'Jumlah stok wajib diisi.',
            'quantity.min' => 'Jumlah stok minimal 1.',
            'status.required' => 'Status stok wajib dipilih.',
            'location.required' => 'Lokasi rak/gudang wajib dipilih.',
            'entry_date.required' => 'Tanggal masuk wajib diisi.',
        ];
    }
}
