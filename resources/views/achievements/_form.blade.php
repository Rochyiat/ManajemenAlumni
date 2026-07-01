@php
    $achievementItem = $achievement ?? null;
@endphp

<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body">
        <h6 class="fw-semibold mb-3"><i class="bi bi-info-circle me-1 text-primary"></i>Basic Information</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Alumni <span class="text-danger">*</span></label>
                <select name="alumni_id" required class="form-select">
                    <option value="">Select Alumni</option>
                    @foreach($alumni as $a)
                        <option value="{{ $a->id }}" {{ old('alumni_id', $achievementItem?->alumni_id ?? '') == $a->id ? 'selected' : '' }}>{{ $a->full_name }}</option>
                    @endforeach
                </select>
                @error('alumni_id')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" value="{{ old('title', $achievementItem?->title ?? '') }}" required class="form-control">
                @error('title')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" rows="4" placeholder="Describe the achievement..." class="form-control">{{ old('description', $achievementItem?->description ?? '') }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body">
        <h6 class="fw-semibold mb-3"><i class="bi bi-trophy me-1 text-warning"></i>Achievement Details</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Achievement Type <span class="text-danger">*</span></label>
                <select name="achievement_type" required class="form-select">
                    <option value="">Select Type</option>
                    @foreach($types as $type)
                        <option value="{{ $type['value'] }}" {{ old('achievement_type', $achievementItem?->achievement_type?->value ?? '') === $type['value'] ? 'selected' : '' }}>{{ $type['label'] }}</option>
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
                        <option value="{{ $level['value'] }}" {{ old('achievement_level', $achievementItem?->achievement_level?->value ?? '') === $level['value'] ? 'selected' : '' }}>{{ $level['label'] }}</option>
                    @endforeach
                </select>
                @error('achievement_level')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Organization</label>
                <input type="text" name="organization" value="{{ old('organization', $achievementItem?->organization ?? '') }}" placeholder="e.g. Ministry of Education" class="form-control">
                @error('organization')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Year</label>
                <input type="number" name="year" value="{{ old('year', $achievementItem?->year ?? '') }}" min="1900" max="{{ date('Y') + 1 }}" placeholder="e.g. 2025" class="form-control">
                @error('year')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Achievement Date</label>
                <input type="date" name="achievement_date" value="{{ old('achievement_date', $achievementItem?->achievement_date?->format('Y-m-d') ?? '') }}" class="form-control">
                @error('achievement_date')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check">
                    <input type="checkbox" name="is_featured" value="1" id="is_featured" class="form-check-input"
                        {{ old('is_featured', $achievementItem?->is_featured ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_featured">Featured Achievement</label>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body">
        <h6 class="fw-semibold mb-3"><i class="bi bi-image me-1 text-success"></i>Photo &amp; Evidence</h6>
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
                @if(! empty($achievementItem?->photo))
                    <label class="form-label">Current Photo</label>
                    <img src="{{ $achievementItem->photo_url }}" alt="Current photo" class="img-thumbnail d-block" style="height:128px;width:192px;object-fit:cover;">
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label">Upload Evidence</label>
                <input type="file" name="evidence_file" accept="application/pdf,image/jpg,image/jpeg,image/png,image/webp" class="form-control">
                <div class="form-text">Max 5MB. PDF, JPG, JPEG, PNG, WEBP.</div>
                @error('evidence_file')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                @if(! empty($achievementItem?->evidence_file))
                    <label class="form-label">Current Evidence</label>
                    <div>
                        <a href="{{ $achievementItem->evidence_file_url }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-eye me-1"></i>View Evidence File
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if(isset($achievementItem))
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body">
        <h6 class="fw-semibold mb-3"><i class="bi bi-flag me-1 text-info"></i>Status</h6>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <p class="fw-semibold text-dark mb-0">{{ $achievementItem->status_label }}</p>
            </div>
            @if($achievementItem->is_published)
                <div class="col-md-6">
                    <label class="form-label">Published</label>
                    <p class="fw-semibold text-dark mb-0">Yes</p>
                </div>
            @endif
            @if($achievementItem->review_notes)
                <div class="col-12">
                    <label class="form-label">Review Notes</label>
                    <p class="text-muted mb-0">{{ $achievementItem->review_notes }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endif

<div class="d-flex justify-content-end gap-2">
    <a href="{{ url()->previous() }}" class="btn btn-light d-inline-flex align-items-center gap-1">
        <i class="bi bi-x-lg"></i> Cancel
    </a>
    <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-1">
        <i class="bi bi-check-lg"></i> Save
    </button>
</div>