@php
    $newsItem = $news ?? null;
@endphp

<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-4"><i class="bi bi-info-circle me-2 text-primary"></i>Basic Information</h5>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Title <span class="text-danger">*</span></label>
                <input type="text" name="title" value="{{ old('title', $newsItem->title ?? '') }}" required class="form-control form-control-sm">
                @error('title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Category <span class="text-danger">*</span></label>
                <select name="category" required class="form-select form-select-sm">
                    <option value="">Select Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat['value'] }}" {{ old('category', $newsItem->category->value ?? '') === $cat['value'] ? 'selected' : '' }}>{{ $cat['label'] }}</option>
                    @endforeach
                </select>
                @error('category') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Excerpt</label>
                <textarea name="excerpt" rows="2" placeholder="Brief summary of the article..." class="form-control form-control-sm">{{ old('excerpt', $newsItem->excerpt ?? '') }}</textarea>
                @error('excerpt') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-4"><i class="bi bi-file-text me-2 text-primary"></i>Content <span class="text-danger">*</span></h5>
        <div id="content-editor" style="min-height:350px;">{!! old('content', $newsItem->content ?? '') !!}</div>
        <textarea name="content" id="content-hidden" style="display:none;">{{ old('content', $newsItem->content ?? '') }}</textarea>
        @error('content') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-4"><i class="bi bi-image me-2 text-primary"></i>Featured Image</h5>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Upload Image</label>
                <input type="file" name="featured_image" accept="image/jpg,image/jpeg,image/png,image/webp" class="form-control form-control-sm">
                <div class="form-text small">Max 2MB. JPG, JPEG, PNG, WEBP.</div>
                @error('featured_image') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                @if(! empty($newsItem->featured_image))
                    <label class="form-label small fw-semibold">Current Image</label>
                    <img src="{{ $newsItem->featured_image_url }}" alt="Current featured image" class="rounded object-fit-cover" style="height:128px;width:192px;">
                @endif
            </div>
        </div>
    </div>
</div>

@if(isset($newsItem))
<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body p-4">
        <h5 class="fw-semibold mb-4"><i class="bi bi-toggles me-2 text-primary"></i>Status</h5>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                <select name="status" required class="form-select form-select-sm">
                    <option value="draft" {{ old('status', $newsItem->status->value ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $newsItem->status->value ?? '') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="archived" {{ old('status', $newsItem->status->value ?? '') === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
                @error('status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
        </div>
    </div>
</div>
@endif

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('news.index') }}" class="btn btn-light btn-sm">Cancel</a>
    <button type="submit" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
        <i class="bi bi-check-lg"></i> {{ __('Save') }}
    </button>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editorEl = document.getElementById('content-editor');
        const hiddenEl = document.getElementById('content-hidden');
        if (!editorEl) return;

        const quill = new Quill(editorEl, {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    [{ align: [] }],
                    ['link', 'image'],
                    ['clean'],
                ],
            },
        });

        quill.on('text-change', function () {
            hiddenEl.value = quill.root.innerHTML;
        });

        hiddenEl.value = quill.root.innerHTML;
    });
</script>
@endpush
