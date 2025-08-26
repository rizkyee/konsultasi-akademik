<?php
// database/migrations/2025_01_01_000001_create_mahasiswa_profiles_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('mahasiswa_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('dosen_wali_id')->constrained('users')->onDelete('restrict');
            $table->string('nim')->unique();
            $table->string('jurusan');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('mahasiswa_profiles');
    }
};
