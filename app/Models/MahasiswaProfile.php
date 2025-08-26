<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MahasiswaProfile extends Model
{
    protected $fillable = ['user_id', 'dosen_wali_id', 'nim', 'jurusan'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    public function dosenWali()
    {
        return $this->belongsTo(User::class, 'dosen_wali_id');
    }

    public function konsultasi()
    {
        return $this->hasMany(Konsultasi::class, 'mahasiswa_id');
    }

}
