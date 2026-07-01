<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewAchievementRequest;
use App\Models\Achievement;
use App\Notifications\AchievementApproved;
use App\Notifications\AchievementNeedsRevision;
use App\Notifications\AchievementRejected;
use App\Services\AchievementReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AchievementReviewController extends Controller
{
    public function __construct(
        protected AchievementReviewService $reviewService,
    ) {}

    public function index(): View
    {
        $achievements = $this->reviewService->getPendingReview(
            request('search'),
            request('status'),
            request('sort', 'desc')
        );

        $stats = $this->reviewService->getReviewStats();

        return view('achievement-reviews.index', compact('achievements', 'stats'));
    }

    public function show(Achievement $achievement): View
    {
        $achievement->load(['alumni', 'creator', 'reviewer', 'publisher']);

        return view('achievement-reviews.show', compact('achievement'));
    }

    public function startReview(Achievement $achievement): RedirectResponse
    {
        $this->reviewService->startReview($achievement);

        return redirect()->route('achievement-reviews.show', $achievement)
            ->with('success', 'Review started successfully.');
    }

    public function requestRevision(Achievement $achievement, ReviewAchievementRequest $request): RedirectResponse
    {
        $this->reviewService->requestRevision($achievement, $request->validated()['review_notes']);

        // Notify the alumni
        $achievement->loadMissing('alumni.user');
        if ($user = $achievement->alumni?->user) {
            $user->notify(new AchievementNeedsRevision($achievement));
        }

        return redirect()->route('achievement-reviews.show', $achievement)
            ->with('success', 'Revision requested successfully.');
    }

    public function approve(Achievement $achievement): RedirectResponse
    {
        $this->reviewService->approve($achievement);

        // Notify the alumni
        $achievement->loadMissing('alumni.user');
        if ($user = $achievement->alumni?->user) {
            $user->notify(new AchievementApproved($achievement));
        }

        return redirect()->route('achievement-reviews.show', $achievement)
            ->with('success', 'Achievement approved successfully.');
    }

    public function reject(Achievement $achievement, ReviewAchievementRequest $request): RedirectResponse
    {
        $this->reviewService->reject($achievement, $request->validated()['review_notes']);

        // Notify the alumni
        $achievement->loadMissing('alumni.user');
        if ($user = $achievement->alumni?->user) {
            $user->notify(new AchievementRejected($achievement));
        }

        return redirect()->route('achievement-reviews.show', $achievement)
            ->with('success', 'Achievement rejected successfully.');
    }
}
