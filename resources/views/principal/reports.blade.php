<x-app-layout>
    <x-slot name="pageTitle">Pusat Laporan Eksekutif</x-slot>

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Pusat Laporan Eksekutif
            </h5>
            <p class="text-muted small mb-0 mt-1">Ringkasan dan laporan eksekutif untuk pengambilan keputusan</p>
        </div>
        <span class="badge bg-dark text-white border fw-normal">Kepala Sekolah</span>
    </div>

    {{-- Quick KPI Cards --}}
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
                    <span class="d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-3 flex-shrink-0" style="width:44px;height:44px;font-size:1.4rem;">📊</span>
                    <div>
                        <div class="fs-4 fw-bold">{{ isset($stats['tracer_response_rate']) ? number_format($stats['tracer_response_rate'], 1) . '%' : '0%' }}</div>
                        <div class="small text-muted">Respons Tracer</div>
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
                        <div class="small text-muted">Total Prestasi</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="d-flex align-items-center justify-content-center" style="width:44px;height:44px;font-size:1.4rem;background:#6610f21A;color:#6610f2;border-radius:.375rem;">📅</span>
                    <div>
                        <div class="fs-4 fw-bold">{{ number_format($stats['total_graduation_years'] ?? 0) }}</div>
                        <div class="small text-muted">Tahun Lulus</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Executive Summary CTA --}}
    <a href="{{ route('principal.reports.executive') }}"
       class="d-block text-decoration-none rounded-4 shadow-sm p-4 mb-4"
       style="background: linear-gradient(135deg, #1e293b, #0f172a); transition: all .2s;"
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

    {{-- Report Cards (view only) --}}
    <div>
        <h6 class="small fw-semibold text-muted text-uppercase mb-3" style="letter-spacing:.05rem;">Laporan Detail</h6>
        <div class="row g-3">
            @php
            $reports = [
                ['type' => 'tracer',       'icon' => '📋', 'title' => 'Tracer Study',         'badge' => 'Module 5', 'desc' => 'Status ketenagakerjaan, universitas, perusahaan, dan karir alumni.'],
                ['type' => 'achievement',  'icon' => '🏆', 'title' => 'Prestasi Alumni',       'badge' => 'Module 8', 'desc' => 'Prestasi berdasarkan jenis, tingkat, organisasi, dan tahun.'],
                ['type' => 'legalization', 'icon' => '📄', 'title' => 'Legalisir Dokumen',     'badge' => 'Module 9', 'desc' => 'Ringkasan permintaan legalisir dan status pemrosesan.'],
                ['type' => 'alumni',       'icon' => '🎓', 'title' => 'Data Alumni',           'badge' => 'Module 4', 'desc' => 'Daftar alumni lengkap berdasarkan jurusan dan tahun lulus.'],
                ['type' => 'career',       'icon' => '💼', 'title' => 'Portal Karir',          'badge' => 'Module 6', 'desc' => 'Lowongan kerja, industri, dan tipe pekerjaan yang tersedia.'],
                ['type' => 'news',         'icon' => '📰', 'title' => 'Berita & Artikel',      'badge' => 'Module 7', 'desc' => 'Berita terpublikasikan berdasarkan kategori dan tanggal.'],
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
                        <a href="{{ route('principal.reports.preview', $r['type']) }}"
                           class="btn btn-dark btn-sm d-inline-flex align-items-center justify-content-center gap-1">
                            <i class="bi bi-eye"></i> Preview & Cetak
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Note --}}
    <div class="card border-0 shadow-sm mt-4" style="border-radius:12px;border-left:4px solid #6c757d;">
        <div class="card-body py-3 px-4 d-flex align-items-center gap-3">
            <span class="text-secondary fs-5">ℹ️</span>
            <p class="small text-muted mb-0">Sebagai Kepala Sekolah, Anda dapat melihat dan mencetak laporan. Untuk ekspor CSV/PDF, silakan hubungi Administrator.</p>
        </div>
    </div>
</x-app-layout>
