<x-app-layout>
    <x-slot name="header">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-mortarboard text-success fs-5"></i>
            <h1 class="h5 mb-0 fw-semibold">Dashboard Alumni</h1>
        </div>
    </x-slot>

    <div class="container-fluid py-3">

        {{-- Welcome Banner --}}
        <div class="card border-0 mb-4 text-white" style="background: linear-gradient(135deg, #065f46 0%, #059669 50%, #34d399 100%); border-radius: 16px;">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h4 class="fw-bold mb-1">Halo, {{ Auth::user()->name }}! 🎓</h4>
                    <p class="mb-0 opacity-75" style="font-size:.9rem;">
                        @if($profile)
                            {{ $profile['department'] ?? '' }}
                            @if($profile['graduation_year'] ?? '')
                                · Angkatan {{ $profile['graduation_year'] }}
                            @endif
                        @else
                            Selamat datang di SIM Alumni
                        @endif
                    </p>
                </div>
                <div class="d-none d-md-block">
                    <i class="bi bi-mortarboard" style="font-size: 4.5rem; opacity: .2;"></i>
                </div>
            </div>
        </div>

        {{-- Quick Stats --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:48px;height:48px;background:rgba(59,130,246,.12);">
                            <i class="bi bi-clipboard-check text-primary"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 text-dark lh-1">{{ $stats['tracer_study_status'] ? '✓' : '—' }}</div>
                            <div class="text-muted" style="font-size:.75rem;">Tracer Study</div>
                            <div class="badge {{ $stats['tracer_study_status'] ? 'bg-success' : 'bg-secondary' }} mt-1" style="font-size:.6rem;">
                                {{ $stats['tracer_study_status'] ? 'Selesai' : 'Belum Diisi' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <a href="{{ route('my-legalizations.index') }}" class="card border-0 shadow-sm h-100 text-decoration-none" style="border-radius:12px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:48px;height:48px;background:rgba(16,185,129,.12);">
                            <i class="bi bi-file-earmark-text text-success"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 text-dark lh-1">{{ $stats['legalization_count'] }}</div>
                            <div class="text-muted" style="font-size:.75rem;">Legalisir</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="{{ route('public-jobs.index') }}" class="card border-0 shadow-sm h-100 text-decoration-none" style="border-radius:12px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:48px;height:48px;background:rgba(245,158,11,.12);">
                            <i class="bi bi-briefcase text-warning"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 text-dark lh-1">{{ $stats['active_vacancies'] }}</div>
                            <div class="text-muted" style="font-size:.75rem;">Lowongan Aktif</div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg-3">
                <a href="{{ route('my-achievements.index') }}" class="card border-0 shadow-sm h-100 text-decoration-none" style="border-radius:12px;">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:48px;height:48px;background:rgba(139,92,246,.12);">
                            <i class="bi bi-trophy" style="color:#8b5cf6;"></i>
                        </div>
                        <div>
                            <div class="fw-bold fs-5 text-dark lh-1">{{ $stats['achievement_stats']['total_submissions'] }}</div>
                            <div class="text-muted" style="font-size:.75rem;">Prestasi Saya</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            {{-- Latest Notifications --}}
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
                                         style="width:32px;height:32px;font-size:.85rem;background:rgba(59,130,246,.1);color:#3b82f6;">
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

            {{-- Achievement Stats + Legalization --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
                    <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="fw-semibold mb-0"><i class="bi bi-trophy me-2 text-warning"></i>Prestasi Saya</h6>
                        <a href="{{ route('my-achievements.index') }}" class="text-primary" style="font-size:.75rem;">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <div class="row g-2 text-center mb-3">
                            <div class="col-3">
                                <div class="rounded-2 p-2" style="background:#f8fafc;">
                                    <div class="fw-bold text-secondary">{{ $stats['achievement_stats']['draft'] }}</div>
                                    <div class="text-muted" style="font-size:.65rem;">Draft</div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="rounded-2 p-2" style="background:#eff6ff;">
                                    <div class="fw-bold text-primary">{{ $stats['achievement_stats']['submitted'] + $stats['achievement_stats']['under_review'] }}</div>
                                    <div class="text-muted" style="font-size:.65rem;">Review</div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="rounded-2 p-2" style="background:#fff7ed;">
                                    <div class="fw-bold text-warning">{{ $stats['achievement_stats']['needs_revision'] }}</div>
                                    <div class="text-muted" style="font-size:.65rem;">Revisi</div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="rounded-2 p-2" style="background:#f0fdf4;">
                                    <div class="fw-bold text-success">{{ $stats['achievement_stats']['approved'] }}</div>
                                    <div class="text-muted" style="font-size:.65rem;">Disetujui</div>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('my-achievements.create') }}" class="btn btn-primary btn-sm w-100">
                            <i class="bi bi-plus-circle me-1"></i>Tambah Prestasi
                        </a>
                    </div>
                </div>

                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="fw-semibold mb-0"><i class="bi bi-file-earmark-check me-2 text-success"></i>Legalisir Online</h6>
                        <a href="{{ route('my-legalizations.index') }}" class="text-primary" style="font-size:.75rem;">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <div class="row g-2 text-center mb-3">
                            <div class="col-3">
                                <div class="fw-bold fs-5 text-dark">{{ $stats['legalization_stats']['total'] ?? 0 }}</div>
                                <div class="text-muted" style="font-size:.65rem;">Total</div>
                            </div>
                            <div class="col-3">
                                <div class="fw-bold fs-5 text-primary">{{ $stats['legalization_stats']['pending'] ?? 0 }}</div>
                                <div class="text-muted" style="font-size:.65rem;">Pending</div>
                            </div>
                            <div class="col-3">
                                <div class="fw-bold fs-5" style="color:#8b5cf6;">{{ $stats['legalization_stats']['processing'] ?? 0 }}</div>
                                <div class="text-muted" style="font-size:.65rem;">Proses</div>
                            </div>
                            <div class="col-3">
                                <div class="fw-bold fs-5 text-success">{{ $stats['legalization_stats']['completed'] ?? 0 }}</div>
                                <div class="text-muted" style="font-size:.65rem;">Selesai</div>
                            </div>
                        </div>
                        <a href="{{ route('my-legalizations.create') }}" class="btn btn-outline-success btn-sm w-100">
                            <i class="bi bi-plus-circle me-1"></i>Ajukan Legalisir
                        </a>
                    </div>
                </div>
            </div>

            {{-- Profile Summary + Export --}}
            <div class="col-lg-4">
                @if($profile)
                <div class="card border-0 shadow-sm mb-3" style="border-radius:12px;">
                    <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="fw-semibold mb-0"><i class="bi bi-person-circle me-2 text-info"></i>Profil Saya</h6>
                        <a href="{{ route('alumni-profile.edit') }}" class="text-primary" style="font-size:.75rem;">Edit</a>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                                 style="width:44px;height:44px;font-size:1.1rem;">
                                {{ strtoupper(substr($profile['full_name'] ?? 'A', 0, 1)) }}
                            </div>
                            <div>
                                <div class="fw-semibold text-dark" style="font-size:.85rem;">{{ $profile['full_name'] }}</div>
                                <div class="text-muted" style="font-size:.73rem;">{{ $profile['email'] }}</div>
                            </div>
                        </div>
                        <div class="row g-1">
                            <div class="col-6">
                                <div class="text-muted" style="font-size:.68rem;">Jurusan</div>
                                <div class="fw-semibold" style="font-size:.78rem;">{{ $profile['department'] ?? '—' }}</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted" style="font-size:.68rem;">Angkatan</div>
                                <div class="fw-semibold" style="font-size:.78rem;">{{ $profile['graduation_year'] ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Quick Export --}}
                <div class="card border-0 shadow-sm" style="border-radius:12px;">
                    <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                        <h6 class="fw-semibold mb-0"><i class="bi bi-download me-2 text-secondary"></i>Export Data Saya</h6>
                        <a href="{{ route('alumni.reports.index') }}" class="text-primary" style="font-size:.75rem;">Semua Laporan</a>
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-6">
                                <a href="{{ url('/my-export/profile') }}"
                                   class="d-flex flex-column align-items-center p-2 rounded-2 text-decoration-none text-center"
                                   style="background:#eff6ff;">
                                    <i class="bi bi-person-vcard text-primary mb-1"></i>
                                    <span class="text-primary" style="font-size:.68rem; font-weight:600;">Profil</span>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ url('/my-export/tracer') }}"
                                   class="d-flex flex-column align-items-center p-2 rounded-2 text-decoration-none text-center"
                                   style="background:#f0fdf4;">
                                    <i class="bi bi-clipboard-data text-success mb-1"></i>
                                    <span class="text-success" style="font-size:.68rem; font-weight:600;">Tracer</span>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ url('/my-export/achievements') }}"
                                   class="d-flex flex-column align-items-center p-2 rounded-2 text-decoration-none text-center"
                                   style="background:#fffbeb;">
                                    <i class="bi bi-trophy text-warning mb-1"></i>
                                    <span class="text-warning" style="font-size:.68rem; font-weight:600;">Prestasi</span>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ url('/my-export/legalization') }}"
                                   class="d-flex flex-column align-items-center p-2 rounded-2 text-decoration-none text-center"
                                   style="background:#fef2f2;">
                                    <i class="bi bi-file-earmark-pdf text-danger mb-1"></i>
                                    <span class="text-danger" style="font-size:.68rem; font-weight:600;">Legalisir</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Submissions + Featured Achievements --}}
        @if($recentSubmissions->isNotEmpty())
        <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
            <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                <h6 class="fw-semibold mb-0"><i class="bi bi-clock-history me-2 text-warning"></i>Prestasi Terbaru Saya</h6>
                <a href="{{ route('my-achievements.index') }}" class="text-primary" style="font-size:.75rem;">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @foreach($recentSubmissions as $item)
                    <a href="{{ route('my-achievements.show', $item) }}"
                       class="list-group-item list-group-item-action d-flex align-items-center justify-content-between px-4 py-2">
                        <div>
                            <div class="fw-semibold text-dark" style="font-size:.82rem;">{{ $item->title }}</div>
                            <div class="text-muted" style="font-size:.72rem;">{{ $item->created_at->format('d M Y') }}</div>
                        </div>
                        <span class="badge {{ $item->status_badge }}">{{ $item->status_label }}</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        @if($featuredAchievements->isNotEmpty())
        <div class="card border-0 shadow-sm" style="border-radius:12px;">
            <div class="card-header bg-white border-0 pt-3 pb-2 px-4 d-flex align-items-center justify-content-between">
                <h6 class="fw-semibold mb-0"><i class="bi bi-star me-2 text-warning"></i>Prestasi Unggulan Alumni</h6>
                <a href="{{ route('public-achievements.index') }}" class="text-primary" style="font-size:.75rem;">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($featuredAchievements as $item)
                    <div class="col-md-4">
                        <a href="{{ route('public-achievements.show', $item->slug) }}" class="card border shadow-sm h-100 text-decoration-none" style="border-radius:10px; transition: box-shadow .2s;" onmouseover="this.style.boxShadow='0 4px 20px rgba(0,0,0,.1)'" onmouseout="this.style.boxShadow=''">
                            <div class="card-body p-3">
                                <div class="d-flex gap-1 mb-2">
                                    <span class="badge {{ $item->type_badge }}">{{ $item->type_label }}</span>
                                    <span class="badge {{ $item->level_badge }}">{{ $item->level_label }}</span>
                                </div>
                                <h6 class="card-title fw-semibold text-dark" style="font-size:.82rem; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">{{ $item->title }}</h6>
                                <p class="text-muted mb-0" style="font-size:.73rem;">{{ $item->alumni?->full_name ?? '—' }}</p>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </div>
</x-app-layout>
