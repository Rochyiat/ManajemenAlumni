<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TracerStudyReminder extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'    => 'tracer_reminder',
            'icon'    => 'bi-clipboard-check',
            'color'   => 'info',
            'title'   => 'Pengingat Tracer Study',
            'message' => 'Silakan isi tracer study Anda agar data alumni tetap terkini.',
            'url'     => route('tracer-study.create'),
        ];
    }
}
