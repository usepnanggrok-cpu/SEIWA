<?php

/**
 * File: app/Http/Requests/Warehouse/UpdateWarehouseStockRequest.php
 * Fungsi: Form Request update stok gudang
 * Deskripsi: Memvalidasi pembaruan kuantitas atau informasi lokasi stok gudang.
 */

namespace App\Http\Requests\Warehouse;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWarehouseStockRequest extends FormRequest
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
            'available_stock' => 'required|integer|min:0',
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
            'available_stock.required' => 'Jumlah stok tersedia wajib diisi.',
            'status.required' => 'Status stok wajib dipilih.',
            'location.required' => 'Lokasi rak/gudang wajib dipilih.',
            'entry_date.required' => 'Tanggal masuk wajib diisi.',
        ];
    }
}
