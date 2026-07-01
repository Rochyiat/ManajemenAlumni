<x-app-layout>
    <x-slot name="pageTitle">{{ $job->title }}</x-slot>

    <x-slot name="header">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-briefcase-fill me-2 text-primary"></i>Detail Lowongan
            </h5>
            <a href="{{ route('public-jobs.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    {{-- ═══════════════════════════
         JOB HEADER CARD
    ═══════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px; overflow:hidden;">
        <div style="height:5px; background: linear-gradient(90deg,#6366f1,#3b82f6);"></div>
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-sm-row align-items-start gap-4">

                {{-- Company logo --}}
                @if($job->company_logo)
                    <img src="{{ $job->company_logo_url }}"
                         alt="{{ $job->company_name }}"
                         class="rounded-3 border flex-shrink-0"
                         style="width:80px; height:80px; object-fit:cover;">
                @else
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 text-white fw-bold"
                         style="width:80px; height:80px; font-size:2rem;
                                background: linear-gradient(135deg,#6366f1,#3b82f6);">
                        {{ strtoupper(substr($job->company_name, 0, 1)) }}
                    </div>
                @endif

                {{-- Title / company / badges --}}
                <div class="flex-grow-1">
                    <h3 class="fw-bold mb-1">{{ $job->title }}</h3>
                    <p class="text-muted mb-3">
                        <i class="bi bi-building me-1"></i>{{ $job->company_name }}
                        @if($job->location)
                            <span class="mx-1">·</span>
                            <i class="bi bi-geo-alt me-1"></i>{{ $job->location }}
                        @endif
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        @php
                            $typeColor = match($job->employment_type) {
                                'full_time'  => 'primary',
                                'part_time'  => 'info',
                                'internship' => 'warning',
                                'contract'   => 'secondary',
                                'freelance'  => 'dark',
                                default      => 'secondary',
                            };
                            $modeColor = match($job->work_mode) {
                                'remote'  => 'success',
                                'hybrid'  => 'warning',
                                'on_site' => 'secondary',
                                default   => 'secondary',
                            };
                        @endphp
                        <span class="badge bg-{{ $typeColor }} bg-opacity-10 text-{{ $typeColor }} px-3 py-1" style="font-size:.8rem;">
                            <i class="bi bi-person-workspace me-1"></i>{{ $job->employment_type_label }}
                        </span>
                        <span class="badge bg-{{ $modeColor }} bg-opacity-10 text-{{ $modeColor }} px-3 py-1" style="font-size:.8rem;">
                            <i class="bi bi-geo me-1"></i>{{ $job->work_mode_label }}
                        </span>
                        @if($job->industry)
                            <span class="badge bg-light text-secondary border px-3 py-1" style="font-size:.8rem;">
                                <i class="bi bi-grid me-1"></i>{{ $job->industry }}
                            </span>
                        @endif
                        @if($job->is_expired)
                            <span class="badge bg-danger px-3 py-1" style="font-size:.8rem;">
                                <i class="bi bi-clock-history me-1"></i>Expired
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Apply button (desktop) --}}
                @if($job->application_url && !$job->is_expired)
                    <div class="flex-shrink-0 d-none d-sm-block">
                        <a href="{{ $job->application_url }}" target="_blank" rel="noopener"
                           class="btn btn-primary px-4">
                            <i class="bi bi-send me-1"></i>Lamar Sekarang
                        </a>
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- ═══════════════════════════
         MAIN CONTENT + SIDEBAR
    ═══════════════════════════ --}}
    <div class="row g-4">

        {{-- Left column: description, requirements, benefits --}}
        <div class="col-12 col-lg-8">

            {{-- Description --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-header bg-transparent border-bottom px-4 py-3 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-primary bg-opacity-10 text-primary"
                          style="width:32px; height:32px;">
                        <i class="bi bi-file-text"></i>
                    </span>
                    <h6 class="mb-0 fw-semibold">Deskripsi Pekerjaan</h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="small text-body" style="white-space:pre-line; line-height:1.7;">{{ $job->description }}</div>
                </div>
            </div>

            {{-- Requirements --}}
            @if($job->requirements)
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-header bg-transparent border-bottom px-4 py-3 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-warning bg-opacity-10 text-warning"
                          style="width:32px; height:32px;">
                        <i class="bi bi-check2-circle"></i>
                    </span>
                    <h6 class="mb-0 fw-semibold">Persyaratan</h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="small text-body" style="white-space:pre-line; line-height:1.7;">{{ $job->requirements }}</div>
                </div>
            </div>
            @endif

            {{-- Benefits --}}
            @if($job->benefits)
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-header bg-transparent border-bottom px-4 py-3 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-success bg-opacity-10 text-success"
                          style="width:32px; height:32px;">
                        <i class="bi bi-gift"></i>
                    </span>
                    <h6 class="mb-0 fw-semibold">Keuntungan & Benefit</h6>
                </div>
                <div class="card-body px-4 py-3">
                    <div class="small text-body" style="white-space:pre-line; line-height:1.7;">{{ $job->benefits }}</div>
                </div>
            </div>
            @endif

            {{-- Mobile apply button --}}
            @if($job->application_url && !$job->is_expired)
                <div class="d-sm-none mb-4">
                    <a href="{{ $job->application_url }}" target="_blank" rel="noopener"
                       class="btn btn-primary w-100">
                        <i class="bi bi-send me-1"></i>Lamar Sekarang
                    </a>
                </div>
            @endif

        </div>

        {{-- Right column: details + contact --}}
        <div class="col-12 col-lg-4">

            {{-- Job Details --}}
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-header bg-transparent border-bottom px-4 py-3 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-info bg-opacity-10 text-info"
                          style="width:32px; height:32px;">
                        <i class="bi bi-info-circle"></i>
                    </span>
                    <h6 class="mb-0 fw-semibold">Detail Pekerjaan</h6>
                </div>
                <div class="card-body px-4 py-3">
                    <dl class="row g-0 mb-0">

                        <dt class="col-6 text-muted small py-2 border-bottom">
                            <i class="bi bi-cash-coin me-1"></i>Gaji
                        </dt>
                        <dd class="col-6 small py-2 border-bottom fw-medium mb-0 text-success">
                            {{ $job->salary_range_display ?? 'Tidak dicantumkan' }}
                        </dd>

                        <dt class="col-6 text-muted small py-2 border-bottom">
                            <i class="bi bi-bar-chart me-1"></i>Level
                        </dt>
                        <dd class="col-6 small py-2 border-bottom fw-medium mb-0">
                            {{ $job->experience_level ?? 'Tidak dicantumkan' }}
                        </dd>

                        <dt class="col-6 text-muted small py-2 border-bottom">
                            <i class="bi bi-mortarboard me-1"></i>Pendidikan
                        </dt>
                        <dd class="col-6 small py-2 border-bottom fw-medium mb-0">
                            {{ $job->education_requirement ?? 'Tidak dicantumkan' }}
                        </dd>

                        <dt class="col-6 text-muted small py-2">
                            <i class="bi bi-calendar-event me-1"></i>Deadline
                        </dt>
                        <dd class="col-6 small py-2 fw-medium mb-0 {{ $job->is_expired ? 'text-danger' : '' }}">
                            @if($job->deadline)
                                {{ $job->deadline->format('d M Y') }}
                                @if($job->is_expired)
                                    <span class="badge bg-danger ms-1" style="font-size:.65rem;">Expired</span>
                                @endif
                            @else
                                Tidak ada batas
                            @endif
                        </dd>

                    </dl>
                </div>
            </div>

            {{-- Contact Information --}}
            @if($job->contact_email || $job->contact_phone || $job->application_url)
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-header bg-transparent border-bottom px-4 py-3 d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-success bg-opacity-10 text-success"
                          style="width:32px; height:32px;">
                        <i class="bi bi-envelope-fill"></i>
                    </span>
                    <h6 class="mb-0 fw-semibold">Informasi Kontak</h6>
                </div>
                <div class="card-body px-4 py-3">
                    <ul class="list-unstyled mb-0">
                        @if($job->contact_email)
                            <li class="d-flex align-items-center gap-2 py-2 border-bottom">
                                <i class="bi bi-envelope text-muted flex-shrink-0"></i>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:.72rem;">Email</p>
                                    <a href="mailto:{{ $job->contact_email }}" class="small fw-medium text-decoration-none">
                                        {{ $job->contact_email }}
                                    </a>
                                </div>
                            </li>
                        @endif
                        @if($job->contact_phone)
                            <li class="d-flex align-items-center gap-2 py-2 border-bottom">
                                <i class="bi bi-telephone text-muted flex-shrink-0"></i>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:.72rem;">Telepon</p>
                                    <a href="tel:{{ $job->contact_phone }}" class="small fw-medium text-decoration-none">
                                        {{ $job->contact_phone }}
                                    </a>
                                </div>
                            </li>
                        @endif
                        @if($job->application_url)
                            <li class="d-flex align-items-center gap-2 py-2">
                                <i class="bi bi-link-45deg text-muted flex-shrink-0"></i>
                                <div>
                                    <p class="text-muted mb-0" style="font-size:.72rem;">Lamar via</p>
                                    <a href="{{ $job->application_url }}" target="_blank" rel="noopener"
                                       class="small fw-medium text-primary text-decoration-none">
                                        <i class="bi bi-box-arrow-up-right me-1" style="font-size:.72rem;"></i>
                                        Buka Link Lamaran
                                    </a>
                                </div>
                            </li>
                        @endif
                    </ul>

                    @if($job->application_url && !$job->is_expired)
                        <a href="{{ $job->application_url }}" target="_blank" rel="noopener"
                           class="btn btn-primary btn-sm w-100 mt-3">
                            <i class="bi bi-send me-1"></i>Lamar Sekarang
                        </a>
                    @endif
                </div>
            </div>
            @endif

        </div>
    </div>

    {{-- ═══════════════════════════
         RELATED JOBS
    ═══════════════════════════ --}}
    @if($relatedJobs->isNotEmpty())
    <div class="mt-2">
        <h6 class="fw-semibold mb-3">
            <i class="bi bi-grid me-2 text-primary"></i>Lowongan Terkait
        </h6>
        <div class="row g-3">
            @foreach($relatedJobs as $related)
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('public-jobs.show', $related) }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100 related-card" style="border-radius:12px; transition: transform .2s, box-shadow .2s;">
                        <div class="card-body p-3 d-flex align-items-center gap-3">
                            @if($related->company_logo)
                                <img src="{{ $related->company_logo_url }}"
                                     alt="{{ $related->company_name }}"
                                     class="rounded-2 border flex-shrink-0"
                                     style="width:44px; height:44px; object-fit:cover;">
                            @else
                                <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0 text-white fw-bold"
                                     style="width:44px; height:44px; font-size:1.1rem;
                                            background: linear-gradient(135deg,#6366f1,#3b82f6);">
                                    {{ strtoupper(substr($related->company_name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="flex-grow-1 min-w-0">
                                <p class="fw-semibold text-dark small mb-0 text-truncate">{{ $related->title }}</p>
                                <p class="text-muted mb-0 text-truncate" style="font-size:.75rem;">
                                    {{ $related->company_name }}
                                    @if($related->location)· {{ $related->location }}@endif
                                </p>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @push('styles')
    <style>
        .related-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 .4rem 1rem rgba(0,0,0,.1) !important;
        }
    </style>
    @endpush

</x-app-layout>
