<?php

/**
 * File: tests/Feature/TrackingVBeltTest.php
 * Fungsi: Feature test tracking produksi vanbelt
 * Deskripsi: Menguji perhitungan produksi, komparasi performa antar-periode, dan ekspor data tracking.
 */

namespace Tests\Feature;

use App\Models\Inspection;
use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\ProductionRecord;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TrackingVBeltTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;

    protected User $user;

    protected MasterPart $part;

    protected MasterLine $line;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::firstOrCreate(
            ['email' => 'admin_test@seiwa.co.id'],
            ['name' => 'Admin Test', 'password' => bcrypt('password'), 'role' => 'admin', 'status' => 'active']
        );

        $this->user = User::firstOrCreate(
            ['email' => 'user_test@seiwa.co.id'],
            ['name' => 'Inspector Test', 'password' => bcrypt('password'), 'role' => 'user', 'status' => 'active']
        );

        $this->part = MasterPart::firstOrCreate(
            ['part_number' => 'V-BELT-A45'],
            ['product_name' => 'V-Belt A45', 'status' => 'active']
        );

        $this->line = MasterLine::firstOrCreate(
            ['line_name' => 'Line 1'],
            ['line_code' => 'L01', 'status' => 'active']
        );
    }

    public function test_guest_is_redirected_to_login_when_accessing_tracking(): void
    {
        $response = $this->get('/tracking');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_tracking_page_with_kpi_and_data(): void
    {
        $response = $this->actingAs($this->admin)->get('/tracking');
        $response->assertStatus(200);
        $response->assertSee('Tracking V-Belt');
        $response->assertSee('Total Produksi');
        $response->assertSee('Sudah Diperiksa');
        $response->assertSee('Lulus (OK)');
        $response->assertSee('Reject (NG)');
        $response->assertSee('Belum Diperiksa');
        $response->assertSee('Pass Rate');
        $response->assertSee('Reject Rate');
    }

    public function test_tracking_kpi_calculated_correctly_from_database(): void
    {
        $testDate = '2026-10-01';

        $prod = ProductionRecord::create([
            'production_date' => $testDate,
            'part_id' => $this->part->id,
            'part_number' => $this->part->part_number,
            'product_name' => $this->part->product_name,
            'line_id' => $this->line->id,
            'production_line' => $this->line->line_name,
            'lot_number' => 'LOT-TEST-CALC-01',
            'quantity' => 10000,
            'created_by' => $this->admin->id,
        ]);

        $insp = Inspection::create([
            'production_record_id' => $prod->id,
            'inspection_code' => 'INS-TEST-CALC-01',
            'part_number' => $this->part->part_number,
            'product_name' => $this->part->product_name,
            'lot_number' => 'LOT-TEST-CALC-01',
            'production_date' => $testDate,
            'production_line' => $this->line->line_name,
            'quantity' => 10000,
            'ok_quantity' => 9250,
            'ng_quantity' => 250,
            'defect' => 'Retak',
            'reject_reason' => 'Retak pada tepi sabuk',
            'reject_action' => 'DIBUANG',
            'status' => 'Lulus',
            'inspector_id' => $this->user->id,
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get("/tracking?period=custom&start_date={$testDate}&end_date={$testDate}");
        $response->assertStatus(200);
        $response->assertSee('10.000');
        $response->assertSee('9.500');
        $response->assertSee('9.250');
        $response->assertSee('250');
        $response->assertSee('500');
        $response->assertSee('92,50%');
        $response->assertSee('2,50%');
    }

    public function test_store_production_record_validation(): void
    {
        // 1. Negative quantity validation
        $response = $this->actingAs($this->admin)->post('/tracking/production', [
            'production_date' => '2026-10-02',
            'part_number' => $this->part->part_number,
            'production_line' => $this->line->line_name,
            'lot_number' => 'LOT-VAL-NEG',
            'quantity' => -50,
        ]);
        $response->assertSessionHasErrors('quantity');

        // 2. Valid production record creation
        $responseValid = $this->actingAs($this->admin)->post('/tracking/production', [
            'production_date' => '2026-10-02',
            'part_number' => $this->part->part_number,
            'production_line' => $this->line->line_name,
            'lot_number' => 'LOT-VAL-POS',
            'quantity' => 5000,
            'notes' => 'Catatan batch shift 1',
        ]);
        $responseValid->assertRedirect('/tracking');
        $this->assertDatabaseHas('production_records', [
            'lot_number' => 'LOT-VAL-POS',
            'quantity' => 5000,
        ]);
    }

    public function test_api_data_endpoint_returns_json_and_charts(): void
    {
        $response = $this->actingAs($this->admin)->getJson('/tracking/data?period=7days');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'kpi' => [
                'total_production',
                'total_inspected',
                'total_ok',
                'total_ng',
                'uninspected',
                'pass_rate',
                'reject_rate',
            ],
            'trend_chart' => ['labels', 'production', 'ok', 'ng', 'uninspected'],
            'donut_chart' => ['labels', 'data'],
            'line_chart' => ['labels', 'data'],
            'defect_chart' => ['labels', 'data'],
            'timestamp',
        ]);
    }

    public function test_reject_details_endpoint_returns_modal_data(): void
    {
        $response = $this->actingAs($this->admin)->getJson('/tracking/reject-details');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'count',
            'total_reject',
            'items' => [
                '*' => [
                    'id',
                    'inspection_code',
                    'part_number',
                    'lot_number',
                    'ng_quantity',
                    'defect',
                    'reject_action',
                ],
            ],
        ]);
    }

    public function test_export_endpoints_csv_and_pdf(): void
    {
        $csvResponse = $this->actingAs($this->admin)->get('/tracking/export-csv');
        $csvResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', $csvResponse->headers->get('content-type'));

        $pdfResponse = $this->actingAs($this->admin)->get('/tracking/export-pdf');
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', $pdfResponse->headers->get('content-type'));
    }

    public function test_system_settings_reject_rate_threshold_update(): void
    {
        $response = $this->actingAs($this->admin)->put('/settings/system', [
            'reject_rate_threshold' => 4.5,
        ]);
        $response->assertRedirect('/settings');
        $this->assertEquals('4.5', SystemSetting::get('reject_rate_threshold'));
    }

    public function test_tracking_comparison_supports_daily_weekly_and_monthly_modes(): void
    {
        $response = $this->actingAs($this->admin)->get('/tracking');
        $response->assertStatus(200);
        $response->assertSee('Hari Ini vs Kemarin');
        $response->assertSee('Minggu Ini vs Minggu Kemarin');
        $response->assertSee('Bulan Ini vs Bulan Kemarin');
        $response->assertSee('Perbandingan Produksi');

        $responseWeekly = $this->actingAs($this->admin)->get('/tracking?compare_mode=weekly');
        $responseWeekly->assertStatus(200);
        $responseWeekly->assertSee('Perbandingan Produksi: Minggu Ini vs Minggu Kemarin');

        $responseMonthly = $this->actingAs($this->admin)->get('/tracking?compare_mode=monthly');
        $responseMonthly->assertStatus(200);
        $responseMonthly->assertSee('Perbandingan Produksi: Bulan Ini vs Bulan Kemarin');
    }

    public function test_sidebar_displays_data_inspeksi_menu(): void
    {
        $response = $this->actingAs($this->admin)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Data Inspeksi');
    }
}
