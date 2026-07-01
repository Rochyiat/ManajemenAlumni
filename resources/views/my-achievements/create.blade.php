<x-app-layout>
    <x-slot name="pageTitle">Submit New Achievement</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-plus-circle me-2 text-success"></i>{{ __('Submit New Achievement') }}
        </h5>
        <a href="{{ route('my-achievements.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> {{ __('Back to List') }}
        </a>
    </div>

    <div class="py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('my-achievements.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Achievement Details</h6>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" value="{{ old('title') }}" required class="form-control">
                            @error('title')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea name="description" rows="4" placeholder="Describe the achievement..." class="form-control">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Achievement Type <span class="text-danger">*</span></label>
                            <select name="achievement_type" required class="form-select">
                                <option value="">Select Type</option>
                                @foreach($types as $type)
                                    <option value="{{ $type['value'] }}" {{ old('achievement_type') === $type['value'] ? 'selected' : '' }}>{{ $type['label'] }}</option>
                                @endforeach
                            </select>
                            @error('achievement_type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Achievement Level <span class="text-danger">*</span></label>
                            <select name="achievement_level" required class="form-select">
                                <option value="">Select Level</option>
                                @foreach($levels as $level)
                                    <option value="{{ $level['value'] }}" {{ old('achievement_level') === $level['value'] ? 'selected' : '' }}>{{ $level['label'] }}</option>
                                @endforeach
                            </select>
                            @error('achievement_level')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Organization</label>
                            <input type="text" name="organization" value="{{ old('organization') }}" placeholder="e.g. Ministry of Education" class="form-control">
                            @error('organization')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Year</label>
                            <input type="number" name="year" value="{{ old('year') }}" min="1900" max="{{ date('Y') + 1 }}" placeholder="e.g. 2025" class="form-control">
                            @error('year')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Achievement Date</label>
                            <input type="date" name="achievement_date" value="{{ old('achievement_date') }}" class="form-control">
                            @error('achievement_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Photo &amp; Evidence</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Upload Photo</label>
                            <input type="file" name="photo" accept="image/jpg,image/jpeg,image/png,image/webp" class="form-control">
                            <div class="form-text">Max 2MB. JPG, JPEG, PNG, WEBP.</div>
                            @error('photo')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Evidence File</label>
                            <input type="file" name="evidence_file" accept="application/pdf,image/jpg,image/jpeg,image/png,image/webp" class="form-control">
                            <div class="form-text">Max 5MB. PDF, JPG, JPEG, PNG, WEBP.</div>
                            @error('evidence_file')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary">{{ __('Save as Draft') }}</button>
            </div>
        </form>
    </div>
</x-app-layout>
