<x-app-layout>
    <x-slot name="pageTitle">Ringkasan Eksekutif</x-slot>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
        <div>
            <nav class="small text-muted mb-1" style="font-size:.8rem;">
                @if(auth()->user()->hasRole('Administrator'))
                    <a href="{{ route('admin.reports.index') }}" class="text-primary text-decoration-none">Laporan</a>
                @else
                    <a href="{{ route('principal.reports.index') }}" class="text-primary text-decoration-none">Laporan</a>
                @endif
                <span class="mx-1">/</span>
                <span class="text-dark">Ringkasan Eksekutif</span>
            </nav>
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-graph-up-arrow me-2 text-primary"></i>Ringkasan Eksekutif
            </h5>
        </div>
        <div class="d-flex gap-2 no-print">
            @if(auth()->user()->hasRole('Administrator'))
                <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            @else
                <a href="{{ route('principal.reports.index') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            @endif
            <button onclick="window.print()" class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-printer"></i> Cetak
            </button>
        </div>
    </div>

    {{-- Print-only header --}}
    <div class="d-none text-center border-bottom border-primary pb-3 mb-4" id="printHeader">
        <h4 class="fw-bold text-primary">SMKN 7 Pontianak</h4>
        <h6 class="text-muted mt-1">Ringkasan Eksekutif — Sistem Informasi Manajemen Alumni</h6>
        <p class="small text-muted mt-1">Digenerate: {{ now()->format('d M Y, H:i') }} | Oleh: {{ auth()->user()->name }}</p>
    </div>

    {{-- Top KPIs --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-primary border-4" style="border-radius:12px;">
                <div class="card-body">
                    <div class="fs-3 fw-bold text-primary">{{ number_format($stats['total_alumni'] ?? 0) }}</div>
                    <div class="small text-muted mt-1">Total Alumni</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-success border-4" style="border-radius:12px;">
                <div class="card-body">
                    <div class="fs-3 fw-bold text-success">{{ number_format($stats['total_tracer_studies'] ?? 0) }}</div>
                    <div class="small text-muted mt-1">Responden Tracer</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start border-warning border-4" style="border-radius:12px;">
                <div class="card-body">
                    <div class="fs-3 fw-bold text-warning">{{ number_format($stats['total_achievements'] ?? 0) }}</div>
                    <div class="small text-muted mt-1">Total Prestasi</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 border-start" style="border-radius:12px;border-left:4px solid #6f42c1 !important;">
                <div class="card-body">
                    <div class="fs-3 fw-bold" style="color:#6f42c1;">
                        {{ isset($stats['tracer_response_rate']) ? number_format($stats['tracer_response_rate'], 1).'%' : '0%' }}
                    </div>
                    <div class="small text-muted mt-1">Tingkat Respons</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tracer Study --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;overflow:hidden;">
        <div class="card-header text-white d-flex align-items-center gap-2 py-2" style="background:#198754;border:none;">
            <span style="font-size:1.2rem;">📋</span>
            <h6 class="mb-0 fw-bold">Tracer Study — Status Alumni</h6>
        </div>
        <div class="card-body p-4">
            <div class="row g-2">
                @foreach($tracerSummary as $key => $value)
                <div class="col-4 col-md-2">
                    <div class="text-center p-2 bg-success bg-opacity-10 rounded-3">
                        <div class="fw-bold fs-5 text-success">{{ $value }}</div>
                        <div class="small text-muted">{{ $key }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Legalization + Achievement --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;overflow:hidden;">
                <div class="card-header text-white d-flex align-items-center gap-2 py-2" style="background:#6366f1;border:none;">
                    <span style="font-size:1.2rem;">📄</span>
                    <h6 class="mb-0 fw-bold">Legalisir Dokumen</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-2">
                        @foreach($legalizationSummary as $key => $value)
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background:rgba(99,102,241,0.08);">
                                <div class="fw-bold fs-5" style="color:#6366f1;">{{ $value }}</div>
                                <div class="small text-muted">{{ $key }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;overflow:hidden;">
                <div class="card-header text-white d-flex align-items-center gap-2 py-2" style="background:#d97706;border:none;">
                    <span style="font-size:1.2rem;">🏆</span>
                    <h6 class="mb-0 fw-bold">Prestasi Alumni</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-2">
                        @foreach($achievementSummary as $key => $value)
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background:rgba(217,119,6,0.08);">
                                <div class="fw-bold fs-5" style="color:#d97706;">{{ $value }}</div>
                                <div class="small text-muted">{{ $key }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Career + News --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;overflow:hidden;">
                <div class="card-header text-white d-flex align-items-center gap-2 py-2" style="background:#0d6efd;border:none;">
                    <span style="font-size:1.2rem;">💼</span>
                    <h6 class="mb-0 fw-bold">Portal Karir</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-2">
                        @foreach($careerSummary as $key => $value)
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background:rgba(13,110,253,0.08);">
                                <div class="fw-bold fs-5 text-primary">{{ $value }}</div>
                                <div class="small text-muted">{{ $key }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;overflow:hidden;">
                <div class="card-header text-white d-flex align-items-center gap-2 py-2" style="background:#6f42c1;border:none;">
                    <span style="font-size:1.2rem;">📰</span>
                    <h6 class="mb-0 fw-bold">Berita & Artikel</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-2">
                        @foreach($newsSummary as $key => $value)
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background:rgba(111,66,193,0.08);">
                                <div class="fw-bold fs-5" style="color:#6f42c1;">{{ $value }}</div>
                                <div class="small text-muted">{{ $key }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Additional Stats --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
        <div class="card-body p-4">
            <h6 class="fw-semibold mb-4"><i class="bi bi-pin me-2"></i>Data Tambahan</h6>
            <div class="row g-2">
                @php
                $extras = [
                    ['label' => 'Lowongan Kerja', 'value' => $stats['total_job_vacancies'] ?? 0, 'color' => 'text-primary'],
                    ['label' => 'Berita Aktif',    'value' => $stats['total_published_news'] ?? 0, 'color' => 'text-primary'],
                    ['label' => 'Prestasi Publik', 'value' => $stats['published_achievements'] ?? 0, 'color' => 'text-warning'],
                    ['label' => 'Legalisir Pending','value' => $stats['pending_legalization'] ?? 0, 'color' => 'text-danger'],
                    ['label' => 'Jurusan',          'value' => $stats['total_departments'] ?? 0, 'color' => 'text-primary'],
                    ['label' => 'Tahun Lulus',      'value' => $stats['total_graduation_years'] ?? 0, 'color' => 'text-secondary'],
                ];
                @endphp
                @foreach($extras as $e)
                <div class="col-4 col-md-2">
                    <div class="text-center p-3 bg-light rounded-3">
                        <div class="fw-bold fs-5 {{ $e['color'] }}">{{ $e['value'] }}</div>
                        <div class="small text-muted">{{ $e['label'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Footer note --}}
    <p class="text-end small text-muted no-print">
        Digenerate: {{ now()->format('d M Y, H:i') }} &middot; Oleh: {{ auth()->user()->name }}
    </p>

    <style>
        .print-show { display: none; }
        #printHeader { display: none; }
        @media print {
            .no-print { display: none !important; }
            #printHeader { display: block !important; }
            .card { border: 1px solid #dee2e6 !important; border-radius: 4px !important; box-shadow: none !important; }
            .card-header { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            @page { margin: 1.5cm; }
        }
    </style>
</x-app-layout>
