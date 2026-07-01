<div x-show="status === 'bekerja'" x-transition class="card border-0 shadow-sm mb-3" style="border-radius:12px;display:none;" x-cloak>
    <div class="card-body">
        <h6 class="fw-semibold mb-3">Employment Information</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                <input type="text" name="company_name" value="{{ old('company_name', $existing?->company_name) }}" class="form-control @error('company_name') is-invalid @enderror">
                @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Job Position <span class="text-danger">*</span></label>
                <input type="text" name="job_position" value="{{ old('job_position', $existing?->job_position) }}" class="form-control @error('job_position') is-invalid @enderror">
                @error('job_position') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Employment Sector</label>
                <input type="text" name="employment_sector" value="{{ old('employment_sector', $existing?->employment_sector) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Salary Range (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="salary_range" value="{{ old('salary_range', $existing?->salary_range) }}" min="0" class="form-control @error('salary_range') is-invalid @enderror">
                @error('salary_range') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Employment Duration</label>
                <input type="text" name="employment_duration" value="{{ old('employment_duration', $existing?->employment_duration) }}" placeholder="e.g., 2 years" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Related to Major? <span class="text-danger">*</span></label>
                <select name="is_job_related_to_major" class="form-select @error('is_job_related_to_major') is-invalid @enderror">
                    <option value="">Select</option>
                    <option value="1" {{ old('is_job_related_to_major', $existing?->is_job_related_to_major) == '1' ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ old('is_job_related_to_major', $existing?->is_job_related_to_major) == '0' ? 'selected' : '' }}>No</option>
                </select>
                @error('is_job_related_to_major') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Company Address</label>
                <textarea name="company_address" rows="2" class="form-control">{{ old('company_address', $existing?->company_address) }}</textarea>
            </div>
        </div>
    </div>
</div>
