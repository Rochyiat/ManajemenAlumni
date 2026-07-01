<?php

namespace App\Notifications;

use App\Models\Achievement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AchievementNeedsRevision extends Notification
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
            'type'       => 'achievement_needs_revision',
            'icon'       => 'bi-pencil-square',
            'color'      => 'warning',
            'title'      => 'Prestasi Perlu Revisi',
            'message'    => sprintf(
                'Prestasi Anda "%s" perlu direvisi. Catatan: %s',
                $this->achievement->title,
                $this->achievement->review_notes ?? '-'
            ),
            'url'        => route('my-achievements.edit', $this->achievement->id),
            'model_type' => Achievement::class,
            'model_id'   => $this->achievement->id,
        ];
    }
}
