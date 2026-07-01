<x-app-layout>
    <x-slot name="pageTitle">Create Achievement</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-plus-circle me-2 text-primary"></i>Create Achievement
        </h5>
        <a href="{{ route('achievements.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Back to Achievements
        </a>
    </div>

    <form method="POST" action="{{ route('achievements.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="py-4">
            @include('achievements._form')
        </div>
    </form>
</x-app-layout>
