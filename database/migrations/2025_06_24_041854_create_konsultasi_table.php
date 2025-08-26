<?php
// database/migrations/2025_01_01_000002_create_konsultasi_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('konsultasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('dosen_id')->constrained('users')->onDelete('restrict');
            $table->string('topik');
            $table->string('judul');
            $table->text('deskripsi');
            $table->text('tanggapan')->nullable();
            $table->enum('status', ['menunggu', 'ditanggapi', 'selesai'])->default('menunggu');
            $table->string('lampiran')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('konsultasi');
    }
};
