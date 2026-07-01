<x-app-layout>
    <x-slot name="pageTitle">{{ __('New Legalization Request') }}</x-slot>

    <div class="py-4">
        <div class="container-fluid px-3 px-md-4" style="max-width: 860px;">

            {{-- Page Header --}}
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-file-earmark-check me-2 text-primary"></i>{{ __('New Legalization Request') }}
                    </h5>
                    <p class="text-muted small mb-0 mt-1">Submit a new document legalization request for processing.</p>
                </div>
                <a href="{{ route('my-legalizations.index') }}"
                   class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-arrow-left"></i> {{ __('Back to List') }}
                </a>
            </div>

            {{-- Session Alerts --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <span>{{ session('error') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Validation Error Summary --}}
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2 mb-4" role="alert">
                    <i class="bi bi-x-circle-fill fs-5 mt-1 flex-shrink-0"></i>
                    <div>
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach($errors->all() as $error)
                                <li class="small">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form id="legalizationForm"
                  action="{{ route('my-legalizations.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  novalidate>
                @csrf

                {{-- ── Card 1: Document Information ── --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle"
                                  style="width:34px;height:34px;flex-shrink:0;">
                                <i class="bi bi-file-text fs-6"></i>
                            </span>
                            <div>
                                <h5 class="mb-0 fw-semibold fs-6">Document Information</h5>
                                <small class="text-muted">Provide details about the document you want legalized.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-4 py-4">
                        <div class="row g-3">

                            {{-- Document Type --}}
                            <div class="col-md-6">
                                <label for="document_type" class="form-label fw-medium">
                                    Document Type <span class="text-danger">*</span>
                                </label>
                                <select id="document_type" name="document_type" required
                                        class="form-select @error('document_type') is-invalid @enderror">
                                    <option value="" disabled {{ old('document_type') ? '' : 'selected' }}>— Select document type —</option>
                                    <option value="diploma"
                                            {{ old('document_type') === 'diploma' ? 'selected' : '' }}>
                                        Diploma
                                    </option>
                                    <option value="academic_transcript"
                                            {{ old('document_type') === 'academic_transcript' ? 'selected' : '' }}>
                                        Academic Transcript
                                    </option>
                                    <option value="certificate"
                                            {{ old('document_type') === 'certificate' ? 'selected' : '' }}>
                                        Certificate
                                    </option>
                                    <option value="other"
                                            {{ old('document_type') === 'other' ? 'selected' : '' }}>
                                        Other
                                    </option>
                                </select>
                                @error('document_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Document Number --}}
                            <div class="col-md-6">
                                <label for="document_number" class="form-label fw-medium">
                                    Document Number
                                    <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <input type="text"
                                       id="document_number"
                                       name="document_number"
                                       value="{{ old('document_number') }}"
                                       placeholder="e.g. Diploma No. 12345"
                                       maxlength="100"
                                       class="form-control @error('document_number') is-invalid @enderror">
                                @error('document_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text">
                                        Reference number printed on the document (if available).
                                    </div>
                                @enderror
                            </div>

                            {{-- Number of Copies --}}
                            <div class="col-md-6">
                                <label for="copies" class="form-label fw-medium">
                                    Number of Copies <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-layers text-muted"></i>
                                    </span>
                                    <input type="number"
                                           id="copies"
                                           name="copies"
                                           value="{{ old('copies', 1) }}"
                                           min="1"
                                           max="20"
                                           required
                                           class="form-control border-start-0 @error('copies') is-invalid @enderror">
                                    @error('copies')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                @if(!$errors->has('copies'))
                                    <div class="form-text">Enter between 1 and 20 copies.</div>
                                @endif
                            </div>

                            {{-- Purpose --}}
                            <div class="col-md-6">
                                <label for="purpose" class="form-label fw-medium">
                                    Purpose
                                    <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <input type="text"
                                       id="purpose"
                                       name="purpose"
                                       value="{{ old('purpose') }}"
                                       placeholder="e.g. Job application, Further study"
                                       maxlength="255"
                                       class="form-control @error('purpose') is-invalid @enderror">
                                @error('purpose')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Notes --}}
                            <div class="col-12">
                                <label for="notes" class="form-label fw-medium">
                                    Additional Notes
                                    <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <textarea id="notes"
                                          name="notes"
                                          rows="3"
                                          maxlength="2000"
                                          placeholder="Any special instructions or additional information for the processing officer..."
                                          class="form-control @error('notes') is-invalid @enderror">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="d-flex justify-content-between">
                                        <div class="form-text">Optional remarks for the reviewing officer.</div>
                                        <div class="form-text" id="notesCount">0 / 2000</div>
                                    </div>
                                @enderror
                            </div>

                        </div>{{-- /row --}}
                    </div>{{-- /card-body --}}
                </div>{{-- /card 1 --}}

                {{-- ── Card 2: Upload Document ── --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle"
                                  style="width:34px;height:34px;flex-shrink:0;">
                                <i class="bi bi-cloud-upload fs-6"></i>
                            </span>
                            <div>
                                <h5 class="mb-0 fw-semibold fs-6">Upload Document</h5>
                                <small class="text-muted">Attach a clear scan or photo of your document.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-4 py-4">

                        {{-- Upload requirements alert --}}
                        <div class="alert alert-info d-flex align-items-start gap-2 py-2 px-3 mb-3" role="note">
                            <i class="bi bi-info-circle-fill text-info mt-1 flex-shrink-0"></i>
                            <div class="small">
                                <strong>Upload Requirements:</strong>
                                <ul class="mb-0 mt-1 ps-3">
                                    <li>Accepted formats: <strong>PDF, JPG, JPEG, PNG</strong></li>
                                    <li>Maximum file size: <strong>10 MB</strong></li>
                                    <li>Ensure the document is clearly readable and not blurry.</li>
                                </ul>
                            </div>
                        </div>

                        {{-- Custom file upload area --}}
                        <label for="uploaded_document" class="form-label fw-medium">
                            Scanned Document <span class="text-danger">*</span>
                        </label>

                        <div id="uploadDropArea"
                             class="border rounded-3 text-center py-4 px-3 mb-2 position-relative @error('uploaded_document') border-danger @else border-dashed @enderror"
                             style="cursor:pointer; transition: background .2s, border-color .2s;">

                            {{-- Hidden native input --}}
                            <input type="file"
                                   id="uploaded_document"
                                   name="uploaded_document"
                                   accept="application/pdf,image/jpg,image/jpeg,image/png"
                                   required
                                   class="position-absolute top-0 start-0 w-100 h-100 opacity-0"
                                   style="cursor:pointer; z-index:2;"
                                   aria-describedby="fileHelp">

                            {{-- Default state --}}
                            <div id="uploadPlaceholder">
                                <i class="bi bi-cloud-arrow-up display-5 text-muted mb-2 d-block"></i>
                                <p class="mb-1 fw-medium text-secondary">
                                    Drag &amp; drop your file here, or <span class="text-primary">browse</span>
                                </p>
                                <p class="text-muted small mb-0">PDF, JPG, JPEG, PNG — max 10 MB</p>
                            </div>

                            {{-- Preview state (hidden until file chosen) --}}
                            <div id="uploadPreview" class="d-none align-items-center gap-3 justify-content-center">
                                <i id="previewIcon" class="bi bi-file-earmark-text fs-1 text-primary"></i>
                                <div class="text-start">
                                    <p id="previewName" class="mb-0 fw-semibold text-dark small"></p>
                                    <p id="previewSize" class="mb-0 text-muted small"></p>
                                    <button type="button" id="removeFile"
                                            class="btn btn-link btn-sm text-danger p-0 mt-1">
                                        <i class="bi bi-x-circle me-1"></i>Remove
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Validation feedback for file --}}
                        @error('uploaded_document')
                            <div class="text-danger small d-flex align-items-center gap-1 mt-1">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @else
                            <div id="fileHelp" class="form-text">
                                Upload a clear, readable scan of the original document.
                            </div>
                        @enderror

                    </div>{{-- /card-body --}}
                </div>{{-- /card 2 --}}

                {{-- ── Card 3: Submission ── --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle"
                                  style="width:34px;height:34px;flex-shrink:0;">
                                <i class="bi bi-send fs-6"></i>
                            </span>
                            <div>
                                <h5 class="mb-0 fw-semibold fs-6">Submission</h5>
                                <small class="text-muted">Review your request before submitting.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-4 py-3">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-shield-check text-success mt-1 flex-shrink-0"></i>
                            <p class="text-muted small mb-0">
                                By submitting this request, you confirm that the uploaded document is genuine and the information provided is accurate.
                                Your request will be reviewed by the relevant officer before processing.
                            </p>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top py-3 px-4">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('my-legalizations.index') }}"
                               class="btn btn-outline-secondary d-inline-flex align-items-center gap-1">
                                <i class="bi bi-x-lg"></i> Cancel
                            </a>
                            <button type="submit"
                                    id="submitBtn"
                                    class="btn btn-primary d-inline-flex align-items-center gap-2">
                                {{-- Normal state --}}
                                <span id="btnNormal" class="d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-send-fill"></i> Submit Request
                                </span>
                                {{-- Loading state (hidden) --}}
                                <span id="btnLoading" class="d-none align-items-center gap-2">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Submitting…
                                </span>
                            </button>
                        </div>
                    </div>
                </div>{{-- /card 3 --}}

            </form>
        </div>{{-- /container --}}
    </div>

    @push('scripts')
    <script>
    (function () {
        'use strict';

        /* ── Notes character counter ── */
        const notesEl   = document.getElementById('notes');
        const countEl   = document.getElementById('notesCount');
        if (notesEl && countEl) {
            const update = () => countEl.textContent = notesEl.value.length + ' / 2000';
            notesEl.addEventListener('input', update);
            update();
        }

        /* ── File upload preview ── */
        const fileInput      = document.getElementById('uploaded_document');
        const dropArea       = document.getElementById('uploadDropArea');
        const placeholder    = document.getElementById('uploadPlaceholder');
        const preview        = document.getElementById('uploadPreview');
        const previewName    = document.getElementById('previewName');
        const previewSize    = document.getElementById('previewSize');
        const previewIcon    = document.getElementById('previewIcon');
        const removeBtn      = document.getElementById('removeFile');

        const ICON_MAP = {
            'pdf'  : 'bi-file-earmark-pdf text-danger',
            'jpg'  : 'bi-file-earmark-image text-success',
            'jpeg' : 'bi-file-earmark-image text-success',
            'png'  : 'bi-file-earmark-image text-success',
        };

        function formatBytes(bytes) {
            if (bytes < 1024)       return bytes + ' B';
            if (bytes < 1048576)    return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / 1048576).toFixed(2) + ' MB';
        }

        function showPreview(file) {
            if (!file) return;
            const ext = file.name.split('.').pop().toLowerCase();
            const iconClass = ICON_MAP[ext] || 'bi-file-earmark text-secondary';

            previewIcon.className = 'bi ' + iconClass + ' fs-1';
            previewName.textContent = file.name;
            previewSize.textContent = formatBytes(file.size);

            placeholder.classList.add('d-none');
            preview.classList.remove('d-none');
            preview.classList.add('d-flex');
            dropArea.classList.add('border-primary', 'bg-primary-subtle');
            dropArea.classList.remove('border-danger');
        }

        function clearPreview() {
            placeholder.classList.remove('d-none');
            preview.classList.add('d-none');
            preview.classList.remove('d-flex');
            dropArea.classList.remove('border-primary', 'bg-primary-subtle');
            fileInput.value = '';
        }

        if (fileInput) {
            fileInput.addEventListener('change', function () {
                if (this.files && this.files[0]) {
                    showPreview(this.files[0]);
                } else {
                    clearPreview();
                }
            });
        }

        if (removeBtn) {
            removeBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                clearPreview();
            });
        }

        /* Drag-over highlight */
        if (dropArea) {
            dropArea.addEventListener('dragover', function (e) {
                e.preventDefault();
                this.classList.add('bg-primary-subtle');
            });
            dropArea.addEventListener('dragleave', function () {
                if (!fileInput.files || !fileInput.files[0]) {
                    this.classList.remove('bg-primary-subtle');
                }
            });
            dropArea.addEventListener('drop', function (e) {
                e.preventDefault();
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files[0]) {
                    fileInput.files = dt.files;
                    showPreview(dt.files[0]);
                }
            });
        }

        /* ── Loading state on submit ── */
        const form      = document.getElementById('legalizationForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnNormal = document.getElementById('btnNormal');
        const btnLoading= document.getElementById('btnLoading');

        if (form && submitBtn) {
            form.addEventListener('submit', function (e) {
                /* Run native HTML5 validation first */
                if (!form.checkValidity()) {
                    e.preventDefault();
                    form.classList.add('was-validated');
                    return;
                }
                form.classList.add('was-validated');

                /* Prevent double submit */
                submitBtn.disabled = true;
                btnNormal.classList.add('d-none');
                btnLoading.classList.remove('d-none');
                btnLoading.classList.add('d-inline-flex');
            });
        }

    })();
    </script>
    <style>
        .border-dashed { border-style: dashed !important; }
        #uploadDropArea:hover { background-color: var(--bs-primary-bg-subtle, #cfe2ff); border-color: var(--bs-primary, #0d6efd) !important; }
    </style>
    @endpush
</x-app-layout>
