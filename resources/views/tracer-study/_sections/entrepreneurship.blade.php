<div x-show="status === 'wirausaha'" x-transition class="card border-0 shadow-sm mb-3" style="border-radius:12px;display:none;" x-cloak>
    <div class="card-body">
        <h6 class="fw-semibold mb-3">Entrepreneurship Information</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Business Name <span class="text-danger">*</span></label>
                <input type="text" name="business_name" value="{{ old('business_name', $existing?->business_name) }}" class="form-control @error('business_name') is-invalid @enderror">
                @error('business_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Business Type <span class="text-danger">*</span></label>
                <input type="text" name="business_type" value="{{ old('business_type', $existing?->business_type) }}" class="form-control @error('business_type') is-invalid @enderror">
                @error('business_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Business Sector</label>
                <input type="text" name="business_sector" value="{{ old('business_sector', $existing?->business_sector) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Revenue (Rp)</label>
                <input type="number" name="business_revenue" value="{{ old('business_revenue', $existing?->business_revenue) }}" min="0" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Number of Employees</label>
                <input type="number" name="business_employees" value="{{ old('business_employees', $existing?->business_employees) }}" min="0" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Business Address</label>
                <textarea name="business_address" rows="2" class="form-control">{{ old('business_address', $existing?->business_address) }}</textarea>
            </div>
        </div>
    </div>
</div>
