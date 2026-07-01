<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-semibold fs-5 text-dark mb-0">
                    <i class="bi bi-person-gear me-2 text-primary"></i>{{ __('Edit My Profile') }}
                </h2>
                <p class="text-muted small mb-0 mt-1">Keep your profile information up to date.</p>
            </div>
            <a href="{{ route('alumni-profile.index') }}"
               class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i> {{ __('Back to Profile') }}
            </a>
        </div>
    </x-slot>

    <div class="py-4">
        <div class="container-fluid px-3 px-md-4" style="max-width: 860px;">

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

            {{-- ── Profile Photo Card ── --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <span class="d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle"
                              style="width:34px;height:34px;flex-shrink:0;">
                            <i class="bi bi-camera fs-6"></i>
                        </span>
                        <div>
                            <h5 class="mb-0 fw-semibold fs-6">Profile Photo</h5>
                            <small class="text-muted">A clear photo helps others recognise you.</small>
                        </div>
                    </div>
                </div>
                <div class="card-body px-4 py-4">
                    <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-4">

                        {{-- Avatar preview --}}
                        <div class="flex-shrink-0 text-center">
                            @if($alumni->profile_photo_url)
                                <img id="avatarPreview"
                                     src="{{ $alumni->profile_photo_url }}"
                                     alt="Profile Photo"
                                     class="rounded-circle border shadow-sm object-fit-cover"
                                     style="width:100px;height:100px;">
                            @else
                                <div id="avatarInitials"
                                     class="rounded-circle bg-primary d-flex align-items-center justify-content-center shadow-sm text-white fw-bold fs-3"
                                     style="width:100px;height:100px;">
                                    {{ strtoupper(substr($alumni->full_name ?? auth()->user()->name, 0, 1)) }}
                                </div>
                                <img id="avatarPreview"
                                     src=""
                                     alt="Profile Photo"
                                     class="rounded-circle border shadow-sm object-fit-cover d-none"
                                     style="width:100px;height:100px;">
                            @endif
                        </div>

                        {{-- Upload / Remove photo forms --}}
                        <div class="flex-grow-1 w-100">
                            {{-- Upload photo --}}
                            <form action="{{ route('alumni-profile.upload-photo') }}"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  id="photoForm"
                                  class="mb-2">
                                @csrf
                                <label class="form-label fw-medium mb-1">Change Photo</label>
                                <div class="d-flex gap-2 flex-wrap align-items-center">
                                    <input type="file"
                                           id="photoInput"
                                           name="photo"
                                           accept="image/jpg,image/jpeg,image/png,image/webp"
                                           class="form-control form-control-sm @error('photo') is-invalid @enderror"
                                           style="max-width:280px;">
                                    <button type="submit"
                                            id="photoSubmitBtn"
                                            class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                                        <span id="photoBtnNormal" class="d-inline-flex align-items-center gap-1">
                                            <i class="bi bi-cloud-upload"></i> Upload Photo
                                        </span>
                                        <span id="photoBtnLoading" class="d-none align-items-center gap-1">
                                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                            Uploading…
                                        </span>
                                    </button>
                                </div>
                                @error('photo')
                                    <div class="text-danger small mt-1 d-flex align-items-center gap-1">
                                        <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                                    </div>
                                @else
                                    <div class="form-text">JPG, JPEG, PNG, or WebP — max 2 MB.</div>
                                @enderror
                            </form>

                            {{-- Remove photo --}}
                            @if($alumni->profile_photo)
                                <form action="{{ route('alumni-profile.remove-photo') }}"
                                      method="POST"
                                      onsubmit="return confirm('Remove your profile photo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-trash3"></i> Remove Photo
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Main profile form ── --}}
            <form id="profileForm"
                  action="{{ route('alumni-profile.update') }}"
                  method="POST"
                  novalidate>
                @csrf
                @method('PUT')

                {{-- ── Card 1: Contact Information ── --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-flex align-items-center justify-content-center bg-info bg-opacity-10 text-info rounded-circle"
                                  style="width:34px;height:34px;flex-shrink:0;">
                                <i class="bi bi-telephone fs-6"></i>
                            </span>
                            <div>
                                <h5 class="mb-0 fw-semibold fs-6">Contact Information</h5>
                                <small class="text-muted">How others and the institution can reach you.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-4 py-4">
                        <div class="row g-3">

                            {{-- Phone --}}
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-medium">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="bi bi-phone text-muted"></i>
                                    </span>
                                    <input type="text"
                                           id="phone"
                                           name="phone"
                                           value="{{ old('phone', $alumni->phone) }}"
                                           placeholder="e.g. 081234567890"
                                           maxlength="20"
                                           class="form-control border-start-0 @error('phone') is-invalid @enderror">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Address --}}
                            <div class="col-12">
                                <label for="address" class="form-label fw-medium">Address</label>
                                <textarea id="address"
                                          name="address"
                                          rows="2"
                                          maxlength="1000"
                                          placeholder="Street, City, Province"
                                          class="form-control @error('address') is-invalid @enderror">{{ old('address', $alumni->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>


                {{-- ── Card 2: Education ── --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle"
                                  style="width:34px;height:34px;flex-shrink:0;">
                                <i class="bi bi-mortarboard fs-6"></i>
                            </span>
                            <div>
                                <h5 class="mb-0 fw-semibold fs-6">Education</h5>
                                <small class="text-muted">Your current or most recent educational background.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-4 py-4">
                        <div class="row g-3">

                            {{-- Education Level --}}
                            <div class="col-md-4">
                                <label for="education_level" class="form-label fw-medium">Education Level</label>
                                <input type="text"
                                       id="education_level"
                                       name="education_level"
                                       value="{{ old('education_level', $alumni->education_level) }}"
                                       placeholder="e.g. S1, S2, D3"
                                       maxlength="100"
                                       class="form-control @error('education_level') is-invalid @enderror">
                                @error('education_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- University --}}
                            <div class="col-md-4">
                                <label for="current_university" class="form-label fw-medium">University / Institution</label>
                                <input type="text"
                                       id="current_university"
                                       name="current_university"
                                       value="{{ old('current_university', $alumni->current_university) }}"
                                       placeholder="e.g. Institut Teknologi Sepuluh Nopember"
                                       maxlength="255"
                                       class="form-control @error('current_university') is-invalid @enderror">
                                @error('current_university')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Major --}}
                            <div class="col-md-4">
                                <label for="major" class="form-label fw-medium">Major / Field of Study</label>
                                <input type="text"
                                       id="major"
                                       name="major"
                                       value="{{ old('major', $alumni->major) }}"
                                       placeholder="e.g. Teknik Informatika"
                                       maxlength="255"
                                       class="form-control @error('major') is-invalid @enderror">
                                @error('major')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ── Card 3: Employment ── --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle"
                                  style="width:34px;height:34px;flex-shrink:0;">
                                <i class="bi bi-briefcase fs-6"></i>
                            </span>
                            <div>
                                <h5 class="mb-0 fw-semibold fs-6">Employment</h5>
                                <small class="text-muted">Your current work or occupation details.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-4 py-4">
                        <div class="row g-3">

                            {{-- Employment Status --}}
                            <div class="col-md-6">
                                <label for="employment_status" class="form-label fw-medium">Employment Status</label>
                                <select id="employment_status"
                                        name="employment_status"
                                        class="form-select @error('employment_status') is-invalid @enderror">
                                    <option value="" disabled {{ old('employment_status', $alumni->employment_status) === null ? 'selected' : '' }}>
                                        — Select status —
                                    </option>
                                    <option value="bekerja"
                                            {{ old('employment_status', $alumni->employment_status) === 'bekerja' ? 'selected' : '' }}>
                                        Bekerja (Employed)
                                    </option>
                                    <option value="wirausaha"
                                            {{ old('employment_status', $alumni->employment_status) === 'wirausaha' ? 'selected' : '' }}>
                                        Wirausaha (Self-Employed)
                                    </option>
                                    <option value="kuliah"
                                            {{ old('employment_status', $alumni->employment_status) === 'kuliah' ? 'selected' : '' }}>
                                        Kuliah (Studying)
                                    </option>
                                    <option value="belum_bekerja"
                                            {{ old('employment_status', $alumni->employment_status) === 'belum_bekerja' ? 'selected' : '' }}>
                                        Belum Bekerja (Not Employed)
                                    </option>
                                </select>
                                @error('employment_status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Company --}}
                            <div class="col-md-6">
                                <label for="company_name" class="form-label fw-medium">
                                    Company / Organisation
                                    <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <input type="text"
                                       id="company_name"
                                       name="company_name"
                                       value="{{ old('company_name', $alumni->company_name) }}"
                                       placeholder="e.g. PT Teknologi Maju"
                                       maxlength="255"
                                       class="form-control @error('company_name') is-invalid @enderror">
                                @error('company_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Job Position --}}
                            <div class="col-md-6">
                                <label for="job_position" class="form-label fw-medium">
                                    Job Position / Title
                                    <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <input type="text"
                                       id="job_position"
                                       name="job_position"
                                       value="{{ old('job_position', $alumni->job_position) }}"
                                       placeholder="e.g. Software Engineer"
                                       maxlength="255"
                                       class="form-control @error('job_position') is-invalid @enderror">
                                @error('job_position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Salary --}}
                            <div class="col-md-6">
                                <label for="salary" class="form-label fw-medium">
                                    Monthly Salary
                                    <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light fw-semibold text-muted">IDR</span>
                                    <input type="number"
                                           id="salary"
                                           name="salary"
                                           value="{{ old('salary', $alumni->salary ? (int) $alumni->salary : '') }}"
                                           min="0"
                                           step="1"
                                           placeholder="e.g. 5000000"
                                           class="form-control @error('salary') is-invalid @enderror">
                                    @error('salary')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                @if(!$errors->has('salary'))
                                    <div class="form-text">Enter your gross monthly salary in Indonesian Rupiah.</div>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>


                {{-- ── Card 4: Social & Bio ── --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-flex align-items-center justify-content-center bg-purple bg-opacity-10 text-purple rounded-circle"
                                  style="width:34px;height:34px;flex-shrink:0;background-color:#f3e8ff!important;color:#7c3aed!important;">
                                <i class="bi bi-person-lines-fill fs-6"></i>
                            </span>
                            <div>
                                <h5 class="mb-0 fw-semibold fs-6">Social &amp; Bio</h5>
                                <small class="text-muted">Online presence and a short personal description.</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-4 py-4">
                        <div class="row g-3">

                            {{-- LinkedIn --}}
                            <div class="col-md-6">
                                <label for="linkedin" class="form-label fw-medium">LinkedIn Profile</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0" style="color:#0a66c2;">
                                        <i class="bi bi-linkedin"></i>
                                    </span>
                                    <input type="url"
                                           id="linkedin"
                                           name="linkedin"
                                           value="{{ old('linkedin', $alumni->linkedin) }}"
                                           placeholder="https://linkedin.com/in/username"
                                           maxlength="255"
                                           class="form-control border-start-0 @error('linkedin') is-invalid @enderror">
                                    @error('linkedin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Instagram --}}
                            <div class="col-md-6">
                                <label for="instagram" class="form-label fw-medium">Instagram</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0" style="color:#e1306c;">
                                        <i class="bi bi-instagram"></i>
                                    </span>
                                    <input type="text"
                                           id="instagram"
                                           name="instagram"
                                           value="{{ old('instagram', $alumni->instagram) }}"
                                           placeholder="@username"
                                           maxlength="255"
                                           class="form-control border-start-0 @error('instagram') is-invalid @enderror">
                                    @error('instagram')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Bio --}}
                            <div class="col-12">
                                <label for="bio" class="form-label fw-medium">
                                    Bio
                                    <span class="text-muted fw-normal">(optional)</span>
                                </label>
                                <textarea id="bio"
                                          name="bio"
                                          rows="4"
                                          maxlength="1000"
                                          placeholder="Write a short description about yourself, your interests, and goals…"
                                          class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $alumni->bio) }}</textarea>
                                @error('bio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="d-flex justify-content-between mt-1">
                                        <div class="form-text">A brief introduction displayed on your public profile.</div>
                                        <div class="form-text" id="bioCount">0 / 1000</div>
                                    </div>
                                @enderror
                            </div>

                        </div>
                    </div>
                </div>

                {{-- ── Action Buttons Card ── --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body px-4 py-3">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-shield-check text-success mt-1 flex-shrink-0"></i>
                            <p class="text-muted small mb-0">
                                Changes you save here will be reflected on your profile immediately.
                                Fields marked as optional can be left blank.
                            </p>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-top py-3 px-4">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('alumni-profile.index') }}"
                               class="btn btn-outline-secondary d-inline-flex align-items-center gap-1">
                                <i class="bi bi-x-lg"></i> Cancel
                            </a>
                            <button type="submit"
                                    id="saveBtn"
                                    class="btn btn-primary d-inline-flex align-items-center gap-2">
                                <span id="saveBtnNormal" class="d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-floppy2-fill"></i> Save Changes
                                </span>
                                <span id="saveBtnLoading" class="d-none align-items-center gap-2">
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                    Saving…
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

            </form>{{-- /profileForm --}}
        </div>{{-- /container --}}
    </div>

    @push('scripts')
    <script>
    (function () {
        'use strict';

        /* ── Bio character counter ── */
        const bioEl   = document.getElementById('bio');
        const countEl = document.getElementById('bioCount');
        if (bioEl && countEl) {
            const update = () => countEl.textContent = bioEl.value.length + ' / 1000';
            bioEl.addEventListener('input', update);
            update();
        }

        /* ── Avatar live preview ── */
        const photoInput    = document.getElementById('photoInput');
        const avatarPreview = document.getElementById('avatarPreview');
        const avatarInitials= document.getElementById('avatarInitials');

        if (photoInput && avatarPreview) {
            photoInput.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;
                const reader = new FileReader();
                reader.onload = function (e) {
                    avatarPreview.src = e.target.result;
                    avatarPreview.classList.remove('d-none');
                    if (avatarInitials) avatarInitials.classList.add('d-none');
                };
                reader.readAsDataURL(file);
            });
        }

        /* ── Photo upload loading state ── */
        const photoForm        = document.getElementById('photoForm');
        const photoSubmitBtn   = document.getElementById('photoSubmitBtn');
        const photoBtnNormal   = document.getElementById('photoBtnNormal');
        const photoBtnLoading  = document.getElementById('photoBtnLoading');

        if (photoForm && photoSubmitBtn) {
            photoForm.addEventListener('submit', function () {
                if (!photoInput || !photoInput.files || !photoInput.files[0]) return;
                photoSubmitBtn.disabled = true;
                photoBtnNormal.classList.add('d-none');
                photoBtnLoading.classList.remove('d-none');
                photoBtnLoading.classList.add('d-inline-flex');
            });
        }

        /* ── Profile form loading state ── */
        const profileForm    = document.getElementById('profileForm');
        const saveBtn        = document.getElementById('saveBtn');
        const saveBtnNormal  = document.getElementById('saveBtnNormal');
        const saveBtnLoading = document.getElementById('saveBtnLoading');

        if (profileForm && saveBtn) {
            profileForm.addEventListener('submit', function (e) {
                if (!profileForm.checkValidity()) {
                    e.preventDefault();
                    profileForm.classList.add('was-validated');
                    return;
                }
                profileForm.classList.add('was-validated');
                saveBtn.disabled = true;
                saveBtnNormal.classList.add('d-none');
                saveBtnLoading.classList.remove('d-none');
                saveBtnLoading.classList.add('d-inline-flex');
            });
        }

        /* ── Salary: strip leading zeros on blur ── */
        const salaryEl = document.getElementById('salary');
        if (salaryEl) {
            salaryEl.addEventListener('blur', function () {
                if (this.value !== '') {
                    this.value = parseInt(this.value, 10) || 0;
                }
            });
        }

    })();
    </script>
    @endpush

</x-app-layout>
