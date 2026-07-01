@php
    $job = $job ?? null;
@endphp

<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-4"><i class="bi bi-info-circle me-2 text-primary"></i>Basic Information</h5>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Job Title <span class="text-danger">*</span></label>
                <input type="text" name="title" value="{{ old('title', $job->title ?? '') }}" required class="form-control form-control-sm">
                @error('title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Company Name <span class="text-danger">*</span></label>
                <input type="text" name="company_name" value="{{ old('company_name', $job->company_name ?? '') }}" required class="form-control form-control-sm">
                @error('company_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Company Logo</label>
                <input type="file" name="company_logo" accept="image/jpg,image/jpeg,image/png,image/webp" class="form-control form-control-sm">
                <div class="form-text small">Max 2MB. JPG, JPEG, PNG, WEBP.</div>
                @if(! empty($job->company_logo))
                    <div class="mt-2">
                        <img src="{{ $job->company_logo_url }}" alt="Current logo" class="rounded object-fit-cover" style="width:64px;height:64px;">
                    </div>
                @endif
                @error('company_logo') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Industry</label>
                <input type="text" name="industry" value="{{ old('industry', $job->industry ?? '') }}" placeholder="e.g., Technology, Finance" class="form-control form-control-sm">
                @error('industry') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Employment Type <span class="text-danger">*</span></label>
                <select name="employment_type" required class="form-select form-select-sm">
                    <option value="">Select Type</option>
                    @foreach(['full_time' => 'Full Time', 'part_time' => 'Part Time', 'internship' => 'Internship', 'contract' => 'Contract', 'freelance' => 'Freelance'] as $value => $label)
                        <option value="{{ $value }}" {{ old('employment_type', $job->employment_type ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('employment_type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Work Mode <span class="text-danger">*</span></label>
                <select name="work_mode" required class="form-select form-select-sm">
                    <option value="">Select Mode</option>
                    @foreach(['on_site' => 'On Site', 'hybrid' => 'Hybrid', 'remote' => 'Remote'] as $value => $label)
                        <option value="{{ $value }}" {{ old('work_mode', $job->work_mode ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('work_mode') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Location</label>
                <input type="text" name="location" value="{{ old('location', $job->location ?? '') }}" placeholder="e.g., Jakarta, Indonesia" class="form-control form-control-sm">
                @error('location') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Deadline</label>
                <input type="date" name="deadline" value="{{ old('deadline', isset($job) && $job->deadline ? $job->deadline->format('Y-m-d') : '') }}" class="form-control form-control-sm">
                @error('deadline') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-4"><i class="bi bi-currency-dollar me-2 text-primary"></i>Salary & Requirements</h5>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Salary Min (Rp)</label>
                <input type="number" name="salary_min" value="{{ old('salary_min', $job->salary_min ?? '') }}" min="0" class="form-control form-control-sm">
                @error('salary_min') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Salary Max (Rp)</label>
                <input type="number" name="salary_max" value="{{ old('salary_max', $job->salary_max ?? '') }}" min="0" class="form-control form-control-sm">
                @error('salary_max') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Experience Level</label>
                <input type="text" name="experience_level" value="{{ old('experience_level', $job->experience_level ?? '') }}" placeholder="e.g., Entry Level, Mid Level, Senior" class="form-control form-control-sm">
                @error('experience_level') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Education Requirement</label>
                <input type="text" name="education_requirement" value="{{ old('education_requirement', $job->education_requirement ?? '') }}" placeholder="e.g., Bachelor's Degree" class="form-control form-control-sm">
                @error('education_requirement') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-4"><i class="bi bi-file-text me-2 text-primary"></i>Description & Details</h5>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label small fw-semibold">Description <span class="text-danger">*</span></label>
                <textarea name="description" rows="6" required class="form-control form-control-sm">{{ old('description', $job->description ?? '') }}</textarea>
                @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Requirements</label>
                <textarea name="requirements" rows="4" placeholder="List job requirements..." class="form-control form-control-sm">{{ old('requirements', $job->requirements ?? '') }}</textarea>
                @error('requirements') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Benefits</label>
                <textarea name="benefits" rows="4" placeholder="List job benefits..." class="form-control form-control-sm">{{ old('benefits', $job->benefits ?? '') }}</textarea>
                @error('benefits') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-4"><i class="bi bi-envelope me-2 text-primary"></i>Contact & Application</h5>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Application URL</label>
                <input type="url" name="application_url" value="{{ old('application_url', $job->application_url ?? '') }}" placeholder="https://..." class="form-control form-control-sm">
                @error('application_url') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Contact Email</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $job->contact_email ?? '') }}" class="form-control form-control-sm">
                @error('contact_email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Contact Phone</label>
                <input type="text" name="contact_phone" value="{{ old('contact_phone', $job->contact_phone ?? '') }}" class="form-control form-control-sm">
                @error('contact_phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('jobs.index') }}" class="btn btn-light btn-sm">Cancel</a>
    <button type="submit" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="bi bi-check-lg"></i> {{ __('Save') }}
    </button>
</div>
