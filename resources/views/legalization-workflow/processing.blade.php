<x-app-layout>
    <x-slot name="pageTitle">Legalization - Processing Queue</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-gear me-2 text-primary"></i>Processing Queue
        </h5>
        <a href="{{ route('legalization-workflow.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Pending Review
        </a>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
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
                    <div class="fw-bold fs-4 text-info">{{ $stats['processing'] }}</div>
                    <span class="small text-muted">Processing</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-success">{{ $stats['ready_for_pickup'] }}</div>
                    <span class="small text-muted">Ready for Pickup</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-primary">{{ $stats['completed_today'] }}</div>
                    <span class="small text-muted">Completed Today</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('legalization-workflow.processing') }}">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Request number, name..." class="form-control form-control-sm">
                    </div>
                    <div class="col-md-4 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                        @if(request('search'))
                            <a href="{{ route('legalization-workflow.processing') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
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
                    <i class="bi bi-inbox fs-1 d-block mb-2" style="opacity:.25;"></i>
                    <h6 class="fw-semibold mb-1">No requests in processing queue.</h6>
                    <p class="small mb-0">Verified documents will appear here.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" style="font-size:.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Request #</th>
                                <th>Alumni</th>
                                <th>Document</th>
                                <th>Verified</th>
                                <th>Status</th>
                                <th class="pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $req)
                                <tr>
                                    <td class="ps-4 text-nowrap">{{ $req->request_number }}</td>
                                    <td class="text-nowrap">{{ $req->alumni?->full_name ?? '-' }}</td>
                                    <td class="text-nowrap">{{ $req->document_type_label }}</td>
                                    <td class="text-nowrap text-muted">{{ $req->verified_at?->format('d M Y') ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border fw-normal">{{ $req->status_label }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('legalization-workflow.show', $req) }}" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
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
