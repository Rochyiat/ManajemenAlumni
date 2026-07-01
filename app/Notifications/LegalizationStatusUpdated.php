<?php

namespace App\Notifications;

use App\Models\LegalizationRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LegalizationStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(public readonly LegalizationRequest $request) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $statusLabel = $this->request->status_label ?? ucfirst($this->request->status?->value ?? '-');

        return [
            'type'       => 'legalization_status_updated',
            'icon'       => 'bi-arrow-repeat',
            'color'      => 'primary',
            'title'      => 'Status Legalisir Diperbarui',
            'message'    => sprintf(
                'Permintaan legalisir %s (#%s) kini berstatus: %s.',
                $this->request->document_type_label ?? $this->request->document_type?->value ?? '-',
                $this->request->request_number,
                $statusLabel
            ),
            'url'        => route('my-legalizations.show', $this->request->id),
            'model_type' => LegalizationRequest::class,
            'model_id'   => $this->request->id,
        ];
    }
}
