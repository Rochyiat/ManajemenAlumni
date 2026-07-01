<x-app-layout>
    <x-slot name="header">
        <h5 class="mb-0 fw-semibold">{{ __('Dashboard') }}</h5>
    </x-slot>

    <div class="card shadow-sm">
        <div class="card-body">
            <p class="mb-0 text-muted">{{ __("You're logged in!") }}</p>
        </div>
    </div>
</x-app-layout>
