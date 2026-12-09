<?php

/**
 * File: tests/Feature/QcFeatureTest.php
 * Fungsi: Feature test alur Quality Control
 * Deskripsi: Menguji siklus hidup inspeksi QC, perubahan status kartu Kanban, dan validasi persentase OK/NG.
 */

namespace Tests\Feature;

use App\Models\DiscardedStock;
use App\Models\Inspection;
use App\Models\User;
use App\Models\WarehouseStock;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class QcFeatureTest extends TestCase
{
    use DatabaseTransactions;

    protected User $admin;

    protected User $inspector;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->inspector = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
        ]);
    }

    public function test_ok_plus_ng_quantity_cannot_exceed_total_quantity(): void
    {
        $payload = [
            'inspection_number' => 'INS-ERR-001',
            'inspection_date' => now()->toDateString(),
            'part_number' => 'VB-TEST-01',
            'product_name' => 'Vanbelt Test Error',
            'lot_number' => 'LOT-001',
            'quantity' => 100,
            'ok_quantity' => 80,
            'ng_quantity' => 30, // 80 + 30 = 110 > 100
            'production_line' => 'Line 1 - Main',
            'inspector_id' => $this->inspector->id,
            'priority' => 'Sedang',
            'status' => 'Inspeksi',
            'defect_type' => 'Crack',
            'reject_reason' => 'Permukaan retak',
            'reject_action' => 'DIBUANG',
        ];

        $response = $this->actingAs($this->inspector)->post(route('inspections.store'), $payload);
        $response->assertSessionHasErrors(['ok_quantity']);
    }

    public function test_reject_requires_defect_reason_and_action_dibuang(): void
    {
        $payload = [
            'inspection_number' => 'INS-ERR-002',
            'inspection_date' => now()->toDateString(),
            'part_number' => 'VB-TEST-02',
            'product_name' => 'Vanbelt Test Error 2',
            'lot_number' => 'LOT-002',
            'quantity' => 100,
            'ok_quantity' => 90,
            'ng_quantity' => 10,
            'production_line' => 'Line 1 - Main',
            'inspector_id' => $this->inspector->id,
            'priority' => 'Sedang',
            'status' => 'Inspeksi',
            // Missing defect_type and reject_reason
        ];

        $response = $this->actingAs($this->inspector)->post(route('inspections.store'), $payload);
        $response->assertSessionHasErrors(['defect_type', 'reject_reason']);
    }

    public function test_inspection_with_reject_auto_syncs_to_discarded_stocks(): void
    {
        $payload = [
            'inspection_number' => 'INS-SYNC-001',
            'inspection_date' => now()->toDateString(),
            'part_number' => 'VB-SYNC-01',
            'product_name' => 'Vanbelt Sync Test',
            'lot_number' => 'LOT-SYNC-001',
            'quantity' => 50,
            'ok_quantity' => 45,
            'ng_quantity' => 5,
            'production_line' => 'Line 1 - Main',
            'inspector_id' => $this->inspector->id,
            'priority' => 'Sedang',
            'status' => 'Inspeksi',
            'defect_type' => 'Crack',
            'reject_reason' => 'Retak pada sisi dalam',
            'reject_action' => 'DIBUANG',
        ];

        $response = $this->actingAs($this->inspector)->post(route('inspections.store'), $payload);
        $response->assertSessionHasNoErrors();

        $inspection = Inspection::where('part_number', 'VB-SYNC-01')->first();
        $this->assertNotNull($inspection);

        $discarded = DiscardedStock::where('inspection_id', $inspection->id)->first();
        $this->assertNotNull($discarded);
        $this->assertEquals(5, $discarded->quantity);
        $this->assertEquals('DIBUANG', $discarded->action);
        $this->assertEquals('Crack', $discarded->defect_type);
        $this->assertEquals('Retak pada sisi dalam', $discarded->reason);

        // Update NG quantity from 5 to 8
        $updatePayload = array_merge($payload, [
            'ng_quantity' => 8,
            'ok_quantity' => 42,
        ]);

        $updateResponse = $this->actingAs($this->inspector)->put(route('inspections.update', $inspection->id), $updatePayload);
        $updateResponse->assertSessionHasNoErrors();

        $discarded->refresh();
        $this->assertEquals(8, $discarded->quantity);
    }

    public function test_passed_inspection_auto_syncs_to_warehouse_stocks(): void
    {
        $payload = [
            'inspection_number' => 'INS-WH-001',
            'inspection_date' => now()->toDateString(),
            'part_number' => 'VB-WH-01',
            'product_name' => 'Vanbelt Warehouse Test',
            'lot_number' => 'LOT-WH-001',
            'quantity' => 100,
            'ok_quantity' => 100,
            'ng_quantity' => 0,
            'production_line' => 'Line 1 - Main',
            'inspector_id' => $this->inspector->id,
            'priority' => 'Sedang',
            'status' => 'Lulus',
        ];

        $response = $this->actingAs($this->inspector)->post(route('inspections.store'), $payload);
        $response->assertSessionHasNoErrors();

        $inspection = Inspection::where('part_number', 'VB-WH-01')->first();
        $this->assertNotNull($inspection);

        $warehouse = WarehouseStock::where('inspection_id', $inspection->id)->first();
        $this->assertNotNull($warehouse);
        $this->assertEquals(100, $warehouse->quantity);
        $this->assertEquals(100, $warehouse->available_stock);
        $this->assertEquals('Lulus', $warehouse->status);
    }

    public function test_admin_can_verify_inspection(): void
    {
        $inspection = Inspection::create([
            'inspection_number' => 'INS-VER-001',
            'inspection_code' => 'INS-VER-001',
            'part_number' => 'VB-VER-01',
            'product_name' => 'Vanbelt Verify Test',
            'lot_number' => 'LOT-VER-001',
            'quantity' => 50,
            'ok_quantity' => 50,
            'ng_quantity' => 0,
            'production_line' => 'Line 1 - Main',
            'inspector_id' => $this->inspector->id,
            'priority' => 'Sedang',
            'status' => 'Lulus',
            'verification_status' => 'pending',
        ]);

        // Regular user cannot verify (admin route/middleware)
        $userResponse = $this->actingAs($this->inspector)->post(route('inspections.verify', $inspection->id), [
            'verification_status' => 'approved',
        ]);
        $userResponse->assertStatus(403);

        // Admin can verify
        $adminResponse = $this->actingAs($this->admin)->post(route('inspections.verify', $inspection->id), [
            'verification_status' => 'approved',
        ]);
        $adminResponse->assertSessionHas('success');

        $inspection->refresh();
        $this->assertEquals('approved', $inspection->verification_status);
        $this->assertEquals($this->admin->id, $inspection->verified_by);
        $this->assertNotNull($inspection->verified_at);

        // Admin rejects without reason should fail validation
        $failReject = $this->actingAs($this->admin)->post(route('inspections.verify', $inspection->id), [
            'verification_status' => 'rejected',
        ]);
        $failReject->assertSessionHasErrors(['verification_notes']);

        // Admin rejects with reason succeeds and saves verification_notes
        $successReject = $this->actingAs($this->admin)->post(route('inspections.verify', $inspection->id), [
            'verification_status' => 'rejected',
            'verification_notes' => 'Defect belum difoto dan dicatat jenisnya.',
        ]);
        $successReject->assertSessionHas('success');

        $inspection->refresh();
        $this->assertEquals('rejected', $inspection->verification_status);
        $this->assertEquals('Defect belum difoto dan dicatat jenisnya.', $inspection->verification_notes);

        // Both Admin and Inspector must immediately receive unread notifications for approved and rejected verifications
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->admin->id,
            'title' => 'Verifikasi Inspeksi Lulus (Disetujui)',
            'is_read' => false,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->admin->id,
            'title' => 'Verifikasi Inspeksi Ditolak',
            'is_read' => false,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->inspector->id,
            'title' => 'Verifikasi Inspeksi Lulus (Disetujui)',
            'is_read' => false,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $this->inspector->id,
            'title' => 'Verifikasi Inspeksi Ditolak',
            'is_read' => false,
        ]);

        // Unread notification tab on notifications dashboard immediately lists them for Admin
        $notifPage = $this->actingAs($this->admin)->get(route('notifications.index', ['tab' => 'unread']));
        $notifPage->assertStatus(200);
        $notifPage->assertSee('Verifikasi Inspeksi Lulus (Disetujui)');
        $notifPage->assertSee('Verifikasi Inspeksi Ditolak');
    }

    public function test_last_admin_protection_guard(): void
    {
        // Deactivate or delete all other active admins except this one
        User::where('role', 'admin')
            ->where('id', '!=', $this->admin->id)
            ->update(['status' => 'inactive']);

        // Attempting to delete the last active admin must fail with the exact Indonesian message
        $response = $this->actingAs($this->admin)->delete(route('users.destroy', $this->admin->id));
        $response->assertSessionHas('error', 'Operasi tidak dapat dilakukan. Sistem harus memiliki minimal satu Admin aktif.');

        // Attempting to deactivate the last active admin must fail with the exact Indonesian message
        $responseToggle = $this->actingAs($this->admin)->patch(route('users.toggle-status', $this->admin->id));
        $responseToggle->assertSessionHas('error', 'Operasi tidak dapat dilakukan. Sistem harus memiliki minimal satu Admin aktif.');
    }

    public function test_dashboard_displays_warehouse_inventory_data(): void
    {
        WarehouseStock::create([
            'item_code' => 'GDG-TEST-001',
            'part_number' => 'VB-DASH-01',
            'product_name' => 'Vanbelt Dashboard Test',
            'lot_number' => 'LOT-DASH-01',
            'quantity' => 250,
            'available_stock' => 250,
            'status' => 'Lulus',
            'location' => 'RAK-A1',
            'entry_date' => now()->toDateString(),
            'created_by' => $this->admin->id,
        ]);

        $responseAdmin = $this->actingAs($this->admin)->get(route('dashboard'));
        $responseAdmin->assertStatus(200);

        $responseWarehouse = $this->actingAs($this->admin)->get(route('warehouse.index'));
        $responseWarehouse->assertStatus(200);
        $responseWarehouse->assertSee('GDG-TEST-001');

        $responseUser = $this->actingAs($this->inspector)->get(route('dashboard'));
        $responseUser->assertStatus(200);
        $responseUser->assertSee('Integrasi Stok Gudang (Finished Goods)');
    }

    public function test_admin_can_export_reports_pdf(): void
    {
        Inspection::create([
            'inspection_number' => 'INS-PDF-001',
            'inspection_code' => 'INS-PDF-001',
            'part_number' => 'VB-PDF-01',
            'product_name' => 'Vanbelt PDF Test',
            'lot_number' => 'LOT-PDF-001',
            'quantity' => 100,
            'ok_quantity' => 95,
            'ng_quantity' => 5,
            'defect' => 'Crack',
            'reject_reason' => 'Retak',
            'reject_action' => 'DIBUANG',
            'production_line' => 'Line 1 - Main',
            'inspector_id' => $this->inspector->id,
            'priority' => 'Sedang',
            'status' => 'Lulus',
        ]);

        $response = $this->actingAs($this->admin)->get(route('reports.pdf'));
        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_dashboard_export_pdf_flow_for_admin_and_inspector(): void
    {
        Inspection::create([
            'inspection_number' => 'INS-PDF-002',
            'inspection_code' => 'INS-PDF-002',
            'part_number' => 'VB-PDF-02',
            'product_name' => 'Vanbelt Inspector PDF Test',
            'lot_number' => 'LOT-PDF-002',
            'quantity' => 50,
            'ok_quantity' => 50,
            'ng_quantity' => 0,
            'production_line' => 'Line 1 - Main',
            'inspector_id' => $this->inspector->id,
            'priority' => 'Sedang',
            'status' => 'Lulus',
        ]);

        // Admin redirect to reports.pdf
        $responseAdmin = $this->actingAs($this->admin)->get(route('dashboard.export-pdf'));
        $responseAdmin->assertRedirect(route('reports.pdf'));

        // Inspector direct PDF download
        $responseUser = $this->actingAs($this->inspector)->get(route('dashboard.export-pdf'));
        $responseUser->assertStatus(200);
        $this->assertEquals('application/pdf', $responseUser->headers->get('content-type'));
    }

    public function test_admin_and_user_can_view_discarded_stocks_index(): void
    {
        $responseAdmin = $this->actingAs($this->admin)->get(route('discarded-stocks.index'));
        $responseAdmin->assertStatus(200);

        $responseUser = $this->actingAs($this->inspector)->get(route('discarded-stocks.index'));
        $responseUser->assertStatus(200);
    }

    public function test_admin_can_export_discarded_stocks_pdf(): void
    {
        $response = $this->actingAs($this->admin)->get(route('discarded-stocks.pdf'));
        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_authenticated_user_can_export_warehouse_pdf(): void
    {
        WarehouseStock::create([
            'item_code' => 'GDG-TEST-001',
            'part_number' => 'VB-TEST-01',
            'product_name' => 'Vanbelt Test Belt',
            'lot_number' => 'LOT-GDG-001',
            'quantity' => 100,
            'available_stock' => 100,
            'status' => 'Lulus',
            'location' => 'RAK-A1',
            'entry_date' => now(),
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('warehouse.pdf'));
        $response->assertStatus(200);
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
    }

    public function test_progress_is_automatically_calculated_from_inspected_quantities(): void
    {
        $payload = [
            'inspection_date' => now()->toDateString(),
            'part_number' => 'VB-PROG-01',
            'product_name' => 'Vanbelt Progress Auto',
            'lot_number' => 'LOT-PROG-01',
            'quantity' => 200,
            'ok_quantity' => 70,
            'ng_quantity' => 30,
            'production_line' => 'Line 1',
            'inspector_id' => $this->inspector->id,
            'priority' => 'Sedang',
            'status' => 'Inspeksi',
            'progress' => 99, // Manual value should be ignored
            'defect_type' => 'Crack',
            'reject_reason' => 'Retak halus',
            'reject_action' => 'DIBUANG',
        ];

        $this->actingAs($this->inspector)->post(route('inspections.store'), $payload)->assertSessionHasNoErrors();

        $inspection = Inspection::where('lot_number', 'LOT-PROG-01')->firstOrFail();
        $this->assertEquals(50, $inspection->progress);

        $updatePayload = array_merge($payload, [
            'ok_quantity' => 150,
            'ng_quantity' => 10,
            'progress' => 10, // Manual value should be ignored
        ]);

        $this->actingAs($this->inspector)->put(route('inspections.update', $inspection->id), $updatePayload)->assertSessionHasNoErrors();
        $inspection->refresh();
        $this->assertEquals(80, $inspection->progress);
    }

    public function test_cannot_change_status_to_lulus_until_all_stock_is_inspected(): void
    {
        $inspection = Inspection::create([
            'inspection_code' => 'INS-LULUS-GUARD',
            'part_number' => 'VB-GUARD-01',
            'product_name' => 'Vanbelt Guard',
            'lot_number' => 'LOT-GUARD-01',
            'quantity' => 100,
            'ok_quantity' => 80,
            'ng_quantity' => 0,
            'production_line' => 'Line 1',
            'inspector_id' => $this->inspector->id,
            'created_by' => $this->inspector->id,
            'priority' => 'Sedang',
            'status' => 'Review',
            'progress' => 80,
        ]);

        // Kanban drag-drop to Lulus must fail when 20 pcs remain uninspected
        $kanbanFail = $this->actingAs($this->inspector)->postJson(route('kanban.update-status'), [
            'inspection_id' => $inspection->id,
            'status' => 'Lulus',
        ]);
        $kanbanFail->assertStatus(422)
            ->assertJson(['success' => false]);

        $inspection->refresh();
        $this->assertEquals('Review', $inspection->status);

        // Form update to Lulus must fail validation when not all inspected
        $formFail = $this->actingAs($this->inspector)->put(route('inspections.update', $inspection->id), [
            'part_number' => 'VB-GUARD-01',
            'product_name' => 'Vanbelt Guard',
            'lot_number' => 'LOT-GUARD-01',
            'quantity' => 100,
            'ok_quantity' => 80,
            'ng_quantity' => 0,
            'production_line' => 'Line 1',
            'inspector_id' => $this->inspector->id,
            'priority' => 'Sedang',
            'status' => 'Lulus',
        ]);
        $formFail->assertSessionHasErrors(['status']);

        // Complete inspection of all 100 pcs (90 OK + 10 NG)
        $inspection->update([
            'ok_quantity' => 90,
            'ng_quantity' => 10,
            'defect' => 'Crack',
            'reject_reason' => 'Retak',
        ]);

        // Kanban drag-drop to Lulus now succeeds and sets progress to 100
        $kanbanSuccess = $this->actingAs($this->inspector)->postJson(route('kanban.update-status'), [
            'inspection_id' => $inspection->id,
            'status' => 'Lulus',
        ]);
        $kanbanSuccess->assertStatus(200)
            ->assertJson(['success' => true]);

        $inspection->refresh();
        $this->assertEquals('Lulus', $inspection->status);
        $this->assertEquals(100, $inspection->progress);
    }

    public function test_reports_verification_displays_only_approved_and_rejected_and_exports_succeed(): void
    {
        Inspection::create([
            'inspection_number' => 'INS-RPT-LULUS',
            'inspection_code' => 'INS-RPT-LULUS',
            'part_number' => 'VB-RPT-01',
            'product_name' => 'Vanbelt Report Lulus',
            'lot_number' => 'LOT-RPT-01',
            'quantity' => 100,
            'ok_quantity' => 100,
            'ng_quantity' => 0,
            'production_line' => 'Line 1',
            'inspector_id' => $this->inspector->id,
            'priority' => 'Sedang',
            'status' => 'Lulus',
            'verification_status' => 'pending', // Must still render as Approved
        ]);

        Inspection::create([
            'inspection_number' => 'INS-RPT-TOLAK',
            'inspection_code' => 'INS-RPT-TOLAK',
            'part_number' => 'VB-RPT-02',
            'product_name' => 'Vanbelt Report Tolak',
            'lot_number' => 'LOT-RPT-02',
            'quantity' => 100,
            'ok_quantity' => 0,
            'ng_quantity' => 100,
            'production_line' => 'Line 2',
            'inspector_id' => $this->inspector->id,
            'priority' => 'Tinggi',
            'status' => 'Ditolak',
            'verification_status' => 'pending', // Must still render as Rejected
        ]);

        $reportResp = $this->actingAs($this->admin)->get(route('reports.index'));
        $reportResp->assertStatus(200);
        $reportResp->assertSee('Approved');
        $reportResp->assertSee('Rejected');
        $reportResp->assertDontSee('>Pending<', false);

        $excelResp = $this->actingAs($this->admin)->get(route('reports.excel'));
        $excelResp->assertStatus(200);
        $this->assertStringContainsString('application/vnd.ms-excel', (string) $excelResp->headers->get('content-type'));
        $this->assertStringContainsString('<Workbook', $excelResp->getContent());
        $this->assertStringContainsString('HeaderNavy', $excelResp->getContent());

        $csvResp = $this->actingAs($this->admin)->get(route('reports.csv'));
        $csvResp->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $csvResp->headers->get('content-type'));
    }
}
