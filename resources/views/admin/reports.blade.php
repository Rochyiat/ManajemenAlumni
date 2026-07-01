<x-app-layout>
    <x-slot name="pageTitle">Pusat Laporan</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Pusat Laporan
            </h5>
            <p class="text-muted small mb-0 mt-1">Generate, preview, filter, dan export laporan dari semua modul</p>
        </div>
        <span class="badge bg-light text-dark border fw-normal">Administrator</span>
    </div>

    {{-- Quick Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-3 flex-shrink-0" style="width:44px;height:44px;font-size:1.4rem;">🎓</span>
                    <div>
                        <div class="fs-4 fw-bold">{{ number_format($stats['total_alumni'] ?? 0) }}</div>
                        <div class="small text-muted">Total Alumni</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-3 flex-shrink-0" style="width:44px;height:44px;font-size:1.4rem;">📋</span>
                    <div>
                        <div class="fs-4 fw-bold">{{ number_format($stats['total_tracer_studies'] ?? 0) }}</div>
                        <div class="small text-muted">Tracer Study</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="d-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-3 flex-shrink-0" style="width:44px;height:44px;font-size:1.4rem;">🏆</span>
                    <div>
                        <div class="fs-4 fw-bold">{{ number_format($stats['total_achievements'] ?? 0) }}</div>
                        <div class="small text-muted">Prestasi</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="d-flex align-items-center justify-content-center" style="width:44px;height:44px;font-size:1.4rem;background:#6f42c11A;color:#6f42c1;border-radius:.375rem;">📄</span>
                    <div>
                        <div class="fs-4 fw-bold">{{ number_format($stats['total_legalization_requests'] ?? 0) }}</div>
                        <div class="small text-muted">Legalisir</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Executive Summary CTA --}}
    <a href="{{ route('admin.reports.executive') }}"
       class="d-block text-decoration-none rounded-4 shadow-sm p-4 mb-4"
       style="background: linear-gradient(135deg, #6366f1, #7c3aed); transition: all .2s;"
       onmouseover="this.style.opacity='.9'" onmouseout="this.style.opacity='1'">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <span style="font-size:2.2rem;">📈</span>
                <div>
                    <h5 class="fw-bold text-white mb-0">Ringkasan Eksekutif</h5>
                    <p class="text-white-50 small mb-0 mt-1">Gambaran menyeluruh semua modul dalam satu laporan</p>
                </div>
            </div>
            <i class="bi bi-chevron-right text-white" style="opacity:.7;"></i>
        </div>
    </a>

    {{-- Report Cards --}}
    <div>
        <h6 class="small fw-semibold text-muted text-uppercase mb-3" style="letter-spacing:.05rem;">Laporan Per Modul</h6>
        <div class="row g-3">
            @php
            $reports = [
                ['type' => 'alumni',        'icon' => '🎓', 'title' => 'Laporan Alumni',       'badge' => 'Module 4', 'color' => '#0d6efd', 'desc' => 'Data alumni lengkap: NIS, NISN, jurusan, tahun lulus, kontak.'],
                ['type' => 'tracer',        'icon' => '📋', 'title' => 'Tracer Study',          'badge' => 'Module 5', 'color' => '#198754', 'desc' => 'Status ketenagakerjaan, universitas, perusahaan, dan karir.'],
                ['type' => 'legalization',  'icon' => '📄', 'title' => 'Legalisir Dokumen',     'badge' => 'Module 9', 'color' => '#ffc107', 'desc' => 'Permintaan legalisir, status, dan riwayat pemrosesan.'],
                ['type' => 'achievement',   'icon' => '🏆', 'title' => 'Prestasi Alumni',       'badge' => 'Module 8', 'color' => '#dc3545', 'desc' => 'Prestasi berdasarkan jenis, tingkat, organisasi, dan tahun.'],
                ['type' => 'career',        'icon' => '💼', 'title' => 'Portal Karir',          'badge' => 'Module 6', 'color' => '#6610f2', 'desc' => 'Lowongan kerja, industri, tipe pekerjaan, dan status.'],
                ['type' => 'news',          'icon' => '📰', 'title' => 'Berita & Artikel',      'badge' => 'Module 7', 'color' => '#6c757d', 'desc' => 'Berita berdasarkan kategori, status, penulis, dan tanggal.'],
            ];
            @endphp
            @foreach($reports as $r)
            <div class="col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <span style="font-size:1.8rem;">{{ $r['icon'] }}</span>
                                <div>
                                    <h6 class="fw-semibold mb-0">{{ $r['title'] }}</h6>
                                    <span class="small text-muted">{{ $r['badge'] }}</span>
                                </div>
                            </div>
                        </div>
                        <p class="small text-muted mb-3 flex-grow-1">{{ $r['desc'] }}</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.reports.preview', $r['type']) }}"
                               class="btn btn-primary btn-sm flex-fill d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-eye"></i> Preview
                            </a>
                            <a href="{{ url('/export/' . $r['type'] . '/csv') }}"
                               class="btn btn-outline-success btn-sm flex-fill d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-filetype-csv"></i> CSV
                            </a>
                            <a href="{{ url('/export/' . $r['type'] . '/pdf') }}"
                               class="btn btn-outline-danger btn-sm flex-fill d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-filetype-pdf"></i> PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
