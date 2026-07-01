<x-app-layout>
    <x-slot name="pageTitle">My Reports</x-slot>

    <div class="py-4">

        {{-- Page header --}}
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Laporan Saya
                </h5>
                <p class="text-muted small mb-0 mt-1">Export data pribadi Anda — hanya data milik Anda sendiri</p>
            </div>
            <span class="badge bg-light text-dark border">Alumni</span>
        </div>

        {{-- Profile Banner --}}
        @if($alumni)
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3">
                        @if($alumni->profile_photo_url)
                            <img src="{{ $alumni->profile_photo_url }}"
                                 alt="{{ $alumni->full_name }}"
                                 class="rounded-circle border"
                                 style="width:56px; height:56px; object-fit:cover;">
                        @else
                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                                 style="width:56px; height:56px; font-size:1.2rem;">
                                {{ substr($alumni->full_name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <p class="fw-semibold text-dark mb-0">{{ $alumni->full_name }}</p>
                            <p class="small text-muted mb-0">
                                {{ $alumni->department?->name ?? '-' }}
                                @if($alumni->graduationYear)
                                    &middot; Angkatan {{ $alumni->graduationYear->year }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-exclamation-triangle text-warning fs-4 flex-shrink-0"></i>
                        <div>
                            <p class="fw-semibold text-dark mb-1 small">Profil alumni belum lengkap</p>
                            <p class="small text-muted mb-2">Silakan lengkapi profil Anda terlebih dahulu agar dapat mengakses laporan.</p>
                            <a href="{{ route('alumni-profile.edit') }}"
                               class="btn btn-warning btn-sm d-inline-flex align-items-center gap-1">
                                <i class="bi bi-pencil"></i> Lengkapi Profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Mini Stats --}}
        <div class="row g-3 mb-4">
            <div class="col-4">
                <div class="card border-0 shadow-sm text-center" style="border-radius:12px;">
                    <div class="card-body py-3">
                        <div class="fw-bold fs-4 {{ ($stats['has_tracer'] ?? false) ? 'text-success' : 'text-secondary' }}">
                            {{ ($stats['has_tracer'] ?? false) ? '✓' : '—' }}
                        </div>
                        <span class="small text-muted">Tracer Study</span>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card border-0 shadow-sm text-center" style="border-radius:12px;">
                    <div class="card-body py-3">
                        <div class="fw-bold fs-4 text-primary">{{ $stats['achievement_count'] ?? 0 }}</div>
                        <span class="small text-muted">Prestasi</span>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card border-0 shadow-sm text-center" style="border-radius:12px;">
                    <div class="card-body py-3">
                        <div class="fw-bold fs-4 text-purple" style="color:#6f42c1;">{{ $stats['legalization_count'] ?? 0 }}</div>
                        <span class="small text-muted">Legalisir</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Export Cards --}}
        <div>
            <h6 class="small fw-semibold text-muted text-uppercase mb-3">
                <i class="bi bi-download me-1"></i>Export Data Pribadi
            </h6>
            <div class="row g-3">

                {{-- Profile --}}
                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <i class="bi bi-person-badge fs-1 text-primary"></i>
                                <div>
                                    <h6 class="fw-semibold mb-0 small">Profil Saya</h6>
                                    <span class="small text-muted">Data pribadi dan informasi alumni</span>
                                </div>
                            </div>
                            <p class="small text-muted mb-3">Download profil lengkap Anda dalam format CSV yang dapat dibuka di Excel.</p>
                            <div class="mt-auto">
                                @if($alumni)
                                    <a href="{{ url('/my-export/profile') }}"
                                       class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-download"></i> Download CSV
                                    </a>
                                @else
                                    <span class="small text-muted fst-italic">Lengkapi profil terlebih dahulu</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tracer Study --}}
                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <i class="bi bi-journal-text fs-1 text-success"></i>
                                <div>
                                    <h6 class="fw-semibold mb-0 small">Tracer Study Saya</h6>
                                    <span class="small text-muted">Status karir dan pendidikan</span>
                                </div>
                            </div>
                            @if($stats['has_tracer'] ?? false)
                                <p class="small text-muted mb-3">Download data tracer study terbaru Anda dalam format CSV.</p>
                                <div class="mt-auto">
                                    <a href="{{ url('/my-export/tracer') }}"
                                       class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-download"></i> Download CSV
                                    </a>
                                </div>
                            @else
                                <p class="small text-muted mb-3">Anda belum mengisi tracer study. Isi sekarang agar data Anda tercatat.</p>
                                <div class="mt-auto">
                                    <a href="{{ route('tracer-study.create') }}"
                                       class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-pencil"></i> Isi Tracer Study
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Achievements --}}
                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <i class="bi bi-trophy fs-1 text-warning"></i>
                                <div>
                                    <h6 class="fw-semibold mb-0 small">Prestasi Saya</h6>
                                    <span class="small text-muted">{{ $stats['achievement_count'] ?? 0 }} prestasi tercatat</span>
                                </div>
                            </div>
                            @if(($stats['achievement_count'] ?? 0) > 0)
                                <p class="small text-muted mb-3">Download daftar {{ $stats['achievement_count'] }} prestasi Anda dalam format CSV.</p>
                                <div class="mt-auto">
                                    <a href="{{ url('/my-export/achievements') }}"
                                       class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-download"></i> Download CSV
                                    </a>
                                </div>
                            @else
                                <p class="small text-muted mb-3">Anda belum memiliki prestasi yang tercatat.</p>
                                <div class="mt-auto">
                                    <a href="{{ route('my-achievements.create') }}"
                                       class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-plus-lg"></i> Tambah Prestasi
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Legalization --}}
                <div class="col-sm-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <i class="bi bi-file-text fs-1 text-purple" style="color:#6f42c1;"></i>
                                <div>
                                    <h6 class="fw-semibold mb-0 small">Riwayat Legalisir</h6>
                                    <span class="small text-muted">{{ $stats['legalization_count'] ?? 0 }} permintaan</span>
                                </div>
                            </div>
                            @if(($stats['legalization_count'] ?? 0) > 0)
                                <p class="small text-muted mb-3">Download riwayat {{ $stats['legalization_count'] }} permintaan legalisir Anda dalam format CSV.</p>
                                <div class="mt-auto">
                                    <a href="{{ url('/my-export/legalization') }}"
                                       class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-download"></i> Download CSV
                                    </a>
                                </div>
                            @else
                                <p class="small text-muted mb-3">Anda belum memiliki permintaan legalisir.</p>
                                <div class="mt-auto">
                                    <a href="{{ route('my-legalizations.create') }}"
                                       class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-plus-lg"></i> Ajukan Legalisir
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Privacy Note --}}
        <div class="d-flex align-items-start gap-3 mt-4 p-3 bg-light rounded-3 border">
            <i class="bi bi-shield-lock text-secondary flex-shrink-0" style="font-size:1.2rem;"></i>
            <p class="small text-muted mb-0">
                Data yang ditampilkan adalah milik Anda sendiri. Sistem tidak mengizinkan akses ke data alumni lain.
            </p>
        </div>

    </div>
</x-app-layout>