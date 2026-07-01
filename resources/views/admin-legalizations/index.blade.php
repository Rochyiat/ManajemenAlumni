<x-app-layout>
    <x-slot name="pageTitle">Admin - Legalization Management</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-archive me-2 text-primary"></i>Semua Permintaan
        </h5>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-dark">{{ $stats['total'] }}</div>
                    <span class="small text-muted">Total Requests</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-warning">{{ $stats['pending_verification'] }}</div>
                    <span class="small text-muted">Pending Verification</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-success">{{ $stats['completed'] }}</div>
                    <span class="small text-muted">Completed</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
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
            <form method="GET" action="{{ route('admin-legalizations.index') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Request number, name..." class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Status</option>
                            @foreach(\App\Enums\LegalizationStatus::cases() as $s)
                                <option value="{{ $s->value }}" {{ request('status') === $s->value ? 'selected' : '' }}>{{ $s->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Document Type</label>
                        <select name="document_type" class="form-select form-select-sm">
                            <option value="">All Types</option>
                            @foreach(\App\Enums\DocumentType::cases() as $dt)
                                <option value="{{ $dt->value }}" {{ request('document_type') === $dt->value ? 'selected' : '' }}>{{ $dt->label() }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">From</label>
                        <input type="date" name="submitted_from" value="{{ request('submitted_from') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">To</label>
                        <input type="date" name="submitted_to" value="{{ request('submitted_to') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                        @if(request()->hasAny(['search', 'status', 'document_type', 'submitted_from', 'submitted_to']))
                            <a href="{{ route('admin-legalizations.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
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
            @if($requests->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-archive fs-1 d-block mb-2" style="opacity:.25;"></i>
                    <h6 class="fw-semibold mb-1">No legalization requests found.</h6>
                    <p class="small mb-0">All requests will appear here once alumni submit them.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" style="font-size:.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Request #</th>
                                <th>Alumni</th>
                                <th>Document</th>
                                <th>Submitted</th>
                                <th>Status</th>
                                <th>Verified By</th>
                                <th class="pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $req)
                                <tr>
                                    <td class="ps-4 text-nowrap">{{ $req->request_number }}</td>
                                    <td class="text-nowrap">{{ $req->alumni?->full_name ?? '-' }}</td>
                                    <td class="text-nowrap">{{ $req->document_type_label }}</td>
                                    <td class="text-nowrap text-muted">{{ $req->submitted_at?->format('d M Y') ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border fw-normal">{{ $req->status_label }}</span>
                                    </td>
                                    <td class="text-nowrap text-muted">{{ $req->verifier?->name ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('admin-legalizations.show', $req) }}" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($requests->hasPages())
                    <div class="p-3 border-top">
                        {{ $requests->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
