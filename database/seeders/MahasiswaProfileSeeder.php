<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MahasiswaProfile;
use App\Models\User;

class MahasiswaProfileSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa = User::where('role', 'mahasiswa')->first();
        $dosen = User::where('role', 'dosen')->first();

        MahasiswaProfile::create([
            'user_id' => $mahasiswa->id,
            'dosen_wali_id' => $dosen->id,
            'nim' => '2023010001',
            'jurusan' => 'Teknik Informatika',
        ]);
    }
}
