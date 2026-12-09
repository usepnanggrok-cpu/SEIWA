<?php

/**
 * File: app/Services/InspectionService.php
 * Fungsi: Service alur kerja inspeksi QC
 * Deskripsi: Menjalankan proses pembuatan inspeksi, sinkronisasi kuantitas OK/NG, serta validasi status alur kerja.
 */

namespace App\Services;

use App\Models\Inspection;
use App\Models\InspectionPhoto;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\ProductionRecord;
use Illuminate\Support\Facades\File;

class InspectionService
{
    /**
     * Generate unique inspection code INS-YYMMDD-XXX
     */
    public function generateInspectionCode(): string
    {
        $prefix = 'INS-'.date('ymd').'-';
        $latest = Inspection::where('inspection_code', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        $nextNum = $latest ? str_pad(((int) substr($latest->inspection_code, -3)) + 1, 3, '0', STR_PAD_LEFT) : '001';

        return $prefix.$nextNum;
    }

    /**
     * Link or create production record for the inspection
     */
    public function getOrCreateProductionRecord(array $validated, ?int $userId = null): ProductionRecord
    {
        $part = MasterPart::where('part_number', $validated['part_number'])->first();
        $line = MasterLine::where('line_name', $validated['production_line'])->first();
        $pDate = $validated['production_date'] ?? $validated['inspection_date'] ?? now()->toDateString();
        $qty = (int) ($validated['quantity'] ?? 0);

        return ProductionRecord::firstOrCreate(
            [
                'production_date' => $pDate,
                'part_number' => $validated['part_number'],
                'production_line' => $validated['production_line'],
                'lot_number' => $validated['lot_number'],
            ],
            [
                'part_id' => $part?->id,
                'product_name' => $validated['product_name'],
                'line_id' => $line?->id,
                'quantity' => $qty,
                'notes' => 'Otomatis dibuat saat input inspeksi',
                'created_by' => $userId,
            ]
        );
    }

    /**
     * Handle photo file uploads for an inspection
     */
    public function handlePhotosUpload($files, Inspection $inspection, string $photoType = 'hasil', ?int $userId = null): void
    {
        if (! is_array($files)) {
            $files = [$files];
        }

        $destPath = public_path('storage/inspections/'.$inspection->id);
        if (! File::isDirectory($destPath)) {
            File::makeDirectory($destPath, 0755, true, true);
        }

        foreach ($files as $file) {
            if (! $file->isValid()) {
                continue;
            }

            $origName = $file->getClientOriginalName();
            $ext = $file->getClientOriginalExtension();
            $fileName = time().'_'.uniqid().'.'.$ext;
            $file->move($destPath, $fileName);

            $storedPath = 'storage/inspections/'.$inspection->id.'/'.$fileName;

            InspectionPhoto::create([
                'inspection_id' => $inspection->id,
                'file_path' => $storedPath,
                'file_name' => $origName,
                'file_size' => @filesize($destPath.'/'.$fileName) ?: 0,
                'mime_type' => $file->getClientMimeType() ?: 'image/jpeg',
                'photo_type' => $photoType,
                'uploaded_by' => $userId,
            ]);
        }
    }
}
