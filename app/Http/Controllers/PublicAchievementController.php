<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Services\AchievementService;
use Illuminate\View\View;

class PublicAchievementController extends Controller
{
    public function __construct(
        protected AchievementService $achievementService,
    ) {}

    public function index(): View
    {
        $achievements = $this->achievementService->getPublicPaginated(
            request('search'),
            array_filter([
                'achievement_type' => request('achievement_type'),
                'achievement_level' => request('achievement_level'),
                'year' => request('year'),
            ]),
            request('sort', 'desc'),
        );

        $types = $this->achievementService->getTypes();
        $levels = $this->achievementService->getLevels();
        $years = $this->achievementService->getYears();

        return view('public-achievements.index', compact('achievements', 'types', 'levels', 'years'));
    }

    public function show(Achievement $achievement): View
    {
        if (! $achievement->isPublished()) {
            abort(404);
        }

        $achievement->load(['alumni.department', 'alumni.graduationYear']);

        $relatedAchievements = $this->achievementService->getRelatedAchievements($achievement, 4);

        return view('public-achievements.show', compact('achievement', 'relatedAchievements'));
    }
}
