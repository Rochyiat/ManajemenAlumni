<x-app-layout>
    <x-slot name="header">
        <h2 class="h5 mb-0 fw-semibold">{{ __('Edit Graduation Year') }}</h2>
    </x-slot>

    <div class="container-fluid py-3">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-body">
                <form method="POST" action="{{ route('graduation-years.update', $graduationYear) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="year" class="form-label">Year <span class="text-danger">*</span></label>
                        <input type="number" name="year" id="year" value="{{ old('year', $graduationYear->year) }}"
                            min="1900" max="{{ date('Y') + 1 }}"
                            class="form-control @error('year') is-invalid @enderror"
                            required>
                        @error('year')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 mt-4">
                        <a href="{{ route('graduation-years.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
