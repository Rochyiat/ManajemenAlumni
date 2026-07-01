{{-- public-news/_card.blade.php
     Variables expected:
       $item  – News model instance
--}}
@php
    $catLabel = $item->category?->label() ?? 'Uncategorized';
@endphp

<div class="card border-0 shadow-sm h-100 news-card position-relative"
     style="border-radius:12px; overflow:hidden; transition:all .2s ease; cursor:pointer;">

    {{-- Featured image --}}
    <div style="aspect-ratio:16/9; overflow:hidden; background:#f1f5f9;">
        @if($item->featured_image_url)
            <img src="{{ $item->featured_image_url }}"
                 alt="{{ $item->title }}"
                 loading="lazy"
                 style="width:100%; height:100%; object-fit:cover; display:block; transition:transform .3s;">
        @else
            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                <i class="bi bi-image" style="font-size:2.2rem; opacity:.25;"></i>
                <span class="small mt-1" style="opacity:.35; font-size:.7rem;">No Image</span>
            </div>
        @endif
    </div>

    <div class="card-body d-flex flex-column px-3 py-3">

        {{-- Metadata: category + date --}}
        <div class="d-flex align-items-center justify-content-between mb-1">
            <span class="small text-muted">
                <i class="bi bi-tag me-1"></i>{{ $catLabel }}
            </span>
            <span class="small text-muted">
                <i class="bi bi-calendar3 me-1"></i>{{ $item->published_at?->format('d M Y') ?? '—' }}
            </span>
        </div>

        {{-- Thin divider --}}
        <hr class="my-2">

        {{-- Title --}}
        <h5 class="fw-bold mb-2 lh-base"
            style="display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
            <a href="{{ route('public-news.show', $item->slug) }}"
               class="text-dark text-decoration-none stretched-link"
               tabindex="0">{{ $item->title }}</a>
        </h5>

        {{-- Excerpt --}}
        @if($item->excerpt)
            <p class="text-muted mb-3 flex-grow-1"
               style="font-size:.78rem; line-height:1.55; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;">
                {{ $item->excerpt }}
            </p>
        @else
            <p class="text-muted fst-italic mb-3 flex-grow-1" style="font-size:.78rem;">No excerpt.</p>
        @endif

        {{-- Author --}}
        <div class="d-flex align-items-center gap-2 mb-0 mt-auto">
            <span class="d-flex align-items-center justify-content-center bg-secondary bg-opacity-10 text-secondary rounded-circle flex-shrink-0"
                  style="width:24px;height:24px;font-size:.7rem;">
                <i class="bi bi-person-fill"></i>
            </span>
            <span class="text-muted" style="font-size:.75rem;">{{ $item->author?->name ?? 'Unknown' }}</span>
        </div>

    </div>

</div>
