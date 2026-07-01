<x-app-layout>
    <x-slot name="pageTitle">Pusat Laporan</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Pusat Laporan
            </h5>
            <p class="text-muted small mb-0 mt-1">Generate, preview, filter, dan export laporan operasional</p>
        </div>
        <span class="badge bg-light text-dark border fw-normal">Operator</span>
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
                    <span class="d-flex align-items-center justify-content-center" style="width:44px;height:44px;font-size:1.4rem;background:#fd7e141A;color:#fd7e14;border-radius:.375rem;">⏳</span>
                    <div>
                        <div class="fs-4 fw-bold">{{ number_format($stats['pending_legalization'] ?? 0) }}</div>
                        <div class="small text-muted">Legalisir Pending</div>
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
    </div>

    {{-- Info Note --}}
    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;border-left:4px solid #0d6efd;">
        <div class="card-body py-3 px-4 d-flex align-items-center gap-3">
            <span class="text-primary fs-5">ℹ️</span>
            <p class="small text-muted mb-0">Sebagai Operator, Anda dapat mengakses semua laporan operasional dan mengekspor data CSV/PDF. Laporan Ringkasan Eksekutif hanya tersedia untuk Administrator dan Kepala Sekolah.</p>
        </div>
    </div>

    {{-- Report Cards --}}
    <div>
        <h6 class="small fw-semibold text-muted text-uppercase mb-3" style="letter-spacing:.05rem;">Laporan Operasional</h6>
        <div class="row g-3">
            @php
            $reports = [
                ['type' => 'alumni',        'icon' => '🎓', 'title' => 'Laporan Alumni',       'badge' => 'Module 4', 'desc' => 'Data alumni lengkap: NIS, NISN, jurusan, tahun lulus, kontak.'],
                ['type' => 'tracer',        'icon' => '📋', 'title' => 'Tracer Study',          'badge' => 'Module 5', 'desc' => 'Status ketenagakerjaan, universitas, perusahaan, dan karir.'],
                ['type' => 'legalization',  'icon' => '📄', 'title' => 'Legalisir Dokumen',     'badge' => 'Module 9', 'desc' => 'Permintaan legalisir, status, dan riwayat pemrosesan.'],
                ['type' => 'achievement',   'icon' => '🏆', 'title' => 'Prestasi Alumni',       'badge' => 'Module 8', 'desc' => 'Prestasi berdasarkan jenis, tingkat, organisasi, dan tahun.'],
                ['type' => 'career',        'icon' => '💼', 'title' => 'Portal Karir',          'badge' => 'Module 6', 'desc' => 'Lowongan kerja, industri, tipe pekerjaan, dan status.'],
                ['type' => 'news',          'icon' => '📰', 'title' => 'Berita & Artikel',      'badge' => 'Module 7', 'desc' => 'Berita berdasarkan kategori, status, penulis, dan tanggal.'],
            ];
            @endphp
            @foreach($reports as $r)
            <div class="col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <span style="font-size:1.8rem;">{{ $r['icon'] }}</span>
                            <div>
                                <h6 class="fw-semibold mb-0">{{ $r['title'] }}</h6>
                                <span class="small text-muted">{{ $r['badge'] }}</span>
                            </div>
                        </div>
                        <p class="small text-muted mb-3 flex-grow-1">{{ $r['desc'] }}</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('operator.reports.preview', $r['type']) }}"
                               class="btn btn-primary btn-sm flex-fill d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-eye"></i> Preview
                            </a>
                            <a href="{{ url('/export/' . $r['type'] . '/csv') }}"
                               class="btn btn-outline-success btn-sm d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-filetype-csv"></i>
                            </a>
                            <a href="{{ url('/export/' . $r['type'] . '/pdf') }}"
                               class="btn btn-outline-danger btn-sm d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-filetype-pdf"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
