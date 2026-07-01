<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="h5 mb-0 fw-semibold">{{ __('Alumni Management') }}</h2>
            <div class="d-flex align-items-center gap-2">
                @can('import alumni')
                    <a href="{{ route('alumni-management.import') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-upload me-1"></i>Import CSV
                    </a>
                @endcan
                @can('export alumni')
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-download me-1"></i>Export
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('alumni-management.export.csv', request()->query()) }}">
                                    <i class="bi bi-filetype-csv me-1"></i>Export CSV
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('alumni-management.export.pdf', request()->query()) }}">
                                    <i class="bi bi-filetype-pdf me-1"></i>Export PDF
                                </a>
                            </li>
                        </ul>
                    </div>
                @endcan
                @can('create alumni')
                    <a href="{{ route('alumni-management.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Add Alumni
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="container-fluid py-3">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('import_result'))
            <?php $result = session('import_result'); ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong>Import Summary:</strong> {{ $result['success'] }} imported, {{ $result['skipped'] }} skipped (duplicates), {{ $result['failed'] }} failed.
                @if(!empty($result['errors']))
                    <ul class="mt-2 mb-0 small">
                        @foreach(array_slice($result['errors'], 0, 5) as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                        @if(count($result['errors']) > 5)
                            <li>...and {{ count($result['errors']) - 5 }} more errors.</li>
                        @endif
                    </ul>
                @endif
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Stats Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md">
                <div class="card border-0 shadow-sm text-center h-100" style="border-radius:10px;">
                    <div class="card-body py-3">
                        <div class="text-muted small mb-1">Total Alumni</div>
                        <div class="fw-bold fs-4 text-dark">{{ $stats['total'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md">
                <div class="card border-0 shadow-sm text-center h-100" style="border-radius:10px;">
                    <div class="card-body py-3">
                        <div class="text-muted small mb-1">Employed</div>
                        <div class="fw-bold fs-4 text-success">{{ $stats['employed'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md">
                <div class="card border-0 shadow-sm text-center h-100" style="border-radius:10px;">
                    <div class="card-body py-3">
                        <div class="text-muted small mb-1">Studying</div>
                        <div class="fw-bold fs-4 text-primary">{{ $stats['studying'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md">
                <div class="card border-0 shadow-sm text-center h-100" style="border-radius:10px;">
                    <div class="card-body py-3">
                        <div class="text-muted small mb-1">Entrepreneur</div>
                        <div class="fw-bold fs-4 text-warning">{{ $stats['entrepreneur'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md">
                <div class="card border-0 shadow-sm text-center h-100" style="border-radius:10px;">
                    <div class="card-body py-3">
                        <div class="text-muted small mb-1">Unemployed</div>
                        <div class="fw-bold fs-4 text-danger">{{ $stats['unemployed'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filter & Search --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-body">
                <form method="GET" action="{{ route('alumni-management.index') }}">
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, NIS, NISN, Email, Phone..."
                                class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select form-select-sm">
                                <option value="">All Departments</option>
                                @foreach($filterOptions['departments'] as $dept)
                                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Graduation Year</label>
                            <select name="graduation_year_id" class="form-select form-select-sm">
                                <option value="">All Years</option>
                                @foreach($filterOptions['graduationYears'] as $year)
                                    <option value="{{ $year->id }}" {{ request('graduation_year_id') == $year->id ? 'selected' : '' }}>{{ $year->year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Employment Status</label>
                            <select name="employment_status" class="form-select form-select-sm">
                                <option value="">All Statuses</option>
                                @foreach($filterOptions['employmentStatuses'] as $status)
                                    <option value="{{ $status }}" {{ request('employment_status') === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="bi bi-funnel me-1"></i>Filter
                        </button>
                        @if(request()->hasAny(['search', 'department_id', 'graduation_year_id', 'employment_status']))
                            <a href="{{ route('alumni-management.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-x-circle me-1"></i>Clear Filters
                            </a>
                        @endif
                        <div class="flex-grow-1"></div>
                        <span class="text-muted small">Total: {{ $alumni->total() }}</span>
                        <span class="text-muted">|</span>
                        <span class="text-muted small">Sort:</span>
                        <a href="{{ route('alumni-management.index', array_merge(request()->query(), ['sort' => 'asc'])) }}"
                            class="btn btn-sm {{ request('sort', 'asc') === 'asc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">A-Z</a>
                        <a href="{{ route('alumni-management.index', array_merge(request()->query(), ['sort' => 'desc'])) }}"
                            class="btn btn-sm {{ request('sort') === 'desc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Z-A</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Alumni Table --}}
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-body">
                @if($alumni->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-1 d-block mb-3"></i>
                        <h6 class="fw-medium">No alumni found.</h6>
                        <p class="small mb-3">Get started by adding a new alumni record.</p>
                        @can('create alumni')
                            <a href="{{ route('alumni-management.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle me-1"></i>Add Alumni
                            </a>
                        @endcan
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Photo</th>
                                    <th>Full Name</th>
                                    <th>NIS</th>
                                    <th>NISN</th>
                                    <th>Department</th>
                                    <th>Year</th>
                                    <th>Class</th>
                                    <th>Employment</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($alumni as $item)
                                    <tr>
                                        <td>{{ ($alumni->currentPage() - 1) * $alumni->perPage() + $loop->iteration }}</td>
                                        <td>
                                            @if($item->profile_photo)
                                                <img src="{{ $item->profile_photo_url }}" alt="{{ $item->full_name }}"
                                                    class="rounded-circle object-fit-cover" width="40" height="40">
                                            @else
                                                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-semibold"
                                                    style="width:40px;height:40px;">
                                                    {{ strtoupper(substr($item->full_name, 0, 1)) }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="fw-medium">{{ $item->full_name }}</td>
                                        <td class="text-muted">{{ $item->nis ?: '-' }}</td>
                                        <td class="text-muted">{{ $item->nisn }}</td>
                                        <td class="text-muted">{{ $item->department?->name ?: '-' }}</td>
                                        <td class="text-muted">{{ $item->graduationYear?->year ?: '-' }}</td>
                                        <td class="text-muted">{{ $item->schoolClass?->name ?: '-' }}</td>
                                        <td>
                                            @if($item->employment_status)
                                                <span class="badge rounded-pill
                                                    {{ $item->employment_status === 'bekerja' ? 'bg-success' : '' }}
                                                    {{ $item->employment_status === 'kuliah' ? 'bg-primary' : '' }}
                                                    {{ $item->employment_status === 'wirausaha' ? 'bg-warning text-dark' : '' }}
                                                    {{ $item->employment_status === 'belum_bekerja' ? 'bg-danger' : '' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $item->employment_status)) }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('alumni-management.show', $item) }}" class="btn btn-sm btn-outline-primary me-1">View</a>
                                            @can('update alumni', $item)
                                                <a href="{{ route('alumni-management.edit', $item) }}" class="btn btn-sm btn-outline-warning me-1">Edit</a>
                                            @endcan
                                            @can('delete alumni', $item)
                                                <button
                                                    onclick="openDeleteModal({{ $item->id }}, '{{ addslashes($item->full_name) }}')"
                                                    class="btn btn-sm btn-outline-danger">Delete</button>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $alumni->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center py-4">
                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 mx-auto mb-3" style="width:56px;height:56px;">
                        <i class="bi bi-exclamation-triangle text-danger fs-4"></i>
                    </div>
                    <h5 class="fw-semibold mb-2">Delete Alumni</h5>
                    <p class="text-muted small mb-4">
                        Are you sure you want to delete <strong id="deleteAlumniName"></strong>? This action cannot be undone.
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form id="deleteForm" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(id, name) {
            document.getElementById('deleteAlumniName').textContent = name;
            document.getElementById('deleteForm').action = '{{ route('alumni-management.index') }}/' + id;
            var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
    </script>
</x-app-layout>
