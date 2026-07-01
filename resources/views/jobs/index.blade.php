<x-app-layout>
    <x-slot name="pageTitle">Career Portal - Job Management</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-briefcase me-2 text-primary"></i>{{ __('Career Portal - Job Management') }}
        </h5>
        <div class="d-flex align-items-center gap-2">
            @can('create jobs')
                <a href="{{ route('jobs.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-plus-circle"></i>{{ __('Add Job') }}
                </a>
            @endcan
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" style="border-radius:10px; font-size:.83rem;" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" style="border-radius:10px; font-size:.83rem;" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4">{{ $stats['total'] }}</div>
                    <span class="small text-muted">Total Jobs</span>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-warning">{{ $stats['draft'] }}</div>
                    <span class="small text-muted">Draft</span>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-success">{{ $stats['published'] }}</div>
                    <span class="small text-muted">Published</span>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-danger">{{ $stats['closed'] }}</div>
                    <span class="small text-muted">Closed</span>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-secondary">{{ $stats['expired'] }}</div>
                    <span class="small text-muted">Expired</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('jobs.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Title, Company, Industry..." class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Employment Type</label>
                        <select name="employment_type" class="form-select form-select-sm">
                            <option value="">All Types</option>
                            <option value="full_time" {{ request('employment_type') === 'full_time' ? 'selected' : '' }}>Full Time</option>
                            <option value="part_time" {{ request('employment_type') === 'part_time' ? 'selected' : '' }}>Part Time</option>
                            <option value="internship" {{ request('employment_type') === 'internship' ? 'selected' : '' }}>Internship</option>
                            <option value="contract" {{ request('employment_type') === 'contract' ? 'selected' : '' }}>Contract</option>
                            <option value="freelance" {{ request('employment_type') === 'freelance' ? 'selected' : '' }}>Freelance</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Work Mode</label>
                        <select name="work_mode" class="form-select form-select-sm">
                            <option value="">All Modes</option>
                            <option value="on_site" {{ request('work_mode') === 'on_site' ? 'selected' : '' }}>On Site</option>
                            <option value="hybrid" {{ request('work_mode') === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            <option value="remote" {{ request('work_mode') === 'remote' ? 'selected' : '' }}>Remote</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Industry</label>
                        <select name="industry" class="form-select form-select-sm">
                            <option value="">All Industries</option>
                            @foreach($industries as $industry)
                                <option value="{{ $industry }}" {{ request('industry') === $industry ? 'selected' : '' }}>{{ $industry }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Company</label>
                        <select name="company_name" class="form-select form-select-sm">
                            <option value="">All Companies</option>
                            @foreach($companies as $company)
                                <option value="{{ $company }}" {{ request('company_name') === $company ? 'selected' : '' }}>{{ $company }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Deadline From</label>
                        <input type="date" name="deadline_from" value="{{ request('deadline_from') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Deadline To</label>
                        <input type="date" name="deadline_to" value="{{ request('deadline_to') }}" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 mt-3">
                    <button type="submit" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-funnel"></i> {{ __('Filter') }}
                    </button>
                    @if(request()->hasAny(['search', 'status', 'employment_type', 'work_mode', 'industry', 'company_name', 'deadline_from', 'deadline_to']))
                        <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-x-lg"></i> {{ __('Clear') }}
                        </a>
                    @endif
                    <div class="ms-auto d-flex align-items-center gap-2 small text-muted">
                        <span>Total: {{ $jobs->total() }}</span>
                        <span class="text-muted">|</span>
                        <span>Sort:</span>
                        <a href="{{ route('jobs.index', array_merge(request()->query(), ['sort' => 'asc'])) }}"
                            class="btn btn-sm {{ request('sort', 'desc') === 'asc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Oldest</a>
                        <a href="{{ route('jobs.index', array_merge(request()->query(), ['sort' => 'desc'])) }}"
                            class="btn btn-sm {{ request('sort', 'desc') === 'desc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Newest</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm" style="border-radius:12px;">
        <div class="card-body p-0">
            @if($jobs->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-briefcase fs-1 d-block mb-2" style="opacity:.25;"></i>
                    <h6 class="fw-semibold mb-1">No jobs found.</h6>
                    <p class="small mb-0">Get started by creating a new job vacancy.</p>
                    @can('create jobs')
                        <a href="{{ route('jobs.create') }}" class="btn btn-primary btn-sm mt-3 d-inline-flex align-items-center gap-1">
                            <i class="bi bi-plus-circle"></i>{{ __('Add Job') }}
                        </a>
                    @endcan
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" style="font-size:.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Logo</th>
                                <th>Job Title</th>
                                <th>Company</th>
                                <th>Type</th>
                                <th>Mode</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Published</th>
                                <th class="pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jobs as $index => $job)
                                <tr>
                                    <td class="ps-4">{{ ($jobs->currentPage() - 1) * $jobs->perPage() + $index + 1 }}</td>
                                    <td>
                                        @if($job->company_logo)
                                            <img src="{{ $job->company_logo_url }}" alt="{{ $job->company_name }}" class="rounded object-fit-cover" style="width:36px;height:36px;">
                                        @else
                                            <div class="rounded bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center fw-medium text-secondary small" style="width:36px;height:36px;">
                                                {{ strtoupper(substr($job->company_name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="fw-medium">{{ $job->title }}</td>
                                    <td class="text-muted">{{ $job->company_name }}</td>
                                    <td class="text-muted"><span class="badge bg-light text-dark border fw-normal">{{ $job->employment_type_label }}</span></td>
                                    <td class="text-muted"><span class="badge bg-light text-dark border fw-normal">{{ $job->work_mode_label }}</span></td>
                                    <td class="text-nowrap text-muted">
                                        @if($job->deadline)
                                            {{ $job->deadline->format('M d, Y') }}
                                            @if($job->is_expired)
                                                <span class="badge bg-warning text-dark ms-1">Expired</span>
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($job->status === 'published')
                                            <span class="badge bg-light text-dark border fw-normal">Published</span>
                                        @elseif($job->status === 'draft')
                                            <span class="badge bg-light text-dark border fw-normal">Draft</span>
                                        @else
                                            <span class="badge bg-light text-dark border fw-normal">Closed</span>
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ $job->published_at?->format('M d, Y') ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1 flex-wrap">
                                            <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                            @can('edit jobs')
                                                @if($job->status !== 'closed')
                                                    <a href="{{ route('jobs.edit', $job) }}" class="btn btn-outline-warning btn-sm d-inline-flex align-items-center gap-1">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </a>
                                                @endif
                                            @endcan
                                            @can('publish jobs')
                                                @if($job->status === 'draft')
                                                    <form action="{{ route('jobs.publish', $job) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-success btn-sm">Publish</button>
                                                    </form>
                                                @elseif($job->status === 'published')
                                                    <form action="{{ route('jobs.close', $job) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-secondary btn-sm">Close</button>
                                                    </form>
                                                @elseif($job->status === 'closed')
                                                    <form action="{{ route('jobs.reopen', $job) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-primary btn-sm">Reopen</button>
                                                    </form>
                                                @endif
                                            @endcan
                                            @can('delete jobs')
                                                <button type="button" class="btn btn-outline-danger btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteJobModal"
                                                    data-title="{{ addslashes($job->title) }}"
                                                    data-action="{{ route('jobs.destroy', $job) }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($jobs->hasPages())
                    <div class="p-3 border-top">
                        {{ $jobs->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Delete Modal --}}
    @can('delete jobs')
    <div class="modal fade" id="deleteJobModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center py-4">
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size:2.5rem;"></i>
                    <h6 class="fw-semibold mt-2 mb-1">Delete Job</h6>
                    <p class="small text-muted mb-0">
                        Are you sure you want to delete <span class="fw-semibold" id="deleteJobTitle"></span>? This action cannot be undone.
                    </p>
                </div>
                <div class="modal-footer justify-content-center border-0 pt-0 pb-3">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteJobForm" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endcan

    @push('scripts')
    <script>
        const deleteJobModal = document.getElementById('deleteJobModal');
        if (deleteJobModal) {
            deleteJobModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                document.getElementById('deleteJobTitle').textContent = button.getAttribute('data-title');
                document.getElementById('deleteJobForm').action = button.getAttribute('data-action');
            });
        }
    </script>
    @endpush
</x-app-layout>
