<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Reward;

class NewRewardNotification extends Notification
{
    use Queueable;

    public $reward;

    /**
     * Create a new notification instance.
     */
    public function __construct(Reward $reward)
    {
        $this->reward = $reward;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'reward_id' => $this->reward->id,
            'kode_kupon' => $this->reward->kode_kupon,
            'jenis_reward' => $this->reward->jenis_reward,
            'nilai_reward' => $this->reward->nilai_reward,
            'message' => 'Anda mendapatkan reward baru! Kode kupon: ' . $this->reward->kode_kupon,
        ];
    }
}
