<x-app-layout>
    <x-slot name="pageTitle">Profil Saya</x-slot>

    <x-slot name="header">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-person-circle me-2 text-primary"></i>Profil Saya
        </h5>
    </x-slot>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" style="border-radius:10px; font-size:.85rem;" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" style="border-radius:10px; font-size:.85rem;" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ═══════════════════════════════════════════════════
         PROFILE HEADER CARD
    ═══════════════════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px; overflow:hidden;">

        {{-- Decorative top bar --}}
        <div style="height:6px; background: linear-gradient(90deg, #6366f1 0%, #3b82f6 100%);"></div>

        <div class="card-body p-4">
            <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-start gap-4">

                {{-- Avatar --}}
                <div class="position-relative flex-shrink-0">
                    @if($alumni->profile_photo)
                        <img src="{{ $alumni->profile_photo_url }}"
                             alt="{{ $alumni->full_name }}"
                             class="rounded-circle border border-3 border-white shadow"
                             style="width:96px; height:96px; object-fit:cover;">
                    @else
                        <div class="rounded-circle d-flex align-items-center justify-content-center border border-3 border-white shadow"
                             style="width:96px; height:96px; background: linear-gradient(135deg,#6366f1,#3b82f6); flex-shrink:0;">
                            <span class="text-white fw-bold" style="font-size:2rem;">
                                {{ strtoupper(substr($alumni->full_name, 0, 1)) }}
                            </span>
                        </div>
                    @endif

                    {{-- Camera button --}}
                    <button type="button"
                            class="btn btn-dark btn-sm position-absolute bottom-0 end-0 rounded-circle p-0 d-flex align-items-center justify-content-center shadow-sm"
                            style="width:28px; height:28px;"
                            data-bs-toggle="modal" data-bs-target="#photoModal"
                            title="Ubah Foto Profil"
                            aria-label="Ubah foto profil">
                        <i class="bi bi-camera-fill" style="font-size:.75rem;"></i>
                    </button>
                </div>

                {{-- Name / dept / status --}}
                <div class="flex-grow-1 text-center text-sm-start">
                    <h4 class="fw-bold mb-1">{{ $alumni->full_name }}</h4>

                    <p class="text-muted mb-2" style="font-size:.88rem;">
                        @if($alumni->department)
                            <i class="bi bi-building me-1"></i>{{ $alumni->department->name }}
                        @endif
                        @if($alumni->graduationYear)
                            <span class="mx-1">·</span>
                            <i class="bi bi-calendar-check me-1"></i>{{ $alumni->graduationYear->year }}
                        @endif
                        @if($alumni->schoolClass)
                            <span class="mx-1">·</span>
                            <i class="bi bi-diagram-3 me-1"></i>{{ $alumni->schoolClass->name }}
                        @endif
                    </p>

                    {{-- Employment status badge --}}
                    @if($alumni->employment_status)
                        @php
                            $statusMap = [
                                'bekerja'       => ['bg-success',  'bi-briefcase-fill',    'Bekerja'],
                                'kuliah'        => ['bg-primary',  'bi-mortarboard-fill',  'Kuliah'],
                                'wirausaha'     => ['bg-warning',  'bi-shop',              'Wirausaha'],
                                'belum_bekerja' => ['bg-secondary','bi-hourglass-split',   'Belum Bekerja'],
                            ];
                            [$badgeClass, $icon, $label] = $statusMap[$alumni->employment_status]
                                ?? ['bg-secondary', 'bi-question-circle', ucfirst($alumni->employment_status)];
                        @endphp
                        <span class="badge {{ $badgeClass }} px-3 py-1" style="font-size:.78rem;">
                            <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                        </span>
                    @endif
                </div>

                {{-- Edit button --}}
                <div class="flex-shrink-0">
                    <a href="{{ route('alumni-profile.edit') }}" class="btn btn-primary px-4">
                        <i class="bi bi-pencil-square me-1"></i>Edit Profil
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════
         UPLOAD PHOTO MODAL
    ═══════════════════════════════════════════════════ --}}
    <div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:12px; border:none;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="photoModalLabel">
                        <i class="bi bi-camera me-2 text-primary"></i>Upload Foto Profil
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-2">
                    <form action="{{ route('alumni-profile.upload-photo') }}"
                          method="POST" enctype="multipart/form-data" id="photoUploadForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-medium small">Pilih Foto</label>
                            <input type="file" name="photo" class="form-control"
                                   accept="image/jpg,image/jpeg,image/png,image/webp" required>
                            @error('photo')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Maks. 2 MB. Format: jpg, jpeg, png, webp.</div>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-cloud-upload me-1"></i>Upload
                            </button>
                        </div>
                    </form>

                    @if($alumni->profile_photo)
                        <hr class="my-3">
                        <form action="{{ route('alumni-profile.remove-photo') }}" method="POST"
                              onsubmit="return confirm('Hapus foto profil?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-trash me-1"></i>Hapus Foto
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>


    {{-- ═══════════════════════════════════════════════════
         INFO CARDS ROW
    ═══════════════════════════════════════════════════ --}}
    <div class="row g-4 mb-4">

        {{-- ── Personal Information ── --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-header bg-transparent border-bottom px-4 py-3 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-primary bg-opacity-10 text-primary"
                          style="width:32px; height:32px;">
                        <i class="bi bi-person-lines-fill"></i>
                    </span>
                    <h6 class="mb-0 fw-semibold">Informasi Pribadi</h6>
                </div>
                <div class="card-body px-4 py-3">
                    <dl class="row g-0 mb-0">

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-hash me-1"></i>NIS
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            {{ $alumni->nis ?: '-' }}
                        </dd>

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-hash me-1"></i>NISN
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            {{ $alumni->nisn ?: '-' }}
                        </dd>

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-gender-ambiguous me-1"></i>Jenis Kelamin
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            @if($alumni->gender === 'laki-laki')
                                <i class="bi bi-gender-male text-primary me-1"></i>Laki-laki
                            @elseif($alumni->gender === 'perempuan')
                                <i class="bi bi-gender-female text-danger me-1"></i>Perempuan
                            @else
                                -
                            @endif
                        </dd>

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-cake2 me-1"></i>Tempat / Tgl Lahir
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            {{ $alumni->birth_place ? $alumni->birth_place . ', ' : '' }}{{ $alumni->birth_date?->format('d M Y') ?: '-' }}
                        </dd>

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-telephone me-1"></i>Telepon
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            {{ $alumni->phone ?: '-' }}
                        </dd>

                        <dt class="col-5 text-muted small py-2">
                            <i class="bi bi-geo-alt me-1"></i>Alamat
                        </dt>
                        <dd class="col-7 small py-2 fw-medium mb-0">
                            {{ $alumni->address ?: '-' }}
                        </dd>

                    </dl>

                    @if($alumni->bio)
                        <hr class="my-3">
                        <p class="small text-muted mb-1"><i class="bi bi-chat-quote me-1"></i>Bio</p>
                        <p class="small mb-0">{{ $alumni->bio }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Employment ── --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-header bg-transparent border-bottom px-4 py-3 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-success bg-opacity-10 text-success"
                          style="width:32px; height:32px;">
                        <i class="bi bi-briefcase-fill"></i>
                    </span>
                    <h6 class="mb-0 fw-semibold">Pekerjaan</h6>
                </div>
                <div class="card-body px-4 py-3">
                    <dl class="row g-0 mb-0">

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-activity me-1"></i>Status
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            @if($alumni->employment_status)
                                @php
                                    $statusMap = [
                                        'bekerja'       => ['success', 'Bekerja'],
                                        'kuliah'        => ['primary', 'Kuliah'],
                                        'wirausaha'     => ['warning', 'Wirausaha'],
                                        'belum_bekerja' => ['secondary', 'Belum Bekerja'],
                                    ];
                                    [$sc, $sl] = $statusMap[$alumni->employment_status] ?? ['secondary', ucfirst($alumni->employment_status)];
                                @endphp
                                <span class="badge bg-{{ $sc }} bg-opacity-10 text-{{ $sc }}">{{ $sl }}</span>
                            @else
                                -
                            @endif
                        </dd>

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-building me-1"></i>Perusahaan
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            {{ $alumni->company_name ?: '-' }}
                        </dd>

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-person-badge me-1"></i>Jabatan
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            {{ $alumni->job_position ?: '-' }}
                        </dd>

                        <dt class="col-5 text-muted small py-2">
                            <i class="bi bi-cash-coin me-1"></i>Gaji
                        </dt>
                        <dd class="col-7 small py-2 fw-medium mb-0">
                            {{ $alumni->salary ? 'Rp ' . number_format($alumni->salary, 0, ',', '.') : '-' }}
                        </dd>

                    </dl>
                </div>
            </div>
        </div>

        {{-- ── Education ── --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-header bg-transparent border-bottom px-4 py-3 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-warning bg-opacity-10 text-warning"
                          style="width:32px; height:32px;">
                        <i class="bi bi-mortarboard-fill"></i>
                    </span>
                    <h6 class="mb-0 fw-semibold">Pendidikan</h6>
                </div>
                <div class="card-body px-4 py-3">
                    <dl class="row g-0 mb-0">

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-diagram-3 me-1"></i>Jurusan
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            {{ $alumni->department?->name ?: '-' }}
                        </dd>

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-calendar-check me-1"></i>Tahun Lulus
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            {{ $alumni->graduationYear?->year ?: '-' }}
                        </dd>

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-diagram-3 me-1"></i>Kelas
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            {{ $alumni->schoolClass?->name ?: '-' }}
                        </dd>

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-award me-1"></i>Jenjang Lanjut
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            {{ $alumni->education_level ? strtoupper($alumni->education_level) : '-' }}
                        </dd>

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-bank me-1"></i>Perguruan Tinggi
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            {{ $alumni->current_university ?: '-' }}
                        </dd>

                        <dt class="col-5 text-muted small py-2">
                            <i class="bi bi-book me-1"></i>Program Studi
                        </dt>
                        <dd class="col-7 small py-2 fw-medium mb-0">
                            {{ $alumni->major ?: '-' }}
                        </dd>

                    </dl>
                </div>
            </div>
        </div>

        {{-- ── Contact & Social ── --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-header bg-transparent border-bottom px-4 py-3 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-info bg-opacity-10 text-info"
                          style="width:32px; height:32px;">
                        <i class="bi bi-share-fill"></i>
                    </span>
                    <h6 class="mb-0 fw-semibold">Kontak & Sosial Media</h6>
                </div>
                <div class="card-body px-4 py-3">
                    <dl class="row g-0 mb-0">

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-envelope me-1"></i>Email
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            @if($alumni->email)
                                <a href="mailto:{{ $alumni->email }}" class="text-decoration-none">{{ $alumni->email }}</a>
                            @else
                                -
                            @endif
                        </dd>

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-telephone me-1"></i>Telepon
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            {{ $alumni->phone ?: '-' }}
                        </dd>

                        <dt class="col-5 text-muted small py-2 border-bottom">
                            <i class="bi bi-linkedin me-1"></i>LinkedIn
                        </dt>
                        <dd class="col-7 small py-2 border-bottom fw-medium mb-0">
                            @if($alumni->linkedin)
                                <a href="{{ $alumni->linkedin }}" target="_blank" rel="noopener"
                                   class="text-decoration-none text-primary">
                                    <i class="bi bi-box-arrow-up-right me-1" style="font-size:.7rem;"></i>Buka Profil
                                </a>
                            @else
                                -
                            @endif
                        </dd>

                        <dt class="col-5 text-muted small py-2">
                            <i class="bi bi-instagram me-1"></i>Instagram
                        </dt>
                        <dd class="col-7 small py-2 fw-medium mb-0">
                            @if($alumni->instagram)
                                <a href="https://instagram.com/{{ ltrim($alumni->instagram, '@') }}"
                                   target="_blank" rel="noopener"
                                   class="text-decoration-none text-danger">
                                    <i class="bi bi-box-arrow-up-right me-1" style="font-size:.7rem;"></i>@{{ ltrim($alumni->instagram, '@') }}
                                </a>
                            @else
                                -
                            @endif
                        </dd>

                    </dl>
                </div>
            </div>
        </div>

    </div>{{-- end row g-4 --}}


    {{-- ═══════════════════════════════════════════════════
         SUPPORTING DOCUMENTS
    ═══════════════════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-2" style="border-radius:12px;">
        <div class="card-header bg-transparent border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-danger bg-opacity-10 text-danger"
                      style="width:32px; height:32px;">
                    <i class="bi bi-folder2-open"></i>
                </span>
                <h6 class="mb-0 fw-semibold">Dokumen Pendukung</h6>
                @if($alumni->documents->isNotEmpty())
                    <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $alumni->documents->count() }}</span>
                @endif
            </div>
            <button type="button" class="btn btn-primary btn-sm"
                    data-bs-toggle="modal" data-bs-target="#docModal">
                <i class="bi bi-cloud-upload me-1"></i>Upload Dokumen
            </button>
        </div>

        <div class="card-body px-4 py-3">
            @if($alumni->documents->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-folder2 text-muted d-block mb-2" style="font-size:3rem; opacity:.35;"></i>
                    <p class="text-muted mb-2 small">Belum ada dokumen yang diunggah.</p>
                    <button type="button" class="btn btn-outline-primary btn-sm"
                            data-bs-toggle="modal" data-bs-target="#docModal">
                        <i class="bi bi-plus-lg me-1"></i>Upload Sekarang
                    </button>
                </div>
            @else
                <div class="row g-3">
                    @foreach($alumni->documents as $doc)
                        <div class="col-12 col-sm-6 col-lg-4">
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 border bg-light h-100">
                                {{-- File icon --}}
                                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-primary bg-opacity-10 text-primary flex-shrink-0"
                                      style="width:40px; height:40px; font-size:1.1rem;">
                                    @php
                                        $ext = pathinfo($doc->file_path ?? '', PATHINFO_EXTENSION);
                                        $iconClass = match(strtolower($ext)) {
                                            'pdf'         => 'bi-file-earmark-pdf text-danger',
                                            'doc','docx'  => 'bi-file-earmark-word text-primary',
                                            'jpg','jpeg','png','webp' => 'bi-file-earmark-image text-success',
                                            default       => 'bi-file-earmark text-secondary',
                                        };
                                    @endphp
                                    <i class="bi {{ $iconClass }}"></i>
                                </span>

                                {{-- Doc name --}}
                                <div class="flex-grow-1 min-w-0">
                                    <p class="mb-0 fw-medium small text-truncate" title="{{ $doc->document_name }}">
                                        {{ $doc->document_name }}
                                    </p>
                                    <p class="mb-0 text-muted" style="font-size:.72rem;">
                                        {{ strtoupper($ext) ?: 'FILE' }}
                                    </p>
                                </div>

                                {{-- Actions --}}
                                <div class="d-flex gap-1 flex-shrink-0">
                                    <a href="{{ $doc->file_url }}" target="_blank"
                                       class="btn btn-sm btn-outline-primary p-1 lh-1"
                                       title="Lihat" aria-label="Lihat dokumen {{ $doc->document_name }}"
                                       style="width:28px; height:28px;">
                                        <i class="bi bi-eye" style="font-size:.8rem;"></i>
                                    </a>
                                    <form action="{{ route('alumni-profile.delete-document', $doc->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus dokumen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger p-1 lh-1"
                                                title="Hapus" aria-label="Hapus dokumen {{ $doc->document_name }}"
                                                style="width:28px; height:28px;">
                                            <i class="bi bi-trash" style="font-size:.8rem;"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════
         UPLOAD DOCUMENT MODAL
    ═══════════════════════════════════════════════════ --}}
    <div class="modal fade" id="docModal" tabindex="-1" aria-labelledby="docModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:12px; border:none;">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="docModalLabel">
                        <i class="bi bi-cloud-upload me-2 text-primary"></i>Upload Dokumen
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-2">
                    <form action="{{ route('alumni-profile.upload-document') }}"
                          method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="document_name" class="form-label fw-medium small">
                                Nama Dokumen <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="document_name"
                                   name="document_name"
                                   class="form-control @error('document_name') is-invalid @enderror"
                                   placeholder="Contoh: CV, Sertifikat, Portofolio"
                                   required
                                   value="{{ old('document_name') }}">
                            @error('document_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="doc_file" class="form-label fw-medium small">
                                File <span class="text-danger">*</span>
                            </label>
                            <input type="file"
                                   id="doc_file"
                                   name="file"
                                   class="form-control @error('file') is-invalid @enderror"
                                   required>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Maks. 5 MB. Format: pdf, jpg, png, doc, docx.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-cloud-upload me-1"></i>Upload
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
