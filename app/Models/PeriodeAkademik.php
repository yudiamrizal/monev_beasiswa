<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeriodeAkademik extends Model
{
    protected $table = 'periodeakademik';
    protected $primaryKey = 'idperiode';
    public $timestamps = false;

    protected $fillable = [
        'kodeperiode',
        'tahun',
        'semester',
    ];

    public function statusSemester()
{
    return $this->hasMany(StatusSemester::class, 'idperiode', 'idperiode');
}

}
