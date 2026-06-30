<?php

namespace App\Services;

use App\Models\Job;
use Illuminate\Support\Facades\DB;

class CareerStatisticsService
{
    public function getByIndustry(): array
    {
        return Job::published()
            ->whereNotNull('industry')
            ->select('industry', DB::raw('count(*) as total'))
            ->groupBy('industry')
            ->orderByDesc('total')
            ->pluck('total', 'industry')
            ->toArray();
    }

    public function getByEmploymentType(): array
    {
        $results = Job::published()
            ->select('employment_type', DB::raw('count(*) as total'))
            ->groupBy('employment_type')
            ->pluck('total', 'employment_type')
            ->toArray();

        $labels = [
            'full_time' => 'Full Time',
            'part_time' => 'Part Time',
            'internship' => 'Internship',
            'contract' => 'Contract',
            'freelance' => 'Freelance',
        ];

        $data = [];
        foreach ($labels as $key => $label) {
            $data[$label] = $results[$key] ?? 0;
        }

        return $data;
    }

    public function getByWorkMode(): array
    {
        $results = Job::published()
            ->select('work_mode', DB::raw('count(*) as total'))
            ->groupBy('work_mode')
            ->pluck('total', 'work_mode')
            ->toArray();

        $labels = [
            'on_site' => 'On Site',
            'hybrid' => 'Hybrid',
            'remote' => 'Remote',
        ];

        $data = [];
        foreach ($labels as $key => $label) {
            $data[$label] = $results[$key] ?? 0;
        }

        return $data;
    }

    public function getStatusDistribution(): array
    {
        return Job::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    public function getPublishedCount(): int
    {
        return Job::published()->count();
    }

    public function getActiveCount(): int
    {
        return Job::active()->count();
    }

    public function getTotalCount(): int
    {
        return Job::count();
    }
}
