<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'nis',
        'nisn',
        'nama_lengkap',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'no_telp',
        'email',
        'kelas_id',
        'foto',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }

    public function penempatan()
    {
        return $this->hasMany(Penempatan::class);
    }

    public function jurnal()
    {
        return $this->hasMany(Jurnal::class);
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class);
    }

    public function penilaian()
    {
        return $this->hasOne(Penilaian::class);
    }

    public function getStatusPklAttribute()
    {
        $penempatan = $this->penempatan()->latest()->first();
        if (!$penempatan) {
            $pengajuan = $this->pengajuan()->latest()->first();
            if (!$pengajuan) return 'belum_mendaftar';
            return $pengajuan->status;
        }
        return $penempatan->status;
    }
}
