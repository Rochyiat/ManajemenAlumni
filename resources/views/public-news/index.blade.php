<x-app-layout>
    <x-slot name="pageTitle">Berita</x-slot>

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div>
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-newspaper me-2 text-primary"></i>Berita &amp; Informasi
                </h5>
                <p class="text-muted small mb-0 mt-1">Berita terkini dari sekolah, alumni, dan berbagai kegiatan.</p>
            </div>
        </div>
    </x-slot>

    {{-- ── Filter Card ── --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('public-news.index') }}">

                {{-- Hidden sort value --}}
                <input type="hidden" name="sort" id="sortInput" value="{{ request('sort', 'desc') }}">

                {{-- Single stable toolbar row --}}
                <div class="row g-2 align-items-end">

                    {{-- Search: grows to fill available space --}}
                    <div class="col">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-search me-1"></i>Cari Berita
                        </label>
                        <input type="text" name="search"
                               value="{{ request('search') }}"
                               placeholder="Judul, konten, kata kunci…"
                               class="form-control form-control-sm">
                    </div>

                    {{-- Category: fixed comfortable width --}}
                    <div class="col-12 col-sm-auto" style="min-width:160px; max-width:220px;">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-tag me-1"></i>Kategori
                        </label>
                        <select name="category" class="form-select form-select-sm">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat['value'] }}"
                                        {{ request('category') === $cat['value'] ? 'selected' : '' }}>
                                    {{ $cat['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Action buttons: always same width, never reflow --}}
                    <div class="col-12 col-sm-auto d-flex align-items-end gap-1">

                        {{-- Filter --}}
                        <button type="submit"
                                class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 flex-shrink-0">
                            <i class="bi bi-funnel"></i> Filter
                        </button>

                        {{-- Reset: always occupies space; invisible when no filter active --}}
                        <a href="{{ route('public-news.index') }}"
                           class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 flex-shrink-0"
                           style="{{ request()->hasAny(['search','category','sort']) && request('sort','desc') !== 'desc' || request()->hasAny(['search','category']) ? '' : 'visibility:hidden;' }}"
                           tabindex="{{ request()->hasAny(['search','category']) ? '0' : '-1' }}"
                           aria-hidden="{{ request()->hasAny(['search','category']) ? 'false' : 'true' }}">
                            <i class="bi bi-x-lg"></i> Reset
                        </a>

                        {{-- Divider --}}
                        <div class="vr mx-1 align-self-center" style="height:20px;"></div>

                        {{-- Newest --}}
                        <button type="button"
                                onclick="setSortAndSubmit('desc')"
                                class="btn btn-sm flex-shrink-0 {{ request('sort','desc') === 'desc' ? 'btn-primary' : 'btn-outline-secondary' }} d-inline-flex align-items-center gap-1">
                            <i class="bi bi-sort-down"></i>
                            <span class="d-none d-md-inline">Terbaru</span>
                        </button>

                        {{-- Oldest --}}
                        <button type="button"
                                onclick="setSortAndSubmit('asc')"
                                class="btn btn-sm flex-shrink-0 {{ request('sort','desc') === 'asc' ? 'btn-primary' : 'btn-outline-secondary' }} d-inline-flex align-items-center gap-1">
                            <i class="bi bi-sort-up"></i>
                            <span class="d-none d-md-inline">Terlama</span>
                        </button>

                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Results count ── --}}
    @if($news->total() > 0)
        <p class="text-muted small mb-3">
            Menampilkan <strong>{{ $news->firstItem() }}–{{ $news->lastItem() }}</strong>
            dari <strong>{{ $news->total() }}</strong> artikel
            @if(request()->hasAny(['search','category']))
                <span class="ms-1 badge bg-primary bg-opacity-10 text-primary" style="font-size:.7rem;">filter aktif</span>
            @endif
        </p>
    @endif

    {{-- ── News Grid / Empty State ── --}}
    @if($news->isEmpty())
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-body text-center py-5">
                <i class="bi bi-newspaper text-muted d-block mb-3" style="font-size:3.5rem; opacity:.25;"></i>
                <h6 class="fw-semibold mb-1">
                    {{ request()->hasAny(['search','category']) ? 'Tidak Ada Hasil Ditemukan' : 'Belum Ada Berita' }}
                </h6>
                <p class="text-muted small mb-3">
                    {{ request()->hasAny(['search','category'])
                        ? 'Tidak ada berita yang cocok. Coba ubah kata kunci atau reset filter.'
                        : 'Belum ada berita yang diterbitkan. Silakan kunjungi kembali nanti.' }}
                </p>
                @if(request()->hasAny(['search','category']))
                    <a href="{{ route('public-news.index') }}"
                       class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-x-lg me-1"></i>Reset Filter
                    </a>
                @endif
            </div>
        </div>
    @else

        {{-- Featured first article (only on page 1 with no active filters) --}}
        @if($news->currentPage() === 1 && !request()->hasAny(['search','category']) && $news->count() > 0)
            @php $featured = $news->first(); @endphp
            <div class="card border-0 shadow-sm mb-4 overflow-hidden news-card position-relative"
                 style="border-radius:14px; transition:all .2s ease; cursor:pointer;">
                <div class="row g-0">
                    {{-- Image --}}
                    <div class="col-md-6" style="min-height:240px; position:relative; overflow:hidden; background:#f1f5f9;">
                        @if($featured->featured_image_url)
                            <img src="{{ $featured->featured_image_url }}"
                                 alt="{{ $featured->title }}"
                                 style="width:100%; height:100%; min-height:240px; object-fit:cover; display:block; transition:transform .35s;">
                        @else
                            <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted"
                                 style="min-height:240px;">
                                <i class="bi bi-image" style="font-size:3rem; opacity:.25;"></i>
                            </div>
                        @endif
                    </div>
                    {{-- Content --}}
                    <div class="col-md-6 d-flex flex-column justify-content-center p-4 p-md-5">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="small text-muted">
                                <i class="bi bi-tag me-1"></i>{{ $featured->category?->label() ?? 'Uncategorized' }}
                            </span>
                            <span class="small text-muted">
                                <i class="bi bi-calendar3 me-1"></i>{{ $featured->published_at?->format('d M Y') ?? '—' }}
                            </span>
                        </div>
                        <hr class="my-2">
                        <h4 class="fw-bold lh-base mb-3" style="font-size:1.15rem;">
                            <a href="{{ route('public-news.show', $featured->slug) }}"
                               class="text-dark text-decoration-none stretched-link"
                               tabindex="0">{{ $featured->title }}</a>
                        </h4>
                        @if($featured->excerpt)
                            <p class="text-muted small mb-3"
                               style="display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                                {{ $featured->excerpt }}
                            </p>
                        @endif
                        <div class="d-flex align-items-center gap-3 text-muted small mb-4 flex-wrap">
                            <span><i class="bi bi-person-fill me-1"></i>{{ $featured->author?->name ?? 'Unknown' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Remaining articles (skip the first one) --}}
            <div class="row g-4 mb-4">
                @foreach($news->skip(1) as $item)
                    <div class="col-12 col-sm-6 col-xl-4">
                        @include('public-news._card', ['item' => $item])
                    </div>
                @endforeach
            </div>

        @else
            {{-- Normal grid (filtered / page 2+) --}}
            <div class="row g-4 mb-4">
                @foreach($news as $item)
                    <div class="col-12 col-sm-6 col-xl-4">
                        @include('public-news._card', ['item' => $item])
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Pagination --}}
        @if($news->hasPages())
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-4 pt-2 border-top">
                <p class="text-muted small mb-0">
                    Menampilkan
                    <strong>{{ $news->firstItem() }}</strong>–<strong>{{ $news->lastItem() }}</strong>
                    dari <strong>{{ $news->total() }}</strong> artikel
                </p>
                <div>{{ $news->withQueryString()->links() }}</div>
            </div>
        @endif

    @endif

    @push('scripts')
    <script>
    (function () {
        'use strict';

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
