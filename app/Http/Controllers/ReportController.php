<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\GraduationYear;
use App\Services\DashboardStatisticsService;
use App\Services\ExportService;
use App\Services\Reports\AchievementReportService;
use App\Services\Reports\AlumniReportService;
use App\Services\Reports\CareerReportService;
use App\Services\Reports\LegalizationReportService;
use App\Services\Reports\NewsReportService;
use App\Services\Reports\TracerReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        protected AlumniReportService $alumniReport,
        protected TracerReportService $tracerReport,
        protected LegalizationReportService $legalizationReport,
        protected AchievementReportService $achievementReport,
        protected CareerReportService $careerReport,
        protected NewsReportService $newsReport,
        protected ExportService $exportService,
        protected DashboardStatisticsService $dashboardStats,
    ) {}

    // ─── Index Pages ──────────────────────────────────────────────

    public function admin(): View
    {
        $stats = $this->dashboardStats->getSummaryCards();

        return view('admin.reports', compact('stats'));
    }

    public function operator(): View
    {
        $stats = $this->dashboardStats->getSummaryCards();

        return view('operator.reports', compact('stats'));
    }

    public function principal(): View
    {
        $stats = $this->dashboardStats->getSummaryCards();

        return view('principal.reports', compact('stats'));
    }

    public function alumni(): View
    {
        $user = auth()->user();
        $alumni = \App\Models\Alumni::where('user_id', $user->id)->first();

        $stats = [
            'achievement_count' => 0,
            'legalization_count' => 0,
            'has_tracer' => false,
        ];

        if ($alumni) {
            $stats = [
                'achievement_count' => $alumni->achievements()->count(),
                'legalization_count' => $alumni->legalizationRequests()->count(),
                'has_tracer' => $alumni->tracerStudies()->exists(),
            ];
        }

        return view('alumni.reports', compact('stats', 'alumni'));
    }

    // ─── Executive Summary (Admin + Principal only) ────────────────

    public function executive(): View
    {
        $user = auth()->user();

        if (! $user->hasAnyRole(['Administrator', 'Kepala Sekolah'])) {
            abort(403, 'Unauthorized');
        }

        $stats = $this->dashboardStats->getSummaryCards();
        $tracerData = $this->tracerReport->getData([]);
        $tracerSummary = $this->tracerReport->getSummary($tracerData);
        $legalizationData = $this->legalizationReport->getData([]);
        $legalizationSummary = $this->legalizationReport->getSummary($legalizationData);
        $achievementData = $this->achievementReport->getData([]);
        $achievementSummary = $this->achievementReport->getSummary($achievementData);
        $careerData = $this->careerReport->getData([]);
        $careerSummary = $this->careerReport->getSummary($careerData);
        $newsSummary = $this->newsReport->getSummary($this->newsReport->getData([]));

        return view('reports.executive', compact(
            'stats',
            'tracerSummary',
            'legalizationSummary',
            'achievementSummary',
            'careerSummary',
            'newsSummary',
        ));
    }

    // ─── Preview ──────────────────────────────────────────────────

    public function preview(Request $request, string $type): View
    {
        $user = auth()->user();

        // Role-based type restrictions
        $operatorTypes = ['alumni', 'tracer', 'legalization', 'achievement', 'career', 'news'];
        $principalTypes = ['tracer', 'legalization', 'achievement', 'career', 'alumni', 'news'];

        if ($user->hasRole('Operator') && ! in_array($type, $operatorTypes)) {
            abort(403);
        }
        if ($user->hasRole('Kepala Sekolah') && ! in_array($type, $principalTypes)) {
            abort(403);
        }

        $filters = $request->only([
            'graduation_year', 'department', 'status', 'document_type',
            'year', 'achievement_type', 'achievement_level', 'category',
            'industry', 'employment_type', 'submitted_from', 'submitted_to',
            'published_from', 'published_to', 'search',
        ]);

        // Remove empty values but keep zero
        $filters = array_filter($filters, fn ($v) => $v !== '' && $v !== null);

        $departments = Department::orderBy('name')->get();
        $graduationYears = GraduationYear::orderByDesc('year')->get();

        $data = match ($type) {
            'alumni' => $this->alumniReport->getData($filters),
            'tracer' => $this->tracerReport->getData($filters),
            'legalization' => $this->legalizationReport->getData($filters),
            'achievement' => $this->achievementReport->getData($filters),
            'career' => $this->careerReport->getData($filters),
            'news' => $this->newsReport->getData($filters),
            default => abort(404),
        };

        $headers = match ($type) {
            'alumni' => $this->alumniReport->getHeaders(),
            'tracer' => $this->tracerReport->getHeaders(),
            'legalization' => $this->legalizationReport->getHeaders(),
            'achievement' => $this->achievementReport->getHeaders(),
            'career' => $this->careerReport->getHeaders(),
            'news' => $this->newsReport->getHeaders(),
        };

        $rows = match ($type) {
            'alumni' => $this->alumniReport->getRows($data),
            'tracer' => $this->tracerReport->getRows($data),
            'legalization' => $this->legalizationReport->getRows($data),
            'achievement' => $this->achievementReport->getRows($data),
            'career' => $this->careerReport->getRows($data),
            'news' => $this->newsReport->getRows($data),
        };

        $title = match ($type) {
            'alumni' => $this->alumniReport->getTitle(),
            'tracer' => $this->tracerReport->getTitle(),
            'legalization' => $this->legalizationReport->getTitle(),
            'achievement' => $this->achievementReport->getTitle(),
            'career' => $this->careerReport->getTitle(),
            'news' => $this->newsReport->getTitle(),
        };

        $summary = match ($type) {
            'tracer' => $this->tracerReport->getSummary($data),
            'legalization' => $this->legalizationReport->getSummary($data),
            'achievement' => $this->achievementReport->getSummary($data),
            'career' => $this->careerReport->getSummary($data),
            'news' => $this->newsReport->getSummary($data),
            default => [],
        };

        $preview = $this->exportService->getPreviewData($title, $headers, $rows, $summary, $filters);

        // Determine back route based on user role
        $backRoute = match (true) {
            $user->hasRole('Administrator') => route('admin.reports.index'),
            $user->hasRole('Operator') => route('operator.reports.index'),
            $user->hasRole('Kepala Sekolah') => route('principal.reports.index'),
            default => route('dashboard'),
        };

        // Determine export route prefix based on role
        $canExport = $user->hasAnyRole(['Administrator', 'Operator']);

        return view('reports.preview', compact(
            'preview', 'type', 'departments', 'graduationYears',
            'filters', 'backRoute', 'canExport',
        ));
    }
}
