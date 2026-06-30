<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClassRequest;
use App\Models\Department;
use App\Models\GraduationYear;
use App\Models\SchoolClass;
use App\Services\ClassService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function __construct(
        protected ClassService $classService,
    ) {}

    public function index(): View
    {
        $search = request('search', '');
        $sort = request('sort', 'asc');

        $classes = $this->classService->getPaginated($search, $sort);
        $totalRecords = SchoolClass::count();

        return view('master-data.classes.index', compact('classes', 'totalRecords'));
    }

    public function create(): View
    {
        $departments = Department::orderBy('name')->get();
        $graduationYears = GraduationYear::orderBy('year', 'desc')->get();

        return view('master-data.classes.create', compact('departments', 'graduationYears'));
    }

    public function store(ClassRequest $request): RedirectResponse
    {
        $this->classService->create($request->validated());

        return redirect()->route('classes.index')
            ->with('success', 'Class created successfully.');
    }

    public function edit(SchoolClass $class): View
    {
        $departments = Department::orderBy('name')->get();
        $graduationYears = GraduationYear::orderBy('year', 'desc')->get();

        return view('master-data.classes.edit', compact('class', 'departments', 'graduationYears'));
    }

    public function update(ClassRequest $request, SchoolClass $class): RedirectResponse
    {
        $this->classService->update($class, $request->validated());

        return redirect()->route('classes.index')
            ->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class): RedirectResponse
    {
        $this->classService->delete($class);

        return redirect()->route('classes.index')
            ->with('success', 'Class deleted successfully.');
    }
}
