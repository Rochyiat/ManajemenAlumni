<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\GraduationYear;
use App\Models\TracerStudy;
use App\Services\TracerStudyService;
use App\Services\TracerStudyStatisticsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class TracerStudyAdminController extends Controller
{
    public function __construct(
        protected TracerStudyService $tracerStudyService,
        protected TracerStudyStatisticsService $statisticsService,
    ) {}

    public function index(): View
    {
        $tracerStudies = $this->tracerStudyService->getPaginated(
            request('search'),
            request('status'),
            request('graduation_year_id') ? (int) request('graduation_year_id') : null,
            request('department_id') ? (int) request('department_id') : null,
            request('locked') === '1',
            request('sort', 'desc'),
        );

        $stats = $this->tracerStudyService->getStats();
        $filterOptions = $this->getFilterOptions();

        return view('tracer-study-admin.index', compact('tracerStudies', 'stats', 'filterOptions'));
    }

    public function show(TracerStudy $tracerStudy): View
    {
        $tracerStudy->load(['alumni', 'alumni.department', 'alumni.graduationYear', 'alumni.schoolClass']);

        return view('tracer-study-admin.show', compact('tracerStudy'));
    }

    public function lock(TracerStudy $tracerStudy): RedirectResponse
    {
        $this->tracerStudyService->lock($tracerStudy);

        return redirect()->route('tracer-study-admin.show', $tracerStudy)
            ->with('success', 'Tracer study has been locked.');
    }

    public function unlock(TracerStudy $tracerStudy): RedirectResponse
    {
        $this->tracerStudyService->unlock($tracerStudy);

        return redirect()->route('tracer-study-admin.show', $tracerStudy)
            ->with('success', 'Tracer study has been unlocked.');
    }

    public function destroy(TracerStudy $tracerStudy): RedirectResponse
    {
        $this->tracerStudyService->delete($tracerStudy);

        return redirect()->route('tracer-study-admin.index')
            ->with('success', 'Tracer study deleted successfully.');
    }

    public function statistics(): View
    {
        $summary = $this->statisticsService->getSummaryStats();
        $chartData = $this->statisticsService->getAllChartData();

        return view('tracer-study-admin.statistics', compact('summary', 'chartData'));
    }

    public function exportCsv(): Response
    {
        $tracerStudies = TracerStudy::with(['alumni', 'alumni.department', 'alumni.graduationYear'])
            ->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="tracer_study_export.csv"',
        ];

        $callback = function () use ($tracerStudies) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Alumni Name',
                'NISN',
                'Department',
                'Graduation Year',
                'Status',
                'Company Name',
                'Job Position',
                'Salary',
                'College Name',
                'College Major',
                'Business Name',
                'Business Type',
                'Submitted At',
                'Locked',
            ]);

            foreach ($tracerStudies as $ts) {
                fputcsv($file, [
                    $ts->alumni->full_name ?? '',
                    $ts->alumni->nisn ?? '',
                    $ts->alumni->department?->name ?? '',
                    $ts->alumni->graduationYear?->year ?? '',
                    $ts->status,
                    $ts->company_name ?? '',
                    $ts->job_position ?? '',
                    $ts->salary_range ?? '',
                    $ts->college_name ?? '',
                    $ts->college_major ?? '',
                    $ts->business_name ?? '',
                    $ts->business_type ?? '',
                    $ts->submitted_at?->format('Y-m-d H:i:s') ?? '',
                    $ts->is_locked ? 'Yes' : 'No',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(): Response
    {
        $tracerStudies = TracerStudy::with(['alumni', 'alumni.department', 'alumni.graduationYear'])
            ->get();

        $pdf = Pdf::loadView('exports.tracer-study-pdf', compact('tracerStudies'));

        return $pdf->download('tracer_study_export.pdf');
    }

    private function getFilterOptions(): array
    {
        return [
            'departments' => Department::orderBy('name')->get(),
            'graduationYears' => GraduationYear::orderByDesc('year')->get(),
            'statuses' => [
                'bekerja' => 'Working',
                'kuliah' => 'College',
                'wirausaha' => 'Entrepreneur',
                'belum_bekerja' => 'Unemployed',
            ],
        ];
    }
}
