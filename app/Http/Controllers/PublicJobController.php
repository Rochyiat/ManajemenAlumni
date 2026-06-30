<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Services\JobService;
use Illuminate\View\View;

class PublicJobController extends Controller
{
    public function __construct(
        protected JobService $jobService,
    ) {}

    public function index(): View
    {
        $jobs = $this->jobService->getPublicPaginated(
            request('search'),
            request('employment_type'),
            request('work_mode'),
            request('industry'),
            request('company_name'),
            request('sort', 'desc'),
        );

        $industries = Job::active()->whereNotNull('industry')->distinct()->pluck('industry')->sort()->values();
        $companies = Job::active()->whereNotNull('company_name')->distinct()->pluck('company_name')->sort()->values();

        return view('public-jobs.index', compact('jobs', 'industries', 'companies'));
    }

    public function show(Job $job): View
    {
        if ($job->status !== 'published') {
            abort(404);
        }

        $job->load('creator');

        $relatedJobs = Job::active()
            ->where('id', '!=', $job->id)
            ->where('industry', $job->industry)
            ->limit(4)
            ->get();

        return view('public-jobs.show', compact('job', 'relatedJobs'));
    }
}
