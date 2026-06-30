<?php

namespace App\Services;

use App\Models\Alumni;
use App\Models\Department;
use App\Models\GraduationYear;
use Illuminate\Support\Facades\DB;

class DashboardStatisticsService
{
    public function __construct(
        protected TracerStatisticsService $tracerStats,
        protected LegalizationStatisticsService $legalizationStats,
        protected AchievementStatisticsService $achievementStats,
        protected CareerStatisticsService $careerStats,
        protected NewsStatisticsService $newsStats,
    ) {}

    public function getAlumniByGraduationYear(): array
    {
        $results = Alumni::join('graduation_years', 'alumnis.graduation_year_id', '=', 'graduation_years.id')
            ->select('graduation_years.year as label', DB::raw('count(*) as total'))
            ->groupBy('graduation_years.year')
            ->orderBy('graduation_years.year')
            ->pluck('total', 'label')
            ->toArray();

        return [
            'labels' => array_keys($results),
            'data' => array_values($results),
        ];
    }

    public function getAlumniByDepartment(): array
    {
        $results = Alumni::join('departments', 'alumnis.department_id', '=', 'departments.id')
            ->select('departments.name as label', DB::raw('count(*) as total'))
            ->groupBy('departments.name')
            ->orderByDesc('total')
            ->pluck('total', 'label')
            ->toArray();

        return [
            'labels' => array_keys($results),
            'data' => array_values($results),
        ];
    }

    public function getAlumniByGender(): array
    {
        $results = Alumni::select('gender', DB::raw('count(*) as total'))
            ->groupBy('gender')
            ->pluck('total', 'gender')
            ->toArray();

        return [
            'labels' => array_keys($results),
            'data' => array_values($results),
        ];
    }

    public function getAlumniByCity(): array
    {
        $results = Alumni::whereNotNull('address')
            ->select('address', DB::raw('count(*) as total'))
            ->groupBy('address')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('total', 'address')
            ->toArray();

        return [
            'labels' => array_keys($results),
            'data' => array_values($results),
        ];
    }

    public function getSummaryCards(): array
    {
        return [
            'total_alumni' => Alumni::count(),
            'total_departments' => Department::count(),
            'total_graduation_years' => GraduationYear::count(),
            'total_tracer_studies' => $this->tracerStats->getTotalResponses(),
            'tracer_response_rate' => $this->tracerStats->getResponseRate(),
            'total_legalization_requests' => $this->legalizationStats->getAdminStats()['total'],
            'pending_legalization' => $this->legalizationStats->getAdminStats()['pending_verification'],
            'total_published_news' => $this->newsStats->getPublishedCount(),
            'total_job_vacancies' => $this->careerStats->getPublishedCount(),
            'total_achievements' => $this->achievementStats->getTotalCount(),
            'published_achievements' => $this->achievementStats->getPublishedCount(),
            'featured_achievements' => $this->achievementStats->getFeaturedCount(),
        ];
    }

    public function getFullStatistics(array $filters = []): array
    {
        $graduationYearId = $filters['graduation_year'] ?? null;
        $departmentId = $filters['department'] ?? null;

        return [
            'summary' => $this->getSummaryCards(),
            'alumni_by_year' => $this->getAlumniByGraduationYear(),
            'alumni_by_department' => $this->getAlumniByDepartment(),
            'alumni_by_gender' => $this->getAlumniByGender(),
            'alumni_by_city' => $this->getAlumniByCity(),
            'tracer_employment' => $this->tracerStats->getEmploymentStatusDistribution($graduationYearId, $departmentId),
            'tracer_salary' => $this->tracerStats->getSalaryDistribution($graduationYearId, $departmentId),
            'tracer_industry' => $this->tracerStats->getIndustryDistribution($graduationYearId, $departmentId),
            'tracer_university' => $this->tracerStats->getUniversityDistribution($graduationYearId, $departmentId),
            'legalization_stats' => $this->legalizationStats->getAdminStats(),
            'legalization_by_status' => $this->getLegalizationByStatus(),
            'legalization_monthly' => $this->legalizationStats->getMonthlyStats(),
            'achievement_by_year' => $this->achievementStats->getByYear(),
            'achievement_by_level' => $this->achievementStats->getByLevel(),
            'achievement_by_type' => $this->achievementStats->getByType(),
            'career_by_industry' => $this->careerStats->getByIndustry(),
            'career_by_type' => $this->careerStats->getByEmploymentType(),
            'career_by_mode' => $this->careerStats->getByWorkMode(),
            'career_status' => $this->careerStats->getStatusDistribution(),
            'news_by_category' => $this->newsStats->getByCategory(),
            'news_monthly' => $this->newsStats->getMonthlyPublished(),
        ];
    }

    private function getLegalizationByStatus(): array
    {
        return \App\Models\LegalizationRequest::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }
}
