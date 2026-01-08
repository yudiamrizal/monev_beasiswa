<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'nim','nama','prodi','jeniskelamin','nik','agama',
        'tempatlahir','tanggallahir','alamat','nohp','email','foto',
        'namaayah','pekerjaanayah','penghasilanayah',
        'namaibu','pekerjaanibu','penghasilanibu','user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

public function statusSemester()
{
    return $this->hasMany(StatusSemester::class, 'nim', 'nim');
}
public function validasi()
{
    return $this->hasMany(Validasi::class, 'nim', 'nim');
}


}

