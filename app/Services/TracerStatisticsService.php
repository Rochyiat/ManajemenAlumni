<?php

namespace App\Services;

use App\Models\TracerStudy;
use Illuminate\Support\Facades\DB;

class TracerStatisticsService
{
    public function getEmploymentStatusDistribution(?int $graduationYearId = null, ?int $departmentId = null): array
    {
        $query = TracerStudy::query();

        if ($graduationYearId) {
            $query->whereHas('alumni', fn ($q) => $q->where('graduation_year_id', $graduationYearId));
        }
        if ($departmentId) {
            $query->whereHas('alumni', fn ($q) => $q->where('department_id', $departmentId));
        }

        $results = $query->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $labels = [
            'bekerja' => 'Working',
            'kuliah' => 'College',
            'wirausaha' => 'Entrepreneur',
            'belum_bekerja' => 'Unemployed',
        ];

        $data = [];
        foreach ($labels as $key => $label) {
            $data[$label] = $results[$key] ?? 0;
        }

        return $data;
    }

    public function getSalaryDistribution(?int $graduationYearId = null, ?int $departmentId = null): array
    {
        $query = TracerStudy::where('status', 'bekerja')
            ->whereNotNull('salary_range');

        if ($graduationYearId) {
            $query->whereHas('alumni', fn ($q) => $q->where('graduation_year_id', $graduationYearId));
        }
        if ($departmentId) {
            $query->whereHas('alumni', fn ($q) => $q->where('department_id', $departmentId));
        }

        $ranges = [
            '< 3 Juta' => [$query->clone()->where('salary_range', '<', 3000000)->count()],
            '3-5 Juta' => [$query->clone()->where('salary_range', '>=', 3000000)->where('salary_range', '<', 5000000)->count()],
            '5-10 Juta' => [$query->clone()->where('salary_range', '>=', 5000000)->where('salary_range', '<', 10000000)->count()],
            '10-20 Juta' => [$query->clone()->where('salary_range', '>=', 10000000)->where('salary_range', '<', 20000000)->count()],
            '> 20 Juta' => [$query->clone()->where('salary_range', '>=', 20000000)->count()],
        ];

        return array_map(fn ($v) => $v[0], $ranges);
    }

    public function getIndustryDistribution(?int $graduationYearId = null, ?int $departmentId = null): array
    {
        $query = TracerStudy::where('status', 'bekerja')
            ->whereNotNull('employment_sector');

        if ($graduationYearId) {
            $query->whereHas('alumni', fn ($q) => $q->where('graduation_year_id', $graduationYearId));
        }
        if ($departmentId) {
            $query->whereHas('alumni', fn ($q) => $q->where('department_id', $departmentId));
        }

        return $query->select('employment_sector', DB::raw('count(*) as total'))
            ->groupBy('employment_sector')
            ->pluck('total', 'employment_sector')
            ->toArray();
    }

    public function getUniversityDistribution(?int $graduationYearId = null, ?int $departmentId = null): array
    {
        $query = TracerStudy::where('status', 'kuliah')
            ->whereNotNull('college_name');

        if ($graduationYearId) {
            $query->whereHas('alumni', fn ($q) => $q->where('graduation_year_id', $graduationYearId));
        }
        if ($departmentId) {
            $query->whereHas('alumni', fn ($q) => $q->where('department_id', $departmentId));
        }

        return $query->select('college_name', DB::raw('count(*) as total'))
            ->groupBy('college_name')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('total', 'college_name')
            ->toArray();
    }

    public function getTotalResponses(): int
    {
        return TracerStudy::count();
    }

    public function getResponseRate(): float
    {
        $totalAlumni = \App\Models\Alumni::count();
        if ($totalAlumni === 0) return 0;

        return round((TracerStudy::count() / $totalAlumni) * 100, 1);
    }
}
