<?php

namespace App\Services;

use App\Enums\AchievementStatus;
use App\Models\Achievement;
use App\Notifications\AchievementApproved;
use App\Notifications\AchievementNeedsRevision;
use App\Notifications\AchievementRejected;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AchievementReviewService
{
    public function getPendingReview(
        ?string $search = null,
        ?string $status = null,
        string $sort = 'desc',
        int $perPage = 12,
    ): LengthAwarePaginator {
        $query = Achievement::whereIn('status', [
            AchievementStatus::Submitted,
            AchievementStatus::UnderReview,
        ])->with(['alumni', 'creator']);

        if ($search) {
            $query->search($search);
        }

        if ($status && in_array($status, ['submitted', 'under_review'])) {
            $query->where('status', $status);
        }

        if ($sort === 'asc') {
            $query->oldest('created_at');
        } else {
            $query->latest('created_at');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function startReview(Achievement $achievement): Achievement
    {
        if ($achievement->status !== AchievementStatus::Submitted) {
            throw new \RuntimeException('Only submitted achievements can be reviewed.');
        }

        $achievement->update([
            'status'      => AchievementStatus::UnderReview,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return $achievement->fresh();
    }

    public function requestRevision(Achievement $achievement, string $notes): Achievement
    {
        if (! $achievement->isReviewable()) {
            throw new \RuntimeException('This achievement is not in a reviewable state.');
        }

        $achievement->update([
            'status'      => AchievementStatus::NeedsRevision,
            'review_notes' => $notes,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        $fresh = $achievement->fresh(['alumni.user']);

        // Notify the alumni
        if ($fresh->alumni?->user) {
            $fresh->alumni->user->notify(new AchievementNeedsRevision($fresh));
        }

        return $fresh;
    }

    public function approve(Achievement $achievement): Achievement
    {
        if (! $achievement->isReviewable()) {
            throw new \RuntimeException('This achievement is not in a reviewable state.');
        }

        $achievement->update([
            'status'      => AchievementStatus::Approved,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        $fresh = $achievement->fresh(['alumni.user']);

        // Notify the alumni
        if ($fresh->alumni?->user) {
            $fresh->alumni->user->notify(new AchievementApproved($fresh));
        }

        return $fresh;
    }

    public function reject(Achievement $achievement, string $notes): Achievement
    {
        if (! $achievement->isReviewable()) {
            throw new \RuntimeException('This achievement is not in a reviewable state.');
        }

        $achievement->update([
            'status'      => AchievementStatus::Rejected,
            'review_notes' => $notes,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        $fresh = $achievement->fresh(['alumni.user']);

        // Notify the alumni
        if ($fresh->alumni?->user) {
            $fresh->alumni->user->notify(new AchievementRejected($fresh));
        }

        return $fresh;
    }

    public function getReviewStats(): array
    {
        return [
            'pending'        => Achievement::submitted()->count(),
            'in_review'      => Achievement::underReview()->count(),
            'needs_revision' => Achievement::needsRevision()->count(),
            'approved'       => Achievement::approved()->count(),
            'rejected'       => Achievement::rejected()->count(),
        ];
    }
}
