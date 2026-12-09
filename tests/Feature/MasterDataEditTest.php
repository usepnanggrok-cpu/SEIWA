<?php

/**
 * File: tests/Feature/MasterDataEditTest.php
 * Fungsi: Feature test fitur aksi edit master data dan format tanggal waktu
 * Deskripsi: Menguji endpoint update master parts, lines, defects, locations serta helper format tanggal waktu sesuai preferensi user.
 */

namespace Tests\Feature;

use App\Models\MasterLine;
use App\Models\MasterPart;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class MasterDataEditTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_update_master_part(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $part = MasterPart::create([
            'part_number' => 'VB-TEST-ORIGINAL',
            'product_name' => 'Original Part Name',
            'specification' => 'Original Spec',
            'customer' => 'Customer A',
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)->put("/master-data/parts/{$part->id}", [
            'part_number' => 'VB-TEST-UPDATED',
            'product_name' => 'Updated Part Name',
            'specification' => 'Updated Spec',
            'customer' => 'Customer B',
            'status' => 'inactive',
        ]);

        $response->assertRedirect('/master-data?tab=parts');
        $part->refresh();
        $this->assertEquals('VB-TEST-UPDATED', $part->part_number);
        $this->assertEquals('Updated Part Name', $part->product_name);
        $this->assertEquals('inactive', $part->status);
    }

    public function test_admin_can_update_master_line(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $line = MasterLine::create([
            'line_code' => 'LINE-TEST-X',
            'line_name' => 'Line X Original',
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)->put("/master-data/lines/{$line->id}", [
            'line_code' => 'LINE-TEST-Y',
            'line_name' => 'Line Y Updated',
            'status' => 'inactive',
        ]);

        $response->assertRedirect('/master-data?tab=lines');
        $line->refresh();
        $this->assertEquals('LINE-TEST-Y', $line->line_code);
        $this->assertEquals('Line Y Updated', $line->line_name);
        $this->assertEquals('inactive', $line->status);
    }

    public function test_date_and_time_format_helpers_respect_user_preferences(): void
    {
        // 1. Format Default (d/m/Y, 24 jam)
        session(['user_preferences' => [
            'date_format' => 'd/m/Y',
            'time_format' => '24',
        ]]);

        $sampleDate = Carbon::create(2026, 11, 20, 20, 30, 45);

        $this->assertEquals('20/11/2026', format_app_date($sampleDate));
        $this->assertEquals('20:30', format_app_time($sampleDate));
        $this->assertEquals('20/11/2026 20:30', format_app_datetime($sampleDate));

        // 2. Format ISO 8601 & 12 jam
        session(['user_preferences' => [
            'date_format' => 'Y-m-d',
            'time_format' => '12',
        ]]);

        $this->assertEquals('2026-11-20', format_app_date($sampleDate));
        $this->assertEquals('08:30 PM', format_app_time($sampleDate));
        $this->assertEquals('2026-11-20 08:30 PM', format_app_datetime($sampleDate));

        // 3. Format d M Y
        session(['user_preferences' => [
            'date_format' => 'd M Y',
            'time_format' => '24',
        ]]);

        $this->assertEquals('20 Nov 2026', format_app_date($sampleDate));
    }
}
