<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $table = 'guru';

    protected $fillable = [
        'user_id',
        'nip',
        'nama_lengkap',
        'jenis_kelamin',
        'no_telp',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function penempatan()
    {
        return $this->hasMany(Penempatan::class);
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function siswaBimbingan()
    {
        return $this->belongsToMany(Siswa::class, 'penempatan', 'guru_id', 'siswa_id')
            ->withPivot('status')
            ->withTimestamps();
    }
}
