<?php

namespace App\Notifications;

use App\Models\Industri;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewIndustryRegistration extends Notification
{
    use Queueable;

    public Industri $industri;

    public function __construct(Industri $industri)
    {
        $this->industri = $industri;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'industri_id' => $this->industri->id,
            'nama_perusahaan' => $this->industri->nama_perusahaan,
            'pic_name' => $this->industri->pic_name ?? '-',
            'message' => 'Pendaftaran industri baru: ' . $this->industri->nama_perusahaan,
            'url' => route('admin.industri.detail', $this->industri->id),
        ];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'industri_id' => $this->industri->id,
            'nama_perusahaan' => $this->industri->nama_perusahaan,
            'pic_name' => $this->industri->pic_name ?? '-',
        ];
    }
}
