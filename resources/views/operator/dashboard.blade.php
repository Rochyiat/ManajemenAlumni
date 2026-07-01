<x-app-layout>
    <x-slot name="pageTitle">Operator Dashboard</x-slot>

    {{-- Welcome Banner --}}
    <div class="card border-0 mb-4 text-white" style="background:linear-gradient(135deg,#065f46 0%,#10b981 100%);border-radius:16px;">
        <div class="card-body d-flex align-items-center justify-content-between p-4">
            <div>
                <h4 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}! 👋</h4>
                <p class="mb-0 opacity-75" style="font-size:.9rem;">Panel Operator SIM Alumni — {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
            <div class="d-none d-md-block">
                <i class="bi bi-person-workspace" style="font-size:4rem;opacity:.2;"></i>
            </div>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:52px;height:52px;background:rgba(245,158,11,.12);">
                        <i class="bi bi-hourglass-split fs-4 text-warning"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-3 text-dark lh-1">{{ $stats['pending_validation'] }}</div>
                        <div class="text-muted" style="font-size:.78rem;">Pending Review</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:52px;height:52px;background:rgba(239,68,68,.12);">
                        <i class="bi bi-file-earmark-text fs-4 text-danger"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-3 text-dark lh-1">{{ $stats['pending_legalization'] }}</div>
                        <div class="text-muted" style="font-size:.78rem;">Legalisir Pending</div>
                    </div>
                </div>
            </div>
        </div>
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
    </div>

    <div class="row g-3 mb-4">
        {{-- Pending Notifications --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                    <h6 class="fw-semibold mb-0">
                        <i class="bi bi-bell-fill me-2 text-danger"></i>Notifikasi Pending
                        @if($unreadCount > 0)
                        <span class="badge bg-danger ms-1" style="font-size:.65rem;">{{ $unreadCount }}</span>
                        @endif
                    </h6>
                    <a href="{{ route('notifications.index') }}" class="text-primary small">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    @forelse($notifications as $notif)
                    @php $d = $notif->data; $isUnread = is_null($notif->read_at); @endphp
                    <form method="POST" action="{{ route('notifications.read', $notif->id) }}" class="notif-form">
                        @csrf
                        <button type="submit" class="w-100 border-0 p-0 bg-transparent text-start">
                            <div class="d-flex px-4 py-3 border-bottom align-items-start gap-3"
                                 style="background:{{ $isUnread ? 'rgba(245,158,11,.05)' : 'transparent' }};">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width:36px;height:36px;background:rgba(245,158,11,.1);color:#d97706;">
                                    <i class="bi {{ $d['icon'] ?? 'bi-bell' }}"></i>
                                </div>
                                <div class="flex-grow-1" style="min-width:0;line-height:1.4;">
                                    <div class="fw-semibold text-dark" style="font-size:.82rem;">{{ $d['title'] ?? '' }}</div>
                                    <div class="text-muted text-truncate mt-1" style="font-size:.73rem;">{{ $d['message'] ?? '' }}</div>
                                    <div class="text-muted mt-1" style="font-size:.68rem;">{{ $notif->created_at->diffForHumans() }}</div>
                                </div>
                                @if($isUnread)
                                <span class="rounded-circle bg-danger flex-shrink-0" style="width:8px;height:8px;margin-top:8px;"></span>
                                @endif
                            </div>
                        </button>
                    </form>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-bell-slash fs-3 d-block mb-2"></i>
                        <small>Tidak ada notifikasi pending</small>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Quick Reports + Recent --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
                <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                    <h6 class="fw-semibold mb-0"><i class="bi bi-lightning-charge me-2 text-warning"></i>Quick Reports</h6>
                    <a href="{{ route('operator.reports.index') }}" class="text-primary small">Semua Laporan</a>
                </div>
                <div class="card-body p-3">
                    <div class="row g-2">
                        <div class="col-4">
                            <a href="{{ route('operator.reports.preview', 'alumni') }}"
                               class="d-flex flex-column align-items-center p-3 rounded-3 text-decoration-none text-center"
                               style="background:#eff6ff;">
                                <i class="bi bi-mortarboard fs-3 text-primary mb-1"></i>
                                <span class="text-primary fw-semibold" style="font-size:.72rem;">Alumni</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="{{ route('operator.reports.preview', 'tracer') }}"
                               class="d-flex flex-column align-items-center p-3 rounded-3 text-decoration-none text-center"
                               style="background:#f0fdf4;">
                                <i class="bi bi-clipboard-check fs-3 text-success mb-1"></i>
                                <span class="text-success fw-semibold" style="font-size:.72rem;">Tracer</span>
                            </a>
                        </div>
                        <div class="col-4">
                            <a href="{{ route('operator.reports.preview', 'legalization') }}"
                               class="d-flex flex-column align-items-center p-3 rounded-3 text-decoration-none text-center"
                               style="background:#fffbeb;">
                                <i class="bi bi-file-earmark-text fs-3 text-warning mb-1"></i>
                                <span class="text-warning fw-semibold" style="font-size:.72rem;">Legalisir</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recent Legalization Requests --}}
            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                    <h6 class="fw-semibold mb-0"><i class="bi bi-clock-history me-2 text-info"></i>Permintaan Legalisir Terbaru</h6>
                    <a href="{{ route('legalization-workflow.index') }}" class="text-primary small">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    @if(!$recentRequests->isEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle" style="font-size:.8rem;">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Alumni</th>
                                    <th>Tanggal</th>
                                    <th class="pe-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentRequests as $req)
                                <tr>
                                    <td class="ps-3">{{ $req->alumni->full_name ?? 'N/A' }}</td>
                                    <td>{{ $req->created_at->format('d M Y') }}</td>
                                    <td class="pe-3">
                                        <span class="badge bg-light text-dark border fw-normal">{{ $req->status_label }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-3 text-muted">
                        <small>Belum ada permintaan legalisir.</small>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
