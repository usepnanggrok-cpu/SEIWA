<?php

/**
 * File: database/migrations/2026_09_17_000002_add_status_to_users_table.php
 * Fungsi: Migrasi database: Menambahkan kolom pada tabel status to users table
 * Deskripsi: Mendefinisikan skema dan struktur tabel pada database untuk mendukung entitas terkait (2026_09_17_000002_add_status_to_users_table.php).
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add status and last_login_at to users
        Schema::table('users', function (Blueprint $table) {
            $table->string('status')->default('active')->after('role'); // active, inactive
            $table->timestamp('last_login_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['status', 'last_login_at']);
        });
    }
};
