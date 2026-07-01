<x-app-layout>
    <x-slot name="pageTitle">My Statistics</x-slot>

    <div class="py-4">

        {{-- Page header --}}
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-graph-up me-2 text-primary"></i>My Statistics
                </h5>
                <p class="text-muted small mb-0 mt-1">Your personal activity summary across the alumni system.</p>
            </div>
        </div>

        {{-- Stat cards --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <x-stats.stat-card title="Tracer Study"
                                   :value="$stats['tracer_status'] ? 'Completed' : 'Not Filled'"
                                   icon="📋"
                                   :color="$stats['tracer_status'] ? 'success' : 'warning'" />
            </div>
            <div class="col-6 col-md-3">
                <x-stats.stat-card title="My Achievements"
                                   :value="$stats['achievement_count']"
                                   icon="🏆"
                                   color="primary" />
            </div>
            <div class="col-6 col-md-3">
                <x-stats.stat-card title="Legalization Requests"
                                   :value="$stats['legalization_count']"
                                   icon="📄"
                                   color="purple" />
            </div>
            <div class="col-6 col-md-3">
                <x-stats.stat-card title="Completed Legalizations"
                                   :value="$stats['legalization_completed']"
                                   icon="✅"
                                   color="success" />
            </div>
        </div>

        {{-- Tracer Study section --}}
        @if($stats['tracer_status'])
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h6 class="fw-semibold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-journal-text text-primary"></i> Tracer Study Summary
                    </h6>
                    <div class="row g-3">
                        <div class="col-sm-6 col-md-3">
                            <span class="small text-muted d-block">Status</span>
                            <span class="fw-semibold text-dark">{{ ucfirst($stats['tracer_status']->status) }}</span>
                        </div>
                        @if($stats['tracer_status']->company_name)
                            <div class="col-sm-6 col-md-3">
                                <span class="small text-muted d-block">Company</span>
                                <span class="fw-semibold text-dark">{{ $stats['tracer_status']->company_name }}</span>
                            </div>
                        @endif
                        @if($stats['tracer_status']->job_position)
                            <div class="col-sm-6 col-md-3">
                                <span class="small text-muted d-block">Position</span>
                                <span class="fw-semibold text-dark">{{ $stats['tracer_status']->job_position }}</span>
                            </div>
                        @endif
                        @if($stats['tracer_status']->college_name)
                            <div class="col-sm-6 col-md-3">
                                <span class="small text-muted d-block">University</span>
                                <span class="fw-semibold text-dark">{{ $stats['tracer_status']->college_name }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('tracer-study.index') }}"
                           class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                            View Full Tracer Study <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body p-4 text-center py-5">
                    <i class="bi bi-journal-text text-muted d-block mb-3" style="font-size:3rem; opacity:.25;"></i>
                    <h6 class="fw-semibold mb-1">Tracer Study Not Yet Filled</h6>
                    <p class="text-muted small mb-3">Please complete your tracer study to help us track alumni career paths.</p>
                    <a href="{{ route('tracer-study.index') }}"
                       class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-pencil"></i> Fill Tracer Study
                    </a>
                </div>
            </div>
        @endif

        {{-- Quick Links --}}
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-link-45deg text-primary"></i> Quick Links
                </h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="{{ route('my-achievements.index') }}"
                           class="text-decoration-none d-block p-3 border rounded-3 h-100"
                           style="transition:box-shadow .15s;"
                           onmouseover="this.style.boxShadow='0 .25rem .75rem rgba(0,0,0,.08)'"
                           onmouseout="this.style.boxShadow=''">
                            <span class="d-block fw-semibold text-dark small">My Achievements</span>
                            <span class="d-block text-muted small mt-1">View and manage your achievements</span>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('my-legalizations.index') }}"
                           class="text-decoration-none d-block p-3 border rounded-3 h-100"
                           style="transition:box-shadow .15s;"
                           onmouseover="this.style.boxShadow='0 .25rem .75rem rgba(0,0,0,.08)'"
                           onmouseout="this.style.boxShadow=''">
                            <span class="d-block fw-semibold text-dark small">Online Legalization</span>
                            <span class="d-block text-muted small mt-1">Request document legalization</span>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('public-jobs.index') }}"
                           class="text-decoration-none d-block p-3 border rounded-3 h-100"
                           style="transition:box-shadow .15s;"
                           onmouseover="this.style.boxShadow='0 .25rem .75rem rgba(0,0,0,.08)'"
                           onmouseout="this.style.boxShadow=''">
                            <span class="d-block fw-semibold text-dark small">Career Portal</span>
                            <span class="d-block text-muted small mt-1">Browse job vacancies</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>