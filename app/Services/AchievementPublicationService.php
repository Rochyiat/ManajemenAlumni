<?php

namespace App\Services;

use App\Enums\AchievementStatus;
use App\Models\Achievement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AchievementPublicationService
{
    public function getApprovedForPublication(
        ?string $search = null,
        string $sort = 'desc',
        int $perPage = 12,
    ): LengthAwarePaginator {
        $query = Achievement::where('status', AchievementStatus::Approved)
            ->with(['alumni', 'reviewer']);

        if ($search) {
            $query->search($search);
        }

        if ($sort === 'asc') {
            $query->oldest('achievement_date');
        } else {
            $query->latest('achievement_date');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function publish(Achievement $achievement): Achievement
    {
        if ($achievement->status !== AchievementStatus::Approved) {
            throw new \RuntimeException('Only approved achievements can be published.');
        }

        $achievement->update([
            'is_published' => true,
            'published_at' => $achievement->published_at ?? now(),
            'published_by' => auth()->id(),
        ]);

        return $achievement->fresh();
    }

    public function unpublish(Achievement $achievement): Achievement
    {
        $achievement->update([
            'is_published' => false,
        ]);

        return $achievement->fresh();
    }

    public function toggleFeatured(Achievement $achievement): Achievement
    {
        $achievement->update([
            'is_featured' => ! $achievement->is_featured,
        ]);

        return $achievement->fresh();
    }

    public function archive(Achievement $achievement): Achievement
    {
        $achievement->update([
            'status' => AchievementStatus::Archived,
            'is_published' => false,
        ]);

        return $achievement->fresh();
    }

    public function getPublicationStats(): array
    {
        return [
            'approved' => Achievement::approved()->where('is_published', false)->count(),
            'published' => Achievement::published()->count(),
            'featured' => Achievement::featured()->count(),
            'archived' => Achievement::archived()->count(),
        ];
    }
}
