<x-app-layout>
    <x-slot name="header">
        <h5 class="mb-0 fw-semibold">{{ __('Profile') }}</h5>
    </x-slot>

    <div class="row justify-content-center g-4">
        <div class="col-12 col-lg-8">

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
