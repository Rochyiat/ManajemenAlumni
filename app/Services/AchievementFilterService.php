<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;

class AchievementFilterService
{
    public function apply(Builder $query, array $filters): Builder
    {
        if (! empty($filters['achievement_type'])) {
            $query->where('achievement_type', $filters['achievement_type']);
        }

        if (! empty($filters['achievement_level'])) {
            $query->where('achievement_level', $filters['achievement_level']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['is_featured']) && $filters['is_featured'] !== '') {
            $query->where('is_featured', filter_var($filters['is_featured'], FILTER_VALIDATE_BOOLEAN));
        }

        if (isset($filters['is_published']) && $filters['is_published'] !== '') {
            $query->where('is_published', filter_var($filters['is_published'], FILTER_VALIDATE_BOOLEAN));
        }

        if (! empty($filters['year'])) {
            $query->where('year', $filters['year']);
        }

        return $query;
    }
}
