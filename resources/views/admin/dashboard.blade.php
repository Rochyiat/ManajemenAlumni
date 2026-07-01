<x-app-layout>
    <x-slot name="pageTitle">Administrator Dashboard</x-slot>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    @endpush

    <div class="py-4">

        {{-- Welcome Banner --}}
        <div class="card border-0 mb-4 text-white" style="background: linear-gradient(135deg, #1e3a5f 0%, #3b82f6 100%); border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h4 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}! 👋</h4>
                    <p class="mb-0 opacity-75" style="font-size:.9rem;">Panel Administrasi SIM Alumni — {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
                </div>
                <div class="d-none d-md-block">
                    <i class="bi bi-shield-check" style="font-size: 4rem; opacity: .2;"></i>
                </div>
            </div>
        </div>

        {{-- Stats Row --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:52px;height:52px;background:rgba(59,130,246,.12);">
                            <i class="bi bi-people fs-4 text-primary"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 text-dark lh-1">{{ $stats['total_alumni'] }}</div>
                            <div class="text-muted" style="font-size:.78rem;">Total Alumni</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:52px;height:52px;background:rgba(16,185,129,.12);">
                            <i class="bi bi-clipboard-data fs-4 text-success"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 text-dark lh-1">{{ $stats['total_tracer_studies'] }}</div>
                            <div class="text-muted" style="font-size:.78rem;">Tracer Study</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:52px;height:52px;background:rgba(245,158,11,.12);">
                            <i class="bi bi-trophy fs-4 text-warning"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 text-dark lh-1">{{ $stats['total_achievements'] }}</div>
                            <div class="text-muted" style="font-size:.78rem;">Prestasi</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:52px;height:52px;background:rgba(139,92,246,.12);">
                            <i class="bi bi-file-earmark-check fs-4 text-purple" style="color:#8b5cf6;"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-4 text-dark lh-1">{{ $stats['total_legalization_requests'] }}</div>
                            <div class="text-muted" style="font-size:.78rem;">Legalisir</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            {{-- Charts --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-header bg-white border-0 pt-3 pb-0 px-4">
                        <h6 class="fw-semibold mb-0"><i class="bi bi-bar-chart me-2 text-primary"></i>Alumni per Tahun Lulus</h6>
                    </div>
                    <div class="card-body p-3">
                        <canvas id="alumniByYearChart" style="max-height:240px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-header bg-white border-0 pt-3 pb-0 px-4">
                        <h6 class="fw-semibold mb-0"><i class="bi bi-pie-chart me-2 text-success"></i>Status Alumni</h6>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center p-3">
                        <canvas id="alumniByStatusChart" style="max-height:220px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            {{-- Recent Notifications --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="fw-semibold mb-0">
                            <i class="bi bi-bell me-2 text-danger"></i>Notifikasi Terbaru
                            @if($unreadCount > 0)
                            <span class="badge bg-danger ms-1" style="font-size:.65rem;">{{ $unreadCount }}</span>
                            @endif
                        </h6>
                        <a href="{{ route('notifications.index') }}" class="text-primary" style="font-size:.75rem;">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        @forelse($notifications as $notif)
                        @php $d = $notif->data; $isUnread = is_null($notif->read_at); @endphp
                        <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                            @csrf
                            <button type="submit" class="w-100 text-start border-0 bg-transparent p-0">
                                <div class="d-flex align-items-start gap-3 px-4 py-3 border-bottom {{ $isUnread ? 'bg-primary bg-opacity-10' : '' }}"
                                     style="transition:background .12s; cursor:pointer;">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:36px;height:36px;font-size:.9rem;background:rgba(59,130,246,.1);color:#3b82f6;">
                                        <i class="bi {{ $d['icon'] ?? 'bi-bell' }}"></i>
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="fw-semibold text-dark" style="font-size:.8rem;">{{ $d['title'] ?? '' }}</div>
                                        <div class="text-muted text-truncate" style="font-size:.73rem;">{{ $d['message'] ?? '' }}</div>
                                        <div class="text-muted" style="font-size:.68rem;">{{ $notif->created_at->diffForHumans() }}</div>
                                    </div>
                                    @if($isUnread)
                                    <span class="rounded-circle bg-primary flex-shrink-0" style="width:7px;height:7px;margin-top:6px;"></span>
                                    @endif
                                </div>
                            </button>
                        </form>
                        @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-bell-slash fs-3 d-block mb-2"></i>
                            <small>Tidak ada notifikasi</small>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Quick Reports --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="fw-semibold mb-0"><i class="bi bi-lightning-charge me-2 text-warning"></i>Quick Reports</h6>
                        <a href="{{ route('admin.reports.index') }}" class="text-primary" style="font-size:.75rem;">Semua Laporan</a>
                    </div>
                    <div class="card-body p-3">
                        <div class="row g-2">
                            <div class="col-6 col-md-3">
                                <a href="{{ route('admin.reports.preview', 'alumni') }}"
                                   class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 text-decoration-none text-center"
                                   style="background:#eff6ff; transition:background .15s;" onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='#eff6ff'">
                                    <i class="bi bi-mortarboard fs-3 text-primary mb-1"></i>
                                    <span class="text-primary fw-semibold" style="font-size:.72rem;">Alumni</span>
                                </a>
                            </div>
                            <div class="col-6 col-md-3">
                                <a href="{{ route('admin.reports.preview', 'tracer') }}"
                                   class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 text-decoration-none text-center"
                                   style="background:#f0fdf4; transition:background .15s;" onmouseover="this.style.background='#dcfce7'" onmouseout="this.style.background='#f0fdf4'">
                                    <i class="bi bi-clipboard-check fs-3 text-success mb-1"></i>
                                    <span class="text-success fw-semibold" style="font-size:.72rem;">Tracer Study</span>
                                </a>
                            </div>
                            <div class="col-6 col-md-3">
                                <a href="{{ route('admin.reports.preview', 'legalization') }}"
                                   class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 text-decoration-none text-center"
                                   style="background:#fffbeb; transition:background .15s;" onmouseover="this.style.background='#fef9c3'" onmouseout="this.style.background='#fffbeb'">
                                    <i class="bi bi-file-earmark-text fs-3 text-warning mb-1"></i>
                                    <span class="text-warning fw-semibold" style="font-size:.72rem;">Legalisir</span>
                                </a>
                            </div>
                            <div class="col-6 col-md-3">
                                <a href="{{ route('admin.reports.executive') }}"
                                   class="d-flex flex-column align-items-center justify-content-center p-3 rounded-3 text-decoration-none text-center"
                                   style="background:#f5f3ff; transition:background .15s;" onmouseover="this.style.background='#ede9fe'" onmouseout="this.style.background='#f5f3ff'">
                                    <i class="bi bi-graph-up-arrow fs-3 mb-1" style="color:#8b5cf6;"></i>
                                    <span class="fw-semibold" style="font-size:.72rem;color:#8b5cf6;">Eksekutif</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Achievement & Legalization mini stats --}}
                <div class="row g-2 mt-1">
                    <div class="col-6">
                        <a href="{{ route('achievement-reviews.index') }}" class="card border-0 shadow-sm text-decoration-none h-100" style="border-radius:10px;">
                            <div class="card-body d-flex align-items-center gap-2 py-2 px-3">
                                <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:38px;height:38px;background:rgba(245,158,11,.12);">
                                    <i class="bi bi-trophy text-warning"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $stats['published_achievements'] }}</div>
                                    <div class="text-muted" style="font-size:.72rem;">Prestasi Published</div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('legalization-workflow.index') }}" class="card border-0 shadow-sm text-decoration-none h-100" style="border-radius:10px;">
                            <div class="card-body d-flex align-items-center gap-2 py-2 px-3">
                                <div class="rounded-2 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:38px;height:38px;background:rgba(239,68,68,.12);">
                                    <i class="bi bi-hourglass-split text-danger"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $stats['total_graduation_years'] }}</div>
                                    <div class="text-muted" style="font-size:.72rem;">Tahun Lulus</div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Legalizations --}}
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                <h6 class="fw-semibold mb-0"><i class="bi bi-clock-history me-2 text-info"></i>Permintaan Legalisir Terbaru</h6>
                <a href="{{ route('admin-legalizations.index') }}" class="text-primary" style="font-size:.75rem;">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if(isset($recentLegalizations) && $recentLegalizations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle" style="font-size:.82rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No. Permintaan</th>
                                <th>Alumni</th>
                                <th>Dokumen</th>
                                <th class="pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentLegalizations as $req)
                            <tr>
                                <td class="ps-4">
                                    <a href="{{ route('admin-legalizations.show', $req) }}" class="fw-semibold text-decoration-none">{{ $req->request_number }}</a>
                                </td>
                                <td>{{ $req->alumni?->full_name ?? '-' }}</td>
                                <td>{{ $req->document_type_label }}</td>
                                <td class="pe-4">
                                    <span class="badge {{ $req->status_badge_class }}">{{ $req->status_label }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    <small>Belum ada permintaan legalisir.</small>
                </div>
                @endif
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const yearLabels  = @json($chartData['alumni_by_year']['labels'] ?? []);
        const yearData    = @json($chartData['alumni_by_year']['data'] ?? []);
        const statusLabels = @json($chartData['alumni_by_status']['labels'] ?? []);
        const statusData  = @json($chartData['alumni_by_status']['data'] ?? []);

        const yearCtx = document.getElementById('alumniByYearChart');
        if (yearCtx && typeof Chart !== 'undefined') {
            new Chart(yearCtx, {
                type: 'bar',
                data: {
                    labels: yearLabels,
                    datasets: [{
                        label: 'Jumlah Alumni',
                        data: yearData,
                        backgroundColor: 'rgba(59,130,246,.5)',
                        borderColor: 'rgba(59,130,246,1)',
                        borderWidth: 1,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        }

        const statusCtx = document.getElementById('alumniByStatusChart');
        if (statusCtx && typeof Chart !== 'undefined') {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusData,
                        backgroundColor: ['rgba(59,130,246,.8)','rgba(16,185,129,.8)','rgba(139,92,246,.8)','rgba(245,158,11,.8)']
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } }
            });
        }
    });
    </script>
    @endpush
</x-app-layout>
