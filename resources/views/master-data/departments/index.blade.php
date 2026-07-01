<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="h5 mb-0 fw-semibold">{{ __('Departments') }}</h2>
            @can('create departments')
                <a href="{{ route('departments.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Add Department
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="container-fluid py-3">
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

        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-body">
                <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mb-4">
                    <form method="GET" action="{{ route('departments.index') }}" class="d-flex align-items-center gap-2">
                        <div class="input-group">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search departments..."
                                class="form-control form-control-sm">
                            <button type="submit" class="btn btn-sm btn-secondary">Search</button>
                            @if(request('search'))
                                <a href="{{ route('departments.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                            @endif
                        </div>
                    </form>

                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted small">Total: {{ $totalRecords }}</span>
                        <span class="text-muted">|</span>
                        <span class="text-muted small">Sort:</span>
                        <a href="{{ route('departments.index', array_merge(request()->query(), ['sort' => 'asc'])) }}"
                            class="btn btn-xs btn-sm {{ request('sort', 'asc') === 'asc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">A-Z</a>
                        <a href="{{ route('departments.index', array_merge(request()->query(), ['sort' => 'desc'])) }}"
                            class="btn btn-xs btn-sm {{ request('sort') === 'desc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Z-A</a>
                    </div>
                </div>

                @if($departments->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-building fs-1 d-block mb-3"></i>
                        <p class="mb-3">No departments found.</p>
                        @can('create departments')
                            <a href="{{ route('departments.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle me-1"></i>Add First Department
                            </a>
                        @endcan
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Department Name</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($departments as $department)
                                    <tr>
                                        <td>{{ ($departments->currentPage() - 1) * $departments->perPage() + $loop->iteration }}</td>
                                        <td>{{ $department->name }}</td>
                                        <td>{{ $department->created_at->format('M d, Y') }}</td>
                                        <td>
                                            @can('edit departments')
                                                <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                            @endcan
                                            @can('delete departments')
                                                <form action="{{ route('departments.destroy', $department) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this department?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $departments->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
