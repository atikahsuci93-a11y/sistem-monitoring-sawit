<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\PenugasanLogistik;

class LogistikSelesaiNotification extends Notification
{
    use Queueable;

    public $penugasanLogistik;

    public function __construct(PenugasanLogistik $penugasanLogistik)
    {
        $this->penugasanLogistik = $penugasanLogistik;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $platNomor = $this->penugasanLogistik->transportasi->plat_nomor ?? 'Tidak ditentukan';
        $namaKebun = $this->penugasanLogistik->lokasiKebun->nama_kebun ?? 'Tidak ditentukan';
        $message = "Logistik Selesai! ✅ Pengiriman buah dari {$namaKebun} menggunakan truk {$platNomor} telah sukses sampai di pabrik.";

        return [
            'penugasan_id' => $this->penugasanLogistik->id,
            'message' => $message,
        ];
    }
}
