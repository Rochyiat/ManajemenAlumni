<?php

namespace App\Services;

use App\Enums\AchievementStatus;
use App\Models\Achievement;
use App\Models\Alumni;
use App\Models\Job;
use App\Models\LegalizationRequest;
use App\Models\News;
use App\Models\TracerStudy;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getAdminStats(): array
    {
        return [
            'total_alumni' => Alumni::count(),
            'total_graduation_years' => Alumni::distinct('graduation_year_id')->count('graduation_year_id'),
            'total_tracer_studies' => TracerStudy::count(),
            'total_legalization_requests' => LegalizationRequest::count(),
            'total_achievements' => Achievement::count(),
            'published_achievements' => Achievement::published()->count(),
            'featured_achievements' => Achievement::featured()->count(),
            'pending_reviews' => Achievement::submitted()->count() + Achievement::underReview()->count(),
        ];
    }

    public function getAdminChartData(): array
    {
        $alumniByYear = Alumni::join('graduation_years', 'alumnis.graduation_year_id', '=', 'graduation_years.id')
            ->select('graduation_years.year as label', DB::raw('count(*) as total'))
            ->groupBy('graduation_years.year')
            ->orderBy('graduation_years.year')
            ->pluck('total', 'label')
            ->toArray();

        $alumniByStatus = Alumni::select('employment_status', DB::raw('count(*) as total'))
            ->groupBy('employment_status')
            ->pluck('total', 'employment_status')
            ->toArray();

        $statusLabels = [
            'kuliah' => 'College',
            'bekerja' => 'Working',
            'wirausaha' => 'Entrepreneur',
            'belum_bekerja' => 'Unemployed',
        ];

        $statusData = [];
        foreach ($statusLabels as $key => $label) {
            $statusData[$label] = $alumniByStatus[$key] ?? 0;
        }

        return [
            'alumni_by_year' => [
                'labels' => array_keys($alumniByYear),
                'data' => array_values($alumniByYear),
            ],
            'alumni_by_status' => [
                'labels' => array_keys($statusData),
                'data' => array_values($statusData),
            ],
        ];
    }

    public function getOperatorStats(): array
    {
        return [
            'pending_validation' => Alumni::whereNull('user_id')->count(),
            'pending_legalization' => LegalizationRequest::pendingVerification()->count(),
            'total_alumni' => Alumni::count(),
            'pending_reviews' => Achievement::submitted()->count() + Achievement::underReview()->count(),
        ];
    }

    public function getRecentLegalizationRequests(int $limit = 5): Collection
    {
        return LegalizationRequest::with('alumni')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getPrincipalStats(): array
    {
        return [
            'total_alumni' => Alumni::count(),
            'total_graduation_years' => Alumni::distinct('graduation_year_id')->count('graduation_year_id'),
            'total_tracer_studies' => TracerStudy::count(),
            'published_achievements' => Achievement::published()->count(),
        ];
    }

    public function getPrincipalChartData(): array
    {
        return $this->getAdminChartData();
    }

    public function getAlumniStats(User $user): array
    {
        $alumni = $user->alumni;

        $achievementStats = [
            'total_submissions' => 0,
            'draft' => 0,
            'submitted' => 0,
            'under_review' => 0,
            'needs_revision' => 0,
            'approved' => 0,
            'rejected' => 0,
        ];

        if ($alumni) {
            $achievementStats['total_submissions'] = $alumni->achievements()->count();
            $achievementStats['draft'] = $alumni->achievements()->draft()->count();
            $achievementStats['submitted'] = $alumni->achievements()->submitted()->count();
            $achievementStats['under_review'] = $alumni->achievements()->underReview()->count();
            $achievementStats['needs_revision'] = $alumni->achievements()->needsRevision()->count();
            $achievementStats['approved'] = $alumni->achievements()->approved()->count();
            $achievementStats['rejected'] = $alumni->achievements()->rejected()->count();
        }

        $legalizationStats = [
            'total' => 0,
            'pending' => 0,
            'processing' => 0,
            'completed' => 0,
        ];

        if ($alumni) {
            $legalizationStats['total'] = $alumni->legalizationRequests()->count();
            $legalizationStats['pending'] = $alumni->legalizationRequests()->whereIn('status', [
                \App\Enums\LegalizationStatus::Submitted,
                \App\Enums\LegalizationStatus::DocumentVerification,
                \App\Enums\LegalizationStatus::Verified,
                \App\Enums\LegalizationStatus::NeedsRevision,
            ])->count();
            $legalizationStats['processing'] = $alumni->legalizationRequests()->processing()->count();
            $legalizationStats['completed'] = $alumni->legalizationRequests()->completed()->count();
        }

        return [
            'has_profile' => $alumni !== null,
            'tracer_study_status' => $alumni ? $alumni->tracerStudies()->exists() : false,
            'legalization_count' => $legalizationStats['total'],
            'legalization_stats' => $legalizationStats,
            'active_vacancies' => Job::active()->count(),
            'latest_news' => News::published()->count(),
            'published_achievements' => Achievement::published()->count(),
            'achievement_stats' => $achievementStats,
        ];
    }

    public function getLatestNewsForAlumni(int $limit = 5): Collection
    {
        return News::latestPublished($limit)->with('author')->get();
    }

    public function getLatestFeaturedAchievements(int $limit = 3): Collection
    {
        return Achievement::published()
            ->featured()
            ->with(['alumni.department', 'alumni.graduationYear'])
            ->latest('achievement_date')
            ->limit($limit)
            ->get();
    }

    public function getAlumniRecentSubmissions(User $user, int $limit = 5): Collection
    {
        $alumni = $user->alumni;

        if (! $alumni) {
            return collect();
        }

        return $alumni->achievements()
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getAlumniProfile(User $user): ?array
    {
        $alumni = $user->alumni;

        if (! $alumni) {
            return null;
        }

        return [
            'full_name' => $alumni->full_name,
            'email' => $user->email,
            'department' => $alumni->department?->name,
            'graduation_year' => $alumni->graduationYear?->year,
        ];
    }
}
