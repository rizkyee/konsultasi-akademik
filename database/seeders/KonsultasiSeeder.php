<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class KonsultasiSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa = User::where('role', 'mahasiswa')->first();
        $dosen = User::where('role', 'dosen')->first();

        DB::table('konsultasi')->insert([
            'mahasiswa_id' => $mahasiswa->id,
            'dosen_id' => $dosen->id,
            'topik' => 'KRS',
            'judul' => 'Pengajuan KRS Semester Ganjil',
            'deskripsi' => 'Saya ingin berkonsultasi tentang pengisian KRS semester ganjil.',
            'status' => 'menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
