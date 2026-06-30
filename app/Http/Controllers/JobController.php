<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobRequest;
use App\Http\Requests\UpdateJobRequest;
use App\Models\Job;
use App\Services\JobService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JobController extends Controller
{
    public function __construct(
        protected JobService $jobService,
    ) {}

    public function index(): View
    {
        $jobs = $this->jobService->getPaginated(
            request('search'),
            request('status'),
            request('employment_type'),
            request('work_mode'),
            request('industry'),
            request('company_name'),
            request('deadline_from'),
            request('deadline_to'),
            request('sort', 'desc'),
        );

        $stats = $this->jobService->getStats();
        $industries = $this->jobService->getIndustries();
        $companies = $this->jobService->getCompanies();

        return view('jobs.index', compact('jobs', 'stats', 'industries', 'companies'));
    }

    public function create(): View
    {
        $industries = $this->jobService->getIndustries();

        return view('jobs.create', compact('industries'));
    }

    public function store(StoreJobRequest $request): RedirectResponse
    {
        $this->jobService->create($request->validated(), auth()->id());

        return redirect()->route('jobs.index')
            ->with('success', 'Job vacancy created successfully.');
    }

    public function show(Job $job): View
    {
        $job->load('creator');

        return view('jobs.show', compact('job'));
    }

    public function edit(Job $job): View
    {
        $job->load('creator');
        $industries = $this->jobService->getIndustries();

        return view('jobs.edit', compact('job', 'industries'));
    }

    public function update(UpdateJobRequest $request, Job $job): RedirectResponse
    {
        $this->jobService->update($job, $request->validated());

        return redirect()->route('jobs.index')
            ->with('success', 'Job vacancy updated successfully.');
    }

    public function destroy(Job $job): RedirectResponse
    {
        $this->jobService->delete($job);

        return redirect()->route('jobs.index')
            ->with('success', 'Job vacancy deleted successfully.');
    }

    public function publish(Job $job): RedirectResponse
    {
        $this->jobService->publish($job);

        return redirect()->route('jobs.index')
            ->with('success', 'Job vacancy published successfully.');
    }

    public function close(Job $job): RedirectResponse
    {
        $this->jobService->close($job);

        return redirect()->route('jobs.index')
            ->with('success', 'Job vacancy closed successfully.');
    }

    public function reopen(Job $job): RedirectResponse
    {
        $this->jobService->reopen($job);

        return redirect()->route('jobs.index')
            ->with('success', 'Job vacancy reopened successfully.');
    }
}
