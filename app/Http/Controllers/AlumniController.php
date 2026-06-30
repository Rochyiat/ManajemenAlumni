<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlumniRequest;
use App\Http\Requests\UpdateAlumniRequest;
use App\Models\Alumni;
use App\Services\AlumniService;
use App\Services\ExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AlumniController extends Controller
{
    public function __construct(
        protected AlumniService $alumniService,
        protected ExportService $exportService,
    ) {}

    public function index(): View
    {
        $search = request('search', '');
        $departmentId = request('department_id') ? (int) request('department_id') : null;
        $graduationYearId = request('graduation_year_id') ? (int) request('graduation_year_id') : null;
        $classId = request('class_id') ? (int) request('class_id') : null;
        $employmentStatus = request('employment_status');
        $sort = request('sort', 'asc');

        $alumni = $this->alumniService->getPaginated(
            $search,
            $departmentId,
            $graduationYearId,
            $classId,
            $employmentStatus,
            $sort,
        );

        $stats = $this->alumniService->getStats();
        $filterOptions = $this->alumniService->getFilterOptions();

        return view('alumni-management.index', compact('alumni', 'stats', 'filterOptions'));
    }

    public function create(): View
    {
        $filterOptions = $this->alumniService->getFilterOptions();

        return view('alumni-management.create', compact('filterOptions'));
    }

    public function store(StoreAlumniRequest $request): RedirectResponse
    {
        $this->alumniService->create($request->validated());

        return redirect()->route('alumni-management.index')
            ->with('success', 'Alumni created successfully.');
    }

    public function show(Alumni $alumni): View
    {
        $alumni->load(['department', 'graduationYear', 'schoolClass', 'documents', 'user']);

        return view('alumni-management.show', compact('alumni'));
    }

    public function edit(Alumni $alumni): View
    {
        $alumni->load(['department', 'graduationYear', 'schoolClass']);
        $filterOptions = $this->alumniService->getFilterOptions();

        return view('alumni-management.edit', compact('alumni', 'filterOptions'));
    }

    public function update(UpdateAlumniRequest $request, Alumni $alumni): RedirectResponse
    {
        $this->alumniService->update($alumni, $request->validated());

        return redirect()->route('alumni-management.index')
            ->with('success', 'Alumni updated successfully.');
    }

    public function destroy(Alumni $alumni): RedirectResponse
    {
        $this->alumniService->delete($alumni);

        return redirect()->route('alumni-management.index')
            ->with('success', 'Alumni deleted successfully.');
    }
}
