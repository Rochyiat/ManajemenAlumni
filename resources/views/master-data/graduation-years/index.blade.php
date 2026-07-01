<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="h5 mb-0 fw-semibold">{{ __('Graduation Years') }}</h2>
            @can('create graduation years')
                <a href="{{ route('graduation-years.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Add Graduation Year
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
                    <form method="GET" action="{{ route('graduation-years.index') }}" class="d-flex align-items-center gap-2">
                        <div class="input-group">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by year..."
                                class="form-control form-control-sm">
                            <button type="submit" class="btn btn-sm btn-secondary">Search</button>
                            @if(request('search'))
                                <a href="{{ route('graduation-years.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
                            @endif
                        </div>
                    </form>

                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted small">Total: {{ $totalRecords }}</span>
                        <span class="text-muted">|</span>
                        <span class="text-muted small">Sort:</span>
                        <a href="{{ route('graduation-years.index', array_merge(request()->query(), ['sort' => 'asc'])) }}"
                            class="btn btn-sm {{ request('sort', 'asc') === 'asc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Oldest</a>
                        <a href="{{ route('graduation-years.index', array_merge(request()->query(), ['sort' => 'desc'])) }}"
                            class="btn btn-sm {{ request('sort') === 'desc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Newest</a>
                    </div>
                </div>

                @if($graduationYears->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar3 fs-1 d-block mb-3"></i>
                        <p class="mb-3">No graduation years found.</p>
                        @can('create graduation years')
                            <a href="{{ route('graduation-years.create') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-plus-circle me-1"></i>Add First Graduation Year
                            </a>
                        @endcan
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Year</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($graduationYears as $graduationYear)
                                    <tr>
                                        <td>{{ ($graduationYears->currentPage() - 1) * $graduationYears->perPage() + $loop->iteration }}</td>
                                        <td>{{ $graduationYear->year }}</td>
                                        <td>{{ $graduationYear->created_at->format('M d, Y') }}</td>
                                        <td>
                                            @can('edit graduation years')
                                                <a href="{{ route('graduation-years.edit', $graduationYear) }}" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                            @endcan
                                            @can('delete graduation years')
                                                <form action="{{ route('graduation-years.destroy', $graduationYear) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this graduation year?')">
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
                        {{ $graduationYears->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
