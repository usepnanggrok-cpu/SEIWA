<?php

/**
 * File: database/migrations/2026_09_21_000003_create_inspection_photos_and_notifications_table.php
 * Fungsi: Migrasi database: Membuat tabel inspection photos and notifications table
 * Deskripsi: Mendefinisikan skema dan struktur tabel pada database untuk mendukung entitas terkait (2026_09_21_000003_create_inspection_photos_and_notifications_table.php).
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
        Schema::create('inspection_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inspection_id')->constrained('inspections')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_type')->default('hasil'); // barang, defect, label, hasil
            $table->string('caption')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('inspection_id');
            $table->index('file_type');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('message');
            $table->string('type')->default('info'); // review, deadline, reject, verified, info
            $table->string('link')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->index('user_id');
            $table->index('is_read');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('inspection_photos');
    }
};
