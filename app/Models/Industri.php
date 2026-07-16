<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Industri extends Model
{
    protected $table = 'industri';

    protected $fillable = [
        'user_id',
        'nama_perusahaan',
        'pic_name',
        'bidang_usaha',
        'alamat',
        'kontak',
        'no_telp',
        'deskripsi',
        'foto',
        'nib_file',
        'npwp_file',
        'logo_file',
        'photo_file',
        'company_profile',
        'approved_by',
        'approved_at',
        'rejected_reason',
        'status_industri',
        'onboarding_completed',
        'onboarding_data',
    ];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'onboarding_completed' => 'boolean',
            'onboarding_data' => 'json',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function lowongan()
    {
        return $this->hasMany(Lowongan::class);
    }

    public function penempatan()
    {
        return $this->hasMany(Penempatan::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status_industri', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status_industri', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status_industri', 'rejected');
    }

    public function scopeActive($query)
    {
        return $query->where('status_industri', 'active');
    }

    // Status helpers
    public function isPending(): bool
    {
        return $this->status_industri === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status_industri === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status_industri === 'rejected';
    }

    public function isActive(): bool
    {
        return $this->status_industri === 'active';
    }

    // Onboarding methods
    public function getOnboardingTasks(): array
    {
        return [
            [
                'id' => 'nib',
                'label' => 'Upload File NIB',
                'icon' => 'fa-file-pdf',
                'completed' => !empty($this->nib_file),
                'field' => 'nib_file',
            ],
            [
                'id' => 'npwp',
                'label' => 'Upload File NPWP',
                'icon' => 'fa-file-invoice',
                'completed' => !empty($this->npwp_file),
                'field' => 'npwp_file',
            ],
            [
                'id' => 'photo',
                'label' => 'Upload Foto Tampak Depan',
                'icon' => 'fa-camera',
                'completed' => !empty($this->photo_file),
                'field' => 'photo_file',
            ],
            [
                'id' => 'logo',
                'label' => 'Upload Logo Perusahaan',
                'icon' => 'fa-image',
                'completed' => !empty($this->logo_file),
                'field' => 'logo_file',
                'optional' => true,
            ],
            [
                'id' => 'company_profile',
                'label' => 'Upload Company Profile',
                'icon' => 'fa-file-alt',
                'completed' => !empty($this->company_profile),
                'field' => 'company_profile',
                'optional' => true,
            ],
            [
                'id' => 'pic',
                'label' => 'Data Penanggung Jawab',
                'icon' => 'fa-user-tie',
                'completed' => !empty($this->pic_name) && !empty($this->no_telp),
            ],
            [
                'id' => 'company',
                'label' => 'Data Perusahaan Lengkap',
                'icon' => 'fa-building',
                'completed' => !empty($this->alamat) && !empty($this->deskripsi) && !empty($this->bidang_usaha),
            ],
        ];
    }

    public function getOnboardingProgress(): array
    {
        $tasks = $this->getOnboardingTasks();
        $total = count(array_filter($tasks, fn($t) => empty($t['optional'])));
        $completed = count(array_filter($tasks, fn($t) => $t['completed'] && empty($t['optional'])));
        
        return [
            'total' => $total,
            'completed' => $completed,
            'percentage' => $total > 0 ? round(($completed / $total) * 100) : 0,
            'is_complete' => $completed >= $total,
            'tasks' => $tasks,
        ];
    }

    public function isOnboardingComplete(): bool
    {
        return $this->getOnboardingProgress()['is_complete'];
    }
}
