<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Department;
use App\Models\GraduationYear;
use App\Services\DashboardStatisticsService;
use App\Services\TracerStatisticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    public function __construct(
        protected DashboardStatisticsService $dashboardStats,
        protected TracerStatisticsService $tracerStats,
    ) {}

    public function admin(): View
    {
        $filters = $this->getFilters(request());
        $statistics = $this->dashboardStats->getFullStatistics($filters);
        $departments = Department::orderBy('name')->get();
        $graduationYears = GraduationYear::orderByDesc('year')->get();

        return view('admin.statistics', compact('statistics', 'departments', 'graduationYears', 'filters'));
    }

    public function operator(): View
    {
        $filters = $this->getFilters(request());
        $statistics = $this->dashboardStats->getFullStatistics($filters);
        $departments = Department::orderBy('name')->get();
        $graduationYears = GraduationYear::orderByDesc('year')->get();

        return view('operator.statistics', compact('statistics', 'departments', 'graduationYears', 'filters'));
    }

    public function alumni(): View
    {
        $user = auth()->user();
        $alumni = Alumni::where('user_id', $user->id)->first();

        $stats = [
            'tracer_status' => null,
            'tracer_data' => null,
            'achievement_count' => 0,
            'legalization_count' => 0,
            'legalization_completed' => 0,
        ];

        if ($alumni) {
            $stats['tracer_status'] = $alumni->tracerStudies()->latest()->first();
            $stats['achievement_count'] = $alumni->achievements()->count();
            $stats['legalization_count'] = $alumni->legalizationRequests()->count();
            $stats['legalization_completed'] = $alumni->legalizationRequests()->completed()->count();
        }

        return view('alumni.statistics', compact('stats'));
    }

    private function getFilters(Request $request): array
    {
        return array_filter([
            'graduation_year' => $request->input('graduation_year'),
            'department' => $request->input('department'),
        ]);
    }
}
