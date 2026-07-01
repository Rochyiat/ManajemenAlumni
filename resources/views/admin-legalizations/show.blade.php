<x-app-layout>
    <x-slot name="pageTitle">Legalization Detail - Admin</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-file-earmark-text me-2 text-primary"></i>{{ $legalization->request_number }}
        </h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin-legalizations.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
            @if($legalization->status->value === 'draft')
                <button type="button" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="bi bi-trash"></i> Delete
                </button>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" style="border-radius:10px; font-size:.83rem;" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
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

    {{-- Verification Notes --}}
    @if($legalization->verification_notes)
        <div class="card border-0 shadow-sm mb-4 border-start border-primary border-4" style="border-radius:12px;">
            <div class="card-body p-4">
                <h6 class="fw-semibold text-primary mb-2">Verification Notes</h6>
                <p class="mb-0 small">{{ $legalization->verification_notes }}</p>
            </div>
        </div>
    @endif

    {{-- Rejection Reason --}}
    @if($legalization->rejection_reason)
        <div class="card border-0 shadow-sm mb-4 border-start border-danger border-4" style="border-radius:12px;">
            <div class="card-body p-4">
                <h6 class="fw-semibold text-danger mb-2">Rejection Reason</h6>
                <p class="mb-0 small">{{ $legalization->rejection_reason }}</p>
            </div>
        </div>
    @endif

    {{-- Processing Info --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-4">Processing Info</h5>
            <div class="row g-4">
                <div class="col-md-4">
                    <h6 class="small fw-semibold text-muted mb-1">Verified By</h6>
                    <p class="mb-0 fw-medium">{{ $legalization->verifier?->name ?? '-' }}</p>
                </div>
                <div class="col-md-4">
                    <h6 class="small fw-semibold text-muted mb-1">Processed By</h6>
                    <p class="mb-0 fw-medium">{{ $legalization->processor?->name ?? '-' }}</p>
                </div>
                <div class="col-md-4">
                    <h6 class="small fw-semibold text-muted mb-1">Completed By</h6>
                    <p class="mb-0 fw-medium">{{ $legalization->completer?->name ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:12px;border:none;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-semibold text-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>Hapus Permintaan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="small mb-0 text-break">
                        Apakah Anda yakin ingin menghapus permintaan
                        <strong>{{ $legalization->request_number }}</strong>?
                        Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('admin-legalizations.destroy', $legalization) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-trash"></i> Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
