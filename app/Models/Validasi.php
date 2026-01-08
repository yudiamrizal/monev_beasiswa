<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Validasi extends Model
{
    protected $table = 'validasi'; // pastikan sesuai nama tabel di DB
    protected $primaryKey = 'idvalidasi';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'idmonitoring',
        'nim',
        'dokumen',
        'status',
        'catatan'
    ];

    public function monitoring()
    {
        return $this->belongsTo(Monitoring::class, 'idmonitoring', 'idmonitoring');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }
    // App\Models\Monitoring.php
public function kegiatan()
{
    return $this->belongsTo(Kegiatan::class, 'kodekegiatan', 'kodekegiatan');
}
}
