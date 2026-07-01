<x-app-layout>
    <x-slot name="pageTitle">Alumni Achievements</x-slot>

    <div class="py-4">

        {{-- Page header --}}
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-trophy me-2 text-primary"></i>Alumni Achievements
                </h5>
                <p class="text-muted small mb-0 mt-1">Discover the accomplishments of our alumni community.</p>
            </div>
        </div>

        {{-- Filter card --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('public-achievements.index') }}">
                    <div class="row g-2 align-items-end">
                        <div class="col">
                            <label class="form-label small fw-medium mb-1">
                                <i class="bi bi-search me-1"></i>Search
                            </label>
                            <input type="text" name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Title, alumni, organization…"
                                   class="form-control form-control-sm">
                        </div>
                        <div class="col-6 col-md-2" style="min-width:150px;">
                            <label class="form-label small fw-medium mb-1">
                                <i class="bi bi-tag me-1"></i>Type
                            </label>
                            <select name="achievement_type" class="form-select form-select-sm">
                                <option value="">All Types</option>
                                @foreach($types as $type)
                                    <option value="{{ $type['value'] }}"
                                            {{ request('achievement_type') === $type['value'] ? 'selected' : '' }}>
                                        {{ $type['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-2" style="min-width:150px;">
                            <label class="form-label small fw-medium mb-1">
                                <i class="bi bi-bar-chart me-1"></i>Level
                            </label>
                            <select name="achievement_level" class="form-select form-select-sm">
                                <option value="">All Levels</option>
                                @foreach($levels as $level)
                                    <option value="{{ $level['value'] }}"
                                            {{ request('achievement_level') === $level['value'] ? 'selected' : '' }}>
                                        {{ $level['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6 col-md-2" style="min-width:120px;">
                            <label class="form-label small fw-medium mb-1">
                                <i class="bi bi-calendar me-1"></i>Year
                            </label>
                            <select name="year" class="form-select form-select-sm">
                                <option value="">All Years</option>
                                @foreach($years as $year)
                                    <option value="{{ $year }}"
                                            {{ request('year') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-auto d-flex align-items-end gap-1">
                            <button type="submit"
                                    class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 flex-shrink-0">
                                <i class="bi bi-funnel"></i> Filter
                            </button>
                            @if(request()->hasAny(['search', 'achievement_type', 'achievement_level', 'year']))
                                <a href="{{ route('public-achievements.index') }}"
                                   class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 flex-shrink-0">
                                    <i class="bi bi-x-lg"></i> Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Results count --}}
        @if($achievements->total() > 0)
            <p class="text-muted small mb-3">
                Showing <strong>{{ $achievements->firstItem() }}–{{ $achievements->lastItem() }}</strong>
                of <strong>{{ $achievements->total() }}</strong> achievements
                @if(request()->hasAny(['search', 'achievement_type', 'achievement_level', 'year']))
                    <span class="ms-1 badge bg-primary bg-opacity-10 text-primary" style="font-size:.7rem;">filter active</span>
                @endif
            </p>
        @endif

        {{-- Achievement cards / empty state --}}
        @if($achievements->isEmpty())

            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body text-center py-5">
                    <i class="bi bi-trophy text-muted d-block mb-3" style="font-size:3.5rem; opacity:.25;"></i>
                    <h6 class="fw-semibold mb-1">
                        {{ request()->hasAny(['search', 'achievement_type', 'achievement_level', 'year'])
                            ? 'No Results Found'
                            : 'No Achievements Yet' }}
                    </h6>
                    <p class="text-muted small mb-3">
                        {{ request()->hasAny(['search', 'achievement_type', 'achievement_level', 'year'])
                            ? 'Try adjusting your search or filter criteria.'
                            : 'Check back later for alumni achievements.' }}
                    </p>
                    @if(request()->hasAny(['search', 'achievement_type', 'achievement_level', 'year']))
                        <a href="{{ route('public-achievements.index') }}"
                           class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-x-lg me-1"></i>Reset Filters
                        </a>
                    @endif
                </div>
            </div>

        @else

            <div class="row g-4 mb-4">
                @foreach($achievements as $item)
                    <div class="col-12 col-sm-6 col-xl-4">
                        <a href="{{ route('public-achievements.show', $item->slug) }}"
                           class="text-decoration-none d-block achievement-card-link">
                            <div class="card border-0 shadow-sm h-100 achievement-card"
                                 style="border-radius:12px; overflow:hidden; transition:all .2s ease; cursor:pointer;">

                                {{-- Photo --}}
                                <div style="aspect-ratio:16/9; overflow:hidden; background:#f1f5f9;">
                                    @if($item->photo)
                                        <img src="{{ $item->photo_url }}"
                                             alt="{{ $item->title }}"
                                             loading="lazy"
                                             style="width:100%; height:100%; object-fit:cover; display:block; transition:transform .3s;">
                                    @else
                                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                                            <i class="bi bi-trophy" style="font-size:2.2rem; opacity:.25;"></i>
                                            <span class="small mt-1" style="opacity:.35; font-size:.7rem;">No Photo</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="card-body d-flex flex-column px-3 py-3">

                                    {{-- Badges --}}
                                    <div class="d-flex gap-1 mb-2 flex-wrap">
                                        <span class="badge bg-light text-dark border">{{ $item->type_label }}</span>
                                        <span class="badge bg-light text-dark border">{{ $item->level_label }}</span>
                                        @if($item->is_featured)
                                            <span class="badge bg-light text-dark border">
                                                <i class="bi bi-star-fill text-warning me-1"></i>Featured
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Title --}}
                                    <h6 class="fw-semibold text-dark mb-1 lh-base"
                                        style="font-size:.88rem; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                        {{ $item->title }}
                                    </h6>

                                    {{-- Spacer --}}
                                    <div class="flex-grow-1"></div>

                                    {{-- Alumni + year --}}
                                    <div class="d-flex align-items-center justify-content-between text-muted mt-2 pt-2 border-top">
                                        <span class="small">
                                            <i class="bi bi-person me-1"></i>{{ $item->alumni?->full_name ?? 'Unknown' }}
                                        </span>
                                        <span class="small">
                                            <i class="bi bi-calendar3 me-1"></i>{{ $item->year ?? $item->achievement_date?->format('Y') ?? '—' }}
                                        </span>
                                    </div>

                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($achievements->hasPages())
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-4 pt-2 border-top">
                    <p class="text-muted small mb-0">
                        Showing
                        <strong>{{ $achievements->firstItem() }}</strong>–<strong>{{ $achievements->lastItem() }}</strong>
                        of <strong>{{ $achievements->total() }}</strong> achievements
                    </p>
                    <div>{{ $achievements->withQueryString()->links() }}</div>
                </div>
            @endif

        @endif

    </div>

    @push('scripts')
    <script>
    (function () {
        document.querySelectorAll('.achievement-card').forEach(function (card) {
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