<x-app-layout>
    <x-slot name="pageTitle">{{ $news->title }}</x-slot>

    @php
        $prev = \App\Models\News::published()
            ->where('published_at', '<', $news->published_at)
            ->latest('published_at')->first();
        $next = \App\Models\News::published()
            ->where('published_at', '>', $news->published_at)
            ->oldest('published_at')->first();
        $latestNews = \App\Models\News::published()
            ->latest('published_at')
            ->limit(5)
            ->with('author')
            ->get();
    @endphp

    <div class="py-4">

        {{-- Back button --}}
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('public-news.index') }}"
           class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 mb-4">
            <i class="bi bi-arrow-left"></i> Back to News
        </a>

        <div class="row g-4">

            {{-- ─── Main Content ─── --}}
            <div class="col-lg-8">

                <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">

                    {{-- Featured Image --}}
                    @if($news->featured_image_url)
                        <img src="{{ $news->featured_image_url }}"
                             alt="{{ $news->title }}"
                             class="img-fluid rounded mb-4 w-100"
                             style="max-height:450px; object-fit:cover;"
                             loading="lazy">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded mb-4"
                             style="height:350px;">
                            <i class="bi bi-image fs-1 text-secondary"></i>
                        </div>
                    @endif

                    {{-- Metadata: category + date --}}
                    <div class="d-flex align-items-center gap-3 mb-2 flex-wrap">
                        <span class="badge bg-light text-dark border">{{ $news->category?->label() ?? 'Uncategorized' }}</span>
                        <span class="small text-muted">
                            <i class="bi bi-calendar3 me-1"></i>{{ $news->published_at?->format('d M Y') ?? '—' }}
                        </span>
                    </div>

                    {{-- Author --}}
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-person text-secondary"></i>
                        <span class="small text-muted">{{ $news->author?->name ?? 'Unknown' }}</span>
                    </div>

                    {{-- Title --}}
                    <h1 class="fw-bold mb-4">{{ $news->title }}</h1>

                    {{-- Content --}}
                    <div class="fs-5 lh-lg" style="max-width:750px;">
                        {!! $news->content !!}
                    </div>

                </div>

                {{-- Previous / Next --}}
                @if($prev || $next)
                    <div class="d-flex justify-content-between gap-3 mt-4">
                        @if($prev)
                            <a href="{{ route('public-news.show', $prev->slug) }}"
                               class="btn btn-outline-secondary d-inline-flex align-items-center gap-1 text-start">
                                <i class="bi bi-arrow-left"></i>
                                <span class="small">{{ Str::limit($prev->title, 40) }}</span>
                            </a>
                        @else
                            <div></div>
                        @endif
                        @if($next)
                            <a href="{{ route('public-news.show', $next->slug) }}"
                               class="btn btn-outline-secondary d-inline-flex align-items-center gap-1 text-end">
                                <span class="small">{{ Str::limit($next->title, 40) }}</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        @endif
                    </div>
                @endif

            </div>

            {{-- ─── Sidebar ─── --}}
            @if($latestNews->isNotEmpty())
                <div class="col-lg-4">
                    <div class="bg-white rounded-4 shadow-sm p-4">
                        <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-clock-history text-primary"></i> Latest News
                        </h5>
                        @foreach($latestNews as $latest)
                            <a href="{{ route('public-news.show', $latest->slug) }}"
                               class="text-decoration-none d-block mb-3 position-relative">
                                <div class="d-flex gap-3">
                                    @if($latest->featured_image_url)
                                        <img src="{{ $latest->featured_image_url }}"
                                             alt="{{ $latest->title }}"
                                             class="rounded flex-shrink-0"
                                             style="width:60px; height:60px; object-fit:cover;"
                                             loading="lazy">
                                    @else
                                        <div class="bg-light rounded flex-shrink-0 d-flex align-items-center justify-content-center"
                                             style="width:60px; height:60px;">
                                            <i class="bi bi-image text-secondary" style="font-size:1.2rem;"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="small fw-semibold text-dark mb-1 stretched-link"
                                             style="display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                            {{ $latest->title }}
                                        </div>
                                        <span class="small text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>{{ $latest->published_at?->format('d M Y') ?? '—' }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                            @if(!$loop->last)
                                <hr class="my-2">
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        {{-- ─── Related News ─── --}}
        @if($relatedNews->isNotEmpty())
            <div class="mt-5">
                <h4 class="fw-bold mb-4 d-flex align-items-center gap-2">
                    <i class="bi bi-link-45deg text-primary"></i> Related News
                </h4>
                <div class="row g-4">
                    @foreach($relatedNews->take(3) as $related)
                        <div class="col-md-4">
                            <a href="{{ route('public-news.show', $related->slug) }}"
                               class="text-decoration-none d-block card border-0 shadow-sm h-100 position-relative"
                               style="border-radius:12px; overflow:hidden; transition:all .2s ease; cursor:pointer;">
                                @if($related->featured_image_url)
                                    <div style="aspect-ratio:16/9; overflow:hidden; background:#f1f5f9;">
                                        <img src="{{ $related->featured_image_url }}"
                                             alt="{{ $related->title }}"
                                             style="width:100%; height:100%; object-fit:cover; display:block;"
                                             loading="lazy">
                                    </div>
                                @else
                                    <div style="aspect-ratio:16/9; overflow:hidden; background:#f1f5f9;"
                                         class="d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-secondary" style="font-size:2rem; opacity:.4;"></i>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <span class="small text-muted mb-1">
                                        <i class="bi bi-calendar3 me-1"></i>{{ $related->published_at?->format('d M Y') ?? '—' }}
                                    </span>
                                    <h6 class="fw-bold text-dark mb-0"
                                        style="display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                        {{ $related->title }}
                                    </h6>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

    @push('scripts')
    <script>
    (function () {
        document.querySelectorAll('.card.border-0.shadow-sm.h-100.position-relative').forEach(function (card) {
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