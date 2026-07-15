<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Industri extends Model
{
    protected $table = 'industri';

    protected $fillable = [
        'user_id',
        'nama_perusahaan',
        'bidang_usaha',
        'alamat',
        'kontak',
        'no_telp',
        'deskripsi',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lowongan()
    {
        return $this->hasMany(Lowongan::class);
    }

    public function penempatan()
    {
        return $this->hasMany(Penempatan::class);
    }
}
