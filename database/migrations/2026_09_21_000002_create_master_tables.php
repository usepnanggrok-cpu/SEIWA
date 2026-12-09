<?php

/**
 * File: database/migrations/2026_09_21_000002_create_master_tables.php
 * Fungsi: Migrasi database: Membuat tabel master tables
 * Deskripsi: Mendefinisikan skema dan struktur tabel pada database untuk mendukung entitas terkait (2026_09_21_000002_create_master_tables.php).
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
        Schema::create('master_parts', function (Blueprint $table) {
            $table->id();
            $table->string('part_number')->unique();
            $table->string('product_name');
            $table->string('specification')->nullable();
            $table->string('customer')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->index('status');
        });

        Schema::create('master_lines', function (Blueprint $table) {
            $table->id();
            $table->string('line_code')->unique();
            $table->string('line_name');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->index('status');
        });

        Schema::create('master_defects', function (Blueprint $table) {
            $table->id();
            $table->string('defect_code')->unique();
            $table->string('defect_name');
            $table->string('category')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->index('status');
        });

        Schema::create('master_locations', function (Blueprint $table) {
            $table->id();
            $table->string('location_code')->unique();
            $table->string('location_name');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_locations');
        Schema::dropIfExists('master_defects');
        Schema::dropIfExists('master_lines');
        Schema::dropIfExists('master_parts');
    }
};
