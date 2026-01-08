<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusSemester extends Model
{
    protected $table = 'statussemester';
    protected $primaryKey = 'idsemester';

    protected $fillable = [
        'idperiode',
        'nim',
        'statusbeasiswa'
    ];

    /* ================= RELASI ================= */

    public function periode()
    {
        return $this->belongsTo(PeriodeAkademik::class, 'idperiode', 'idperiode');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }
}
