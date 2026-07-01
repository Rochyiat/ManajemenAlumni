<x-app-layout>
    <x-slot name="pageTitle">{{ __('Legalization Request Detail') }}</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-file-earmark-text me-2 text-primary"></i>{{ __('Legalization Request Detail') }}
        </h5>
        <a href="{{ route('my-legalizations.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> {{ __('Back to List') }}
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" style="border-radius:10px; font-size:.85rem;" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" style="border-radius:10px; font-size:.85rem;" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Detail Card --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <div class="d-flex align-items-start justify-content-between mb-4">
                <div>
                    <h5 class="fw-semibold mb-1">{{ $legalization->request_number }}</h5>
                    <p class="small text-muted mb-0">Created: {{ $legalization->created_at->format('d M Y, H:i') }}</p>
                </div>
                <span class="badge bg-light text-dark border fw-normal">{{ $legalization->status_label }}</span>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <p class="small text-muted mb-1">Document Type</p>
                    <p class="mb-0 fw-medium">{{ $legalization->document_type_label }}</p>
                </div>
                <div class="col-md-6">
                    <p class="small text-muted mb-1">Document Number</p>
                    <p class="mb-0 fw-medium">{{ $legalization->document_number ?: '-' }}</p>
                </div>
                <div class="col-md-6">
                    <p class="small text-muted mb-1">Copies</p>
                    <p class="mb-0 fw-medium">{{ $legalization->copies }}</p>
                </div>
                <div class="col-md-6">
                    <p class="small text-muted mb-1">Purpose</p>
                    <p class="mb-0 fw-medium">{{ $legalization->purpose ?: '-' }}</p>
                </div>
                <div class="col-md-6">
                    <p class="small text-muted mb-1">Estimated Ready</p>
                    <p class="mb-0 fw-medium">{{ $legalization->estimated_ready_date ? $legalization->estimated_ready_date->format('d M Y') : '-' }}</p>
                </div>
                <div class="col-md-6">
                    <p class="small text-muted mb-1">Notes</p>
                    <p class="mb-0 fw-medium">{{ $legalization->notes ?: '-' }}</p>
                </div>
            </div>
            @if($legalization->uploaded_document)
                <div class="mt-3">
                    <a href="{{ $legalization->uploaded_document_url }}" target="_blank" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-file-earmark"></i> View Uploaded Document
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Timeline Card --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <h6 class="fw-semibold mb-4">Status Timeline</h6>
            <div class="position-relative" style="padding-left:1.5rem;">
                <div class="position-absolute start-2 top-0 bottom-0" style="width:2px;background:#e2e8f0;"></div>
                <ol class="list-unstyled mb-0">
                    @foreach($legalization->timeline as $index => $event)
                        <li class="position-relative mb-4" style="padding-left:.75rem;">
                            <div class="position-absolute rounded-circle border border-2"
                                 style="width:12px;height:12px;left:-1.85rem;top:4px;
                                        background:{{ $event['completed'] ? '#198754' : ($event['current'] ? '#6366f1' : '#e2e8f0') }};
                                        border-color:{{ $event['completed'] ? '#198754' : ($event['current'] ? '#6366f1' : '#e2e8f0') }};
                                        {{ $event['current'] ? 'animation:pulse 2s infinite;' : '' }}">
                            </div>
                            <div>
                                <p class="mb-0 small fw-medium {{ $event['completed'] || $event['current'] ? 'text-dark' : 'text-muted' }}">
                                    {{ $event['label'] }}
                                </p>
                                <p class="mb-0 small text-muted">
                                    @if($event['current'])
                                        In progress
                                    @elseif($event['completed'])
                                        {{ $event['date'] ? $event['date']->format('d M Y, H:i') : 'Completed' }}
                                    @else
                                        Pending
                                    @endif
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>

    {{-- Rejection Reason --}}
    @if($legalization->rejection_reason)
        <div class="card border-0 shadow-sm mb-4 border-start border-danger border-4" style="border-radius:12px;">
            <div class="card-body p-4">
                <h6 class="fw-semibold text-danger mb-2">
                    <i class="bi bi-x-circle me-1"></i>Rejection Reason
                </h6>
                <p class="mb-0 small">{{ $legalization->rejection_reason }}</p>
            </div>
        </div>
    @endif

    {{-- Actions --}}
    @if($legalization->isSubmittable() || $legalization->isCancellable() || in_array($legalization->status->value, ['draft', 'rejected']))
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3">Actions</h6>
                <div class="d-flex gap-2 flex-wrap">
                    @if($legalization->isSubmittable())
                        <button type="button" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1"
                                data-bs-toggle="modal" data-bs-target="#submitModal">
                            <i class="bi bi-send"></i> Submit
                        </button>
                    @endif
                    @if($legalization->isCancellable())
                        <button type="button" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1"
                                data-bs-toggle="modal" data-bs-target="#cancelModal">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                    @endif
                    @if(in_array($legalization->status->value, ['draft', 'rejected']))
                        <a href="{{ route('my-legalizations.edit', $legalization) }}" class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Submit Modal --}}
    <div class="modal fade" id="submitModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:12px;border:none;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-semibold text-primary">
                        <i class="bi bi-send me-2"></i>Submit Request
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="small mb-0">Submit this request for review? This action cannot be undone.</p>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('my-legalizations.submit', $legalization) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-send me-1"></i> Yes, Submit
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Cancel Modal --}}
    <div class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:12px;border:none;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-semibold text-danger">
                        <i class="bi bi-x-circle me-2"></i>Cancel Request
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="small mb-0">Are you sure you want to cancel this request? This action cannot be undone.</p>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Close</button>
                    <form action="{{ route('my-legalizations.cancel', $legalization) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-x-circle me-1"></i> Yes, Cancel
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .5; }
        }
    </style>
</x-app-layout>
