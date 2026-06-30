<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTracerStudyRequest;
use App\Services\TracerStudyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TracerStudyController extends Controller
{
    public function __construct(
        protected TracerStudyService $tracerStudyService,
    ) {}

    public function index(): View
    {
        $alumni = auth()->user()->alumni;

        if (! $alumni) {
            abort(404, 'Alumni profile not found.');
        }

        $tracerStudy = $this->tracerStudyService->getAlumniTracerStudy($alumni->id);

        return view('tracer-study.show', compact('alumni', 'tracerStudy'));
    }

    public function create(): View
    {
        $alumni = auth()->user()->alumni;

        if (! $alumni) {
            abort(404, 'Alumni profile not found.');
        }

        $existing = $this->tracerStudyService->getAlumniTracerStudy($alumni->id);

        if ($existing && $existing->is_locked) {
            return redirect()->route('tracer-study.index')
                ->with('error', 'Your tracer study has been locked by the administrator and cannot be edited.');
        }

        return view('tracer-study.create', compact('alumni', 'existing'));
    }

    public function store(StoreTracerStudyRequest $request): RedirectResponse
    {
        $alumni = auth()->user()->alumni;

        if (! $alumni) {
            abort(404, 'Alumni profile not found.');
        }

        $existing = $this->tracerStudyService->getAlumniTracerStudy($alumni->id);

        if ($existing && $existing->is_locked) {
            return redirect()->route('tracer-study.index')
                ->with('error', 'Your tracer study has been locked by the administrator and cannot be edited.');
        }

        $this->tracerStudyService->createOrUpdate($alumni, $request->validated());

        return redirect()->route('tracer-study.index')
            ->with('success', 'Tracer study submitted successfully.');
    }
}
