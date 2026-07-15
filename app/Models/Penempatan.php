<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penempatan extends Model
{
    protected $table = 'penempatan';

    protected $fillable = [
        'siswa_id',
        'industri_id',
        'guru_id',
        'periode_pkl_id',
        'status',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function industri()
    {
        return $this->belongsTo(Industri::class);
    }

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function periodePkl()
    {
        return $this->belongsTo(PeriodePkl::class);
    }
}
