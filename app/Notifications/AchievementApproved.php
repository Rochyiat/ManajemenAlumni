<?php

namespace App\Notifications;

use App\Models\Achievement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AchievementApproved extends Notification
{
    use Queueable;

    public function __construct(public readonly Achievement $achievement) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'achievement_approved',
            'icon'       => 'bi-patch-check',
            'color'      => 'success',
            'title'      => 'Prestasi Disetujui',
            'message'    => sprintf('Prestasi Anda "%s" telah disetujui.', $this->achievement->title),
            'url'        => route('my-achievements.show', $this->achievement->id),
            'model_type' => Achievement::class,
            'model_id'   => $this->achievement->id,
        ];
    }
}
