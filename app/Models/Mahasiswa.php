<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswas';

    protected $fillable = [
        'id',
        'nim',
        'nama_mahasiswa',
        'email',
        'password',
        'program_studi',
        'angkatan',
        'status_akun',
    ];

    // Define relationship with Artikel model
    public function artikels()
    {
        return $this->hasMany(Artikel::class, 'mahasiswa_id');  


}

}
