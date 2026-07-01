<x-app-layout>
    <x-slot name="pageTitle">Achievement Detail</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-eye me-2 text-primary"></i>{{ __('Achievement Detail') }}
        </h5>
        <a href="{{ route('my-achievements.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> {{ __('Back to List') }}
        </a>
    </div>

    <div class="py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <h5 class="fw-semibold mb-0">{{ $achievement->title }}</h5>
                    <span class="badge bg-light text-dark border fw-normal">{{ $achievement->status_label }}</span>
                </div>

                @if($achievement->review_notes)
                    <div class="alert alert-warning mb-4">
                        <h6 class="fw-semibold mb-1">Review Notes</h6>
                        <p class="mb-0 small">{{ $achievement->review_notes }}</p>
                    </div>
                @endif

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <dt class="text-muted small">Type</dt>
                        <dd><span class="badge bg-light text-dark border fw-normal">{{ $achievement->type_label }}</span></dd>
                    </div>
                    <div class="col-md-6">
                        <dt class="text-muted small">Level</dt>
                        <dd><span class="badge bg-light text-dark border fw-normal">{{ $achievement->level_label }}</span></dd>
                    </div>
                    <div class="col-md-6">
                        <dt class="text-muted small">Organization</dt>
                        <dd class="fw-semibold">{{ $achievement->organization ?? '-' }}</dd>
                    </div>
                    <div class="col-md-6">
                        <dt class="text-muted small">Date</dt>
                        <dd class="fw-semibold">{{ $achievement->achievement_date?->format('M d, Y') ?? $achievement->year ?? '-' }}</dd>
                    </div>
                </div>

                @if($achievement->description)
                    <div class="mb-4">
                        <dt class="text-muted small mb-1">Description</dt>
                        <dd class="mb-0" style="white-space:pre-wrap;">{{ $achievement->description }}</dd>
                    </div>
                @endif

                <div class="row g-3 mb-4">
                    @if($achievement->photo)
                        <div class="col-md-6">
                            <dt class="text-muted small mb-1">Photo</dt>
                            <img src="{{ $achievement->photo_url }}" alt="{{ $achievement->title }}" class="img-fluid rounded" style="height:192px;width:100%;object-fit:cover;">
                        </div>
                    @endif
                    @if($achievement->evidence_file)
                        <div class="col-md-6">
                            <dt class="text-muted small mb-1">Evidence</dt>
                            <a href="{{ $achievement->evidence_file_url }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                View Evidence File
                            </a>
                        </div>
                    @endif
                </div>

                @if($achievement->reviewer)
                    <hr>
                    <div class="row g-3 mt-1 mb-3">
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

                <div class="d-flex justify-content-end gap-2 mt-4 flex-wrap">
                    @if($achievement->isEditable())
                        <a href="{{ route('my-achievements.edit', $achievement) }}" class="btn btn-warning btn-sm">
                            {{ __('Edit') }}
                        </a>
                    @endif
                    @if($achievement->isSubmittable())
                        <form action="{{ route('my-achievements.submit', $achievement) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">{{ __('Submit for Review') }}</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
