<?php

namespace App\Notifications;

use App\Models\Achievement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewAchievementSubmitted extends Notification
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
            'type'       => 'achievement_submitted',
            'icon'       => 'bi-trophy',
            'color'      => 'warning',
            'title'      => 'Prestasi Baru Diajukan',
            'message'    => sprintf(
                '"%s" oleh %s menunggu review.',
                $this->achievement->title,
                $this->achievement->alumni?->full_name ?? 'Alumni'
            ),
            'url'        => route('achievement-reviews.show', $this->achievement->id),
            'model_type' => Achievement::class,
            'model_id'   => $this->achievement->id,
        ];
    }
}
