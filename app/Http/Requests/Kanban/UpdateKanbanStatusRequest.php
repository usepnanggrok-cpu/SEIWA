<?php

/**
 * File: app/Http/Requests/Kanban/UpdateKanbanStatusRequest.php
 * Fungsi: Form Request update status Kanban
 * Deskripsi: Memvalidasi request perubahan kolom alur Kanban board saat kartu digeser.
 */

namespace App\Http\Requests\Kanban;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKanbanStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'inspection_id' => 'required|exists:inspections,id',
            'status' => 'required|in:Masuk,Inspeksi,Pengujian,Review,Lulus,Ditolak',
        ];
    }

    public function messages(): array
    {
        return [
            'inspection_id.required' => 'ID Inspeksi wajib disertakan.',
            'inspection_id.exists' => 'Data inspeksi tidak ditemukan.',
            'status.required' => 'Status baru wajib ditentukan.',
            'status.in' => 'Status tidak valid.',
        ];
    }
}
