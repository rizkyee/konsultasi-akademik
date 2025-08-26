<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('konsultasi', function (Blueprint $table) {
            $table->dateTime('waktu_ditolak')->nullable()->after('waktu_disetujui');
        });
    }

    public function down(): void {
        Schema::table('konsultasi', function (Blueprint $table) {
            $table->dropColumn('waktu_ditolak');
        });
    }
};
