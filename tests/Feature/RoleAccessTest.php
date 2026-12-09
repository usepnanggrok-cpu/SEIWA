<?php

/**
 * File: tests/Feature/RoleAccessTest.php
 * Fungsi: Feature test hak akses role pengguna
 * Deskripsi: Menguji pembatasan otorisasi admin vs user: isolasi tugas mandiri, proteksi menu admin, dan respons 403.
 */

namespace Tests\Feature;

use App\Models\Inspection;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_non_admin_user_gets_403_when_accessing_users_or_reports(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
        ]);

        $responseUsers = $this->actingAs($user)->get('/users');
        $responseUsers->assertStatus(403);

        $responseReports = $this->actingAs($user)->get('/reports');
        $responseReports->assertStatus(403);
    }

    public function test_admin_user_can_access_users_and_reports(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $responseUsers = $this->actingAs($admin)->get('/users');
        $responseUsers->assertStatus(200);

        $responseReports = $this->actingAs($admin)->get('/reports');
        $responseReports->assertStatus(200);
    }

    public function test_inactive_user_cannot_access_dashboard(): void
    {
        $inactiveUser = User::factory()->create([
            'role' => 'user',
            'status' => 'inactive',
        ]);

        $response = $this->actingAs($inactiveUser)->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_reset_user_password_via_json(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'active',
        ]);

        $targetUser = User::factory()->create([
            'role' => 'user',
            'status' => 'active',
            'password' => 'oldpassword123',
        ]);

        $response = $this->actingAs($admin)->postJson("/users/{$targetUser->id}/reset-password", [
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $targetUser->refresh();
        $this->assertTrue(Hash::check('newpassword123', $targetUser->password));
    }

    public function test_user_only_sees_own_inspections_in_kanban_and_details(): void
    {
        $user1 = User::factory()->create(['role' => 'user', 'status' => 'active']);
        $user2 = User::factory()->create(['role' => 'user', 'status' => 'active']);

        $inspectionUser1 = Inspection::create([
            'inspection_code' => 'INS-TEST-001',
            'part_number' => 'V-BELT-A45',
            'product_name' => 'V-Belt Test 1',
            'lot_number' => 'LOT-001',
            'production_line' => 'Line 1',
            'quantity' => 100,
            'inspector_id' => $user1->id,
            'created_by' => $user1->id,
            'priority' => 'Sedang',
            'status' => 'Masuk',
            'progress' => 0,
            'ok_quantity' => 0,
            'ng_quantity' => 0,
        ]);

        $inspectionUser2 = Inspection::create([
            'inspection_code' => 'INS-TEST-002',
            'part_number' => 'V-BELT-A70',
            'product_name' => 'V-Belt Test 2',
            'lot_number' => 'LOT-002',
            'production_line' => 'Line 2',
            'quantity' => 200,
            'inspector_id' => $user2->id,
            'created_by' => $user2->id,
            'priority' => 'Tinggi',
            'status' => 'Inspeksi',
            'progress' => 35,
            'ok_quantity' => 0,
            'ng_quantity' => 0,
        ]);

        // User 1 only sees their own tasks
        $responseKanban = $this->actingAs($user1)->get('/kanban');
        $responseKanban->assertStatus(200);
        $responseKanban->assertSee('INS-TEST-001');
        $responseKanban->assertDontSee('INS-TEST-002');

        // User 1 can view own inspection, forbidden on user 2 inspection
        $this->actingAs($user1)->get("/inspections/{$inspectionUser1->id}")->assertStatus(200);
        $this->actingAs($user1)->get("/inspections/{$inspectionUser2->id}")->assertStatus(403);
    }
}
