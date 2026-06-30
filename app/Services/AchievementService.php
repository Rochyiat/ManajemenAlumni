<?php

namespace App\Services;

use App\Enums\AchievementStatus;
use App\Models\Achievement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class AchievementService
{
    public function __construct(
        protected AchievementFilterService $filterService,
    ) {}

    public function getPaginated(
        ?string $search = null,
        array $filters = [],
        string $sort = 'desc',
        int $perPage = 12,
    ): LengthAwarePaginator {
        $query = Achievement::with(['alumni', 'creator', 'reviewer', 'publisher']);

        $query->search($search);
        $this->filterService->apply($query, $filters);

        if ($sort === 'asc') {
            $query->oldest('achievement_date');
        } else {
            $query->latest('achievement_date');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function getPublicPaginated(
        ?string $search = null,
        array $filters = [],
        string $sort = 'desc',
        int $perPage = 12,
    ): LengthAwarePaginator {
        $query = Achievement::published()->with(['alumni.department', 'alumni.graduationYear']);

        $query->search($search);
        $this->filterService->apply($query, $filters);

        $query->orderByRaw('is_featured DESC, achievement_date DESC');

        return $query->paginate($perPage)->withQueryString();
    }

    public function create(array $data, int $createdBy): Achievement
    {
        $data['slug'] = Achievement::generateSlug($data['title']);
        $data['created_by'] = $createdBy;

        if (! isset($data['status'])) {
            $data['status'] = AchievementStatus::Draft;
        }

        if (! isset($data['is_featured'])) {
            $data['is_featured'] = false;
        }

        if (! isset($data['is_published'])) {
            $data['is_published'] = false;
        }

        if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
            $data['photo'] = $data['photo']->store('achievements', 'public');
        }

        if (isset($data['evidence_file']) && $data['evidence_file'] instanceof UploadedFile) {
            $data['evidence_file'] = $data['evidence_file']->store('achievements/evidence', 'public');
        }

        if (
            ($data['status'] === AchievementStatus::Approved)
            && $data['is_published']
            && empty($data['published_at'])
        ) {
            $data['published_at'] = now();
        }

        if (empty($data['year']) && ! empty($data['achievement_date'])) {
            $data['year'] = \Carbon\Carbon::parse($data['achievement_date'])->year;
        }

        return Achievement::create($data);
    }

    public function update(Achievement $achievement, array $data): Achievement
    {
        if (isset($data['title']) && $data['title'] !== $achievement->title) {
            $data['slug'] = Achievement::generateSlug($data['title']);
        }

        if (isset($data['photo']) && $data['photo'] instanceof UploadedFile) {
            if ($achievement->photo) {
                Storage::disk('public')->delete($achievement->photo);
            }
            $data['photo'] = $data['photo']->store('achievements', 'public');
        }

        if (isset($data['evidence_file']) && $data['evidence_file'] instanceof UploadedFile) {
            if ($achievement->evidence_file) {
                Storage::disk('public')->delete($achievement->evidence_file);
            }
            $data['evidence_file'] = $data['evidence_file']->store('achievements/evidence', 'public');
        }

        if (empty($data['year']) && ! empty($data['achievement_date'])) {
            $data['year'] = \Carbon\Carbon::parse($data['achievement_date'])->year;
        }

        $achievement->update($data);

        return $achievement;
    }

    public function delete(Achievement $achievement): bool
    {
        if ($achievement->photo) {
            Storage::disk('public')->delete($achievement->photo);
        }

        if ($achievement->evidence_file) {
            Storage::disk('public')->delete($achievement->evidence_file);
        }

        return $achievement->delete();
    }

    public function toggleFeatured(Achievement $achievement): Achievement
    {
        $achievement->update([
            'is_featured' => ! $achievement->is_featured,
        ]);

        return $achievement;
    }

    public function togglePublished(Achievement $achievement): Achievement
    {
        $newState = ! $achievement->is_published;

        $updateData = ['is_published' => $newState];

        if ($newState && $achievement->status === AchievementStatus::Approved) {
            $updateData['published_at'] = $achievement->published_at ?? now();
            $updateData['published_by'] = auth()->id();
        }

        $achievement->update($updateData);

        return $achievement;
    }

    public function getStats(): array
    {
        return [
            'total' => Achievement::count(),
            'draft' => Achievement::draft()->count(),
            'submitted' => Achievement::submitted()->count(),
            'under_review' => Achievement::underReview()->count(),
            'needs_revision' => Achievement::needsRevision()->count(),
            'approved' => Achievement::approved()->count(),
            'rejected' => Achievement::rejected()->count(),
            'published' => Achievement::published()->count(),
            'archived' => Achievement::archived()->count(),
            'featured' => Achievement::featured()->count(),
        ];
    }

    public function getTypes(): Collection
    {
        return collect(\App\Enums\AchievementType::cases())->map(fn ($t) => [
            'value' => $t->value,
            'label' => $t->label(),
        ]);
    }

    public function getLevels(): Collection
    {
        return collect(\App\Enums\AchievementLevel::cases())->map(fn ($l) => [
            'value' => $l->value,
            'label' => $l->label(),
        ]);
    }

    public function getYears(): Collection
    {
        return Achievement::whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');
    }

    public function getFeatured(int $limit = 6): Collection
    {
        return Achievement::published()
            ->featured()
            ->with(['alumni.department', 'alumni.graduationYear'])
            ->orderByRaw('is_featured DESC, achievement_date DESC')
            ->limit($limit)
            ->get();
    }

    public function getLatestPublished(int $limit = 6): Collection
    {
        return Achievement::published()
            ->with(['alumni.department', 'alumni.graduationYear'])
            ->orderByRaw('is_featured DESC, achievement_date DESC')
            ->limit($limit)
            ->get();
    }

    public function getRelatedAchievements(Achievement $achievement, int $limit = 4): Collection
    {
        return Achievement::published()
            ->where('id', '!=', $achievement->id)
            ->where(function ($q) use ($achievement) {
                $q->where('achievement_type', $achievement->achievement_type)
                    ->orWhere('achievement_level', $achievement->achievement_level);
            })
            ->with(['alumni.department', 'alumni.graduationYear'])
            ->latest('achievement_date')
            ->limit($limit)
            ->get();
    }
}
