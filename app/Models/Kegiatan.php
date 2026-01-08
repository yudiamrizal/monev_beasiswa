<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan'; // nama tabel
    protected $primaryKey = 'idkegiatan'; // PK sesuai tabel kamu
    public $timestamps = false;

    protected $fillable = [
        'kodekegiatan',
        'namakegiatan',
    ];
}
