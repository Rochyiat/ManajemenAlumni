<x-app-layout>
    <x-slot name="pageTitle">Review Achievement</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-search me-2 text-primary"></i>Review Achievement
        </h5>
        <a href="{{ route('achievement-reviews.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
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

    {{-- Achievement Detail --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <div class="d-flex align-items-start justify-content-between mb-4">
                <h5 class="fw-bold mb-0">{{ $achievement->title }}</h5>
                <span class="badge bg-light text-dark border fw-normal ms-2">{{ $achievement->status_label }}</span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <span class="small text-muted d-block">Alumni</span>
                    <span class="fw-semibold text-dark">{{ $achievement->alumni?->full_name ?? '-' }}</span>
                </div>
                <div class="col-md-6">
                    <span class="small text-muted d-block">Submitted By</span>
                    <span class="fw-semibold text-dark">{{ $achievement->creator?->name ?? '-' }}</span>
                </div>
                <div class="col-md-6">
                    <span class="small text-muted d-block">Type</span>
                    <span class="badge bg-light text-dark border fw-normal mt-1">{{ $achievement->type_label }}</span>
                </div>
                <div class="col-md-6">
                    <span class="small text-muted d-block">Level</span>
                    <span class="badge bg-light text-dark border fw-normal mt-1">{{ $achievement->level_label }}</span>
                </div>
                <div class="col-md-6">
                    <span class="small text-muted d-block">Organization</span>
                    <span class="fw-semibold text-dark">{{ $achievement->organization ?? '-' }}</span>
                </div>
                <div class="col-md-6">
                    <span class="small text-muted d-block">Date</span>
                    <span class="fw-semibold text-dark">{{ $achievement->achievement_date?->format('M d, Y') ?? $achievement->year ?? '-' }}</span>
                </div>
            </div>

            @if($achievement->description)
                <div class="mb-4">
                    <span class="small text-muted d-block mb-1">Description</span>
                    <p class="text-dark mb-0" style="white-space:pre-wrap;">{{ $achievement->description }}</p>
                </div>
            @endif

            <div class="row g-3">
                @if($achievement->photo)
                    <div class="col-md-6">
                        <span class="small text-muted d-block mb-1">Photo</span>
                        <img src="{{ $achievement->photo_url }}" alt="{{ $achievement->title }}" class="img-fluid rounded" style="max-height:200px;object-fit:cover;">
                    </div>
                @endif
                @if($achievement->evidence_file)
                    <div class="col-md-6">
                        <span class="small text-muted d-block mb-1">Evidence</span>
                        <a href="{{ $achievement->evidence_file_url }}" target="_blank" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-eye"></i> View Evidence File
                        </a>
                    </div>
                @endif
            </div>

            @if($achievement->review_notes)
                <div class="alert alert-warning mt-4 mb-0" style="border-radius:10px; font-size:.85rem;">
                    <i class="bi bi-chat-quote me-1"></i>
                    <strong>Previous Review Notes:</strong>
                    <p class="mb-0 mt-1">{{ $achievement->review_notes }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Review Actions --}}
    @if($achievement->isReviewable())
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3"><i class="bi bi-pencil-square me-1 text-primary"></i>Review Actions</h6>

                @if($achievement->status->value === 'submitted')
                    <form action="{{ route('achievement-reviews.start-review', $achievement) }}" method="POST" class="mb-3">
                        @csrf
                        <button type="submit" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-play-fill"></i> Start Review
                        </button>
                    </form>
                @endif

                <div class="d-flex flex-wrap gap-2 mb-3">
                    <button type="button" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1"
                            onclick="document.getElementById('approveForm').submit()">
                        <i class="bi bi-check-lg"></i> Approve
                    </button>
                    <button type="button" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1"
                            data-bs-toggle="collapse" data-bs-target="#revisionPanel" aria-expanded="false">
                        <i class="bi bi-arrow-counterclockwise"></i> Request Revision
                    </button>
                    <button type="button" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1"
                            data-bs-toggle="collapse" data-bs-target="#rejectPanel" aria-expanded="false">
                        <i class="bi bi-x-lg"></i> Reject
                    </button>
                </div>

                {{-- Approve form (hidden, submitted via JS) --}}
                <form action="{{ route('achievement-reviews.approve', $achievement) }}" method="POST" id="approveForm" class="d-none">
                    @csrf
                </form>

                {{-- Accordion wrapper so only one panel is open at a time --}}
                <div id="reviewAccordion">
                    {{-- Revision panel --}}
                    <div class="collapse" id="revisionPanel" data-bs-parent="#reviewAccordion">
                        <form action="{{ route('achievement-reviews.request-revision', $achievement) }}" method="POST" class="border rounded-3 p-3 mb-2 bg-light">
                            @csrf
                            <label class="form-label small fw-semibold">Revision Notes <span class="text-danger">*</span></label>
                            <textarea name="review_notes" rows="3" placeholder="Please describe what needs to be revised..." class="form-control form-control-sm mb-2" required>{{ old('review_notes') }}</textarea>
                            @error('review_notes')
                                <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                            @enderror
                            <button type="submit" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                                <i class="bi bi-arrow-counterclockwise"></i> Submit Revision Request
                            </button>
                        </form>
                    </div>

                    {{-- Reject panel --}}
                    <div class="collapse" id="rejectPanel" data-bs-parent="#reviewAccordion">
                        <form action="{{ route('achievement-reviews.reject', $achievement) }}" method="POST" class="border rounded-3 p-3 mb-2 bg-light">
                            @csrf
                            <label class="form-label small fw-semibold">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="review_notes" rows="3" placeholder="Please describe why this achievement is being rejected..." class="form-control form-control-sm mb-2" required>{{ old('review_notes') }}</textarea>
                            @error('review_notes')
                                <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                            @enderror
                            <button type="submit" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1">
                                <i class="bi bi-x-lg"></i> Submit Rejection
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>