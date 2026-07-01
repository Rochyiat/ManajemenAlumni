<x-app-layout>
    <x-slot name="pageTitle">Activity Logs</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-shield-check me-2 text-primary"></i>Activity Logs
        </h5>
    </div>

    <p class="text-muted small mb-4">Monitor all user activities across the system.</p>

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-primary">{{ number_format($stats['total']) }}</div>
                    <div class="small text-muted">Total Activities</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-success">{{ number_format($stats['today']) }}</div>
                    <div class="small text-muted">Today's Activities</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-warning">{{ number_format($stats['failed_logins']) }}</div>
                    <div class="small text-muted">Failed Logins</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center h-100" style="border-radius:12px;">
                <div class="card-body py-3">
                    <div class="fw-bold fs-4 text-danger">{{ number_format($stats['critical']) }}</div>
                    <div class="small text-muted">Critical Changes</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('admin.audit-logs.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-semibold">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Description, user, module..."
                               class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-semibold">Module</label>
                        <select name="module" class="form-select form-select-sm">
                            <option value="">All Modules</option>
                            @foreach($modules as $m)
                                <option value="{{ $m }}" {{ request('module') === $m ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-semibold">Action</label>
                        <select name="action" class="form-select form-select-sm">
                            <option value="">All Actions</option>
                            @foreach($actions as $a)
                                <option value="{{ $a }}" {{ request('action') === $a ? 'selected' : '' }}>{{ $a }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-semibold">User</label>
                        <select name="user_id" class="form-select form-select-sm">
                            <option value="">All Users</option>
                            @foreach($users as $u)
                                <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-semibold">Date Range</label>
                        <select name="date_range" class="form-select form-select-sm">
                            <option value="">All Time</option>
                            <option value="today" {{ request('date_range') === 'today' ? 'selected' : '' }}>Today</option>
                            <option value="7days" {{ request('date_range') === '7days' ? 'selected' : '' }}>Last 7 Days</option>
                            <option value="30days" {{ request('date_range') === '30days' ? 'selected' : '' }}>Last 30 Days</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-semibold">From</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-semibold">To</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-funnel me-1"></i>Filter
                        </button>
                        <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                            <i class="bi bi-x-lg me-1"></i>Reset
                        </a>
                    </div>
                </div>
                <div class="mt-3 d-flex align-items-center gap-2 small text-muted">
                    <span>Sort:</span>
                    <a href="{{ route('admin.audit-logs.index', array_merge(request()->query(), ['sort' => 'desc'])) }}"
                       class="btn btn-sm {{ request('sort', 'desc') === 'desc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Newest</a>
                    <a href="{{ route('admin.audit-logs.index', array_merge(request()->query(), ['sort' => 'asc'])) }}"
                       class="btn btn-sm {{ request('sort') === 'asc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Oldest</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="card border-0 shadow-sm" style="border-radius:12px;">
        @if($logs->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-shield-check text-muted d-block mb-3" style="font-size:3.5rem;opacity:.25;"></i>
                <h6 class="fw-semibold mb-1">No audit logs found.</h6>
                <p class="small text-muted mb-0">Activities will appear here as users interact with the system.</p>
            </div>
        @else
            {{-- Desktop Table --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0" style="font-size:.82rem;">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>User</th>
                            <th>Module</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>IP Address</th>
                            <th>Browser</th>
                            <th class="pe-4 text-center">Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                        <tr>
                            <td class="ps-4 text-nowrap small">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <span class="fw-medium">{{ $log->user?->name ?? 'System' }}</span>
                                @if($log->user_id)
                                <br><span class="text-muted" style="font-size:.7rem;">{{ $log->user->roles->pluck('name')->implode(', ') }}</span>
                                @endif
                            </td>
                            <td><span class="badge bg-light text-dark border fw-normal">{{ $log->module }}</span></td>
                            <td>
                                <span class="badge fw-normal" style="font-size:.75rem;{{ $log->action === 'CREATE' ? 'background:#198754;color:#fff;' : ($log->action === 'UPDATE' ? 'background:#0d6efd;color:#fff;' : ($log->action === 'DELETE' ? 'background:#dc3545;color:#fff;' : ($log->action === 'LOGIN' ? 'background:#6c757d;color:#fff;' : ($log->action === 'LOGOUT' ? 'background:#212529;color:#fff;' : ($log->action === 'EXPORT' ? 'background:#fd7e14;color:#fff;' : ($log->action === 'APPROVE' ? 'background:#ffc107;color:#000;' : ($log->action === 'REJECT' ? 'background:#dc3545;color:#fff;' : 'background:#6c757d;color:#fff;'))))))) }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="text-truncate" style="max-width:200px;">{{ $log->description }}</td>
                            <td><code style="font-size:.72rem;">{{ $log->ip_address ?? '-' }}</code></td>
                            <td style="font-size:.7rem;max-width:120px;" class="text-truncate">
                                {{ $log->user_agent ? \Illuminate\Support\Str::limit($log->user_agent, 40) : '-' }}
                            </td>
                            <td class="pe-4 text-center">
                                <a href="{{ route('admin.audit-logs.show', $log) }}"
                                   class="btn btn-sm btn-outline-primary py-0 px-2">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <div class="d-md-none">
                @foreach($logs as $log)
                <div class="p-3 border-bottom">
                    <div class="d-flex align-items-start justify-content-between mb-2">
                        <div>
                            <span class="fw-semibold small">{{ $log->user?->name ?? 'System' }}</span>
                            <span class="text-muted small ms-2">{{ $log->created_at->format('d M Y H:i') }}</span>
                        </div>
                        <span class="badge fw-normal" style="font-size:.7rem;{{ $log->action === 'CREATE' ? 'background:#198754;color:#fff;' : ($log->action === 'UPDATE' ? 'background:#0d6efd;color:#fff;' : ($log->action === 'DELETE' ? 'background:#dc3545;color:#fff;' : ($log->action === 'LOGIN' ? 'background:#6c757d;color:#fff;' : ($log->action === 'LOGOUT' ? 'background:#212529;color:#fff;' : ($log->action === 'EXPORT' ? 'background:#fd7e14;color:#fff;' : ($log->action === 'APPROVE' ? 'background:#ffc107;color:#000;' : ($log->action === 'REJECT' ? 'background:#dc3545;color:#fff;' : 'background:#6c757d;color:#fff;'))))))) }}">
                            {{ $log->action }}
                        </span>
                    </div>
                    <p class="small mb-1 text-truncate">{{ $log->description }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-light text-dark border fw-normal" style="font-size:.65rem;">{{ $log->module }}</span>
                        <a href="{{ route('admin.audit-logs.show', $log) }}" class="btn btn-sm btn-outline-primary py-0 px-2">Detail</a>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="px-4 py-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                <p class="text-muted small mb-0">
                    Showing {{ $logs->firstItem() }}-{{ $logs->lastItem() }} of {{ $logs->total() }} logs
                </p>
                <div>{{ $logs->withQueryString()->links() }}</div>
            </div>
        @endif
    </div>
</x-app-layout>
