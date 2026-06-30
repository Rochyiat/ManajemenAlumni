<?php

namespace App\Services;

use App\Models\Achievement;
use Illuminate\Support\Facades\DB;

class AchievementStatisticsService
{
    public function getByYear(?int $limit = 10): array
    {
        $results = Achievement::whereNotNull('year')
            ->select('year', DB::raw('count(*) as total'))
            ->groupBy('year')
            ->orderByDesc('year')
            ->limit($limit)
            ->pluck('total', 'year')
            ->toArray();

        return array_reverse($results, true);
    }

    public function getByLevel(): array
    {
        $results = Achievement::select('achievement_level', DB::raw('count(*) as total'))
            ->groupBy('achievement_level')
            ->pluck('total', 'achievement_level')
            ->toArray();

        $labels = [
            'school' => 'School',
            'district' => 'District',
            'city' => 'City',
            'provincial' => 'Provincial',
            'national' => 'National',
            'international' => 'International',
        ];

        $data = [];
        foreach ($labels as $key => $label) {
            $data[$label] = $results[$key] ?? 0;
        }

        return $data;
    }

    public function getByType(): array
    {
        $results = Achievement::select('achievement_type', DB::raw('count(*) as total'))
            ->groupBy('achievement_type')
            ->pluck('total', 'achievement_type')
            ->toArray();

        $labels = [
            'academic' => 'Academic',
            'non_academic' => 'Non-Academic',
            'sports' => 'Sports',
            'art' => 'Art',
            'other' => 'Other',
        ];

        $data = [];
        foreach ($labels as $key => $label) {
            $data[$label] = $results[$key] ?? 0;
        }

        return $data;
    }

    public function getByStatus(): array
    {
        return Achievement::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    public function getFeaturedCount(): int
    {
        return Achievement::featured()->count();
    }

    public function getPublishedCount(): int
    {
        return Achievement::published()->count();
    }

    public function getTotalCount(): int
    {
        return Achievement::count();
    }
}
