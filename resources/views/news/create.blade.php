<x-app-layout>
    <x-slot name="pageTitle">Create News Article</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-plus-circle me-2 text-primary"></i>{{ __('Create News Article') }}
        </h5>
        <a href="{{ route('news.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i>{{ __('Back to News') }}
        </a>
    </div>

    <form method="POST" action="{{ route('news.store') }}" enctype="multipart/form-data">
        @csrf
        @include('news._form')
    </form>
</x-app-layout>
