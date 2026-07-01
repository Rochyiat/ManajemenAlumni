<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-0 fw-semibold">{{ __('Tracer Study Detail') }}</h5>
            <div class="d-flex align-items-center gap-2">
                @can('manage tracer study')
                    @if(! $tracerStudy->is_locked)
                        <form action="{{ route('tracer-study-admin.lock', $tracerStudy) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-warning btn-sm text-white">
                                <i class="bi bi-lock me-1"></i>{{ __('Lock') }}
                            </button>
                        </form>
                    @else
                        <form action="{{ route('tracer-study-admin.unlock', $tracerStudy) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="bi bi-unlock me-1"></i>{{ __('Unlock') }}
                            </button>
                        </form>
                    @endif
                @endcan
                <a href="{{ route('tracer-study-admin.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>{{ __('Back') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid py-3">
        @if(session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="fw-semibold mb-0">Alumni Information</h6>
                    @if($tracerStudy->is_locked)
                        <span class="badge bg-danger">Locked</span>
                    @else
                        <span class="badge bg-success">Unlocked</span>
                    @endif
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Name</p>
                        <p class="mb-0">{{ $tracerStudy->alumni->full_name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">NISN</p>
                        <p class="mb-0">{{ $tracerStudy->alumni->nisn ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Department</p>
                        <p class="mb-0">{{ $tracerStudy->alumni->department?->name ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Graduation Year</p>
                        <p class="mb-0">{{ $tracerStudy->alumni->graduationYear?->year ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Status</p>
                        <p class="mb-0">
                            @if($tracerStudy->status === 'bekerja')
                                Working
                            @elseif($tracerStudy->status === 'kuliah')
                                College
                            @elseif($tracerStudy->status === 'wirausaha')
                                Entrepreneur
                            @else
                                Unemployed
                            @endif
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small mb-1">Submitted At</p>
                        <p class="mb-0">{{ $tracerStudy->submitted_at?->format('M d, Y H:i') ?? '-' }}</p>
                    </div>
                </div>

                @if($tracerStudy->status === 'kuliah')
                    <hr>
                    <h6 class="fw-semibold mb-3 mt-3">College Information</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">College Name</p>
                            <p class="mb-0">{{ $tracerStudy->college_name ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Major</p>
                            <p class="mb-0">{{ $tracerStudy->college_major ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Degree</p>
                            <p class="mb-0">{{ $tracerStudy->college_degree ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Address</p>
                            <p class="mb-0">{{ $tracerStudy->college_address ?? '-' }}</p>
                        </div>
                    </div>
                @endif

                @if($tracerStudy->status === 'bekerja')
                    <hr>
                    <h6 class="fw-semibold mb-3 mt-3">Employment Information</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Company Name</p>
                            <p class="mb-0">{{ $tracerStudy->company_name ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Job Position</p>
                            <p class="mb-0">{{ $tracerStudy->job_position ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Sector</p>
                            <p class="mb-0">{{ $tracerStudy->employment_sector ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Salary Range</p>
                            <p class="mb-0">{{ $tracerStudy->salary_range ? 'Rp ' . number_format($tracerStudy->salary_range, 0, ',', '.') : '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Duration</p>
                            <p class="mb-0">{{ $tracerStudy->employment_duration ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Related to Major</p>
                            <p class="mb-0">{{ $tracerStudy->is_job_related_to_major ? 'Yes' : 'No' }}</p>
                        </div>
                        <div class="col-12">
                            <p class="text-muted small mb-1">Company Address</p>
                            <p class="mb-0">{{ $tracerStudy->company_address ?? '-' }}</p>
                        </div>
                    </div>
                @endif

                @if($tracerStudy->status === 'wirausaha')
                    <hr>
                    <h6 class="fw-semibold mb-3 mt-3">Entrepreneurship Information</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Business Name</p>
                            <p class="mb-0">{{ $tracerStudy->business_name ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Business Type</p>
                            <p class="mb-0">{{ $tracerStudy->business_type ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Sector</p>
                            <p class="mb-0">{{ $tracerStudy->business_sector ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Revenue</p>
                            <p class="mb-0">{{ $tracerStudy->business_revenue ? 'Rp ' . number_format($tracerStudy->business_revenue, 0, ',', '.') : '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Employees</p>
                            <p class="mb-0">{{ $tracerStudy->business_employees ?? '-' }}</p>
                        </div>
                        <div class="col-12">
                            <p class="text-muted small mb-1">Address</p>
                            <p class="mb-0">{{ $tracerStudy->business_address ?? '-' }}</p>
                        </div>
                    </div>
                @endif

                @if($tracerStudy->status === 'belum_bekerja')
                    <hr>
                    <h6 class="fw-semibold mb-3 mt-3">Unemployment Information</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Reason</p>
                            <p class="mb-0">{{ $tracerStudy->unemployed_reason ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted small mb-1">Looking for Work</p>
                            <p class="mb-0">{{ $tracerStudy->is_looking_for_work ? 'Yes' : 'No' }}</p>
                        </div>
                        <div class="col-12">
                            <p class="text-muted small mb-1">Details</p>
                            <p class="mb-0">{{ $tracerStudy->unemployed_details ?? '-' }}</p>
                        </div>
                    </div>
                @endif

                @if($tracerStudy->notes)
                    <hr>
                    <h6 class="fw-semibold mb-2 mt-3">Notes</h6>
                    <p class="mb-0">{{ $tracerStudy->notes }}</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
