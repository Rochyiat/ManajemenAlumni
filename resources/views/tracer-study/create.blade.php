<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-0 fw-semibold">
                {{ $existing ? __('Update Tracer Study') : __('Fill Tracer Study') }}
            </h5>
            <a href="{{ route('tracer-study.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>{{ __('Back') }}
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-3">
        @if(session('error'))
            <div class="alert alert-danger" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('tracer-study.store') }}">
            @csrf

            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Current Status</h6>

                    @error('status')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror

                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="form-check border rounded p-3 h-100">
                                <input class="form-check-input" type="radio" name="status" value="bekerja" id="status_bekerja"
                                    {{ old('status', $existing?->status ?? '') === 'bekerja' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_bekerja">Working</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-check border rounded p-3 h-100">
                                <input class="form-check-input" type="radio" name="status" value="kuliah" id="status_kuliah"
                                    {{ old('status', $existing?->status ?? '') === 'kuliah' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_kuliah">College</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-check border rounded p-3 h-100">
                                <input class="form-check-input" type="radio" name="status" value="wirausaha" id="status_wirausaha"
                                    {{ old('status', $existing?->status ?? '') === 'wirausaha' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_wirausaha">Entrepreneur</label>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="form-check border rounded p-3 h-100">
                                <input class="form-check-input" type="radio" name="status" value="belum_bekerja" id="status_belum_bekerja"
                                    {{ old('status', $existing?->status ?? '') === 'belum_bekerja' ? 'checked' : '' }}>
                                <label class="form-check-label" for="status_belum_bekerja">Unemployed</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('tracer-study._sections.college')
            @include('tracer-study._sections.employment')
            @include('tracer-study._sections.entrepreneurship')
            @include('tracer-study._sections.unemployed')

            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Notes</h6>
                    <textarea name="notes" rows="3" class="form-control" placeholder="Additional notes (optional)">{{ old('notes', $existing?->notes) }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">
                    {{ __('Submit') }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
