<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAchievementRequest;
use App\Http\Requests\UpdateAchievementRequest;
use App\Models\Achievement;
use App\Services\AchievementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AchievementController extends Controller
{
    public function __construct(
        protected AchievementService $achievementService,
    ) {}

    public function index(): View
    {
        $achievements = $this->achievementService->getPaginated(
            request('search'),
            array_filter([
                'achievement_type' => request('achievement_type'),
                'achievement_level' => request('achievement_level'),
                'status' => request('status'),
                'is_featured' => request('is_featured'),
                'year' => request('year'),
            ]),
            request('sort', 'desc'),
        );

        $stats = $this->achievementService->getStats();
        $types = $this->achievementService->getTypes();
        $levels = $this->achievementService->getLevels();
        $years = $this->achievementService->getYears();

        return view('achievements.index', compact('achievements', 'stats', 'types', 'levels', 'years'));
    }

    public function create(): View
    {
        $types = $this->achievementService->getTypes();
        $levels = $this->achievementService->getLevels();
        $alumni = \App\Models\Alumni::orderBy('full_name')->get(['id', 'full_name']);

        return view('achievements.create', compact('types', 'levels', 'alumni'));
    }

    public function store(StoreAchievementRequest $request): RedirectResponse
    {
        $this->achievementService->create($request->validated(), auth()->id());

        return redirect()->route('achievements.index')
            ->with('success', 'Achievement created successfully.');
    }

    public function show(Achievement $achievement): View
    {
        $achievement->load(['alumni.department', 'alumni.graduationYear', 'creator', 'reviewer', 'publisher']);

        return view('achievements.show', compact('achievement'));
    }

    public function edit(Achievement $achievement): View
    {
        $achievement->load('alumni');
        $types = $this->achievementService->getTypes();
        $levels = $this->achievementService->getLevels();
        $alumni = \App\Models\Alumni::orderBy('full_name')->get(['id', 'full_name']);

        return view('achievements.edit', compact('achievement', 'types', 'levels', 'alumni'));
    }

    public function update(UpdateAchievementRequest $request, Achievement $achievement): RedirectResponse
    {
        $this->achievementService->update($achievement, $request->validated());

        return redirect()->route('achievements.index')
            ->with('success', 'Achievement updated successfully.');
    }

    public function destroy(Achievement $achievement): RedirectResponse
    {
        $this->achievementService->delete($achievement);

        return redirect()->route('achievements.index')
            ->with('success', 'Achievement deleted successfully.');
    }

    public function toggleFeatured(Achievement $achievement): RedirectResponse
    {
        $this->achievementService->toggleFeatured($achievement);

        $status = $achievement->fresh()->is_featured ? 'featured' : 'unfeatured';

        return redirect()->route('achievements.index')
            ->with('success', "Achievement {$status} successfully.");
    }

    public function togglePublished(Achievement $achievement): RedirectResponse
    {
        $this->achievementService->togglePublished($achievement);

        $status = $achievement->fresh()->is_published ? 'published' : 'unpublished';

        return redirect()->route('achievements.index')
            ->with('success', "Achievement {$status} successfully.");
    }

    public function archive(Achievement $achievement): RedirectResponse
    {
        $this->achievementService->archive($achievement);

        return redirect()->route('achievements.index')
            ->with('success', 'Achievement archived successfully.');
    }
}
