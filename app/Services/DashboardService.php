<?php

namespace App\Services;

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
            'pending_legalization' => LegalizationRequest::where('status', 'pending')->count(),
            'total_alumni' => Alumni::count(),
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
        ];
    }

    public function getPrincipalChartData(): array
    {
        return $this->getAdminChartData();
    }

    public function getAlumniStats(User $user): array
    {
        $alumni = $user->alumni;

        return [
            'has_profile' => $alumni !== null,
            'tracer_study_status' => $alumni ? $alumni->tracerStudies()->exists() : false,
            'legalization_count' => $alumni ? $alumni->legalizationRequests()->count() : 0,
            'active_vacancies' => Job::active()->count(),
            'latest_news' => News::published()->count(),
        ];
    }

    public function getLatestNewsForAlumni(int $limit = 5): Collection
    {
        return News::latestPublished($limit)->with('author')->get();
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
