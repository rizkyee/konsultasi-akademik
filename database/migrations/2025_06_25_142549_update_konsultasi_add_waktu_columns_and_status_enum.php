<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('konsultasi', function (Blueprint $table) {
            $table->dateTime('waktu_kirim')->nullable()->after('lampiran');
            $table->dateTime('waktu_disetujui')->nullable()->after('waktu_kirim');
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu')->change();
        });
    }

    public function down(): void {
        Schema::table('konsultasi', function (Blueprint $table) {
            $table->dropColumn(['waktu_kirim', 'waktu_disetujui']);
            // Perubahan enum tidak bisa otomatis di-revert tanpa raw SQL
        });
    }
};
