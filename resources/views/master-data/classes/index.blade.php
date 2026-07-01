<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="h5 mb-0 fw-semibold">{{ __('Classes') }}</h2>
            @can('create classes')
                <a href="{{ route('classes.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Add Class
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
                    <form method="GET" action="{{ route('classes.index') }}" class="d-flex align-items-center gap-2">
                        <div class="input-group">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search classes..."
                                class="form-control form-control-sm">
                            <button type="submit" class="btn btn-sm btn-secondary">Search</button>
                            @if(request('search'))
                                <a href="{{ route('classes.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                            @endif
                        </div>
                    </form>

                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted small">Total: {{ $totalRecords }}</span>
                        <span class="text-muted">|</span>
                        <span class="text-muted small">Sort:</span>
                        <a href="{{ route('classes.index', array_merge(request()->query(), ['sort' => 'asc'])) }}"
                            class="btn btn-sm {{ request('sort', 'asc') === 'asc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">A-Z</a>
                        <a href="{{ route('classes.index', array_merge(request()->query(), ['sort' => 'desc'])) }}"
                            class="btn btn-sm {{ request('sort') === 'desc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Z-A</a>
                    </div>
                </div>

                @if($classes->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-1 d-block mb-3"></i>
                        <p class="mb-3">No classes found.</p>
                        @can('create classes')
                            <a href="{{ route('classes.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle me-1"></i>Add First Class
                            </a>
                        @endcan
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Class Name</th>
                                    <th>Department</th>
                                    <th>Graduation Year</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($classes as $class)
                                    <tr>
                                        <td>{{ ($classes->currentPage() - 1) * $classes->perPage() + $loop->iteration }}</td>
                                        <td>{{ $class->name }}</td>
                                        <td>{{ $class->department->name ?? 'N/A' }}</td>
                                        <td>{{ $class->graduationYear->year ?? 'N/A' }}</td>
                                        <td>{{ $class->created_at->format('M d, Y') }}</td>
                                        <td>
                                            @can('edit classes')
                                                <a href="{{ route('classes.edit', $class) }}" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                            @endcan
                                            @can('delete classes')
                                                <form action="{{ route('classes.destroy', $class) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this class?')">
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
                        {{ $classes->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
