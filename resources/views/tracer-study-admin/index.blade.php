<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-0 fw-semibold">{{ __('Tracer Study Management') }}</h5>
            <div class="d-flex align-items-center gap-2">
                @can('manage tracer study')
                    <a href="{{ route('tracer-study-admin.statistics') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-bar-chart me-1"></i>{{ __('Statistics') }}
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ __('Export') }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('tracer-study-admin.export.csv') }}">{{ __('Export CSV') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('tracer-study-admin.export.pdf') }}">{{ __('Export PDF') }}</a></li>
                        </ul>
                    </div>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="container-fluid py-3">
        @if(session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div class="card-body">
                        <div class="text-muted small">Total Responses</div>
                        <div class="fs-4 fw-bold mt-1">{{ $stats['total'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div class="card-body">
                        <div class="text-muted small">Locked</div>
                        <div class="fs-4 fw-bold mt-1 text-danger">{{ $stats['locked'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div class="card-body">
                        <div class="text-muted small">Unlocked</div>
                        <div class="fs-4 fw-bold mt-1 text-success">{{ $stats['unlocked'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-body">
                <form method="GET" action="{{ route('tracer-study-admin.index') }}">
                    <div class="row g-3 mb-3">
                        <div class="col-md">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, NISN, Email..." class="form-control form-control-sm">
                        </div>
                        <div class="col-md">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">All Statuses</option>
                                @foreach($filterOptions['statuses'] as $value => $label)
                                    <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select form-select-sm">
                                <option value="">All Departments</option>
                                @foreach($filterOptions['departments'] as $dept)
                                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md">
                            <label class="form-label">Graduation Year</label>
                            <select name="graduation_year_id" class="form-select form-select-sm">
                                <option value="">All Years</option>
                                @foreach($filterOptions['graduationYears'] as $year)
                                    <option value="{{ $year->id }}" {{ request('graduation_year_id') == $year->id ? 'selected' : '' }}>{{ $year->year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md">
                            <label class="form-label">Lock Status</label>
                            <select name="locked" class="form-select form-select-sm">
                                <option value="">All</option>
                                <option value="1" {{ request('locked') === '1' ? 'selected' : '' }}>Locked Only</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-funnel me-1"></i>{{ __('Filter') }}
                        </button>
                        @if(request()->hasAny(['search', 'status', 'department_id', 'graduation_year_id', 'locked']))
                            <a href="{{ route('tracer-study-admin.index') }}" class="btn btn-secondary btn-sm">
                                {{ __('Clear Filters') }}
                            </a>
                        @endif
                        <div class="ms-auto d-flex align-items-center gap-2 text-muted small">
                            <span>Total: {{ $tracerStudies->total() }}</span>
                            <span>|</span>
                            <span>Sort:</span>
                            <a href="{{ route('tracer-study-admin.index', array_merge(request()->query(), ['sort' => 'asc'])) }}"
                                class="btn btn-sm {{ request('sort', 'desc') === 'asc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Oldest</a>
                            <a href="{{ route('tracer-study-admin.index', array_merge(request()->query(), ['sort' => 'desc'])) }}"
                                class="btn btn-sm {{ request('sort', 'desc') === 'desc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Newest</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-body">
                @if($tracerStudies->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox display-4 d-block mb-3"></i>
                        <p>No tracer study responses found.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Alumni Name</th>
                                    <th>Department</th>
                                    <th>Year</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Lock</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tracerStudies as $index => $ts)
                                    <tr>
                                        <td>{{ ($tracerStudies->currentPage() - 1) * $tracerStudies->perPage() + $index + 1 }}</td>
                                        <td class="fw-medium">{{ $ts->alumni->full_name ?? 'N/A' }}</td>
                                        <td class="text-muted">{{ $ts->alumni->department?->name ?? '-' }}</td>
                                        <td class="text-muted">{{ $ts->alumni->graduationYear?->year ?? '-' }}</td>
                                        <td>
                                            @if($ts->status === 'bekerja')
                                                <span class="badge bg-success">Working</span>
                                            @elseif($ts->status === 'kuliah')
                                                <span class="badge bg-primary">College</span>
                                            @elseif($ts->status === 'wirausaha')
                                                <span class="badge bg-warning text-dark">Entrepreneur</span>
                                            @else
                                                <span class="badge bg-danger">Unemployed</span>
                                            @endif
                                        </td>
                                        <td class="text-muted">{{ $ts->submitted_at?->format('M d, Y') ?? '-' }}</td>
                                        <td>
                                            @if($ts->is_locked)
                                                <span class="badge bg-danger">Locked</span>
                                            @else
                                                <span class="badge bg-success">Unlocked</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <a href="{{ route('tracer-study-admin.show', $ts) }}" class="btn btn-outline-primary btn-sm">View</a>
                                                @can('manage tracer study')
                                                    @if(! $ts->is_locked)
                                                        <form action="{{ route('tracer-study-admin.lock', $ts) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-warning btn-sm">Lock</button>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('tracer-study-admin.unlock', $ts) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-success btn-sm">Unlock</button>
                                                        </form>
                                                    @endif
                                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal"
                                                        data-id="{{ $ts->id }}"
                                                        data-name="{{ addslashes($ts->alumni->full_name ?? 'Unknown') }}">
                                                        Delete
                                                    </button>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3 d-flex justify-content-end">
                        {{ $tracerStudies->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="d-flex align-items-center justify-content-center bg-danger bg-opacity-10 rounded-circle mx-auto mb-3" style="width:56px;height:56px;">
                        <i class="bi bi-exclamation-triangle text-danger fs-4"></i>
                    </div>
                    <h5 class="fw-semibold mb-2">Delete Tracer Study</h5>
                    <p class="text-muted mb-4">
                        Are you sure you want to delete the tracer study for <span class="fw-semibold" id="deleteModalName"></span>?
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form id="deleteModalForm" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            document.getElementById('deleteModalName').textContent = name;
            document.getElementById('deleteModalForm').action = '{{ route('tracer-study-admin.index') }}/' + id;
        });
    </script>
    @endpush
</x-app-layout>
