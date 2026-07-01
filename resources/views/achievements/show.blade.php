<x-app-layout>
    <x-slot name="pageTitle">Achievement Detail</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-eye me-2 text-primary"></i>{{ __('Achievement Detail') }}
        </h5>
        <div class="d-flex align-items-center gap-2">
            @can('edit achievements')
                <a href="{{ route('achievements.edit', $achievement) }}" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-pencil"></i> {{ __('Edit') }}
                </a>
            @endcan
            <a href="{{ route('achievements.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i> {{ __('Back') }}
            </a>
        </div>
    </div>

    <div class="py-4">
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-body">
                {{-- Badges --}}
                <div class="mb-3 d-flex flex-wrap gap-1">
                    <span class="badge bg-light text-dark border fw-normal">{{ $achievement->type_label }}</span>
                    <span class="badge bg-light text-dark border fw-normal">{{ $achievement->level_label }}</span>
                    <span class="badge bg-light text-dark border fw-normal">{{ $achievement->status_label }}</span>
                    @if($achievement->is_featured)
                        <span class="badge bg-purple" style="background-color:#6f42c1!important;">Featured</span>
                    @endif
                    @if($achievement->is_published)
                        <span class="badge bg-success">Published</span>
                    @endif
                </div>

                <h4 class="fw-bold mb-3">{{ $achievement->title }}</h4>

                <div class="d-flex flex-wrap gap-3 small text-muted mb-4">
                    <span>Alumni: <span class="fw-medium text-body">{{ $achievement->alumni?->full_name ?? 'Unknown' }}</span></span>
                    <span>|</span>
                    <span>Created by: <span class="fw-medium text-body">{{ $achievement->creator?->name ?? 'Unknown' }}</span></span>
                    <span>|</span>
                    <span>Created: {{ $achievement->created_at->format('M d, Y') }}</span>
                </div>

                @if($achievement->review_notes)
                    <div class="alert alert-warning mb-4">
                        <h6 class="fw-semibold mb-1">Review Notes</h6>
                        <p class="mb-0 small">{{ $achievement->review_notes }}</p>
                    </div>
                @endif

                @if($achievement->photo)
                    <div class="mb-4">
                        <img src="{{ $achievement->photo_url }}" alt="{{ $achievement->title }}" class="img-fluid rounded" style="max-height:256px;width:100%;object-fit:cover;">
                    </div>
                @endif

                <div class="row g-3 mb-4">
                    @if($achievement->organization)
                        <div class="col-md-6">
                            <dt class="text-muted small">Organization</dt>
                            <dd class="fw-semibold">{{ $achievement->organization }}</dd>
                        </div>
                    @endif
                    @if($achievement->achievement_date)
                        <div class="col-md-6">
                            <dt class="text-muted small">Achievement Date</dt>
                            <dd class="fw-semibold">{{ $achievement->achievement_date->format('F d, Y') }}</dd>
                        </div>
                    @endif
                    @if($achievement->year)
                        <div class="col-md-6">
                            <dt class="text-muted small">Year</dt>
                            <dd class="fw-semibold">{{ $achievement->year }}</dd>
                        </div>
                    @endif
                    @if($achievement->alumni?->department)
                        <div class="col-md-6">
                            <dt class="text-muted small">Department</dt>
                            <dd class="fw-semibold">{{ $achievement->alumni->department->name }}</dd>
                        </div>
                    @endif
                    @if($achievement->alumni?->graduationYear)
                        <div class="col-md-6">
                            <dt class="text-muted small">Graduation Year</dt>
                            <dd class="fw-semibold">{{ $achievement->alumni->graduationYear->year }}</dd>
                        </div>
                    @endif
                </div>

                @if($achievement->evidence_file)
                    <div class="mb-4">
                        <dt class="text-muted small mb-1">Evidence File</dt>
                        <a href="{{ $achievement->evidence_file_url }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                            View Evidence File
                        </a>
                    </div>
                @endif

                @if($achievement->description)
                    <div class="mb-4">
                        <dt class="text-muted small mb-1">Description</dt>
                        <p class="mb-0">{!! nl2br(e($achievement->description)) !!}</p>
                    </div>
                @endif

                @if($achievement->reviewer)
                    <hr>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <dt class="text-muted small">Reviewed By</dt>
                            <dd class="fw-semibold">{{ $achievement->reviewer->name }}</dd>
                        </div>
                        <div class="col-md-6">
                            <dt class="text-muted small">Reviewed At</dt>
                            <dd class="fw-semibold">{{ $achievement->reviewed_at?->format('M d, Y H:i') ?? '-' }}</dd>
                        </div>
                    </div>
                @endif

                @if($achievement->publisher)
                    <hr>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <dt class="text-muted small">Published By</dt>
                            <dd class="fw-semibold">{{ $achievement->publisher->name }}</dd>
                        </div>
                        <div class="col-md-6">
                            <dt class="text-muted small">Published At</dt>
                            <dd class="fw-semibold">{{ $achievement->published_at?->format('M d, Y H:i') ?? '-' }}</dd>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
