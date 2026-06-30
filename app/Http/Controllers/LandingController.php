<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Alumni;
use App\Models\News;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'total_alumni' => Alumni::count(),
            'total_achievements' => Achievement::published()->count(),
            'featured_achievements' => Achievement::published()->featured()->count(),
            'total_news' => News::published()->count(),
        ];

        $featuredAchievements = Achievement::published()
            ->featured()
            ->with(['alumni.department', 'alumni.graduationYear'])
            ->latest('achievement_date')
            ->limit(6)
            ->get();

        $latestNews = News::published()
            ->with('author')
            ->latest('published_at')
            ->limit(6)
            ->get();

        return view('landing', compact('stats', 'featuredAchievements', 'latestNews'));
    }
}
