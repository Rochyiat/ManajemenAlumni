<x-app-layout>
    <x-slot name="pageTitle">Alumni Achievements</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-trophy me-2 text-warning"></i>{{ __('Alumni Achievements') }}
        </h5>
        <div class="d-flex align-items-center gap-2">
            @can('create achievements')
                <a href="{{ route('achievements.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-plus-lg"></i> {{ __('Add Achievement') }}
                </a>
            @endcan
        </div>
    </div>

    <div class="py-4">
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

        {{-- Stats --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md">
                <div class="card border-0 shadow-sm text-center" style="border-radius:12px;">
                    <div class="card-body py-3">
                        <div class="small text-muted">Total</div>
                        <div class="fs-4 fw-bold">{{ $stats['total'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md">
                <div class="card border-0 shadow-sm text-center" style="border-radius:12px;">
                    <div class="card-body py-3">
                        <div class="small text-muted">Submitted</div>
                        <div class="fs-4 fw-bold text-primary">{{ $stats['submitted'] + $stats['under_review'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md">
                <div class="card border-0 shadow-sm text-center" style="border-radius:12px;">
                    <div class="card-body py-3">
                        <div class="small text-muted">Approved</div>
                        <div class="fs-4 fw-bold text-success">{{ $stats['approved'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md">
                <div class="card border-0 shadow-sm text-center" style="border-radius:12px;">
                    <div class="card-body py-3">
                        <div class="small text-muted">Published</div>
                        <div class="fs-4 fw-bold text-purple" style="color:#6f42c1;">{{ $stats['published'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md">
                <div class="card border-0 shadow-sm text-center" style="border-radius:12px;">
                    <div class="card-body py-3">
                        <div class="small text-muted">Featured</div>
                        <div class="fs-4 fw-bold text-warning">{{ $stats['featured'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-body">
                <form method="GET" action="{{ route('achievements.index') }}">
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Title, Alumni, Organization..." class="form-control form-control-sm">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Type</label>
                            <select name="achievement_type" class="form-select form-select-sm">
                                <option value="">All Types</option>
                                @foreach($types as $type)
                                    <option value="{{ $type['value'] }}" {{ request('achievement_type') === $type['value'] ? 'selected' : '' }}>{{ $type['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Level</label>
                            <select name="achievement_level" class="form-select form-select-sm">
                                <option value="">All Levels</option>
                                @foreach($levels as $level)
                                    <option value="{{ $level['value'] }}" {{ request('achievement_level') === $level['value'] ? 'selected' : '' }}>{{ $level['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">All Statuses</option>
                                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                                <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Under Review</option>
                                <option value="needs_revision" {{ request('status') === 'needs_revision' ? 'selected' : '' }}>Needs Revision</option>
                                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Year</label>
                            <select name="year" class="form-select form-select-sm">
                                <option value="">All Years</option>
                                @foreach($years as $year)
                                    <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Featured</label>
                            <select name="is_featured" class="form-select form-select-sm">
                                <option value="">All</option>
                                <option value="1" {{ request('is_featured') === '1' ? 'selected' : '' }}>Featured Only</option>
                                <option value="0" {{ request('is_featured') === '0' ? 'selected' : '' }}>Not Featured</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <button type="submit" class="btn btn-primary btn-sm">{{ __('Filter') }}</button>
                        @if(request()->hasAny(['search', 'achievement_type', 'achievement_level', 'status', 'year', 'is_featured']))
                            <a href="{{ route('achievements.index') }}" class="btn btn-secondary btn-sm">{{ __('Clear Filters') }}</a>
                        @endif
                        <div class="ms-auto d-flex align-items-center gap-2 small text-muted">
                            <span>Total: {{ $achievements->total() }}</span>
                            <span>|</span>
                            <span>Sort:</span>
                            <a href="{{ route('achievements.index', array_merge(request()->query(), ['sort' => 'asc'])) }}"
                                class="btn btn-sm {{ request('sort', 'desc') === 'asc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Oldest</a>
                            <a href="{{ route('achievements.index', array_merge(request()->query(), ['sort' => 'desc'])) }}"
                                class="btn btn-sm {{ request('sort', 'desc') === 'desc' ? 'btn-primary' : 'btn-outline-secondary' }} py-0 px-2">Newest</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Table --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-body">
                @if($achievements->isEmpty())
                    <div class="text-center py-5">
                        <svg class="mx-auto mb-3" style="width:48px;height:48px;color:#9ca3af;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                        <h6 class="text-muted">No achievements found.</h6>
                        <p class="small text-muted">Get started by creating a new achievement.</p>
                        @can('create achievements')
                            <a href="{{ route('achievements.create') }}" class="btn btn-primary btn-sm mt-2">{{ __('Add Achievement') }}</a>
                        @endcan
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Alumni</th>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Level</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Published</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($achievements as $index => $item)
                                    <tr>
                                        <td>{{ ($achievements->currentPage() - 1) * $achievements->perPage() + $index + 1 }}</td>
                                        <td class="text-muted small">{{ $item->alumni?->full_name ?? '-' }}</td>
                                        <td style="max-width:200px;" class="text-truncate fw-medium">{{ $item->title }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark border fw-normal">{{ $item->type_label }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border fw-normal">{{ $item->level_label }}</span>
                                        </td>
                                        <td class="text-muted small text-nowrap">
                                            {{ $item->achievement_date?->format('M d, Y') ?? $item->year ?? '-' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border fw-normal">{{ $item->status_label }}</span>
                                        </td>
                                        <td>
                                            @if($item->is_published)
                                                <span class="badge bg-success">Published</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-nowrap">
                                            <a href="{{ route('achievements.show', $item) }}" class="btn btn-sm btn-outline-primary py-0 px-2 me-1">View</a>
                                            @can('edit achievements')
                                                <a href="{{ route('achievements.edit', $item) }}" class="btn btn-sm btn-outline-warning py-0 px-2 me-1">Edit</a>
                                            @endcan
                                            @can('edit achievements')
                                                <form action="{{ route('achievements.toggle-featured', $item) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2 me-1">
                                                        {{ $item->is_featured ? 'Unfeature' : 'Feature' }}
                                                    </button>
                                                </form>
                                            @endcan
                                            @can('publish achievements')
                                                @if($item->status->value === 'approved')
                                                    <form action="{{ route('achievements.toggle-published', $item) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-success py-0 px-2 me-1">
                                                            {{ $item->is_published ? 'Unpublish' : 'Publish' }}
                                                        </button>
                                                    </form>
                                                @endif
                                                @if($item->status->value !== 'archived')
                                                    <form action="{{ route('achievements.archive', $item) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2 me-1">Archive</button>
                                                    </form>
                                                @endif
                                            @endcan
                                            @can('delete achievements')
                                                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2"
                                                    data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item->id }}">Delete</button>

                                                <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content border-0 shadow-sm" style="border-radius:12px;">
                                                            <div class="modal-header border-0 pb-0">
                                                                <h5 class="modal-title fw-semibold text-danger fs-6">
                                                                    <i class="bi bi-exclamation-triangle me-1"></i>Hapus Prestasi
                                                                </h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                            </div>
                                                            <div class="modal-body text-break">
                                                                <p class="small text-secondary mb-0">
                                                                    Hapus prestasi <strong>{{ $item->title }}</strong>? Tindakan ini tidak dapat dibatalkan.
                                                                </p>
                                                            </div>
                                                            <div class="modal-footer border-0 pt-0">
                                                                <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                                                                <form action="{{ route('achievements.destroy', $item) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger btn-sm px-3">
                                                                        <i class="bi bi-trash me-1"></i>Ya, Hapus
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $achievements->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
