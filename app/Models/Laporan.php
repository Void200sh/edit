<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $fillable = [
        'siswa_id',
        'file_laporan',
        'ukuran',
        'file_tipe',
        'status',
        'catatan_guru',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
