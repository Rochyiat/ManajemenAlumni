<?php

namespace App\Notifications;

use App\Models\Achievement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AchievementRejected extends Notification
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
            'type'       => 'achievement_rejected',
            'icon'       => 'bi-x-circle',
            'color'      => 'danger',
            'title'      => 'Prestasi Ditolak',
            'message'    => sprintf(
                'Prestasi Anda "%s" ditolak. %s',
                $this->achievement->title,
                $this->achievement->review_notes ? 'Catatan: ' . $this->achievement->review_notes : ''
            ),
            'url'        => route('my-achievements.show', $this->achievement->id),
            'model_type' => Achievement::class,
            'model_id'   => $this->achievement->id,
        ];
    }
}
