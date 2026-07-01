<x-app-layout>
    <x-slot name="pageTitle">News Detail</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-newspaper me-2 text-primary"></i>{{ __('News Detail') }}
        </h5>
        <div class="d-flex align-items-center gap-2">
            @can('edit news')
                <a href="{{ route('news.edit', $news) }}" class="btn btn-warning btn-sm text-white d-inline-flex align-items-center gap-1">
                    <i class="bi bi-pencil"></i>{{ __('Edit') }}
                </a>
            @endcan
            <a href="{{ route('news.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i>{{ __('Back') }}
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius:12px;">
        <div class="card-body p-4">
            <div class="mb-3">
                <span class="badge bg-light text-dark border fw-normal me-1">{{ $news->category_label }}</span>
                <span class="badge bg-light text-dark border fw-normal">{{ $news->status_label }}</span>
            </div>

            <h4 class="fw-bold mb-3">{{ $news->title }}</h4>

            <div class="d-flex align-items-center gap-3 text-muted small mb-4 flex-wrap">
                <span>By <span class="fw-medium text-body">{{ $news->author?->name ?? 'Unknown' }}</span></span>
                <span>|</span>
                <span>Created: {{ $news->created_at->format('M d, Y') }}</span>
                @if($news->published_at)
                    <span>|</span>
                    <span>Published: {{ $news->published_at->format('M d, Y') }}</span>
                @endif
            </div>

            @if($news->featured_image)
                <div class="mb-4">
                    <img src="{{ $news->featured_image_url }}" alt="{{ $news->title }}" class="w-100 rounded object-fit-cover" style="height:260px;">
                </div>
            @endif

            @if($news->excerpt)
                <div class="mb-4 p-3 bg-light rounded">
                    <p class="text-muted fst-italic mb-0">{{ $news->excerpt }}</p>
                </div>
            @endif

            <div class="text-body">
                {!! $news->content !!}
            </div>
        </div>
    </div>
</x-app-layout>
