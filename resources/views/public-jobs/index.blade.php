<x-app-layout>
    <x-slot name="pageTitle">Portal Karir</x-slot>

    <x-slot name="header">
        <h5 class="mb-0 fw-semibold">
            <i class="bi bi-briefcase-fill me-2 text-primary"></i>Portal Karir
        </h5>
    </x-slot>

    {{-- ═══════════════════════════
         FILTER CARD
    ═══════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('public-jobs.index') }}">
                <div class="row g-3 align-items-end">

                    {{-- Search --}}
                    <div class="col-12 col-md-6 col-lg-4">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-search me-1"></i>Cari Lowongan
                        </label>
                        <input type="text" name="search"
                               class="form-control form-control-sm"
                               placeholder="Posisi, perusahaan, industri, lokasi…"
                               value="{{ request('search') }}">
                    </div>

                    {{-- Employment Type --}}
                    <div class="col-6 col-md-3 col-lg-2">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-person-workspace me-1"></i>Tipe
                        </label>
                        <select name="employment_type" class="form-select form-select-sm">
                            <option value="">Semua Tipe</option>
                            <option value="full_time"  {{ request('employment_type') === 'full_time'  ? 'selected' : '' }}>Full Time</option>
                            <option value="part_time"  {{ request('employment_type') === 'part_time'  ? 'selected' : '' }}>Part Time</option>
                            <option value="internship" {{ request('employment_type') === 'internship' ? 'selected' : '' }}>Internship</option>
                            <option value="contract"   {{ request('employment_type') === 'contract'   ? 'selected' : '' }}>Contract</option>
                            <option value="freelance"  {{ request('employment_type') === 'freelance'  ? 'selected' : '' }}>Freelance</option>
                        </select>
                    </div>

                    {{-- Work Mode --}}
                    <div class="col-6 col-md-3 col-lg-2">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-geo me-1"></i>Mode Kerja
                        </label>
                        <select name="work_mode" class="form-select form-select-sm">
                            <option value="">Semua Mode</option>
                            <option value="on_site" {{ request('work_mode') === 'on_site' ? 'selected' : '' }}>On Site</option>
                            <option value="hybrid"  {{ request('work_mode') === 'hybrid'  ? 'selected' : '' }}>Hybrid</option>
                            <option value="remote"  {{ request('work_mode') === 'remote'  ? 'selected' : '' }}>Remote</option>
                        </select>
                    </div>

                    {{-- Industry --}}
                    <div class="col-6 col-md-4 col-lg-2">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-building me-1"></i>Industri
                        </label>
                        <select name="industry" class="form-select form-select-sm">
                            <option value="">Semua Industri</option>
                            @foreach($industries as $industry)
                                <option value="{{ $industry }}" {{ request('industry') === $industry ? 'selected' : '' }}>
                                    {{ $industry }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Company --}}
                    <div class="col-6 col-md-4 col-lg-2">
                        <label class="form-label small fw-medium mb-1">
                            <i class="bi bi-shop me-1"></i>Perusahaan
                        </label>
                        <select name="company_name" class="form-select form-select-sm">
                            <option value="">Semua Perusahaan</option>
                            @foreach($companies as $company)
                                <option value="{{ $company }}" {{ request('company_name') === $company ? 'selected' : '' }}>
                                    {{ $company }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Buttons --}}
                    <div class="col-12 col-md-4 col-lg-auto d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm px-4">
                            <i class="bi bi-funnel me-1"></i>Filter
                        </button>
                        @if(request()->hasAny(['search','employment_type','work_mode','industry','company_name']))
                            <a href="{{ route('public-jobs.index') }}" class="btn btn-outline-secondary btn-sm px-3">
                                <i class="bi bi-x-lg me-1"></i>Reset
                            </a>
                        @endif
                    </div>

                </div>{{-- row --}}

                {{-- Active filter pills --}}
                @php
                    $activeFilters = array_filter([
                        'search'          => request('search'),
                        'employment_type' => request('employment_type'),
                        'work_mode'       => request('work_mode'),
                        'industry'        => request('industry'),
                        'company_name'    => request('company_name'),
                    ]);
                @endphp
                @if(count($activeFilters))
                    <div class="mt-3 d-flex flex-wrap gap-2 align-items-center">
                        <span class="text-muted small me-1">Filter aktif:</span>
                        @foreach($activeFilters as $key => $val)
                            @php
                                $labels = ['search'=>'Cari','employment_type'=>'Tipe','work_mode'=>'Mode','industry'=>'Industri','company_name'=>'Perusahaan'];
                                $params = request()->except($key);
                            @endphp
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-normal px-2 py-1" style="font-size:.78rem;">
                                {{ $labels[$key] ?? $key }}: {{ $val }}
                                <a href="{{ route('public-jobs.index', $params) }}" class="text-primary ms-1 text-decoration-none" aria-label="Hapus filter {{ $key }}">
                                    <i class="bi bi-x-circle-fill" style="font-size:.75rem;"></i>
                                </a>
                            </span>
                        @endforeach
                    </div>
                @endif

            </form>
        </div>
    </div>

    {{-- ═══════════════════════════
         RESULTS HEADER
    ═══════════════════════════ --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <p class="mb-0 text-muted small">
            @if($jobs->total() > 0)
                Menampilkan <strong>{{ $jobs->firstItem() }}–{{ $jobs->lastItem() }}</strong>
                dari <strong>{{ $jobs->total() }}</strong> lowongan
            @else
                Tidak ada lowongan ditemukan
            @endif
        </p>
    </div>

    {{-- ═══════════════════════════
         EMPTY STATE
    ═══════════════════════════ --}}
    @if($jobs->isEmpty())
        <div class="card border-0 shadow-sm text-center py-5" style="border-radius:12px;">
            <div class="card-body py-5">
                <i class="bi bi-briefcase text-muted d-block mb-3" style="font-size:3.5rem; opacity:.3;"></i>
                <h5 class="fw-semibold mb-1">Belum Ada Lowongan</h5>
                <p class="text-muted small mb-3">
                    @if(request()->hasAny(['search','employment_type','work_mode','industry','company_name']))
                        Tidak ada lowongan yang cocok dengan filter Anda.
                    @else
                        Belum ada lowongan pekerjaan yang tersedia saat ini.
                    @endif
                </p>
                @if(request()->hasAny(['search','employment_type','work_mode','industry','company_name']))
                    <a href="{{ route('public-jobs.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Hapus Semua Filter
                    </a>
                @endif
            </div>
        </div>

    {{-- ═══════════════════════════
         JOB CARDS GRID
    ═══════════════════════════ --}}
    @else
        <div class="row g-4">
            @foreach($jobs as $job)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100 job-card" style="border-radius:12px; transition: transform .2s, box-shadow .2s;">

                    <div class="card-body p-4 d-flex flex-column">

                        {{-- Company logo + title --}}
                        <div class="d-flex align-items-start gap-3 mb-3">
                            {{-- Logo --}}
                            @if($job->company_logo)
                                <img src="{{ $job->company_logo_url }}"
                                     alt="{{ $job->company_name }}"
                                     class="rounded-2 border flex-shrink-0"
                                     style="width:52px; height:52px; object-fit:cover;">
                            @else
                                <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0 fw-bold text-white"
                                     style="width:52px; height:52px; font-size:1.3rem;
                                            background: linear-gradient(135deg,#6366f1,#3b82f6);">
                                    {{ strtoupper(substr($job->company_name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="flex-grow-1 min-w-0">
                                <h6 class="fw-bold mb-1 text-truncate" title="{{ $job->title }}">
                                    {{ $job->title }}
                                </h6>
                                <p class="text-muted small mb-0 text-truncate">
                                    <i class="bi bi-building me-1"></i>{{ $job->company_name }}
                                </p>
                            </div>

                            {{-- Expired badge top-right --}}
                            @if($job->is_expired)
                                <span class="badge bg-danger bg-opacity-10 text-danger flex-shrink-0" style="font-size:.7rem;">
                                    Expired
                                </span>
                            @endif
                        </div>

                        {{-- Location --}}
                        @if($job->location)
                            <p class="text-muted small mb-2">
                                <i class="bi bi-geo-alt me-1"></i>{{ $job->location }}
                            </p>
                        @endif

                        {{-- Type / Mode badges --}}
                        <div class="d-flex flex-wrap gap-1 mb-3">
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
                            <span class="badge bg-{{ $typeColor }} bg-opacity-10 text-{{ $typeColor }}" style="font-size:.75rem;">
                                {{ $job->employment_type_label }}
                            </span>
                            <span class="badge bg-{{ $modeColor }} bg-opacity-10 text-{{ $modeColor }}" style="font-size:.75rem;">
                                {{ $job->work_mode_label }}
                            </span>
                            @if($job->industry)
                                <span class="badge bg-light text-secondary border" style="font-size:.72rem;">
                                    {{ $job->industry }}
                                </span>
                            @endif
                        </div>

                        {{-- Salary + deadline (spacer to bottom) --}}
                        <div class="mt-auto">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                @if($job->salary_range_display)
                                    <span class="small fw-semibold text-success">
                                        <i class="bi bi-cash-coin me-1"></i>{{ $job->salary_range_display }}
                                    </span>
                                @else
                                    <span class="small text-muted">
                                        <i class="bi bi-cash-coin me-1"></i>Gaji tidak dicantumkan
                                    </span>
                                @endif

                                @if($job->deadline)
                                    <span class="small {{ $job->is_expired ? 'text-danger fw-semibold' : 'text-muted' }}">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ $job->deadline->format('d M Y') }}
                                    </span>
                                @endif
                            </div>

                            <a href="{{ route('public-jobs.show', $job) }}"
                               class="btn btn-outline-primary btn-sm w-100">
                                <i class="bi bi-eye me-1"></i>Lihat Detail
                            </a>
                        </div>

                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($jobs->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $jobs->withQueryString()->links() }}
            </div>
        @endif
    @endif

    @push('styles')
    <style>
        .job-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.12) !important;
        }
    </style>
    @endpush

</x-app-layout>
