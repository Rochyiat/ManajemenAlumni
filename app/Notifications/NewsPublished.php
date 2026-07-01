<?php

namespace App\Notifications;

use App\Models\News;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewsPublished extends Notification
{
    use Queueable;

    public function __construct(public readonly News $news) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'news_published',
            'icon'       => 'bi-newspaper',
            'color'      => 'secondary',
            'title'      => 'Berita Baru Dipublikasikan',
            'message'    => sprintf('"%s" telah dipublikasikan.', $this->news->title),
            'url'        => route('public-news.show', $this->news->slug),
            'model_type' => News::class,
            'model_id'   => $this->news->id,
        ];
    }
}
