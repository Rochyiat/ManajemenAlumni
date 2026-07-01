<x-app-layout>
    <x-slot name="pageTitle">{{ __('Edit Legalization Request') }}</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-pencil-square me-2 text-primary"></i>{{ __('Edit Legalization Request') }}
        </h5>
        <a href="{{ route('my-legalizations.show', $legalization) }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> {{ __('Back to Detail') }}
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" style="border-radius:10px;font-size:.85rem;" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" style="border-radius:10px;font-size:.85rem;" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('my-legalizations.update', $legalization) }}" method="POST" enctype="multipart/form-data" style="max-width:720px;">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle" style="width:34px;height:34px;flex-shrink:0;">
                        <i class="bi bi-file-text fs-6"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-semibold fs-6">Document Information</h5>
                        <small class="text-muted">Update the details of your document legalization request.</small>
                    </div>
                </div>
            </div>
            <div class="card-body px-4 py-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="document_type" class="form-label fw-medium">Document Type <span class="text-danger">*</span></label>
                        <select id="document_type" name="document_type" required class="form-select @error('document_type') is-invalid @enderror">
                            <option value="">Select Type</option>
                            <option value="diploma" {{ old('document_type', $legalization->document_type->value) === 'diploma' ? 'selected' : '' }}>Diploma</option>
                            <option value="academic_transcript" {{ old('document_type', $legalization->document_type->value) === 'academic_transcript' ? 'selected' : '' }}>Academic Transcript</option>
                            <option value="certificate" {{ old('document_type', $legalization->document_type->value) === 'certificate' ? 'selected' : '' }}>Certificate</option>
                            <option value="other" {{ old('document_type', $legalization->document_type->value) === 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                        @error('document_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="document_number" class="form-label fw-medium">Document Number</label>
                        <input type="text" id="document_number" name="document_number" value="{{ old('document_number', $legalization->document_number) }}" maxlength="100" class="form-control @error('document_number') is-invalid @enderror">
                        @error('document_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="copies" class="form-label fw-medium">Number of Copies <span class="text-danger">*</span></label>
                        <input type="number" id="copies" name="copies" value="{{ old('copies', $legalization->copies) }}" min="1" max="20" required class="form-control @error('copies') is-invalid @enderror">
                        @error('copies') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="purpose" class="form-label fw-medium">Purpose</label>
                        <input type="text" id="purpose" name="purpose" value="{{ old('purpose', $legalization->purpose) }}" maxlength="255" class="form-control @error('purpose') is-invalid @enderror">
                        @error('purpose') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <label for="notes" class="form-label fw-medium">Additional Notes</label>
                        <textarea id="notes" name="notes" rows="3" maxlength="2000" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $legalization->notes) }}</textarea>
                        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle" style="width:34px;height:34px;flex-shrink:0;">
                        <i class="bi bi-cloud-upload fs-6"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 fw-semibold fs-6">Upload Document</h5>
                        <small class="text-muted">Replace the attached document if needed.</small>
                    </div>
                </div>
            </div>
            <div class="card-body px-4 py-4">
                <div class="alert alert-info d-flex align-items-start gap-2 py-2 px-3 mb-3" role="note">
                    <i class="bi bi-info-circle-fill text-info mt-1 flex-shrink-0"></i>
                    <div class="small">Accepted formats: <strong>PDF, JPG, JPEG, PNG</strong>. Max 10MB.</div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="uploaded_document" class="form-label fw-medium">Replace Document</label>
                        <input type="file" id="uploaded_document" name="uploaded_document" accept="application/pdf,image/jpg,image/jpeg,image/png" class="form-control @error('uploaded_document') is-invalid @enderror">
                        @error('uploaded_document') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        @if($legalization->uploaded_document)
                            <a href="{{ $legalization->uploaded_document_url }}" target="_blank" class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                                <i class="bi bi-file-earmark"></i> View Current Document
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('my-legalizations.show', $legalization) }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1">
                <i class="bi bi-x-lg"></i> Cancel
            </a>
            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2">
                <i class="bi bi-check-lg"></i> Update
            </button>
        </div>
    </form>
</x-app-layout>
