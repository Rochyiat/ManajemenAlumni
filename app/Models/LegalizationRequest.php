<?php

namespace App\Models;

use App\Enums\DocumentType;
use App\Enums\LegalizationStatus;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class LegalizationRequest extends Model
{
    use HasFactory, Auditable;

    protected $fillable = [
        'request_number',
        'alumni_id',
        'document_type',
        'document_number',
        'copies',
        'purpose',
        'notes',
        'uploaded_document',
        'status',
        'verification_notes',
        'processing_notes',
        'rejection_reason',
        'verified_by',
        'processed_by',
        'completed_by',
        'submitted_at',
        'verified_at',
        'processed_at',
        'completed_at',
    ];

    protected $casts = [
        'document_type' => DocumentType::class,
        'status' => LegalizationStatus::class,
        'copies' => 'integer',
        'submitted_at' => 'datetime',
        'verified_at' => 'datetime',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // --- Relationships ---

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function completer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    // --- Scopes ---

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', LegalizationStatus::Draft);
    }

    public function scopeSubmitted(Builder $query): Builder
    {
        return $query->where('status', LegalizationStatus::Submitted);
    }

    public function scopeDocumentVerification(Builder $query): Builder
    {
        return $query->where('status', LegalizationStatus::DocumentVerification);
    }

    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('status', LegalizationStatus::Verified);
    }

    public function scopeNeedsRevision(Builder $query): Builder
    {
        return $query->where('status', LegalizationStatus::NeedsRevision);
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', LegalizationStatus::Rejected);
    }

    public function scopeProcessing(Builder $query): Builder
    {
        return $query->where('status', LegalizationStatus::Processing);
    }

    public function scopeReadyForPickup(Builder $query): Builder
    {
        return $query->where('status', LegalizationStatus::ReadyForPickup);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', LegalizationStatus::Completed);
    }

    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('status', LegalizationStatus::Archived);
    }

    public function scopePendingVerification(Builder $query): Builder
    {
        return $query->whereIn('status', [
            LegalizationStatus::Submitted,
            LegalizationStatus::DocumentVerification,
        ]);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotIn('status', [
            LegalizationStatus::Draft,
            LegalizationStatus::Rejected,
            LegalizationStatus::Archived,
        ]);
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('request_number', 'like', "%{$search}%")
                ->orWhere('document_number', 'like', "%{$search}%")
                ->orWhereHas('alumni', function ($aq) use ($search) {
                    $aq->where('full_name', 'like', "%{$search}%");
                });
        });
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['document_type'])) {
            $query->where('document_type', $filters['document_type']);
        }

        if (! empty($filters['graduation_year'])) {
            $query->whereHas('alumni', function ($q) use ($filters) {
                $q->where('graduation_year_id', $filters['graduation_year']);
            });
        }

        if (! empty($filters['submitted_from'])) {
            $query->where('submitted_at', '>=', $filters['submitted_from']);
        }

        if (! empty($filters['submitted_to'])) {
            $query->where('submitted_at', '<=', $filters['submitted_to']);
        }

        return $query;
    }

    // --- Accessors ---

    public function getUploadedDocumentUrlAttribute(): ?string
    {
        if (! $this->uploaded_document) {
            return null;
        }

        return \Storage::disk('public')->url($this->uploaded_document);
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->document_type->label();
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status->label();
    }

    public function getTypeBadgeAttribute(): string
    {
        return $this->document_type->badgeColor();
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status->badgeColor();
    }

    // --- Helpers ---

    public function isEditable(): bool
    {
        return $this->status->isEditable();
    }

    public function isSubmittable(): bool
    {
        return $this->status->isSubmittable();
    }

    public function isCancellable(): bool
    {
        return $this->status->isCancellable();
    }

    public function isReviewable(): bool
    {
        return $this->status->isReviewable();
    }

    public function isProcessable(): bool
    {
        return $this->status->isProcessable();
    }

    public function isCompletable(): bool
    {
        return $this->status->isCompletable();
    }

    public static function generateRequestNumber(): string
    {
        $year = date('Y');
        $prefix = "LEG-{$year}-";

        $lastRequest = static::where('request_number', 'like', $prefix.'%')
            ->orderByDesc('request_number')
            ->first();

        if ($lastRequest) {
            $lastNumber = (int) substr($lastRequest->request_number, -6);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix.str_pad((string) $newNumber, 6, '0', STR_PAD_LEFT);
    }

    public function getTimelineSteps(): array
    {
        return [
            ['key' => 'submitted', 'label' => 'Submitted', 'icon' => 'send'],
            ['key' => 'document_verification', 'label' => 'Verification', 'icon' => 'search'],
            ['key' => 'verified', 'label' => 'Verified', 'icon' => 'check-circle'],
            ['key' => 'processing', 'label' => 'Processing', 'icon' => 'cog'],
            ['key' => 'ready_for_pickup', 'label' => 'Ready for Pickup', 'icon' => 'package'],
            ['key' => 'completed', 'label' => 'Completed', 'icon' => 'check'],
        ];
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return $this->status->badgeColor();
    }

    public function getDocumentTypeLabelAttribute(): string
    {
        return $this->document_type->label();
    }

    private function isStatusReached(string $target): bool
    {
        $order = [
            LegalizationStatus::Draft,
            LegalizationStatus::Submitted,
            LegalizationStatus::DocumentVerification,
            LegalizationStatus::Verified,
            LegalizationStatus::Processing,
            LegalizationStatus::ReadyForPickup,
            LegalizationStatus::Completed,
            LegalizationStatus::Archived,
        ];
        $currentIdx = array_search($this->status, $order);
        $targetIdx = array_search($target, $order);

        return $currentIdx !== false && $targetIdx !== false && $currentIdx >= $targetIdx;
    }

    public function getTimelineAttribute(): array
    {
        $steps = $this->getTimelineSteps();
        $currentKey = $this->status->value;

        return array_map(function ($step) use ($currentKey) {
            $completed = $this->isStatusReached($step['key']);
            $current = $step['key'] === $currentKey;

            return [
                ...$step,
                'completed' => $completed,
                'current' => $current,
                'date' => $this->getStepDate($step['key']),
            ];
        }, $steps);
    }

    private function getStepDate(string $key): ?\Carbon\Carbon
    {
        return match ($key) {
            'submitted' => $this->submitted_at,
            'document_verification', 'verified' => $this->verified_at,
            'processing', 'ready_for_pickup', 'completed' => $this->completed_at,
            default => null,
        };
    }
}
