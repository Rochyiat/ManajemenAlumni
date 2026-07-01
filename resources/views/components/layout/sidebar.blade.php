@php
    $user = auth()->user();
    $isAdmin    = $user->hasRole('Administrator');
    $isOperator = $user->hasRole('Operator');
    $isPrincipal = $user->hasRole('Kepala Sekolah');
    $isAlumni   = $user->hasRole('Alumni');
    $isAdminOrOp = $isAdmin || $isOperator;
    $unread = $user->unreadNotifications()->count();

    // Helper: is any route in list active?
    $active = fn($routes) => collect((array)$routes)->contains(fn($r) => request()->routeIs($r));
@endphp

{{-- ═══════════════════════════════════════ --}}
{{-- DASHBOARD --}}
{{-- ═══════════════════════════════════════ --}}
<div class="sidebar-section-label">Dashboard</div>

<a href="{{ route('dashboard') }}"
   class="sidebar-item {{ $active('dashboard') ? 'active' : '' }}"
   title="Dashboard">
    <i class="bi bi-speedometer2 si-icon"></i>
    <span class="si-label">Dashboard</span>
</a>

{{-- ═══════════════════════════════════════ --}}
{{-- ADMIN / OPERATOR MENU --}}
{{-- ═══════════════════════════════════════ --}}
@if($isAdminOrOp)

<div class="sidebar-section-label">Data Master</div>

@canany(['view departments','view graduation years','view classes'])
<a class="sidebar-item {{ $active(['departments.*','graduation-years.*','classes.*']) ? 'active' : '' }}"
   data-bs-toggle="collapse" href="#menuMasterData" role="button"
   aria-expanded="{{ $active(['departments.*','graduation-years.*','classes.*']) ? 'true' : 'false' }}"
   title="Master Data">
    <i class="bi bi-database si-icon"></i>
    <span class="si-label">Master Data</span>
    <i class="bi bi-chevron-right sidebar-arrow si-badge"></i>
</a>
<ul class="sidebar-submenu collapse {{ $active(['departments.*','graduation-years.*','classes.*']) ? 'show' : '' }}" id="menuMasterData">
    @can('view departments')
    <li><a href="{{ route('departments.index') }}" class="sidebar-item {{ $active('departments.*') ? 'active' : '' }}">
        <i class="bi bi-building si-icon"></i><span class="si-label">Jurusan</span>
    </a></li>
    @endcan
    @can('view graduation years')
    <li><a href="{{ route('graduation-years.index') }}" class="sidebar-item {{ $active('graduation-years.*') ? 'active' : '' }}">
        <i class="bi bi-calendar3 si-icon"></i><span class="si-label">Tahun Lulus</span>
    </a></li>
    @endcan
    @can('view classes')
    <li><a href="{{ route('classes.index') }}" class="sidebar-item {{ $active('classes.*') ? 'active' : '' }}">
        <i class="bi bi-diagram-3 si-icon"></i><span class="si-label">Kelas</span>
    </a></li>
    @endcan
</ul>
@endcanany

<div class="sidebar-section-label">Manajemen Alumni</div>

@can('view alumni')
<a href="{{ route('alumni-management.index') }}"
   class="sidebar-item {{ $active('alumni-management.*') ? 'active' : '' }}"
   title="Data Alumni">
    <i class="bi bi-people si-icon"></i>
    <span class="si-label">Data Alumni</span>
</a>
@endcan

@can('manage tracer study')
<a href="{{ route('tracer-study-admin.index') }}"
   class="sidebar-item {{ $active('tracer-study-admin.*') ? 'active' : '' }}"
   title="Tracer Study">
    <i class="bi bi-clipboard-data si-icon"></i>
    <span class="si-label">Tracer Study</span>
</a>
@endcan

@can('view achievements')
<a class="sidebar-item {{ $active(['achievements.*','achievement-reviews.*']) ? 'active' : '' }}"
   data-bs-toggle="collapse" href="#menuAchievements" role="button"
   aria-expanded="{{ $active(['achievements.*','achievement-reviews.*']) ? 'true' : 'false' }}"
   title="Prestasi">
    <i class="bi bi-award si-icon"></i>
    <span class="si-label">Prestasi Alumni</span>
    <i class="bi bi-chevron-right sidebar-arrow si-badge"></i>
</a>
<ul class="sidebar-submenu collapse {{ $active(['achievements.*','achievement-reviews.*']) ? 'show' : '' }}" id="menuAchievements">
    <li><a href="{{ route('achievements.index') }}" class="sidebar-item {{ $active('achievements.*') ? 'active' : '' }}">
        <i class="bi bi-list-ul si-icon"></i><span class="si-label">Semua Prestasi</span>
    </a></li>
    <li><a href="{{ route('achievement-reviews.index') }}" class="sidebar-item {{ $active('achievement-reviews.*') ? 'active' : '' }}">
        <i class="bi bi-check2-circle si-icon"></i><span class="si-label">Review Panel</span>
    </a></li>
</ul>
@endcan

@can('view legalizations')
<a class="sidebar-item {{ $active(['legalization-workflow.*','admin-legalizations.*']) ? 'active' : '' }}"
   data-bs-toggle="collapse" href="#menuLegal" role="button"
   aria-expanded="{{ $active(['legalization-workflow.*','admin-legalizations.*']) ? 'true' : 'false' }}"
   title="Legalisir">
    <i class="bi bi-file-earmark-check si-icon"></i>
    <span class="si-label">Legalisir</span>
    <i class="bi bi-chevron-right sidebar-arrow si-badge"></i>
</a>
<ul class="sidebar-submenu collapse {{ $active(['legalization-workflow.*','admin-legalizations.*']) ? 'show' : '' }}" id="menuLegal">
    <li><a href="{{ route('legalization-workflow.index') }}" class="sidebar-item {{ $active('legalization-workflow.index') ? 'active' : '' }}">
        <i class="bi bi-hourglass-split si-icon"></i><span class="si-label">Pending Review</span>
    </a></li>
    <li><a href="{{ route('legalization-workflow.processing') }}" class="sidebar-item {{ $active('legalization-workflow.processing') ? 'active' : '' }}">
        <i class="bi bi-gear si-icon"></i><span class="si-label">Diproses</span>
    </a></li>
    <li><a href="{{ route('admin-legalizations.index') }}" class="sidebar-item {{ $active('admin-legalizations.*') ? 'active' : '' }}">
        <i class="bi bi-archive si-icon"></i><span class="si-label">Semua Permintaan</span>
    </a></li>
</ul>
@endcan

<div class="sidebar-section-label">Konten</div>

@can('view jobs')
<a href="{{ route('jobs.index') }}"
   class="sidebar-item {{ $active('jobs.*') ? 'active' : '' }}"
   title="Portal Karir">
    <i class="bi bi-briefcase si-icon"></i>
    <span class="si-label">Portal Karir</span>
</a>
@endcan

@can('view news')
<a href="{{ route('news.index') }}"
   class="sidebar-item {{ $active('news.*') ? 'active' : '' }}"
   title="Berita">
    <i class="bi bi-newspaper si-icon"></i>
    <span class="si-label">Berita</span>
</a>
@endcan

<div class="sidebar-section-label">Analitik</div>

@if($isAdmin)
<a href="{{ route('admin.statistics.index') }}"
   class="sidebar-item {{ $active('admin.statistics.*') ? 'active' : '' }}"
   title="Statistik">
    <i class="bi bi-graph-up si-icon"></i>
    <span class="si-label">Statistik</span>
</a>
<a href="{{ route('admin.reports.index') }}"
   class="sidebar-item {{ $active('admin.reports.*') ? 'active' : '' }}"
   title="Laporan">
    <i class="bi bi-file-earmark-bar-graph si-icon"></i>
    <span class="si-label">Laporan</span>
</a>
@elseif($isOperator)
<a href="{{ route('operator.statistics.index') }}"
   class="sidebar-item {{ $active('operator.statistics.*') ? 'active' : '' }}"
   title="Statistik">
    <i class="bi bi-graph-up si-icon"></i>
    <span class="si-label">Statistik</span>
</a>
<a href="{{ route('operator.reports.index') }}"
   class="sidebar-item {{ $active('operator.reports.*') ? 'active' : '' }}"
   title="Laporan">
    <i class="bi bi-file-earmark-bar-graph si-icon"></i>
    <span class="si-label">Laporan</span>
</a>
@endif

@endif {{-- end isAdminOrOp --}}

{{-- ═══════════════════════════════════════ --}}
{{-- PRINCIPAL MENU --}}
{{-- ═══════════════════════════════════════ --}}
@if($isPrincipal)

<div class="sidebar-section-label">Eksekutif</div>

<a href="{{ route('principal.statistics.index') }}"
   class="sidebar-item {{ $active('principal.statistics.*') ? 'active' : '' }}"
   title="Executive Dashboard">
    <i class="bi bi-graph-up-arrow si-icon"></i>
    <span class="si-label">Executive Dashboard</span>
</a>
<a href="{{ route('principal.reports.index') }}"
   class="sidebar-item {{ $active('principal.reports.*') ? 'active' : '' }}"
   title="Laporan">
    <i class="bi bi-file-earmark-bar-graph si-icon"></i>
    <span class="si-label">Laporan</span>
</a>

<div class="sidebar-section-label">Informasi</div>

<a href="{{ route('public-jobs.index') }}"
   class="sidebar-item {{ $active('public-jobs.*') ? 'active' : '' }}"
   title="Portal Karir">
    <i class="bi bi-briefcase si-icon"></i>
    <span class="si-label">Portal Karir</span>
</a>
<a href="{{ route('public-news.index') }}"
   class="sidebar-item {{ $active('public-news.*') ? 'active' : '' }}"
   title="Berita">
    <i class="bi bi-newspaper si-icon"></i>
    <span class="si-label">Berita</span>
</a>
<a href="{{ route('public-achievements.index') }}"
   class="sidebar-item {{ $active('public-achievements.*') ? 'active' : '' }}"
   title="Prestasi Alumni">
    <i class="bi bi-award si-icon"></i>
    <span class="si-label">Prestasi Alumni</span>
</a>

@endif {{-- end isPrincipal --}}

{{-- ═══════════════════════════════════════ --}}
{{-- ALUMNI MENU --}}
{{-- ═══════════════════════════════════════ --}}
@if($isAlumni)

<div class="sidebar-section-label">Profil & Karir</div>

<a href="{{ route('alumni-profile.index') }}"
   class="sidebar-item {{ $active('alumni-profile.*') ? 'active' : '' }}"
   title="Profil Saya">
    <i class="bi bi-person-circle si-icon"></i>
    <span class="si-label">Profil Saya</span>
</a>
<a href="{{ route('tracer-study.index') }}"
   class="sidebar-item {{ $active('tracer-study.*') ? 'active' : '' }}"
   title="Tracer Study">
    <i class="bi bi-clipboard-check si-icon"></i>
    <span class="si-label">Tracer Study</span>
</a>
<a href="{{ route('public-jobs.index') }}"
   class="sidebar-item {{ $active('public-jobs.*') ? 'active' : '' }}"
   title="Portal Karir">
    <i class="bi bi-briefcase si-icon"></i>
    <span class="si-label">Portal Karir</span>
</a>

<div class="sidebar-section-label">Prestasi & Dokumen</div>

<a href="{{ route('my-achievements.index') }}"
   class="sidebar-item {{ $active('my-achievements.*') ? 'active' : '' }}"
   title="Prestasi Saya">
    <i class="bi bi-trophy si-icon"></i>
    <span class="si-label">Prestasi Saya</span>
</a>
<a href="{{ route('my-legalizations.index') }}"
   class="sidebar-item {{ $active('my-legalizations.*') ? 'active' : '' }}"
   title="Legalisir">
    <i class="bi bi-file-earmark-text si-icon"></i>
    <span class="si-label">Legalisir Online</span>
</a>

<div class="sidebar-section-label">Informasi</div>

<a href="{{ route('public-news.index') }}"
   class="sidebar-item {{ $active('public-news.*') ? 'active' : '' }}"
   title="Berita">
    <i class="bi bi-newspaper si-icon"></i>
    <span class="si-label">Berita</span>
</a>
<a href="{{ route('public-achievements.index') }}"
   class="sidebar-item {{ $active('public-achievements.*') ? 'active' : '' }}"
   title="Prestasi Alumni">
    <i class="bi bi-award si-icon"></i>
    <span class="si-label">Semua Prestasi</span>
</a>

<div class="sidebar-section-label">Laporan</div>

<a href="{{ route('alumni.statistics.index') }}"
   class="sidebar-item {{ $active('alumni.statistics.*') ? 'active' : '' }}"
   title="Statistik Saya">
    <i class="bi bi-bar-chart si-icon"></i>
    <span class="si-label">Statistik Saya</span>
</a>
<a href="{{ route('alumni.reports.index') }}"
   class="sidebar-item {{ $active('alumni.reports.*') ? 'active' : '' }}"
   title="Laporan Saya">
    <i class="bi bi-file-earmark-arrow-down si-icon"></i>
    <span class="si-label">Laporan Saya</span>
</a>

@endif {{-- end isAlumni --}}

{{-- ═══════════════════════════════════════ --}}
{{-- SYSTEM (all roles) --}}
{{-- ═══════════════════════════════════════ --}}
<div class="sidebar-section-label">Sistem</div>

<a href="{{ route('notifications.index') }}"
   class="sidebar-item {{ $active('notifications.*') ? 'active' : '' }}"
   title="Notifikasi">
    <i class="bi bi-bell si-icon"></i>
    <span class="si-label">Notifikasi</span>
    @if($unread > 0)
    <span class="badge bg-danger si-badge" style="font-size:.65rem;">{{ $unread > 99 ? '99+' : $unread }}</span>
    @endif
</a>

@if($isAdmin)
<a href="{{ route('admin.audit-logs.index') }}"
   class="sidebar-item {{ $active('admin.audit-logs.*') ? 'active' : '' }}"
   title="Activity Logs">
    <i class="bi bi-shield-check si-icon"></i>
    <span class="si-label">Activity Logs</span>
</a>
@endif

<a href="{{ route('profile.edit') }}"
   class="sidebar-item {{ $active('profile.*') ? 'active' : '' }}"
   title="Pengaturan Akun">
    <i class="bi bi-gear si-icon"></i>
    <span class="si-label">Pengaturan Akun</span>
</a>

<div class="mt-2 mx-2">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="sidebar-item w-100 border-0 text-start"
                style="background:none; color:#f87171; cursor:pointer;"
                title="Keluar"
                data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="bi bi-box-arrow-right si-icon"></i>
            <span class="si-label">Keluar</span>
        </button>
    </form>
</div>
