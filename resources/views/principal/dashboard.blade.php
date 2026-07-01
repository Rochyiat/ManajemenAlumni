<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-graph-up-arrow text-info fs-5"></i>
            <h1 class="h5 mb-0 fw-semibold">Dashboard Kepala Sekolah</h1>
        </div>
    </x-slot>

    @push('styles')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    @endpush

    <div class="container-fluid py-3">

        {{-- Welcome Banner --}}
        <div class="card border-0 mb-4 text-white" style="background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 100%); border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h4 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}! 👋</h4>
                    <p class="mb-0 opacity-75" style="font-size:.9rem;">Executive Dashboard SIM Alumni — {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
                </div>
                <div class="d-none d-md-block">
                    <i class="bi bi-building" style="font-size: 4rem; opacity: .2;"></i>
                </div>
            </div>
        </div>

        {{-- Stats Row --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:52px;height:52px;background:rgba(59,130,246,.12);">
                            <i class="bi bi-people fs-4 text-primary"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-3 text-dark lh-1">{{ $stats['total_alumni'] }}</div>
                            <div class="text-muted" style="font-size:.78rem;">Total Alumni</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:52px;height:52px;background:rgba(16,185,129,.12);">
                            <i class="bi bi-calendar3 fs-4 text-success"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-3 text-dark lh-1">{{ $stats['total_graduation_years'] }}</div>
                            <div class="text-muted" style="font-size:.78rem;">Tahun Lulus</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:52px;height:52px;background:rgba(245,158,11,.12);">
                            <i class="bi bi-clipboard-data fs-4 text-warning"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-3 text-dark lh-1">{{ $stats['total_tracer_studies'] }}</div>
                            <div class="text-muted" style="font-size:.78rem;">Tracer Study</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            {{-- Charts --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-header bg-white border-0 pt-3 pb-0 px-4">
                        <h6 class="fw-semibold mb-0"><i class="bi bi-bar-chart me-2 text-primary"></i>Alumni per Tahun Lulus</h6>
                    </div>
                    <div class="card-body p-3">
                        <canvas id="alumniByYearChart" style="max-height:220px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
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
            {{-- Quick Reports --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="fw-semibold mb-0"><i class="bi bi-lightning-charge me-2 text-warning"></i>Quick Reports</h6>
                        <a href="{{ route('principal.reports.index') }}" class="text-primary" style="font-size:.75rem;">Semua Laporan</a>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-6 col-md-3">
                                <a href="{{ route('principal.reports.executive') }}"
                                   class="d-flex flex-column align-items-center p-3 rounded-3 text-decoration-none text-center"
                                   style="background:#f5f3ff;">
                                    <i class="bi bi-graph-up-arrow fs-2 mb-1" style="color:#8b5cf6;"></i>
                                    <span class="fw-semibold" style="font-size:.72rem; color:#8b5cf6;">Ringkasan Eksekutif</span>
                                </a>
                            </div>
                            <div class="col-6 col-md-3">
                                <a href="{{ route('principal.reports.preview', 'tracer') }}"
                                   class="d-flex flex-column align-items-center p-3 rounded-3 text-decoration-none text-center"
                                   style="background:#f0fdf4;">
                                    <i class="bi bi-clipboard-check fs-2 text-success mb-1"></i>
                                    <span class="text-success fw-semibold" style="font-size:.72rem;">Tracer Study</span>
                                </a>
                            </div>
                            <div class="col-6 col-md-3">
                                <a href="{{ route('principal.reports.preview', 'achievement') }}"
                                   class="d-flex flex-column align-items-center p-3 rounded-3 text-decoration-none text-center"
                                   style="background:#fffbeb;">
                                    <i class="bi bi-trophy fs-2 text-warning mb-1"></i>
                                    <span class="text-warning fw-semibold" style="font-size:.72rem;">Prestasi</span>
                                </a>
                            </div>
                            <div class="col-6 col-md-3">
                                <a href="{{ route('principal.reports.preview', 'legalization') }}"
                                   class="d-flex flex-column align-items-center p-3 rounded-3 text-decoration-none text-center"
                                   style="background:#fef2f2;">
                                    <i class="bi bi-file-earmark-text fs-2 text-danger mb-1"></i>
                                    <span class="text-danger fw-semibold" style="font-size:.72rem;">Legalisir</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Notifications --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="fw-semibold mb-0">
                            <i class="bi bi-bell me-2 text-primary"></i>Notifikasi
                            @if($unreadCount > 0)
                            <span class="badge bg-danger ms-1" style="font-size:.65rem;">{{ $unreadCount }}</span>
                            @endif
                        </h6>
                        <a href="{{ route('notifications.index') }}" class="text-primary" style="font-size:.75rem;">Semua</a>
                    </div>
                    <div class="card-body p-0">
                        @forelse($notifications as $notif)
                        @php $d = $notif->data; $isUnread = is_null($notif->read_at); @endphp
                        <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                            @csrf
                            <button type="submit" class="w-100 text-start border-0 bg-transparent p-0">
                                <div class="d-flex align-items-start gap-2 px-3 py-2 border-bottom {{ $isUnread ? 'bg-primary bg-opacity-5' : '' }}"
                                     style="cursor:pointer;">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 mt-1"
                                         style="width:32px;height:32px;font-size:.85rem;background:rgba(79,70,229,.1);color:#4f46e5;">
                                        <i class="bi {{ $d['icon'] ?? 'bi-bell' }}"></i>
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="fw-semibold text-dark" style="font-size:.78rem;">{{ $d['title'] ?? '' }}</div>
                                        <div class="text-muted text-truncate" style="font-size:.7rem;">{{ $d['message'] ?? '' }}</div>
                                        <div class="text-muted" style="font-size:.65rem;">{{ $notif->created_at->diffForHumans() }}</div>
                                    </div>
                                    @if($isUnread)
                                    <span class="rounded-circle bg-primary flex-shrink-0" style="width:6px;height:6px;margin-top:8px;"></span>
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
                        backgroundColor: 'rgba(79,70,229,.5)',
                        borderColor: 'rgba(79,70,229,1)',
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
