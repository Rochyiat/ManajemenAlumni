<?php

namespace App\Enums;

enum LegalizationStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case DocumentVerification = 'document_verification';
    case Verified = 'verified';
    case NeedsRevision = 'needs_revision';
    case Rejected = 'rejected';
    case Processing = 'processing';
    case ReadyForPickup = 'ready_for_pickup';
    case Completed = 'completed';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Submitted',
            self::DocumentVerification => 'Document Verification',
            self::Verified => 'Verified',
            self::NeedsRevision => 'Needs Revision',
            self::Rejected => 'Rejected',
            self::Processing => 'Processing',
            self::ReadyForPickup => 'Ready for Pickup',
            self::Completed => 'Completed',
            self::Archived => 'Archived',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Draft => 'bg-gray-100 text-gray-800',
            self::Submitted => 'bg-blue-100 text-blue-800',
            self::DocumentVerification => 'bg-yellow-100 text-yellow-800',
            self::Verified => 'bg-teal-100 text-teal-800',
            self::NeedsRevision => 'bg-orange-100 text-orange-800',
            self::Rejected => 'bg-red-100 text-red-800',
            self::Processing => 'bg-indigo-100 text-indigo-800',
            self::ReadyForPickup => 'bg-purple-100 text-purple-800',
            self::Completed => 'bg-green-100 text-green-800',
            self::Archived => 'bg-slate-100 text-slate-800',
        };
    }

    public function isEditable(): bool
    {
        return in_array($this, [self::Draft, self::NeedsRevision]);
    }

    public function isSubmittable(): bool
    {
        return in_array($this, [self::Draft, self::NeedsRevision]);
    }

    public function isCancellable(): bool
    {
        return in_array($this, [self::Draft, self::Submitted]);
    }

    public function isReviewable(): bool
    {
        return in_array($this, [self::Submitted, self::DocumentVerification]);
    }

    public function isProcessable(): bool
    {
        return $this === self::Verified;
    }

    public function isCompletable(): bool
    {
        return in_array($this, [self::Processing, self::ReadyForPickup]);
    }

    public function timelinePosition(): int
    {
        return match ($this) {
            self::Draft => 0,
            self::Submitted => 1,
            self::DocumentVerification => 2,
            self::Verified => 3,
            self::NeedsRevision => 3,
            self::Rejected => 3,
            self::Processing => 4,
            self::ReadyForPickup => 5,
            self::Completed => 6,
            self::Archived => 7,
        };
    }
}
