<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\PenugasanLogistik;

class NewPenugasanNotification extends Notification
{
    use Queueable;

    public $penugasanLogistik;
    public $jenisUser;

    public function __construct(PenugasanLogistik $penugasanLogistik, $jenisUser)
    {
        $this->penugasanLogistik = $penugasanLogistik;
        $this->jenisUser = $jenisUser;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $message = '';

        if ($this->jenisUser === 'driver') {
            $platNomor = $this->penugasanLogistik->transportasi->plat_nomor ?? 'Tidak ditentukan';
            $namaKebun = $this->penugasanLogistik->lokasiKebun->nama_kebun ?? 'Tidak ditentukan';
            $message = "Penugasan Baru! 🚛 Anda ditugaskan mengendarai {$platNomor} di {$namaKebun} hari ini.";
        } elseif ($this->jenisUser === 'staff_gudang') {
            $namaKebun = $this->penugasanLogistik->lokasiKebun->nama_kebun ?? 'Tidak ditentukan';
            $message = "Penugasan Baru! 📦 Anda ditugaskan mengelola pengemasan di {$namaKebun} hari ini.";
        }

        return [
            'penugasan_id' => $this->penugasanLogistik->id,
            'jenis_tugas' => $this->jenisUser,
            'message' => $message,
        ];
    }
}
