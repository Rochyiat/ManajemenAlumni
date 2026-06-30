<?php

namespace App\Services;

use App\Models\News;
use Illuminate\Support\Facades\DB;

class NewsStatisticsService
{
    public function getByCategory(): array
    {
        $results = News::select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();

        $labels = [
            'announcement' => 'Announcement',
            'event' => 'Event',
            'achievement' => 'Achievement',
            'article' => 'Article',
            'other' => 'Other',
        ];

        $data = [];
        foreach ($labels as $key => $label) {
            $data[$label] = $results[$key] ?? 0;
        }

        return $data;
    }

    public function getMonthlyPublished(int $months = 6): array
    {
        $results = News::published()
            ->where('published_at', '>=', now()->subMonths($months))
            ->selectRaw('DATE_FORMAT(published_at, "%Y-%m") as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();

        return $results;
    }

    public function getStatusDistribution(): array
    {
        return News::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    public function getPublishedCount(): int
    {
        return News::published()->count();
    }

    public function getTotalCount(): int
    {
        return News::count();
    }
}
