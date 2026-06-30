<?php

namespace App\Http\Controllers;

use App\Services\ExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class AlumniExportController extends Controller
{
    public function __construct(
        protected ExportService $exportService,
    ) {}

    public function csv(Request $request): SymfonyResponse|RedirectResponse
    {
        $filters = $request->only([
            'department_id',
            'graduation_year_id',
            'class_id',
            'employment_status',
        ]);

        $filters = array_filter($filters, fn ($v) => $v !== null && $v !== '');

        return $this->exportService->exportCsv(
            ! empty($filters) ? $filters : null,
        );
    }

    public function pdf(Request $request): SymfonyResponse|RedirectResponse
    {
        $filters = $request->only([
            'department_id',
            'graduation_year_id',
            'class_id',
            'employment_status',
        ]);

        $filters = array_filter($filters, fn ($v) => $v !== null && $v !== '');

        return $this->exportService->exportPdf(
            ! empty($filters) ? $filters : null,
        );
    }
}
