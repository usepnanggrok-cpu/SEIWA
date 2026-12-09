<?php

/**
 * File: app/Http/Requests/Inspection/StoreInspectionRequest.php
 * Fungsi: Form Request pembuatan inspeksi QC
 * Deskripsi: Melakukan validasi input form saat menambahkan data inspeksi QC vanbelt baru.
 */

namespace App\Http\Requests\Inspection;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreInspectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Section 2: Informasi Produksi
            'part_number' => 'required|string|max:100',
            'product_name' => 'required|string|max:255',
            'lot_number' => 'required|string|max:100',
            'customer' => 'nullable|string|max:100',
            'production_line' => 'required|string|max:100',
            'shift' => 'nullable|string|max:20',
            'production_date' => 'nullable|date',
            'quantity' => 'required|integer|min:1',

            // Section 3: Informasi QC
            'inspector_id' => 'required|exists:users,id',
            'inspection_date' => 'nullable|date',
            'deadline' => 'nullable|date',
            'priority' => 'required|in:Rendah,Sedang,Tinggi,Kritis',
            'status' => 'nullable|in:Masuk,Inspeksi,Pengujian,Review,Lulus,Ditolak',

            // Section 4: Hasil QC
            'progress' => 'nullable|integer|min:0|max:100',
            'ok_quantity' => 'nullable|integer|min:0',
            'ng_quantity' => 'nullable|integer|min:0',
            'defect' => 'nullable|string|max:255',
            'defect_type' => 'nullable|string|max:255',
            'reject_reason' => 'nullable|string',
            'reject_action' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'part_number.required' => 'Nomor part wajib diisi.',
            'product_name.required' => 'Nama produk wajib diisi.',
            'lot_number.required' => 'Nomor lot produksi wajib diisi.',
            'production_line.required' => 'Line produksi wajib dipilih.',
            'quantity.required' => 'Jumlah produksi wajib diisi.',
            'quantity.min' => 'Jumlah produksi minimal 1 pcs.',
            'inspector_id.required' => 'Inspector wajib ditentukan.',
            'priority.required' => 'Tingkat prioritas wajib dipilih.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $qty = (int) $this->input('quantity', 0);
            $okQty = (int) $this->input('ok_quantity', 0);
            $ngQty = (int) $this->input('ng_quantity', 0);

            if ($qty < 0 || $okQty < 0 || $ngQty < 0) {
                $validator->errors()->add('quantity', 'Nilai jumlah produksi, OK, atau Reject tidak boleh negatif.');
            }

            if (($okQty + $ngQty) > $qty) {
                $validator->errors()->add('ok_quantity', 'Jumlah OK dan Reject tidak boleh melebihi total produksi.');
            }

            if ($this->input('status') === 'Lulus' && ($okQty + $ngQty) < $qty) {
                $uninspected = $qty - ($okQty + $ngQty);
                $validator->errors()->add('status', "Status tidak dapat diubah menjadi Lulus karena belum semua stok diperiksa (masih tersisa {$uninspected} pcs belum diperiksa).");
            }

            if ($ngQty > 0) {
                $defect = $this->input('defect') ?: $this->input('defect_type');
                if (empty($defect)) {
                    $validator->errors()->add('defect', 'Jenis Cacat wajib diisi jika terdapat barang Reject.');
                    $validator->errors()->add('defect_type', 'Jenis Cacat wajib diisi jika terdapat barang Reject.');
                }
                if (empty($this->input('reject_reason'))) {
                    $validator->errors()->add('reject_reason', 'Alasan Reject wajib diisi jika terdapat barang Reject.');
                }
            }
        });
    }
}
