<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Konsultasi extends Model
{

    protected $table = 'konsultasi';
    protected $fillable = [
        'mahasiswa_id',
        'dosen_id',
        'topik',
        'judul',
        'deskripsi',
        'tanggapan',
        'status',
        'lampiran',
        'waktu_kirim',
        'waktu_disetujui',
        'waktu_ditolak',
        'updated_by_mahasiswa',

    ];
    protected $casts = [
        'waktu_kirim' => 'datetime',
        'waktu_disetujui' => 'datetime',
        'waktu_ditolak' => 'datetime',
        'updated_by_mahasiswa' => 'boolean',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(MahasiswaProfile::class, 'mahasiswa_id');
    }

    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }


}
