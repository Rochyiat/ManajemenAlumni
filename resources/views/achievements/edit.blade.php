<x-app-layout>
    <x-slot name="pageTitle">Edit Achievement</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Achievement
        </h5>
        <a href="{{ route('achievements.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Back to Achievements
        </a>
    </div>

    <form method="POST" action="{{ route('achievements.update', $achievement) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('achievements._form', ['achievement' => $achievement])
    </form>
</x-app-layout>
