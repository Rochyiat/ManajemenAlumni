<x-app-layout>
    <x-slot name="pageTitle">{{ __('Document Verification') }}</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-shield-check me-2 text-success"></i>{{ __('Document Verification') }}
        </h5>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm text-center" style="border-radius:12px;">
                <div class="card-body py-5">
                    <i class="bi bi-qr-code display-1 text-muted mb-4 d-block" style="opacity:.3;"></i>
                    <h5 class="fw-semibold mb-2">QR Verification Portal</h5>
                    <p class="small text-muted mb-4">
                        This feature will allow public verification of legalized documents via QR code scanning.
                        Coming soon in a future release.
                    </p>
                    <div class="bg-light rounded-3 p-3 d-inline-block">
                        <p class="small text-muted mb-1">Verification Code</p>
                        <p class="mb-0 fw-bold font-monospace">{{ $code }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
