<?php

namespace App\Services;

use App\Models\TracerStudy;
use Illuminate\Support\Facades\DB;

class TracerStudyStatisticsService
{
    public function getStatusDistribution(): array
    {
        $statusLabels = [
            'bekerja' => 'Working',
            'kuliah' => 'College',
            'wirausaha' => 'Entrepreneur',
            'belum_bekerja' => 'Unemployed',
        ];

        $raw = TracerStudy::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return [
            'labels' => array_map(fn ($s) => $statusLabels[$s] ?? $s, array_keys($raw)),
            'data' => array_values($raw),
            'raw' => $raw,
        ];
    }

    public function getResponsesByYear(): array
    {
        $data = TracerStudy::join('alumnis', 'tracer_studies.alumni_id', '=', 'alumnis.id')
            ->join('graduation_years', 'alumnis.graduation_year_id', '=', 'graduation_years.id')
            ->select('graduation_years.year as label', DB::raw('count(*) as total'))
            ->groupBy('graduation_years.year')
            ->orderBy('graduation_years.year')
            ->pluck('total', 'label')
            ->toArray();

        return [
            'labels' => array_keys($data),
            'data' => array_values($data),
        ];
    }

    public function getSalaryDistribution(): array
    {
        $ranges = [
            '< 3 Juta' => [0, 3000000],
            '3-5 Juta' => [3000000, 5000000],
            '5-10 Juta' => [5000000, 10000000],
            '10-20 Juta' => [10000000, 20000000],
            '> 20 Juta' => [20000000, PHP_INT_MAX],
        ];

        $labels = [];
        $data = [];

        foreach ($ranges as $label => [$min, $max]) {
            $labels[] = $label;
            $count = TracerStudy::where('status', 'bekerja')
                ->where('salary_range', '>=', $min)
                ->where('salary_range', '<', $max)
                ->count();
            $data[] = $count;
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }

    public function getEmployerRelatedToMajor(): array
    {
        $related = TracerStudy::where('status', 'bekerja')
            ->where('is_job_related_to_major', true)
            ->count();

        $notRelated = TracerStudy::where('status', 'bekerja')
            ->where('is_job_related_to_major', false)
            ->count();

        return [
            'labels' => ['Related', 'Not Related'],
            'data' => [$related, $notRelated],
        ];
    }

    public function getSummaryStats(): array
    {
        $total = TracerStudy::count();
        $byStatus = TracerStudy::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $avgSalary = TracerStudy::where('status', 'bekerja')
            ->avg('salary_range');

        $avgRevenue = TracerStudy::where('status', 'wirausaha')
            ->avg('business_revenue');

        return [
            'total_responses' => $total,
            'by_status' => $byStatus,
            'avg_salary' => $avgSalary ? round($avgSalary) : 0,
            'avg_revenue' => $avgRevenue ? round($avgRevenue) : 0,
        ];
    }

    public function getAllChartData(): array
    {
        return [
            'status_distribution' => $this->getStatusDistribution(),
            'responses_by_year' => $this->getResponsesByYear(),
            'salary_distribution' => $this->getSalaryDistribution(),
            'employer_related_to_major' => $this->getEmployerRelatedToMajor(),
        ];
    }
}
