<?php

namespace App\Services;

use App\Models\Alumni;
use App\Models\TracerStudy;

class ExecutiveDashboardService
{
    public function __construct(
        protected DashboardStatisticsService $dashboardStats,
        protected TracerStatisticsService $tracerStats,
        protected LegalizationStatisticsService $legalizationStats,
        protected AchievementStatisticsService $achievementStats,
        protected CareerStatisticsService $careerStats,
    ) {}

    public function getKPIs(): array
    {
        $totalAlumni = Alumni::count();
        $employmentStatus = $this->tracerStats->getEmploymentStatusDistribution();
        $totalTracer = array_sum($employmentStatus);

        $working = $employmentStatus['Working'] ?? 0;
        $college = $employmentStatus['College'] ?? 0;
        $entrepreneur = $employmentStatus['Entrepreneur'] ?? 0;

        $employmentRate = $totalTracer > 0 ? round(($working / $totalTracer) * 100, 1) : 0;
        $higherEducationRate = $totalTracer > 0 ? round(($college / $totalTracer) * 100, 1) : 0;
        $entrepreneurshipRate = $totalTracer > 0 ? round(($entrepreneur / $totalTracer) * 100, 1) : 0;

        $activeAlumni = Alumni::where('employment_status', 'bekerja')
            ->orWhere('employment_status', 'kuliah')
            ->orWhere('employment_status', 'wirausaha')
            ->count();

        return [
            'total_alumni' => $totalAlumni,
            'employment_rate' => $employmentRate,
            'higher_education_rate' => $higherEducationRate,
            'entrepreneurship_rate' => $entrepreneurshipRate,
            'active_alumni' => $activeAlumni,
            'total_legalization_requests' => $this->legalizationStats->getAdminStats()['total'],
            'total_achievements' => $this->achievementStats->getTotalCount(),
            'total_job_vacancies' => $this->careerStats->getPublishedCount(),
        ];
    }

    public function getCharts(): array
    {
        return [
            'alumni_by_year' => $this->dashboardStats->getAlumniByGraduationYear(),
            'employment_distribution' => $this->tracerStats->getEmploymentStatusDistribution(),
            'legalization_by_status' => $this->dashboardStats->getAlumniByDepartment(),
        ];
    }
}
