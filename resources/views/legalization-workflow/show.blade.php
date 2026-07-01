<x-app-layout>
    <x-slot name="pageTitle">Legalization Review</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-file-earmark-text me-2 text-primary"></i>{{ $legalization->request_number }}
        </h5>
        <a href="{{ route('legalization-workflow.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Back to Queue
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

    {{-- Detail Card --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="fw-semibold mb-1">{{ $legalization->request_number }}</h5>
                    <p class="small text-muted mb-0">Created: {{ $legalization->created_at->format('d M Y, H:i') }}</p>
                </div>
                <span class="badge bg-light text-dark border fw-normal fs-6">{{ $legalization->status_label }}</span>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <h6 class="small fw-semibold text-muted mb-2">Alumni</h6>
                    <p class="mb-1 fw-medium">{{ $legalization->alumni?->full_name ?? '-' }}</p>
                    @if($legalization->alumni)
                        <p class="small text-muted mb-0">NIM: {{ $legalization->alumni->nim }}</p>
                        <p class="small text-muted mb-0">Department: {{ $legalization->alumni->department?->name ?? '-' }}</p>
                        <p class="small text-muted mb-0">Year: {{ $legalization->alumni->graduationYear?->year ?? '-' }}</p>
                    @endif
                </div>
                <div class="col-md-6">
                    <h6 class="small fw-semibold text-muted mb-2">Document</h6>
                    <p class="mb-1 fw-medium">{{ $legalization->document_type_label }}</p>
                    <p class="small text-muted mb-0">Number: {{ $legalization->document_number ?: '-' }}</p>
                    <p class="small text-muted mb-0">Copies: {{ $legalization->copies }}</p>
                    <p class="small text-muted mb-0">Purpose: {{ $legalization->purpose ?: '-' }}</p>
                </div>
            </div>

            @if($legalization->uploaded_document)
                <div class="mt-3">
                    <a href="{{ $legalization->uploaded_document_url }}" target="_blank" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-file-earmark-pdf"></i> View Uploaded Document
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Timeline --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-4">Timeline</h5>
            <div class="position-relative" style="padding-left: 2rem;">
                <div class="position-absolute" style="left: .75rem; top: 0; bottom: 0; width: 2px; background: #dee2e6;"></div>
                @foreach($legalization->timeline as $event)
                    <div class="position-relative mb-4" style="padding-left: 1rem;">
                        <div class="position-absolute rounded-circle"
                            style="left: -1.65rem; top: .35rem; width: 12px; height: 12px;
                                @if($event['completed']) background: #198754;
                                @elseif($event['current']) background: #0d6efd; animation: pulse 1.5s infinite;
                                @else background: #adb5bd;
                                @endif">
                        </div>
                        <p class="mb-0 fw-medium {{ $event['completed'] || $event['current'] ? '' : 'text-muted' }}">
                            {{ $event['label'] }}
                        </p>
                        <p class="small text-muted mb-0">
                            @if($event['current'])
                                In progress
                            @elseif($event['completed'])
                                {{ $event['date'] ? $event['date']->format('d M Y, H:i') : 'Completed' }}
                            @else
                                Pending
                            @endif
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Rejection Reason --}}
    @if($legalization->rejection_reason)
        <div class="card border-0 shadow-sm mb-4 border-start border-danger border-4" style="border-radius:12px;">
            <div class="card-body p-4">
                <h6 class="fw-semibold text-danger mb-2">Rejection Reason</h6>
                <p class="mb-0 small">{{ $legalization->rejection_reason }}</p>
            </div>
        </div>
    @endif

    {{-- Verification Notes --}}
    @if($legalization->verification_notes)
        <div class="card border-0 shadow-sm mb-4 border-start border-primary border-4" style="border-radius:12px;">
            <div class="card-body p-4">
                <h6 class="fw-semibold text-primary mb-2">Verification Notes</h6>
                <p class="mb-0 small">{{ $legalization->verification_notes }}</p>
            </div>
        </div>
    @endif

    {{-- Actions --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-4">Actions</h5>
            <div class="d-flex flex-wrap gap-2">
                @if($legalization->status->value === 'submitted')
                    <form action="{{ route('legalization-workflow.start-review', $legalization) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-play-fill"></i> Start Verification
                        </button>
                    </form>
                @endif

                @if($legalization->status->value === 'document_verification')
                    <button type="button" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#verifyModal">
                        <i class="bi bi-check-lg"></i> Verify
                    </button>
                    <button type="button" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#revisionModal">
                        <i class="bi bi-pencil"></i> Request Revision
                    </button>
                    <button type="button" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#rejectModal">
                        <i class="bi bi-x-lg"></i> Reject
                    </button>
                @endif

                @if($legalization->status->value === 'verified')
                    <button type="button" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#processingModal">
                        <i class="bi bi-gear"></i> Start Processing
                    </button>
                @endif

                @if($legalization->status->value === 'processing')
                    <form action="{{ route('legalization-workflow.mark-ready', $legalization) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-check2-square"></i> Mark Ready for Pickup
                        </button>
                    </form>
                @endif

                @if($legalization->status->value === 'ready_for_pickup')
                    <button type="button" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#completeModal">
                        <i class="bi bi-check-all"></i> Complete
                    </button>
                @endif

                @if(in_array($legalization->status->value, ['completed']))
                    <form action="{{ route('legalization-workflow.archive', $legalization) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-archive"></i> Archive
                        </button>
                    </form>
                    <form action="{{ route('legalization-workflow.reopen', $legalization) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-arrow-counterclockwise"></i> Reopen
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Verify Modal --}}
    <div class="modal fade" id="verifyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-semibold">Verify Document</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('legalization-workflow.verify', $legalization) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Notes (optional)</label>
                            <textarea name="notes" rows="3" class="form-control form-control-sm"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success btn-sm">Confirm Verify</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Revision Modal --}}
    <div class="modal fade" id="revisionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-semibold">Request Revision</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('legalization-workflow.request-revision', $legalization) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Reason <span class="text-danger">*</span></label>
                            <textarea name="reason" rows="3" required class="form-control form-control-sm"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning btn-sm">Send Revision Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Reject Modal --}}
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-semibold">Reject Request</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('legalization-workflow.reject', $legalization) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Reason <span class="text-danger">*</span></label>
                            <textarea name="reason" rows="3" required class="form-control form-control-sm"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger btn-sm">Confirm Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Processing Modal --}}
    <div class="modal fade" id="processingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-semibold">Start Processing</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('legalization-workflow.start-processing', $legalization) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Notes (optional)</label>
                            <textarea name="notes" rows="3" class="form-control form-control-sm"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm">Start Processing</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Complete Modal --}}
    <div class="modal fade" id="completeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title fw-semibold">Complete Request</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('legalization-workflow.complete', $legalization) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Notes (optional)</label>
                            <textarea name="notes" rows="3" class="form-control form-control-sm"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success btn-sm">Confirm Complete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
