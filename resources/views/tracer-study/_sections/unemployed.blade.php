<div x-show="status === 'belum_bekerja'" x-transition class="card border-0 shadow-sm mb-3" style="border-radius:12px;display:none;" x-cloak>
    <div class="card-body">
        <h6 class="fw-semibold mb-3">Unemployment Information</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Reason</label>
                <input type="text" name="unemployed_reason" value="{{ old('unemployed_reason', $existing?->unemployed_reason) }}" placeholder="e.g., Still looking, Further study plans" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Looking for Work?</label>
                <select name="is_looking_for_work" class="form-select">
                    <option value="">Select</option>
                    <option value="1" {{ old('is_looking_for_work', $existing?->is_looking_for_work) == '1' ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ old('is_looking_for_work', $existing?->is_looking_for_work) == '0' ? 'selected' : '' }}>No</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Details</label>
                <textarea name="unemployed_details" rows="3" class="form-control" placeholder="Additional details about your current situation">{{ old('unemployed_details', $existing?->unemployed_details) }}</textarea>
            </div>
        </div>
    </div>
</div>
