<?php

/**
 * File: database/migrations/2026_09_23_113712_add_type_and_photo_to_master_parts_table.php
 * Fungsi: Migrasi database: Menambahkan kolom pada tabel type and photo to master parts table
 * Deskripsi: Mendefinisikan skema dan struktur tabel pada database untuk mendukung entitas terkait (2026_09_23_113712_add_type_and_photo_to_master_parts_table.php).
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('master_parts', function (Blueprint $table) {
            $table->string('type')->nullable()->after('product_name');
            $table->string('photo')->nullable()->after('type')->comment('Path to product template image in storage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_parts', function (Blueprint $table) {
            $table->dropColumn(['type', 'photo']);
        });
    }
};
