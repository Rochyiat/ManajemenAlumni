<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="h5 mb-0 fw-semibold">{{ __('Edit Alumni') }} — {{ $alumni->full_name }}</h2>
            <a href="{{ route('alumni-management.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back to List
            </a>
        </div>
    </x-slot>

    <div class="container-fluid py-3">
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('alumni-management.update', $alumni) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Personal Information --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body border-bottom">
                    <h6 class="fw-semibold mb-4">Personal Information</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" value="{{ old('full_name', $alumni->full_name) }}" required
                                class="form-control @error('full_name') is-invalid @enderror">
                            @error('full_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NISN <span class="text-danger">*</span></label>
                            <input type="text" name="nisn" value="{{ old('nisn', $alumni->nisn) }}" required
                                class="form-control @error('nisn') is-invalid @enderror">
                            @error('nisn')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIS</label>
                            <input type="text" name="nis" value="{{ old('nis', $alumni->nis) }}"
                                class="form-control @error('nis') is-invalid @enderror">
                            @error('nis')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $alumni->email) }}" required
                                class="form-control @error('email') is-invalid @enderror">
                            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender', $alumni->gender) === 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $alumni->gender) === 'female' ? 'selected' : '' }}>Female</option>
                            </select>
                            @error('gender')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Birth Place</label>
                            <input type="text" name="birth_place" value="{{ old('birth_place', $alumni->birth_place) }}"
                                class="form-control @error('birth_place') is-invalid @enderror">
                            @error('birth_place')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Birth Date</label>
                            <input type="date" name="birth_date" value="{{ old('birth_date', $alumni->birth_date?->format('Y-m-d')) }}"
                                class="form-control @error('birth_date') is-invalid @enderror">
                            @error('birth_date')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $alumni->phone) }}"
                                class="form-control @error('phone') is-invalid @enderror">
                            @error('phone')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $alumni->address) }}</textarea>
                            @error('address')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Academic Information --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body border-bottom">
                    <h6 class="fw-semibold mb-4">Academic Information</h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                                <option value="">Select Department</option>
                                @foreach($filterOptions['departments'] as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id', $alumni->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                            @error('department_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Graduation Year</label>
                            <select name="graduation_year_id" class="form-select @error('graduation_year_id') is-invalid @enderror">
                                <option value="">Select Year</option>
                                @foreach($filterOptions['graduationYears'] as $year)
                                    <option value="{{ $year->id }}" {{ old('graduation_year_id', $alumni->graduation_year_id) == $year->id ? 'selected' : '' }}>{{ $year->year }}</option>
                                @endforeach
                            </select>
                            @error('graduation_year_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Class</label>
                            <select name="class_id" class="form-select @error('class_id') is-invalid @enderror">
                                <option value="">Select Class</option>
                                @foreach($filterOptions['classes'] as $class)
                                    <option value="{{ $class->id }}" {{ old('class_id', $alumni->class_id) == $class->id ? 'selected' : '' }}>{{ $class->department?->name }} - {{ $class->graduationYear?->year }} - {{ $class->name }}</option>
                                @endforeach
                            </select>
                            @error('class_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Education Level</label>
                            <input type="text" name="education_level" value="{{ old('education_level', $alumni->education_level) }}"
                                class="form-control @error('education_level') is-invalid @enderror">
                            @error('education_level')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">University</label>
                            <input type="text" name="current_university" value="{{ old('current_university', $alumni->current_university) }}"
                                class="form-control @error('current_university') is-invalid @enderror">
                            @error('current_university')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Major</label>
                            <input type="text" name="major" value="{{ old('major', $alumni->major) }}"
                                class="form-control @error('major') is-invalid @enderror">
                            @error('major')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Employment Information --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body border-bottom">
                    <h6 class="fw-semibold mb-4">Employment Information</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Employment Status</label>
                            <select name="employment_status" class="form-select @error('employment_status') is-invalid @enderror">
                                <option value="">Select Status</option>
                                <option value="bekerja" {{ old('employment_status', $alumni->employment_status) === 'bekerja' ? 'selected' : '' }}>Bekerja</option>
                                <option value="kuliah" {{ old('employment_status', $alumni->employment_status) === 'kuliah' ? 'selected' : '' }}>Kuliah</option>
                                <option value="wirausaha" {{ old('employment_status', $alumni->employment_status) === 'wirausaha' ? 'selected' : '' }}>Wirausaha</option>
                                <option value="belum_bekerja" {{ old('employment_status', $alumni->employment_status) === 'belum_bekerja' ? 'selected' : '' }}>Belum Bekerja</option>
                            </select>
                            @error('employment_status')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company Name</label>
                            <input type="text" name="company_name" value="{{ old('company_name', $alumni->company_name) }}"
                                class="form-control @error('company_name') is-invalid @enderror">
                            @error('company_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Job Position</label>
                            <input type="text" name="job_position" value="{{ old('job_position', $alumni->job_position) }}"
                                class="form-control @error('job_position') is-invalid @enderror">
                            @error('job_position')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Salary (IDR)</label>
                            <input type="number" name="salary" value="{{ old('salary', $alumni->salary) }}" min="0"
                                class="form-control @error('salary') is-invalid @enderror">
                            @error('salary')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Social & Bio --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body border-bottom">
                    <h6 class="fw-semibold mb-4">Social & Bio</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">LinkedIn</label>
                            <input type="url" name="linkedin" value="{{ old('linkedin', $alumni->linkedin) }}"
                                class="form-control @error('linkedin') is-invalid @enderror">
                            @error('linkedin')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Instagram</label>
                            <input type="text" name="instagram" value="{{ old('instagram', $alumni->instagram) }}"
                                class="form-control @error('instagram') is-invalid @enderror">
                            @error('instagram')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Bio</label>
                            <textarea name="bio" rows="3" class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $alumni->bio) }}</textarea>
                            @error('bio')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mb-3">
                <a href="{{ route('alumni-management.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Alumni</button>
            </div>
        </form>
    </div>
</x-app-layout>
