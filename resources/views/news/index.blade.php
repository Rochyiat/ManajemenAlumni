<x-app-layout>
    <x-slot name="pageTitle">News Management</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-newspaper me-2 text-primary"></i>News Management
            </h5>
            <p class="text-muted small mb-0 mt-1">Create, manage, and publish news articles.</p>
        </div>
        @can('create news')
            <a href="{{ route('news.create') }}" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-plus-lg"></i> Add News
            </a>
        @endcan
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm"
             style="border-radius:10px; font-size:.85rem;" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 shadow-sm"
             style="border-radius:10px; font-size:.85rem;" role="alert">
            <i class="bi bi-exclamation-circle-fill fs-5"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ── Stats Bar ── --}}
    <div class="row g-3 mb-4">
        @php
            $statItems = [
                ['label' => 'Total Articles', 'value' => $stats['total'],     'color' => 'primary',   'icon' => 'bi-journals'],
                ['label' => 'Draft',          'value' => $stats['draft'],     'color' => 'warning',   'icon' => 'bi-pencil-square'],
                ['label' => 'Published',      'value' => $stats['published'], 'color' => 'success',   'icon' => 'bi-check-circle'],
                ['label' => 'Archived',       'value' => $stats['archived'],  'color' => 'secondary', 'icon' => 'bi-archive'],
            ];
        @endphp
        @foreach($statItems as $s)
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-body d-flex align-items-center gap-3 py-3">
                        <span class="d-flex align-items-center justify-content-center bg-{{ $s['color'] }} bg-opacity-10 text-{{ $s['color'] }} rounded-circle flex-shrink-0"
                              style="width:44px;height:44px;">
                            <i class="bi {{ $s['icon'] }} fs-5"></i>
                        </span>
                        <div>
                            <div class="text-muted small">{{ $s['label'] }}</div>
                            <div class="fs-4 fw-bold text-{{ $s['color'] }} lh-1 mt-1">{{ $s['value'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ── Filter Card ── --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('news.index') }}">

                {{-- Hidden sort value --}}
                <input type="hidden" name="sort" id="sortInput" value="{{ request('sort', 'desc') }}">

                {{-- Row 1: filter inputs --}}
                <div class="row g-2 mb-2">

                    {{-- Search --}}
                    <div class="col-12 col-md-4 col-lg-3">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-search me-1"></i>Search
                        </label>
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Title, content, excerpt…"
                               class="form-control form-control-sm">
                    </div>

                    {{-- Category --}}
                    <div class="col-6 col-md-2 col-lg-2">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-tag me-1"></i>Category
                        </label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="">All</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat['value'] }}"
                                        {{ request('category') === $cat['value'] ? 'selected' : '' }}>
                                    {{ $cat['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="col-6 col-md-2 col-lg-2">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-toggles me-1"></i>Status
                        </label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                            <option value="archived"  {{ request('status') === 'archived'  ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>

                    {{-- Author --}}
                    <div class="col-6 col-md-2 col-lg-2">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-person me-1"></i>Author
                        </label>
                        <select name="author_id" class="form-select form-select-sm">
                            <option value="">All</option>
                            @foreach($authors as $author)
                                <option value="{{ $author->id }}"
                                        {{ request('author_id') == $author->id ? 'selected' : '' }}>
                                    {{ $author->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Date From --}}
                    <div class="col-6 col-md-2 col-lg-2">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-calendar-event me-1"></i>From
                        </label>
                        <input type="date" name="published_from"
                               value="{{ request('published_from') }}"
                               class="form-control form-control-sm">
                    </div>

                    {{-- Date To --}}
                    <div class="col-6 col-md-2 col-lg-1">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-calendar-check me-1"></i>To
                        </label>
                        <input type="date" name="published_to"
                               value="{{ request('published_to') }}"
                               class="form-control form-control-sm">
                    </div>

                </div>

                {{-- Row 2: stable action strip — always same width, never reflows --}}
                <div class="d-flex align-items-center gap-1 pt-1">

                    {{-- Filter --}}
                    <button type="submit"
                            class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 flex-shrink-0">
                        <i class="bi bi-funnel"></i> Filter
                    </button>

                    {{-- Reset: always rendered, invisible when nothing is active --}}
                    @php $hasFilter = request()->hasAny(['search','category','status','author_id','published_from','published_to']); @endphp
                    <a href="{{ route('news.index') }}"
                       class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 flex-shrink-0"
                       style="{{ $hasFilter ? '' : 'visibility:hidden;' }}"
                       tabindex="{{ $hasFilter ? '0' : '-1' }}"
                       aria-hidden="{{ $hasFilter ? 'false' : 'true' }}">
                        <i class="bi bi-x-lg"></i> Reset
                    </a>

                    {{-- Divider --}}
                    <div class="vr mx-1 align-self-center" style="height:20px;"></div>

                    {{-- Sort: Newest --}}
                    <button type="button"
                            onclick="setSortAndSubmit('desc')"
                            class="btn btn-sm flex-shrink-0 {{ request('sort','desc') === 'desc' ? 'btn-primary' : 'btn-outline-secondary' }} d-inline-flex align-items-center gap-1">
                        <i class="bi bi-sort-down"></i>
                        <span class="d-none d-sm-inline">Newest</span>
                    </button>

                    {{-- Sort: Oldest --}}
                    <button type="button"
                            onclick="setSortAndSubmit('asc')"
                            class="btn btn-sm flex-shrink-0 {{ request('sort','desc') === 'asc' ? 'btn-primary' : 'btn-outline-secondary' }} d-inline-flex align-items-center gap-1">
                        <i class="bi bi-sort-up"></i>
                        <span class="d-none d-sm-inline">Oldest</span>
                    </button>

                </div>

            </form>
        </div>
    </div>

    {{-- ── Results header ── --}}
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <p class="mb-0 text-muted small">
            @if($news->total() > 0)
                Showing <strong>{{ $news->firstItem() }}–{{ $news->lastItem() }}</strong>
                of <strong>{{ $news->total() }}</strong> articles
                @if(request()->hasAny(['search','category','status','author_id','published_from','published_to']))
                    <span class="ms-1 badge bg-primary bg-opacity-10 text-primary" style="font-size:.7rem;">filter active</span>
                @endif
            @else
                No articles found
            @endif
        </p>
    </div>

    {{-- ── News Card Grid ── --}}
    @if($news->isEmpty())
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-body text-center py-5">
                <i class="bi bi-newspaper text-muted d-block mb-3" style="font-size:3.5rem; opacity:.25;"></i>
                <h6 class="fw-semibold mb-1">
                    {{ request()->hasAny(['search','category','status']) ? 'No Results Found' : 'No News Articles Yet' }}
                </h6>
                <p class="text-muted small mb-3">
                    {{ request()->hasAny(['search','category','status']) ? 'Try adjusting your filters.' : 'Get started by creating the first news article.' }}
                </p>
                @if(request()->hasAny(['search','category','status']))
                    <a href="{{ route('news.index') }}" class="btn btn-outline-secondary btn-sm me-2">
                        <i class="bi bi-x-lg me-1"></i>Reset Filters
                    </a>
                @endif
                @can('create news')
                    <a href="{{ route('news.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>Add News
                    </a>
                @endcan
            </div>
        </div>
    @else
        <div class="row g-4 mb-4">
            @foreach($news as $item)
                @php
                    $statusBadge = match($item->status->value) {
                        'published' => ['success',   'bi-check-circle',  'Published'],
                        'draft'     => ['warning',   'bi-pencil',        'Draft'],
                        'archived'  => ['secondary', 'bi-archive',       'Archived'],
                        default     => ['secondary', 'bi-question-circle', $item->status_label],
                    };
                @endphp
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100 news-card position-relative" style="border-radius:12px; overflow:hidden; transition:all .2s ease;">

                        {{-- Featured image --}}
                        <div style="aspect-ratio:16/9; overflow:hidden; background:#f1f5f9; position:relative;">
                            @if($item->featured_image_url)
                                <img src="{{ $item->featured_image_url }}"
                                     alt="{{ $item->title }}"
                                     style="width:100%; height:100%; object-fit:cover; display:block; transition:transform .3s;">
                            @else
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted"
                                     style="position:absolute;inset:0;">
                                    <i class="bi bi-image" style="font-size:2.5rem; opacity:.3;"></i>
                                    <span class="small mt-1" style="opacity:.4;">No Image</span>
                                </div>
                            @endif

                            {{-- Status badge overlay --}}
                            <span class="position-absolute badge bg-{{ $statusBadge[0] }} d-inline-flex align-items-center gap-1"
                                  style="top:10px; right:10px; font-size:.7rem; border-radius:20px;">
                                <i class="bi {{ $statusBadge[1] }}"></i>{{ $statusBadge[2] }}
                            </span>
                        </div>

                        <div class="card-body d-flex flex-column px-4 py-3">

                            {{-- Metadata: category + date --}}
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="small text-muted">
                                    <i class="bi bi-tag me-1"></i>{{ $item->category?->label() ?? 'Uncategorized' }}
                                </span>
                                <span class="small text-muted">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $item->published_at?->format('d M Y') ?? '—' }}
                                </span>
                            </div>

                            {{-- Thin divider --}}
                            <hr class="my-2">

                            {{-- Title --}}
                            <h5 class="fw-bold mb-2 lh-base" style="display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                <a href="{{ route('news.show', $item) }}"
                                   class="text-dark text-decoration-none stretched-link-off">{{ $item->title }}</a>
                            </h5>

                            {{-- Excerpt --}}
                            @if($item->excerpt)
                                <p class="text-muted small mb-3 flex-grow-1"
                                   style="display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; font-size:.8rem; line-height:1.5;">
                                    {{ $item->excerpt }}
                                </p>
                            @else
                                <p class="text-muted small mb-3 flex-grow-1 fst-italic" style="font-size:.8rem;">No excerpt available.</p>
                            @endif

                            {{-- Author --}}
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="d-flex align-items-center justify-content-center bg-secondary bg-opacity-10 text-secondary rounded-circle flex-shrink-0"
                                      style="width:26px;height:26px;font-size:.75rem;">
                                    <i class="bi bi-person-fill"></i>
                                </span>
                                <span class="text-muted small">{{ $item->author?->name ?? 'Unknown Author' }}</span>
                            </div>

                        </div>

                        {{-- Card footer: actions --}}
                        <div class="card-footer bg-transparent border-top px-4 py-2 d-flex align-items-center justify-content-between gap-2 flex-wrap">

                            <a href="{{ route('news.show', $item) }}"
                               class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1"
                               style="font-size:.75rem;">
                                <i class="bi bi-eye"></i> View
                            </a>

                            <div class="d-flex gap-1 flex-wrap">
                                @can('edit news')
                                    <a href="{{ route('news.edit', $item) }}"
                                       class="btn btn-outline-warning btn-sm d-inline-flex align-items-center gap-1"
                                       style="font-size:.75rem;">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                @endcan

                                @can('publish news')
                                    @if($item->status->value === 'draft')
                                        <form action="{{ route('news.publish', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-outline-success btn-sm d-inline-flex align-items-center gap-1"
                                                    style="font-size:.75rem;">
                                                <i class="bi bi-send"></i> Publish
                                            </button>
                                        </form>
                                    @elseif($item->status->value === 'published')
                                        <form action="{{ route('news.unpublish', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1"
                                                    style="font-size:.75rem;">
                                                <i class="bi bi-pause-circle"></i> Unpublish
                                            </button>
                                        </form>
                                    @endif
                                    @if($item->status->value !== 'archived')
                                        <form action="{{ route('news.archive', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1"
                                                    style="font-size:.75rem;">
                                                <i class="bi bi-archive"></i> Archive
                                            </button>
                                        </form>
                                    @endif
                                @endcan

                                @can('delete news')
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1"
                                            style="font-size:.75rem;"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteNewsModal"
                                            data-id="{{ $item->id }}"
                                            data-title="{{ e($item->title) }}"
                                            data-action="{{ route('news.destroy', $item) }}">
                                        <i class="bi bi-trash3"></i> Delete
                                    </button>
                                @endcan
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($news->hasPages())
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-4 pt-2 border-top">
                <p class="text-muted small mb-0">
                    Showing
                    <strong>{{ $news->firstItem() }}</strong>–<strong>{{ $news->lastItem() }}</strong>
                    of <strong>{{ $news->total() }}</strong> articles
                </p>
                <div>{{ $news->withQueryString()->links() }}</div>
            </div>
        @endif
    @endif

    {{-- ── Delete Modal ── --}}
    @can('delete news')
    <div class="modal fade" id="deleteNewsModal" tabindex="-1"
         aria-labelledby="deleteNewsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius:14px;">
                <div class="modal-body text-center p-4">
                    <div class="d-flex align-items-center justify-content-center bg-danger bg-opacity-10 rounded-circle mx-auto mb-3"
                         style="width:56px;height:56px;">
                        <i class="bi bi-exclamation-triangle text-danger fs-4"></i>
                    </div>
                    <h5 class="fw-semibold mb-2">Delete News Article</h5>
                    <p class="text-muted small mb-4">
                        Are you sure you want to delete
                        <span class="fw-semibold text-dark" id="deleteNewsTitle"></span>?
                        This action cannot be undone.
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button"
                                class="btn btn-outline-secondary btn-sm"
                                data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>Cancel
                        </button>
                        <form id="deleteNewsForm" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="bi bi-trash3 me-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endcan

    @push('scripts')
    <script>
    (function () {
        'use strict';

        // Delete modal wiring
        const deleteModal = document.getElementById('deleteNewsModal');
        if (deleteModal) {
            deleteModal.addEventListener('show.bs.modal', function (e) {
                const btn = e.relatedTarget;
                document.getElementById('deleteNewsTitle').textContent = btn.dataset.title;
                document.getElementById('deleteNewsForm').action       = btn.dataset.action;
            });
        }

        // Sort helper: set hidden input then submit the enclosing form
        window.setSortAndSubmit = function (dir) {
            const input = document.getElementById('sortInput');
            if (input) {
                input.value = dir;
                input.closest('form').submit();
            }
        };

        // Card hover effect
        document.querySelectorAll('.news-card').forEach(function (card) {
            card.addEventListener('mouseenter', function () {
                this.style.boxShadow = '0 .5rem 1rem rgba(0,0,0,.15)';
                this.style.transform = 'translateY(-3px)';
                const img = this.querySelector('img');
                if (img) img.style.transform = 'scale(1.04)';
            });
            card.addEventListener('mouseleave', function () {
                this.style.boxShadow = '';
                this.style.transform = '';
                const img = this.querySelector('img');
                if (img) img.style.transform = '';
            });
        });
    })();
    </script>
    @endpush

</x-app-layout>
