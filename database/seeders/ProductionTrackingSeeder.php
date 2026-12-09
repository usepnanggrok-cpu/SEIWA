<?php

/**
 * File: database/seeders/ProductionTrackingSeeder.php
 * Fungsi: Seeder data simulasi produksi
 * Deskripsi: Mengisi data dummy catatan produksi harian dan kartu inspeksi untuk visualisasi Kanban dan grafik.
 */

namespace Database\Seeders;

use App\Models\Inspection;
use App\Models\MasterDefect;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\ProductionRecord;
use App\Models\SystemSetting;
use App\Models\User;
use App\Services\StockSyncService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ProductionTrackingSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed System Settings
        SystemSetting::set('reject_rate_threshold', '3.0', 'Batas maksimal persentase reject harian (%)');

        // 2. Ensure Master Lines exist
        $linesData = [
            ['line_code' => 'L01', 'line_name' => 'Line 1', 'status' => 'active'],
            ['line_code' => 'L02', 'line_name' => 'Line 2', 'status' => 'active'],
            ['line_code' => 'L03', 'line_name' => 'Line 3', 'status' => 'active'],
            ['line_code' => 'L04', 'line_name' => 'Line 4', 'status' => 'active'],
            ['line_code' => 'L05', 'line_name' => 'Line 5', 'status' => 'active'],
        ];
        foreach ($linesData as $ld) {
            MasterLine::firstOrCreate(['line_name' => $ld['line_name']], $ld);
        }

        // 3. Ensure Master Parts exist
        $partsData = [
            ['part_number' => 'V-BELT-A45', 'product_name' => 'V-Belt A45', 'type' => 'Classical V-Belt', 'customer' => 'PT Honda Prospect Motor', 'status' => 'active'],
            ['part_number' => 'V-BELT-A70', 'product_name' => 'V-Belt A70', 'type' => 'Classical V-Belt', 'customer' => 'PT Yamaha Motor', 'status' => 'active'],
            ['part_number' => 'V-BELT-B80', 'product_name' => 'V-Belt B80', 'type' => 'Classical V-Belt', 'customer' => 'PT Toyota Astra Motor', 'status' => 'active'],
            ['part_number' => 'V-BELT-C100', 'product_name' => 'V-Belt C100', 'type' => 'Narrow V-Belt', 'customer' => 'PT Suzuki Indomobil', 'status' => 'active'],
            ['part_number' => 'V-BELT-D120', 'product_name' => 'V-Belt D120', 'type' => 'Raw Edge Cogged', 'customer' => 'PT Mitsubishi Motors', 'status' => 'active'],
        ];
        foreach ($partsData as $pd) {
            MasterPart::firstOrCreate(['part_number' => $pd['part_number']], $pd);
        }

        // 4. Ensure Master Defects exist
        $defectsData = [
            ['defect_code' => 'DEF-01', 'defect_name' => 'Retak', 'category' => 'Material', 'status' => 'active'],
            ['defect_code' => 'DEF-03', 'defect_name' => 'Aus', 'category' => 'Fisik', 'status' => 'active'],
            ['defect_code' => 'DEF-02', 'defect_name' => 'Dimensi', 'category' => 'Dimensi', 'status' => 'active'],
            ['defect_code' => 'DEF-04', 'defect_name' => 'Visual', 'category' => 'Visual', 'status' => 'active'],
            ['defect_code' => 'DEF-05', 'defect_name' => 'Material', 'category' => 'Material', 'status' => 'active'],
        ];
        foreach ($defectsData as $df) {
            MasterDefect::firstOrCreate(['defect_code' => $df['defect_code']], $df);
        }

        $admin = User::where('role', 'admin')->first() ?? User::first();
        $inspector = User::where('role', 'user')->first() ?? $admin;

        // 5. Seed historical data matching the screenshot (20 Sep to 26 Sep 2026)
        $schedule = [
            [
                'date' => '2026-09-20',
                'items' => [
                    ['part' => 'V-BELT-A45', 'name' => 'V-Belt A45', 'line' => 'Line 1', 'lot' => 'L260920-01', 'prod' => 4000, 'ok' => 3800, 'ng' => 120, 'defect' => 'Retak'],
                    ['part' => 'V-BELT-A70', 'name' => 'V-Belt A70', 'line' => 'Line 2', 'lot' => 'L260920-02', 'prod' => 3000, 'ok' => 2900, 'ng' => 60, 'defect' => 'Aus'],
                    ['part' => 'V-BELT-B80', 'name' => 'V-Belt B80', 'line' => 'Line 3', 'lot' => 'L260920-03', 'prod' => 3000, 'ok' => 2800, 'ng' => 120, 'defect' => 'Dimensi'],
                ],
            ],
            [
                'date' => '2026-09-21',
                'items' => [
                    ['part' => 'V-BELT-A45', 'name' => 'V-Belt A45', 'line' => 'Line 1', 'lot' => 'L260921-01', 'prod' => 5000, 'ok' => 4800, 'ng' => 150, 'defect' => 'Retak'],
                    ['part' => 'V-BELT-B80', 'name' => 'V-Belt B80', 'line' => 'Line 2', 'lot' => 'L260921-02', 'prod' => 4000, 'ok' => 3850, 'ng' => 100, 'defect' => 'Visual'],
                    ['part' => 'V-BELT-C100', 'name' => 'V-Belt C100', 'line' => 'Line 4', 'lot' => 'L260921-03', 'prod' => 3000, 'ok' => 2850, 'ng' => 100, 'defect' => 'Material'],
                ],
            ],
            [
                'date' => '2026-09-22',
                'items' => [
                    ['part' => 'V-BELT-A70', 'name' => 'V-Belt A70', 'line' => 'Line 2', 'lot' => 'L260922-01', 'prod' => 4500, 'ok' => 4350, 'ng' => 100, 'defect' => 'Aus'],
                    ['part' => 'V-BELT-C100', 'name' => 'V-Belt C100', 'line' => 'Line 3', 'lot' => 'L260922-02', 'prod' => 3500, 'ok' => 3380, 'ng' => 90, 'defect' => 'Dimensi'],
                    ['part' => 'V-BELT-D120', 'name' => 'V-Belt D120', 'line' => 'Line 5', 'lot' => 'L260922-03', 'prod' => 4000, 'ok' => 3850, 'ng' => 110, 'defect' => 'Retak'],
                ],
            ],
            [
                'date' => '2026-09-23',
                'items' => [
                    ['part' => 'V-BELT-A45', 'name' => 'V-Belt A45', 'line' => 'Line 1', 'lot' => 'L260923-01', 'prod' => 4500, 'ok' => 4380, 'ng' => 90, 'defect' => 'Visual'],
                    ['part' => 'V-BELT-B80', 'name' => 'V-Belt B80', 'line' => 'Line 2', 'lot' => 'L260923-02', 'prod' => 4000, 'ok' => 3900, 'ng' => 70, 'defect' => 'Aus'],
                    ['part' => 'V-BELT-C100', 'name' => 'V-Belt C100', 'line' => 'Line 4', 'lot' => 'L260923-03', 'prod' => 4500, 'ok' => 4350, 'ng' => 120, 'defect' => 'Retak'],
                ],
            ],
            [
                'date' => '2026-09-24',
                'items' => [
                    ['part' => 'V-BELT-A70', 'name' => 'V-Belt A70', 'line' => 'Line 3', 'lot' => 'L260924-01', 'prod' => 4500, 'ok' => 4400, 'ng' => 80, 'defect' => 'Material'],
                    ['part' => 'V-BELT-B80', 'name' => 'V-Belt B80', 'line' => 'Line 1', 'lot' => 'L260924-02', 'prod' => 4500, 'ok' => 4380, 'ng' => 90, 'defect' => 'Dimensi'],
                    ['part' => 'V-BELT-D120', 'name' => 'V-Belt D120', 'line' => 'Line 5', 'lot' => 'L260924-03', 'prod' => 4500, 'ok' => 4370, 'ng' => 100, 'defect' => 'Aus'],
                ],
            ],
            [
                'date' => '2026-09-25',
                'items' => [
                    ['part' => 'V-BELT-A45', 'name' => 'V-Belt A45', 'line' => 'Line 1', 'lot' => 'L260925-01', 'prod' => 5000, 'ok' => 4900, 'ng' => 70, 'defect' => 'Retak'],
                    ['part' => 'V-BELT-A70', 'name' => 'V-Belt A70', 'line' => 'Line 2', 'lot' => 'L260925-02', 'prod' => 4500, 'ok' => 4410, 'ng' => 60, 'defect' => 'Visual'],
                    ['part' => 'V-BELT-C100', 'name' => 'V-Belt C100', 'line' => 'Line 4', 'lot' => 'L260925-03', 'prod' => 5000, 'ok' => 4880, 'ng' => 80, 'defect' => 'Dimensi'],
                ],
            ],
            [
                // 26 Sep 2026
                'date' => '2026-09-26',
                'items' => [
                    ['part' => 'V-BELT-A45', 'name' => 'V-Belt A45', 'line' => 'Line 1', 'shift' => 'Shift 1', 'lot' => 'L260926-01', 'prod' => 3000, 'ok' => 2870, 'ng' => 80, 'defect' => 'Retak'],
                    ['part' => 'V-BELT-A70', 'name' => 'V-Belt A70', 'line' => 'Line 2', 'shift' => 'Shift 2', 'lot' => 'L260926-02', 'prod' => 2500, 'ok' => 2400, 'ng' => 50, 'defect' => 'Aus'],
                    ['part' => 'V-BELT-B80', 'name' => 'V-Belt B80', 'line' => 'Line 3', 'shift' => 'Shift 1', 'lot' => 'L260926-03', 'prod' => 2000, 'ok' => 1900, 'ng' => 50, 'defect' => 'Dimensi'],
                    ['part' => 'V-BELT-C100', 'name' => 'V-Belt C100', 'line' => 'Line 4', 'shift' => 'Shift 2', 'lot' => 'L260926-04', 'prod' => 2800, 'ok' => 2620, 'ng' => 80, 'defect' => 'Visual'],
                    ['part' => 'V-BELT-D120', 'name' => 'V-Belt D120', 'line' => 'Line 5', 'shift' => 'Shift 3', 'lot' => 'L260926-05', 'prod' => 2700, 'ok' => 2360, 'ng' => 90, 'defect' => 'Material'],
                    ['part' => 'V-BELT-A45', 'name' => 'V-Belt A45', 'line' => 'Line 1', 'shift' => 'Shift 3', 'lot' => 'L260926-06', 'prod' => 2000, 'ok' => 1950, 'ng' => 50, 'defect' => 'Retak'],
                ],
            ],
            [
                // Kemarin: 07 Oktober 2026
                'date' => '2026-10-07',
                'items' => [
                    ['part' => 'V-BELT-A45', 'name' => 'V-Belt A45', 'line' => 'Line 1', 'shift' => 'Shift 1', 'lot' => 'L261007-01', 'prod' => 3500, 'ok' => 3420, 'ng' => 60, 'defect' => 'Retak'],
                    ['part' => 'V-BELT-A70', 'name' => 'V-Belt A70', 'line' => 'Line 2', 'shift' => 'Shift 1', 'lot' => 'L261007-02', 'prod' => 3000, 'ok' => 2920, 'ng' => 50, 'defect' => 'Aus'],
                    ['part' => 'V-BELT-B80', 'name' => 'V-Belt B80', 'line' => 'Line 3', 'shift' => 'Shift 2', 'lot' => 'L261007-03', 'prod' => 3000, 'ok' => 2910, 'ng' => 60, 'defect' => 'Dimensi'],
                ],
            ],
            [
                // Hari Ini: 08 Oktober 2026
                'date' => '2026-10-08',
                'items' => [
                    ['part' => 'V-BELT-A45', 'name' => 'V-Belt A45', 'line' => 'Line 1', 'shift' => 'Shift 1', 'lot' => 'L261008-01', 'prod' => 4000, 'ok' => 3890, 'ng' => 70, 'defect' => 'Retak'],
                    ['part' => 'V-BELT-A70', 'name' => 'V-Belt A70', 'line' => 'Line 2', 'shift' => 'Shift 1', 'lot' => 'L261008-02', 'prod' => 3000, 'ok' => 2930, 'ng' => 50, 'defect' => 'Aus'],
                    ['part' => 'V-BELT-B80', 'name' => 'V-Belt B80', 'line' => 'Line 3', 'shift' => 'Shift 2', 'lot' => 'L261008-03', 'prod' => 3000, 'ok' => 2880, 'ng' => 80, 'defect' => 'Dimensi'],
                ],
            ],
        ];

        $insCounter = 100;
        foreach ($schedule as $day) {
            $pDate = $day['date'];
            foreach ($day['items'] as $item) {
                $insCounter++;
                $part = MasterPart::where('part_number', $item['part'])->first();
                $line = MasterLine::where('line_name', $item['line'])->first();

                $shiftVal = $item['shift'] ?? 'Shift 1';

                // 1. Create or update Production Record
                $prodRecord = ProductionRecord::updateOrCreate(
                    [
                        'production_date' => $pDate,
                        'part_number' => $item['part'],
                        'production_line' => $item['line'],
                        'lot_number' => $item['lot'],
                    ],
                    [
                        'part_id' => $part?->id,
                        'product_name' => $item['name'],
                        'line_id' => $line?->id,
                        'shift' => $shiftVal,
                        'quantity' => $item['prod'],
                        'notes' => 'Produksi harian '.strtolower($shiftVal),
                        'created_by' => $admin?->id,
                    ]
                );

                // 2. Create or update corresponding Inspection
                $insCode = 'INS-'.Carbon::parse($pDate)->format('ymd').'-'.sprintf('%03d', $insCounter % 1000);
                $inspectedTotal = $item['ok'] + $item['ng'];
                $status = ($inspectedTotal >= $item['prod']) ? 'Lulus' : 'Inspeksi';

                $inspection = Inspection::updateOrCreate(
                    ['lot_number' => $item['lot']],
                    [
                        'production_record_id' => $prodRecord->id,
                        'inspection_code' => $insCode,
                        'part_number' => $item['part'],
                        'product_name' => $item['name'],
                        'type_model' => $item['part'].' Standard',
                        'customer' => $part?->customer ?? 'PT Seiwa Indonesia',
                        'production_date' => $pDate,
                        'production_line' => $item['line'],
                        'shift' => $shiftVal,
                        'quantity' => $item['prod'],
                        'inspector_id' => $inspector?->id,
                        'inspection_date' => $pDate,
                        'deadline' => Carbon::parse($pDate)->addDays(2),
                        'priority' => 'Sedang',
                        'status' => $status,
                        'progress' => (int) round(($inspectedTotal / $item['prod']) * 100),
                        'ok_quantity' => $item['ok'],
                        'ng_quantity' => $item['ng'],
                        'defect' => $item['defect'],
                        'reject_reason' => 'Defect '.$item['defect'].' melebihi batas toleransi visual & dimensi',
                        'reject_action' => 'DIBUANG',
                        'verification_status' => 'approved',
                        'verified_by' => $admin?->id,
                        'verified_at' => Carbon::parse($pDate)->setTime(16, 0),
                        'created_by' => $admin?->id,
                    ]
                );

                // 3. Sync Discarded Stock and Warehouse Stock
                StockSyncService::syncDiscardedStock($inspection);
                StockSyncService::syncWarehouseStock($inspection);
            }
        }

        // Also connect existing unlinked inspections to production records if any
        $unlinkedInspections = Inspection::whereNull('production_record_id')->get();
        foreach ($unlinkedInspections as $insp) {
            $part = MasterPart::where('part_number', $insp->part_number)->first();
            $line = MasterLine::where('line_name', $insp->production_line)->first();
            $pDate = $insp->production_date ?? $insp->inspection_date ?? now()->toDateString();

            $pRec = ProductionRecord::firstOrCreate(
                [
                    'production_date' => $pDate,
                    'part_number' => $insp->part_number,
                    'production_line' => $insp->production_line,
                    'lot_number' => $insp->lot_number,
                ],
                [
                    'part_id' => $part?->id,
                    'product_name' => $insp->product_name,
                    'line_id' => $line?->id,
                    'quantity' => $insp->quantity,
                    'notes' => 'Auto-generated from existing inspection',
                    'created_by' => $insp->created_by,
                ]
            );

            $insp->update(['production_record_id' => $pRec->id]);
        }
    }
}
