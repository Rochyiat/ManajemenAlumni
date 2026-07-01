<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitAchievementRequest;
use App\Models\Achievement;
use App\Models\User;
use App\Notifications\NewAchievementSubmitted;
use App\Services\AchievementService;
use App\Services\AchievementSubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MyAchievementController extends Controller
{
    public function __construct(
        protected AchievementSubmissionService $submissionService,
        protected AchievementService $achievementService,
    ) {}

    public function index(): View
    {
        $achievements = $this->submissionService->getUserAchievements(
            auth()->id(),
            request('search'),
            request('status')
        );

        return view('my-achievements.index', compact('achievements'));
    }

    public function create(): View
    {
        $types = $this->achievementService->getTypes();
        $levels = $this->achievementService->getLevels();

        return view('my-achievements.create', compact('types', 'levels'));
    }

    public function store(SubmitAchievementRequest $request): RedirectResponse
    {
        $this->submissionService->createDraft($request->validated(), auth()->id());

        return redirect()->route('my-achievements.index')
            ->with('success', 'Achievement draft saved successfully.');
    }

    public function show(Achievement $myAchievement): View
    {
        $myAchievement->load(['alumni', 'reviewer', 'publisher']);

        return view('my-achievements.show', ['achievement' => $myAchievement]);
    }

    public function edit(Achievement $myAchievement): View
    {
        if (! $myAchievement->isEditable()) {
            abort(403, 'This achievement cannot be edited in its current status.');
        }

        $types = $this->achievementService->getTypes();
        $levels = $this->achievementService->getLevels();

        return view('my-achievements.edit', ['achievement' => $myAchievement, 'types' => $types, 'levels' => $levels]);
    }

    public function update(SubmitAchievementRequest $request, Achievement $myAchievement): RedirectResponse
    {
        $this->submissionService->updateDraft($myAchievement, $request->validated());

        return redirect()->route('my-achievements.show', $myAchievement)
            ->with('success', 'Achievement updated successfully.');
    }

    public function submit(Achievement $myAchievement): RedirectResponse
    {
        $this->submissionService->submitForReview($myAchievement);

        // Notify all operators and admins
        $myAchievement->loadMissing('alumni');
        User::role(['Administrator', 'Operator'])->each(
            fn ($user) => $user->notify(new NewAchievementSubmitted($myAchievement))
        );

        return redirect()->route('my-achievements.show', $myAchievement)
            ->with('success', 'Achievement submitted for review successfully.');
    }

    public function destroy(Achievement $myAchievement): RedirectResponse
    {
        try {
            $this->submissionService->deleteDraft($myAchievement);

            return redirect()->route('my-achievements.index')
                ->with('success', 'Achievement deleted successfully.');
        } catch (\RuntimeException $e) {
            return redirect()->route('my-achievements.index')
                ->with('error', $e->getMessage());
        }
    }
}
