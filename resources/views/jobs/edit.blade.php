<x-app-layout>
    <x-slot name="pageTitle">Edit Job Vacancy</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-pencil me-2 text-primary"></i>{{ __('Edit Job Vacancy') }}
        </h5>
        <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i>{{ __('Back') }}
        </a>
    </div>

    <form method="POST" action="{{ route('jobs.update', $job) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('jobs._form')
    </form>
</x-app-layout>
