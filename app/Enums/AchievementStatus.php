<?php

namespace App\Enums;

enum AchievementStatus: string
{
    case Draft = 'draft';
    case Submitted = 'submitted';
    case UnderReview = 'under_review';
    case NeedsRevision = 'needs_revision';
    case Approved = 'approved';
    case Rejected = 'rejected';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Submitted',
            self::UnderReview => 'Under Review',
            self::NeedsRevision => 'Needs Revision',
            self::Approved => 'Approved',
            self::Rejected => 'Rejected',
            self::Archived => 'Archived',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::Draft => 'bg-gray-100 text-gray-800',
            self::Submitted => 'bg-blue-100 text-blue-800',
            self::UnderReview => 'bg-yellow-100 text-yellow-800',
            self::NeedsRevision => 'bg-orange-100 text-orange-800',
            self::Approved => 'bg-green-100 text-green-800',
            self::Rejected => 'bg-red-100 text-red-800',
            self::Archived => 'bg-purple-100 text-purple-800',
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

    public function isReviewable(): bool
    {
        return in_array($this, [self::Submitted, self::UnderReview]);
    }
}
