<?php

namespace App\Notifications;

use App\Models\LegalizationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewLegalizationRequest extends Notification
{
    use Queueable;

    public function __construct(public readonly LegalizationRequest $request) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'legalization_submitted',
            'icon'       => 'bi-file-earmark-text',
            'color'      => 'info',
            'title'      => 'Permintaan Legalisir Baru',
            'message'    => sprintf(
                '%s mengajukan legalisir %s (%d kopi).',
                $this->request->alumni?->full_name ?? 'Alumni',
                $this->request->document_type_label ?? $this->request->document_type?->value ?? '-',
                $this->request->copies
            ),
            'url'        => route('legalization-workflow.show', $this->request->id),
            'model_type' => LegalizationRequest::class,
            'model_id'   => $this->request->id,
        ];
    }
}
