<?php

namespace App\Services;

use App\Enums\AchievementStatus;
use App\Models\Achievement;
use App\Models\Alumni;
use App\Models\User;
use App\Notifications\NewAchievementSubmitted;
use Illuminate\Http\UploadedFile;

class AchievementSubmissionService
{
    public function __construct(
        protected AchievementService $achievementService,
    ) {}

    public function createDraft(array $data, int $userId): Achievement
    {
        $alumni = Alumni::where('user_id', $userId)->firstOrFail();

        $data['alumni_id'] = $alumni->id;
        $data['status'] = AchievementStatus::Draft;

        return $this->achievementService->create($data, $userId);
    }

    public function updateDraft(Achievement $achievement, array $data): Achievement
    {
        if (! $achievement->isEditable()) {
            throw new \RuntimeException('This achievement cannot be edited in its current status.');
        }

        $data['status'] = AchievementStatus::Draft;

        return $this->achievementService->update($achievement, $data);
    }

    public function submitForReview(Achievement $achievement): Achievement
    {
        if (! $achievement->isSubmittable()) {
            throw new \RuntimeException('This achievement cannot be submitted for review.');
        }

        $achievement->update([
            'status' => AchievementStatus::Submitted,
        ]);

        $fresh = $achievement->fresh(['alumni']);

        // Notify all Administrators and Operators
        User::role(['Administrator', 'Operator'])->each(
            fn ($user) => $user->notify(new NewAchievementSubmitted($fresh))
        );

        return $fresh;
    }

    public function resubmitAfterRevision(Achievement $achievement, array $data): Achievement
    {
        if ($achievement->status !== AchievementStatus::NeedsRevision) {
            throw new \RuntimeException('This achievement does not need revision.');
        }

        $data['status'] = AchievementStatus::Submitted;
        $data['review_notes'] = null;

        return $this->achievementService->update($achievement, $data);
    }

    public function deleteDraft(Achievement $achievement): bool
    {
        if ($achievement->status !== AchievementStatus::Draft) {
            throw new \RuntimeException('Only draft achievements can be deleted.');
        }

        return $this->achievementService->delete($achievement);
    }

    public function getUserAchievements(int $userId, ?string $search = null, ?string $status = null)
    {
        $alumni = Alumni::where('user_id', $userId)->first();

        if (! $alumni) {
            return collect();
        }

        $query = Achievement::where('alumni_id', $alumni->id)
            ->with(['alumni', 'reviewer', 'publisher']);

        if ($search) {
            $query->search($search);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->latest()->paginate(12)->withQueryString();
    }
}
