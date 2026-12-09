<?php

/**
 * File: database/seeders/MasterDataSeeder.php
 * Fungsi: Seeder data referensi master
 * Deskripsi: Mengisi tabel master part V-Belt, lini produksi, jenis defect, dan lokasi rak gudang.
 */

namespace Database\Seeders;

use App\Models\Inspection;
use App\Models\MasterDefect;
use App\Models\MasterLine;
use App\Models\MasterLocation;
use App\Models\MasterPart;
use App\Services\StockSyncService;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Master Parts (with type and photo for V-Belt template system)
        $parts = [
            [
                'part_number' => 'V-BELT-A45',
                'product_name' => 'V-Belt A45 High Power',
                'type' => 'A-45',
                'photo' => 'images/vbelts/vbelt_a45.svg',
                'specification' => 'JIS K 6323 Standard, Cord Polyester, High Tensile',
                'customer' => 'PT. Graha Teknik',
            ],
            [
                'part_number' => 'V-BELT-A70',
                'product_name' => 'V-Belt A70 Industrial',
                'type' => 'A-70',
                'photo' => 'images/vbelts/vbelt_a70.svg',
                'specification' => 'Heat & Oil Resistant, Multi-Rib, Antistatic',
                'customer' => 'PT. Astra Daihatsu Motor',
            ],
            [
                'part_number' => 'V-BELT-B80',
                'product_name' => 'V-Belt B80 Heavy Duty',
                'type' => 'B-80',
                'photo' => 'images/vbelts/vbelt_b80.svg',
                'specification' => 'Double Cogged, Neoprene Rubber Compound',
                'customer' => 'PT. Toyota Motor Manufacturing',
            ],
            [
                'part_number' => 'V-BELT-C100',
                'product_name' => 'V-Belt C100 Raw Edge Cogged',
                'type' => 'C-100',
                'photo' => 'images/vbelts/vbelt_c100.svg',
                'specification' => 'High Torque Transmission, Aramid Cord',
                'customer' => 'PT. Yamaha Indonesia Motor',
            ],
            [
                'part_number' => 'V-BELT-D120',
                'product_name' => 'V-Belt D120 Agricultural Spec',
                'type' => 'D-120',
                'photo' => 'images/vbelts/vbelt_d120.svg',
                'specification' => 'Reinforced Fabric Cover, Weather Resistant',
                'customer' => 'PT. Kubota Indonesia',
            ],
        ];

        foreach ($parts as $p) {
            MasterPart::updateOrCreate(['part_number' => $p['part_number']], $p);
        }

        // 2. Master Lines
        $lines = [
            ['line_code' => 'LN-01', 'line_name' => 'Line 1'],
            ['line_code' => 'LN-02', 'line_name' => 'Line 2'],
            ['line_code' => 'LN-03', 'line_name' => 'Line 3'],
            ['line_code' => 'LN-04', 'line_name' => 'Line 4'],
        ];

        foreach ($lines as $l) {
            MasterLine::firstOrCreate(['line_code' => $l['line_code']], $l);
        }

        // 3. Master Defects
        $defects = [
            ['defect_code' => 'DEF-01', 'defect_name' => 'Retak', 'category' => 'Visual / Permukaan'],
            ['defect_code' => 'DEF-02', 'defect_name' => 'Dimensi Tidak Sesuai', 'category' => 'Dimensi'],
            ['defect_code' => 'DEF-03', 'defect_name' => 'Aus', 'category' => 'Fisik'],
            ['defect_code' => 'DEF-04', 'defect_name' => 'Visual Defect', 'category' => 'Visual'],
            ['defect_code' => 'DEF-05', 'defect_name' => 'Material', 'category' => 'Komposisi'],
            ['defect_code' => 'DEF-06', 'defect_name' => 'Cord Lepas', 'category' => 'Struktur'],
            ['defect_code' => 'DEF-07', 'defect_name' => 'Permukaan Tidak Rata', 'category' => 'Visual'],
        ];

        foreach ($defects as $d) {
            MasterDefect::firstOrCreate(['defect_code' => $d['defect_code']], $d);
        }

        // 4. Master Locations
        $locations = [
            ['location_code' => 'LOC-G01', 'location_name' => 'Gudang Utama'],
            ['location_code' => 'LOC-L01', 'location_name' => 'Line 1'],
            ['location_code' => 'LOC-L02', 'location_name' => 'Line 2'],
            ['location_code' => 'LOC-L03', 'location_name' => 'Line 3'],
            ['location_code' => 'LOC-L04', 'location_name' => 'Line 4'],
            ['location_code' => 'LOC-Q01', 'location_name' => 'Area Karantina'],
        ];

        foreach ($locations as $loc) {
            MasterLocation::firstOrCreate(['location_code' => $loc['location_code']], $loc);
        }

        // 5. Sync existing inspections to Warehouse & Discarded Stocks
        $inspections = Inspection::all();
        foreach ($inspections as $ins) {
            if ($ins->ng_quantity > 0) {
                if (empty($ins->reject_action)) {
                    $ins->reject_action = 'DIBUANG';
                }
                if (empty($ins->reject_reason)) {
                    $ins->reject_reason = 'Tidak memenuhi standar kualitas toleransi V-Belt.';
                }
                if (empty($ins->defect)) {
                    $ins->defect = 'Retak';
                }
                $ins->saveQuietly();
                StockSyncService::syncDiscardedStock($ins);
            }

            if ($ins->status === 'Lulus') {
                StockSyncService::syncWarehouseStock($ins);
            }
        }
    }
}
