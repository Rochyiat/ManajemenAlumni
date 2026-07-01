<x-app-layout>
    <x-slot name="pageTitle">Audit Log Detail</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-shield-check me-2 text-primary"></i>Audit Log Detail
        </h5>
        <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Back to Logs
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="fw-semibold mb-0">Activity Information</h6>
                        <span class="badge fw-normal" style="font-size:.8rem;{{ $auditLog->action === 'CREATE' ? 'background:#198754;color:#fff;' : ($auditLog->action === 'UPDATE' ? 'background:#0d6efd;color:#fff;' : ($auditLog->action === 'DELETE' ? 'background:#dc3545;color:#fff;' : ($auditLog->action === 'LOGIN' ? 'background:#6c757d;color:#fff;' : ($auditLog->action === 'LOGOUT' ? 'background:#212529;color:#fff;' : ($auditLog->action === 'EXPORT' ? 'background:#fd7e14;color:#fff;' : ($auditLog->action === 'APPROVE' ? 'background:#ffc107;color:#000;' : ($auditLog->action === 'REJECT' ? 'background:#dc3545;color:#fff;' : 'background:#6c757d;color:#fff;'))))))) }}">
                            {{ $auditLog->action }}
                        </span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <p class="small text-muted mb-1">User</p>
                            <p class="mb-0 fw-medium">{{ $auditLog->user?->name ?? 'System' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="small text-muted mb-1">Role</p>
                            <p class="mb-0 fw-medium">{{ $auditLog->user?->roles->pluck('name')->implode(', ') ?: '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="small text-muted mb-1">Module</p>
                            <p class="mb-0 fw-medium">{{ $auditLog->module }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="small text-muted mb-1">Action</p>
                            <p class="mb-0 fw-medium">{{ $auditLog->action }}</p>
                        </div>
                        <div class="col-12">
                            <p class="small text-muted mb-1">Description</p>
                            <p class="mb-0 fw-medium">{{ $auditLog->description ?? '-' }}</p>
                        </div>
                    </div>

                    @if($auditLog->old_values || $auditLog->new_values)
                    <hr>
                    <h6 class="fw-semibold mb-3">Data Changes</h6>
                    <div class="row g-3">
                        @if($auditLog->old_values)
                        <div class="col-md-6">
                            <p class="small text-muted mb-2">Old Values</p>
                            <div class="border rounded-3 p-3" style="max-height:300px;overflow-y:auto;background:#f8f9fa;">
                                <pre style="font-size:.78rem;font-family:monospace;margin:0;white-space:pre-wrap;">{{ json_encode($auditLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                        </div>
                        @endif
                        @if($auditLog->new_values)
                        <div class="col-md-6">
                            <p class="small text-muted mb-2">New Values</p>
                            <div class="border rounded-3 p-3" style="max-height:300px;overflow-y:auto;background:#f8f9fa;">
                                <pre style="font-size:.78rem;font-family:monospace;margin:0;white-space:pre-wrap;">{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h6 class="fw-semibold mb-0"><i class="bi bi-info-circle me-2 text-primary"></i>Request Info</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <p class="small text-muted mb-1">IP Address</p>
                        <p class="mb-0 fw-medium"><code>{{ $auditLog->ip_address ?? '-' }}</code></p>
                    </div>
                    <div class="mb-3">
                        <p class="small text-muted mb-1">Browser</p>
                        <p class="mb-0 small">{{ $auditLog->user_agent ? \Illuminate\Support\Str::limit($auditLog->user_agent, 80) : '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="small text-muted mb-1">Operating System</p>
                        <p class="mb-0 small">{{ $auditLog->user_agent ?: '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="small text-muted mb-1">Request URL</p>
                        <p class="mb-0 small text-break">{{ $auditLog->url ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <p class="small text-muted mb-1">HTTP Method</p>
                        <p class="mb-0 fw-medium">
                            <span class="badge {{ $auditLog->method === 'GET' ? 'bg-success' : ($auditLog->method === 'POST' ? 'bg-primary' : ($auditLog->method === 'PUT' ? 'bg-warning text-dark' : ($auditLog->method === 'DELETE' ? 'bg-danger' : 'bg-secondary'))) }}">
                                {{ $auditLog->method ?? '-' }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="small text-muted mb-1">Timestamp</p>
                        <p class="mb-0 fw-medium">{{ $auditLog->created_at->format('d M Y H:i:s') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
