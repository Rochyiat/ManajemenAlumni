<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' — ' : '' }}{{ config('app.name', 'SIM Alumni') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
    @vite(['resources/js/app.js'])

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 64px;
            --sidebar-bg: #1e2a3a;
            --sidebar-hover: #2d3f55;
            --sidebar-active: #3b82f6;
            --sidebar-text: #cbd5e1;
            --sidebar-text-muted: #64748b;
            --topbar-height: 60px;
        }

        body { font-family: 'Figtree', sans-serif; background: #f1f5f9; }

        /* ── Sidebar ── */
        #sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            z-index: 1040;
            transition: width .25s ease, transform .25s ease;
            overflow: hidden;
            display: flex; flex-direction: column;
        }
        #sidebar.collapsed { width: var(--sidebar-collapsed-width); }

        .sidebar-brand {
            height: var(--topbar-height);
            display: flex; align-items: center; gap: 10px;
            padding: 0 16px;
            border-bottom: 1px solid rgba(255,255,255,.07);
            flex-shrink: 0;
            white-space: nowrap; overflow: hidden;
        }
        .sidebar-brand .brand-icon {
            width: 32px; height: 32px; border-radius: 8px;
            background: var(--sidebar-active);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; color: white; font-size: 1rem; font-weight: 700;
        }
        .sidebar-brand .brand-text { color: #f1f5f9; font-weight: 600; font-size: .9rem; }

        .sidebar-scroll { flex: 1; overflow-y: auto; overflow-x: hidden; padding: 8px 0 16px; }
        .sidebar-scroll::-webkit-scrollbar { width: 3px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 3px; }

        .sidebar-section-label {
            padding: 12px 16px 4px;
            font-size: .65rem; font-weight: 700; letter-spacing: .08em;
            color: var(--sidebar-text-muted); text-transform: uppercase;
            white-space: nowrap; overflow: hidden;
            transition: opacity .2s;
        }
        #sidebar.collapsed .sidebar-section-label { opacity: 0; }

        .sidebar-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 16px; margin: 1px 8px;
            border-radius: 8px; color: var(--sidebar-text);
            font-size: .83rem; font-weight: 500;
            text-decoration: none; white-space: nowrap;
            transition: background .15s, color .15s;
            position: relative;
        }
        .sidebar-item:hover { background: var(--sidebar-hover); color: #f1f5f9; }
        .sidebar-item.active { background: var(--sidebar-active); color: #fff; }
        .sidebar-item .si-icon { font-size: 1.05rem; flex-shrink: 0; width: 20px; text-align: center; }
        .sidebar-item .si-label { flex: 1; overflow: hidden; text-overflow: ellipsis; transition: opacity .2s; }
        .sidebar-item .si-badge { flex-shrink: 0; }
        #sidebar.collapsed .si-label,
        #sidebar.collapsed .si-badge,
        #sidebar.collapsed .sidebar-arrow { opacity: 0; pointer-events: none; }

        /* Tooltip on collapsed */
        #sidebar.collapsed .sidebar-item { justify-content: center; padding: 9px 0; margin: 1px 8px; }
        #sidebar.collapsed .sidebar-item[data-bs-toggle="tooltip"] { overflow: visible; }

        /* Sub-menu */
        .sidebar-submenu { padding: 0; list-style: none; margin: 0; overflow: hidden; }
        .sidebar-submenu .sidebar-item {
            padding-left: 42px; font-size: .8rem; font-weight: 400; color: #94a3b8;
        }
        .sidebar-submenu .sidebar-item:hover { color: #f1f5f9; }
        .sidebar-submenu .sidebar-item.active { background: rgba(59,130,246,.25); color: #93c5fd; }
        #sidebar.collapsed .sidebar-submenu { display: none !important; }

        .sidebar-arrow { transition: transform .2s; font-size: .7rem; }
        [aria-expanded="true"] .sidebar-arrow { transform: rotate(90deg); }

        /* ── Top Navbar ── */
        #topbar {
            position: fixed; top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            z-index: 1030;
            display: flex; align-items: center; gap: 12px;
            padding: 0 20px;
            transition: left .25s ease;
        }
        #sidebar.collapsed ~ #topbar,
        #sidebar.collapsed ~ #main-wrapper #topbar { left: var(--sidebar-collapsed-width); }
        body.sidebar-collapsed #topbar { left: var(--sidebar-collapsed-width); }

        .topbar-toggle { background: none; border: none; padding: 6px 8px; border-radius: 6px; color: #64748b; cursor: pointer; }
        .topbar-toggle:hover { background: #f1f5f9; color: #1e293b; }

        .topbar-title { font-weight: 600; font-size: .9rem; color: #1e293b; flex: 1; min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* Notification bell */
        .notif-bell { position: relative; }
        .notif-badge {
            position: absolute; top: -3px; right: -3px;
            min-width: 16px; height: 16px; border-radius: 8px;
            background: #ef4444; color: #fff;
            font-size: .6rem; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            padding: 0 3px; border: 2px solid #fff;
            line-height: 1;
        }

        /* ── Main wrapper ── */
        #main-wrapper {
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
            min-height: 100vh;
            transition: margin-left .25s ease;
        }
        body.sidebar-collapsed #main-wrapper { margin-left: var(--sidebar-collapsed-width); }

        #main-content { padding: 24px; }

        /* ── Breadcrumb ── */
        .breadcrumb { font-size: .78rem; margin-bottom: 0; }
        .breadcrumb-item a { color: #6366f1; text-decoration: none; }
        .breadcrumb-item a:hover { text-decoration: underline; }

        /* ── Page Header ── */
        .page-header { padding: 16px 24px; background: #fff; border-bottom: 1px solid #e2e8f0; }

        /* ── Notification dropdown ── */
        .notif-dropdown { width: 360px; max-width: 95vw; }
        .notif-item { display: flex; gap: 12px; padding: 12px 16px; border-bottom: 1px solid #f1f5f9; text-decoration: none; color: inherit; transition: background .12s; }
        .notif-item:hover { background: #f8fafc; }
        .notif-item.unread { background: #eff6ff; }
        .notif-icon { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: .9rem; }
        .notif-body .notif-title { font-size: .8rem; font-weight: 600; color: #1e293b; line-height: 1.3; }
        .notif-body .notif-msg { font-size: .75rem; color: #64748b; margin-top: 2px; line-height: 1.4; }
        .notif-body .notif-time { font-size: .7rem; color: #94a3b8; margin-top: 3px; }

        /* ── Flash messages ── */
        .flash-container { position: fixed; top: 72px; right: 20px; z-index: 9999; min-width: 280px; max-width: 400px; }

        /* ── Offcanvas override for mobile ── */
        @media (max-width: 991.98px) {
            #sidebar { transform: translateX(-100%); width: var(--sidebar-width) !important; }
            #sidebar.mobile-open { transform: translateX(0); }
            #topbar { left: 0 !important; }
            #main-wrapper { margin-left: 0 !important; }
            .sidebar-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 1039; display: none; }
            .sidebar-overlay.show { display: block; }
        }
    </style>
    @stack('styles')
</head>
<body class="{{ cookie('sidebar_collapsed') === '1' ? 'sidebar-collapsed' : '' }}">

<!-- ── Sidebar ── -->
<nav id="sidebar" class="{{ cookie('sidebar_collapsed') === '1' ? 'collapsed' : '' }}">
    <div class="sidebar-brand">
        <div class="brand-icon">S</div>
        <span class="brand-text">SIM Alumni</span>
    </div>
    <div class="sidebar-scroll">
        @auth
            @include('components.layout.sidebar')
        @endauth
    </div>
</nav>

<!-- Mobile overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ── Top Navbar ── -->
<div id="topbar">
    <button class="topbar-toggle" id="sidebarToggle" title="Toggle Sidebar">
        <i class="bi bi-list fs-5"></i>
    </button>

    <div class="topbar-title">
        @isset($pageTitle)
            {{ $pageTitle }}
        @else
            {{ config('app.name', 'SIM Alumni') }}
        @endisset
    </div>

    @auth
    <div class="d-flex align-items-center gap-2">

        <!-- Notification Bell -->
        <div class="dropdown notif-bell">
            <button class="topbar-toggle position-relative" data-bs-toggle="dropdown" data-bs-auto-close="outside" id="notifBtn" aria-label="Notifications">
                <i class="bi bi-bell fs-5"></i>
                @php $unread = auth()->user()->unreadNotifications()->count(); @endphp
                @if($unread > 0)
                <span class="notif-badge">{{ $unread > 99 ? '99+' : $unread }}</span>
                @endif
            </button>
            <div class="dropdown-menu dropdown-menu-end p-0 notif-dropdown shadow" style="border-radius:12px; overflow:hidden;">
                <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom bg-light">
                    <span class="fw-semibold" style="font-size:.85rem;">Notifikasi</span>
                    @if($unread > 0)
                    <form method="POST" action="{{ route('notifications.mark-all-read') }}">
                        @csrf
                        <button type="submit" class="btn btn-link btn-sm p-0 text-primary" style="font-size:.75rem;">Baca Semua</button>
                    </form>
                    @endif
                </div>
                <div style="max-height:380px; overflow-y:auto;">
                    @forelse(auth()->user()->notifications()->latest()->take(10)->get() as $notif)
                    @php $d = $notif->data; @endphp
                    <a href="{{ route('notifications.read', $notif->id) }}"
                       class="notif-item {{ is_null($notif->read_at) ? 'unread' : '' }}"
                       style="display:flex;">
                        <form method="POST" action="{{ route('notifications.read', $notif->id) }}" style="display:none;">@csrf</form>
                        <div class="notif-icon bg-{{ $d['color'] ?? 'secondary' }} bg-opacity-10 text-{{ $d['color'] ?? 'secondary' }}">
                            <i class="bi {{ $d['icon'] ?? 'bi-bell' }}"></i>
                        </div>
                        <div class="notif-body flex-1">
                            <div class="notif-title">{{ $d['title'] ?? '' }}</div>
                            <div class="notif-msg">{{ \Str::limit($d['message'] ?? '', 70) }}</div>
                            <div class="notif-time">{{ $notif->created_at->diffForHumans() }}</div>
                        </div>
                        @if(is_null($notif->read_at))
                        <div class="ms-1 flex-shrink-0">
                            <span class="d-inline-block rounded-circle bg-primary" style="width:7px;height:7px;margin-top:6px;"></span>
                        </div>
                        @endif
                    </a>
                    @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-bell-slash fs-3 d-block mb-2"></i>
                        <small>Tidak ada notifikasi</small>
                    </div>
                    @endforelse
                </div>
                <div class="text-center border-top py-2">
                    <a href="{{ route('notifications.index') }}" class="text-primary" style="font-size:.78rem; text-decoration:none;">
                        Lihat semua notifikasi
                    </a>
                </div>
            </div>
        </div>

        <!-- User Menu -->
        <div class="dropdown">
            <button class="btn btn-light btn-sm d-flex align-items-center gap-2 px-3 py-1" data-bs-toggle="dropdown" style="border-radius:20px; font-size:.82rem; border: 1px solid #e2e8f0;">
                <div class="rounded-circle bg-indigo d-flex align-items-center justify-content-center text-white fw-bold"
                     style="width:26px;height:26px;font-size:.7rem;background:#6366f1;flex-shrink:0;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                <i class="bi bi-chevron-down" style="font-size:.65rem;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow" style="border-radius:10px; min-width:200px; font-size:.83rem;">
                <li>
                    <div class="px-3 py-2 border-bottom">
                        <div class="fw-semibold text-dark" style="font-size:.82rem;">{{ auth()->user()->name }}</div>
                        <div class="text-muted" style="font-size:.73rem;">
                            {{ implode(', ', auth()->user()->getRoleNames()->toArray()) }}
                        </div>
                    </div>
                </li>
                <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                <li><a class="dropdown-item py-2" href="{{ route('notifications.index') }}"><i class="bi bi-bell me-2"></i>Notifikasi @if($unread > 0)<span class="badge bg-danger ms-1">{{ $unread }}</span>@endif</a></li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 text-danger" data-bs-toggle="modal" data-bs-target="#logoutModal">
                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
    @endauth
</div>

<!-- ── Main Wrapper ── -->
<div id="main-wrapper">

    <!-- Page Header + Breadcrumb -->
    @isset($header)
    <div class="page-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            @isset($breadcrumb)
                <nav aria-label="breadcrumb" class="mb-1">{{ $breadcrumb }}</nav>
            @endisset
            {{ $header }}
        </div>
        @isset($headerActions)
        <div class="d-flex gap-2">{{ $headerActions }}</div>
        @endisset
    </div>
    @endisset

    <!-- Flash Messages -->
    <div class="flash-container">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" style="border-radius:10px; font-size:.83rem;" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" style="border-radius:10px; font-size:.83rem;" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show shadow-sm" style="border-radius:10px; font-size:.83rem;" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
        </div>
        @endif
    </div>

    <!-- Page Content -->
    <main id="main-content">
        {{ $slot }}
    </main>
</div>

{{-- ── Logout Confirmation Modal ── --}}
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius:14px; border:0;">
            <div class="modal-body text-center py-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 mb-3"
                     style="width:56px; height:56px;">
                    <i class="bi bi-box-arrow-right fs-3 text-danger"></i>
                </div>
                <h6 class="fw-semibold mb-1" id="logoutModalLabel">Konfirmasi Keluar</h6>
                <p class="small text-muted mb-0">Apakah Anda yakin ingin keluar dari sistem?</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-4 px-4">
                <button type="button" class="btn btn-light btn-sm px-4" data-bs-dismiss="modal"
                        style="border-radius:8px;">Batal</button>
                <button type="button" class="btn btn-danger btn-sm px-4" id="confirmLogout"
                        style="border-radius:8px;">
                    <i class="bi bi-box-arrow-right me-1"></i>Ya, Keluar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
(function () {
    const sidebar  = document.getElementById('sidebar');
    const mainWrap = document.getElementById('main-wrapper');
    const topbar   = document.getElementById('topbar');
    const toggle   = document.getElementById('sidebarToggle');
    const overlay  = document.getElementById('sidebarOverlay');
    const isMobile = () => window.innerWidth < 992;

    function isCollapsed() {
        return sidebar.classList.contains('collapsed');
    }

    function saveState(collapsed) {
        document.cookie = 'sidebar_collapsed=' + (collapsed ? '1' : '0') + '; path=/; max-age=31536000';
        localStorage.setItem('sidebar_collapsed', collapsed ? '1' : '0');
    }

    toggle.addEventListener('click', function () {
        if (isMobile()) {
            // Mobile: offcanvas behaviour
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('show');
        } else {
            // Desktop: collapse/expand
            const nowCollapsed = !isCollapsed();
            sidebar.classList.toggle('collapsed', nowCollapsed);
            document.body.classList.toggle('sidebar-collapsed', nowCollapsed);
            saveState(nowCollapsed);
            // Update tooltips
            refreshTooltips();
        }
    });

    overlay.addEventListener('click', function () {
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('show');
    });

    // Init Bootstrap tooltips on sidebar items (shown only when collapsed)
    function refreshTooltips() {
        document.querySelectorAll('#sidebar .sidebar-item[title]').forEach(el => {
            const existing = bootstrap.Tooltip.getInstance(el);
            if (isCollapsed()) {
                if (!existing) new bootstrap.Tooltip(el, { placement: 'right', trigger: 'hover' });
            } else {
                if (existing) existing.dispose();
            }
        });
    }

    // Auto-dismiss flash messages after 4s
    document.querySelectorAll('.flash-container .alert').forEach(function (el) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
            bsAlert.close();
        }, 4000);
    });

    // Notification bell - mark as read via POST on click
    document.querySelectorAll('.notif-item').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            const form = el.querySelector('form');
            if (form) form.submit();
        });
    });

    refreshTooltips();

    // ── Logout confirmation modal ──
    let logoutForm = null;

    document.querySelectorAll('form[action="{{ route('logout') }}"] button[data-bs-target="#logoutModal"]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            logoutForm = btn.closest('form');
            const modal = new bootstrap.Modal(document.getElementById('logoutModal'));
            modal.show();
        });
    });

    document.getElementById('confirmLogout').addEventListener('click', function () {
        if (logoutForm) {
            logoutForm.submit();
        }
    });

    // ── Sidebar: preserve scroll position & prevent hash-jump ──

    const sidebarScroll = document.querySelector('.sidebar-scroll');

    // Restore scroll position
    const savedTop = sessionStorage.getItem('sidebar_scroll_top');
    if (savedTop && sidebarScroll) {
        sidebarScroll.scrollTop = parseInt(savedTop, 10);
    }

    // Save scroll position before page unload
    window.addEventListener('beforeunload', function () {
        if (sidebarScroll) {
            sessionStorage.setItem('sidebar_scroll_top', sidebarScroll.scrollTop);
        }
    });

    // Prevent hash scrolling from collapse toggles
    document.querySelectorAll('#sidebar [data-bs-toggle="collapse"][href^="#"]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
        });
    });
})();
</script>

@stack('scripts')
</body>
</html>
