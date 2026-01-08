<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Monitoring extends Model
{
    protected $table = 'monitoring';
    protected $primaryKey = 'idmonitoring';

    protected $fillable = [
        'kodekegiatan',
        'kodeperiode',
        'tanggalmulai',
        'tanggalselesai',
        'jammulai',
        'jamselesai',
        'keterangan',
    ];

public function kegiatan()
{
    return $this->belongsTo(Kegiatan::class, 'kodekegiatan', 'kodekegiatan');
}

    public function periode()
    {
        return $this->belongsTo(PeriodeAkademik::class, 'kodeperiode', 'kodeperiode');
    }
    public function validasi()
{
    return $this->hasMany(Validasi::class, 'idmonitoring');
}

}

