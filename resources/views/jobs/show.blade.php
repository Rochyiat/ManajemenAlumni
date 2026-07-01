<x-app-layout>
    <x-slot name="pageTitle">Job Vacancy Detail</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-briefcase me-2 text-primary"></i>{{ __('Job Vacancy Detail') }}
        </h5>
        <div class="d-flex align-items-center gap-2">
            @can('edit jobs')
                @if($job->status !== 'closed')
                    <a href="{{ route('jobs.edit', $job) }}" class="btn btn-warning btn-sm text-white d-inline-flex align-items-center gap-1">
                        <i class="bi bi-pencil"></i>{{ __('Edit') }}
                    </a>
                @endif
            @endcan
            <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i>{{ __('Back') }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" style="border-radius:10px; font-size:.83rem;" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Header Card --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <div class="d-flex align-items-start gap-3">
                @if($job->company_logo)
                    <img src="{{ $job->company_logo_url }}" alt="{{ $job->company_name }}" class="rounded object-fit-cover" style="width:72px;height:72px;">
                @else
                    <div class="rounded bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center fw-medium text-secondary fs-3" style="width:72px;height:72px;">
                        {{ strtoupper(substr($job->company_name, 0, 1)) }}
                    </div>
                @endif
                <div class="flex-fill min-w-0">
                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                        <h5 class="fw-bold mb-0">{{ $job->title }}</h5>
                        <span class="badge bg-light text-dark border fw-normal">{{ ucfirst($job->status) }}</span>
                        @if($job->is_expired)
                            <span class="badge bg-warning text-dark">Expired</span>
                        @endif
                    </div>
                    <p class="text-muted mb-2">{{ $job->company_name }}</p>
                    <div class="d-flex align-items-center gap-1 flex-wrap">
                        <span class="badge bg-light text-dark border fw-normal">{{ $job->employment_type_label }}</span>
                        <span class="badge bg-light text-dark border fw-normal">{{ $job->work_mode_label }}</span>
                        @if($job->location)
                            <span class="badge bg-light text-dark border fw-normal">{{ $job->location }}</span>
                        @endif
                        @if($job->industry)
                            <span class="badge bg-light text-dark border fw-normal">{{ $job->industry }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            {{-- Description --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">Description</h6>
                    <p class="text-body small mb-0" style="white-space:pre-line;">{{ $job->description }}</p>
                </div>
            </div>

            {{-- Requirements --}}
            @if($job->requirements)
                <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold mb-3">Requirements</h6>
                        <p class="text-body small mb-0" style="white-space:pre-line;">{{ $job->requirements }}</p>
                    </div>
                </div>
            @endif

            {{-- Benefits --}}
            @if($job->benefits)
                <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold mb-3">Benefits</h6>
                        <p class="text-body small mb-0" style="white-space:pre-line;">{{ $job->benefits }}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            {{-- Job Details --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">Job Details</h6>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="small text-muted">Salary Range</div>
                            <div class="fw-medium">{{ $job->salary_range_display ?? 'Not specified' }}</div>
                        </div>
                        <div class="col-12">
                            <div class="small text-muted">Experience Level</div>
                            <div class="fw-medium">{{ $job->experience_level ?? 'Not specified' }}</div>
                        </div>
                        <div class="col-12">
                            <div class="small text-muted">Education</div>
                            <div class="fw-medium">{{ $job->education_requirement ?? 'Not specified' }}</div>
                        </div>
                        <div class="col-12">
                            <div class="small text-muted">Deadline</div>
                            <div class="fw-medium">
                                {{ $job->deadline?->format('M d, Y') ?? 'No deadline' }}
                                @if($job->is_expired)
                                    <span class="text-warning fw-medium">(Expired)</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="small text-muted">Published</div>
                            <div class="fw-medium">{{ $job->published_at?->format('M d, Y H:i') ?? 'Not published' }}</div>
                        </div>
                        <div class="col-12">
                            <div class="small text-muted">Posted By</div>
                            <div class="fw-medium">{{ $job->creator?->name ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Information --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3">Contact Information</h6>
                    @if($job->contact_email)
                        <div class="mb-2">
                            <div class="small text-muted">Email</div>
                            <div class="fw-medium">{{ $job->contact_email }}</div>
                        </div>
                    @endif
                    @if($job->contact_phone)
                        <div class="mb-2">
                            <div class="small text-muted">Phone</div>
                            <div class="fw-medium">{{ $job->contact_phone }}</div>
                        </div>
                    @endif
                    @if($job->application_url)
                        <div>
                            <div class="small text-muted">Apply URL</div>
                            <div>
                                <a href="{{ $job->application_url }}" target="_blank" class="text-primary text-decoration-underline small">{{ $job->application_url }}</a>
                            </div>
                        </div>
                    @endif
                    @unless($job->contact_email || $job->contact_phone || $job->application_url)
                        <p class="small text-muted mb-0">No contact information provided.</p>
                    @endunless
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
