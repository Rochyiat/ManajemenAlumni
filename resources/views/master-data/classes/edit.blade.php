<x-app-layout>
    <x-slot name="header">
        <h2 class="h5 mb-0 fw-semibold">{{ __('Edit Class') }}</h2>
    </x-slot>

    <div class="container-fluid py-3">
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-body">
                <form method="POST" action="{{ route('classes.update', $class) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Class Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $class->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            required maxlength="100">
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
                        <select name="department_id" id="department_id"
                            class="form-select @error('department_id') is-invalid @enderror"
                            required>
                            <option value="">Select Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ old('department_id', $class->department_id) == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('department_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="graduation_year_id" class="form-label">Graduation Year <span class="text-danger">*</span></label>
                        <select name="graduation_year_id" id="graduation_year_id"
                            class="form-select @error('graduation_year_id') is-invalid @enderror"
                            required>
                            <option value="">Select Graduation Year</option>
                            @foreach($graduationYears as $graduationYear)
                                <option value="{{ $graduationYear->id }}" {{ old('graduation_year_id', $class->graduation_year_id) == $graduationYear->id ? 'selected' : '' }}>
                                    {{ $graduationYear->year }}
                                </option>
                            @endforeach
                        </select>
                        @error('graduation_year_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex align-items-center justify-content-end gap-2 mt-4">
                        <a href="{{ route('classes.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
