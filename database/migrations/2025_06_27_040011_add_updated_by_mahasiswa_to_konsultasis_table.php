<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('konsultasi', function (Blueprint $table) {
            $table->boolean('updated_by_mahasiswa')->default(false)->after('deskripsi')
                ->comment('True jika konsultasi diubah oleh mahasiswa setelah pengajuan');
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::table('konsultasi', function (Blueprint $table) {
            $table->dropColumn('updated_by_mahasiswa');
        });
    }
};
