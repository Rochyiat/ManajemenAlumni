<x-app-layout>
    <x-slot name="pageTitle">Achievement Reviews</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-check2-circle me-2 text-primary"></i>Achievement Reviews
        </h5>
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
                    <div class="fw-bold fs-4 text-primary">{{ $stats['pending'] }}</div>
                    <span class="small text-muted">Pending Review</span>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-warning">{{ $stats['in_review'] }}</div>
                    <span class="small text-muted">In Review</span>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-warning">{{ $stats['needs_revision'] }}</div>
                    <span class="small text-muted">Needs Revision</span>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-success">{{ $stats['approved'] }}</div>
                    <span class="small text-muted">Approved</span>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-danger">{{ $stats['rejected'] }}</div>
                    <span class="small text-muted">Rejected</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('achievement-reviews.index') }}">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Title, Alumni, Organization..." class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Pending</option>
                            <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                            <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                        @if(request()->hasAny(['search', 'status']))
                            <a href="{{ route('achievement-reviews.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                                <i class="bi bi-x-lg"></i> Clear
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm" style="border-radius:12px;">
        <div class="card-body p-0">
            @if($achievements->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-trophy fs-1 d-block mb-2" style="opacity:.25;"></i>
                    <h6 class="fw-semibold mb-1">No achievements pending review.</h6>
                    <p class="small mb-0">All submissions have been reviewed.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" style="font-size:.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Alumni</th>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Level</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th class="pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($achievements as $index => $item)
                                <tr>
                                    <td class="ps-4">{{ ($achievements->currentPage() - 1) * $achievements->perPage() + $index + 1 }}</td>
                                    <td>{{ $item->alumni?->full_name ?? '-' }}</td>
                                    <td class="text-truncate" style="max-width:200px;">{{ $item->title }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border fw-normal">{{ $item->type_label }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border fw-normal">{{ $item->level_label }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border fw-normal">{{ $item->status_label }}</span>
                                    </td>
                                    <td class="text-muted">{{ $item->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('achievement-reviews.show', $item) }}" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                                            <i class="bi bi-eye"></i> Review
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($achievements->hasPages())
                    <div class="p-3 border-top">
                        {{ $achievements->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>