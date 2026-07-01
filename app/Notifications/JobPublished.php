<?php

namespace App\Notifications;

use App\Models\Job;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class JobPublished extends Notification
{
    use Queueable;

    public function __construct(public readonly Job $job) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'job_published',
            'icon'       => 'bi-briefcase',
            'color'      => 'primary',
            'title'      => 'Lowongan Kerja Baru',
            'message'    => sprintf(
                '"%s" di %s telah tersedia.',
                $this->job->title,
                $this->job->company_name
            ),
            'url'        => route('public-jobs.show', $this->job->id),
            'model_type' => Job::class,
            'model_id'   => $this->job->id,
        ];
    }
}
