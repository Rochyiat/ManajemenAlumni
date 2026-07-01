<div x-show="status === 'kuliah'" x-transition class="card border-0 shadow-sm mb-3" style="border-radius:12px;display:none;" x-cloak>
    <div class="card-body">
        <h6 class="fw-semibold mb-3">College Information</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">College Name <span class="text-danger">*</span></label>
                <input type="text" name="college_name" value="{{ old('college_name', $existing?->college_name) }}" class="form-control @error('college_name') is-invalid @enderror">
                @error('college_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Major <span class="text-danger">*</span></label>
                <input type="text" name="college_major" value="{{ old('college_major', $existing?->college_major) }}" class="form-control @error('college_major') is-invalid @enderror">
                @error('college_major') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Degree Level <span class="text-danger">*</span></label>
                <select name="college_degree" class="form-select @error('college_degree') is-invalid @enderror">
                    <option value="">Select Degree</option>
                    @foreach(['D3','D4','S1','S2','S3'] as $degree)
                        <option value="{{ $degree }}" {{ old('college_degree', $existing?->college_degree) === $degree ? 'selected' : '' }}>{{ $degree }}</option>
                    @endforeach
                </select>
                @error('college_degree') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <textarea name="college_address" rows="2" class="form-control @error('college_address') is-invalid @enderror">{{ old('college_address', $existing?->college_address) }}</textarea>
            </div>
        </div>
    </div>
</div>
