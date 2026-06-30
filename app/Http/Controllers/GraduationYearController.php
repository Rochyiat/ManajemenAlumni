<?php

namespace App\Http\Controllers;

use App\Http\Requests\GraduationYearRequest;
use App\Models\GraduationYear;
use App\Services\GraduationYearService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GraduationYearController extends Controller
{
    public function __construct(
        protected GraduationYearService $graduationYearService,
    ) {}

    public function index(): View
    {
        $search = request('search', '');
        $sort = request('sort', 'asc');

        $graduationYears = $this->graduationYearService->getPaginated($search, $sort);
        $totalRecords = GraduationYear::count();

        return view('master-data.graduation-years.index', compact('graduationYears', 'totalRecords'));
    }

    public function create(): View
    {
        return view('master-data.graduation-years.create');
    }

    public function store(GraduationYearRequest $request): RedirectResponse
    {
        $this->graduationYearService->create($request->validated());

        return redirect()->route('graduation-years.index')
            ->with('success', 'Graduation year created successfully.');
    }

    public function edit(GraduationYear $graduation_year): View
    {
        return view('master-data.graduation-years.edit', ['graduationYear' => $graduation_year]);
    }

    public function update(GraduationYearRequest $request, GraduationYear $graduation_year): RedirectResponse
    {
        $this->graduationYearService->update($graduation_year, $request->validated());

        return redirect()->route('graduation-years.index')
            ->with('success', 'Graduation year updated successfully.');
    }

    public function destroy(GraduationYear $graduation_year): RedirectResponse
    {
        $this->graduationYearService->delete($graduation_year);

        return redirect()->route('graduation-years.index')
            ->with('success', 'Graduation year deleted successfully.');
    }
}
