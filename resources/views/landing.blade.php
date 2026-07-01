<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="School Alumni Management Information System - Connect, grow, and celebrate alumni achievements.">

    <title>{{ config('app.name', 'SIM Alumni') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Figtree', sans-serif; }

        /* Hero gradient background */
        .hero-section {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 50%, #1e3a5f 100%);
        }

        /* Stat cards hover lift */
        .stat-card { transition: transform .2s, box-shadow .2s; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.12) !important; }

        /* Content cards hover lift */
        .content-card { transition: transform .2s, box-shadow .2s; }
        .content-card:hover { transform: translateY(-3px); box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.12) !important; }

        /* Card image zoom on hover */
        .card-img-hover { overflow: hidden; }
        .card-img-hover img { transition: transform .35s ease; }
        .content-card:hover .card-img-hover img { transform: scale(1.05); }

        /* Image placeholder */
        .img-placeholder {
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #e0e7ff 0%, #ede9fe 100%);
        }

        /* CTA section */
        .cta-section {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 50%, #1e3a5f 100%);
        }

        /* Footer */
        .footer-section { background: #111827; }

        /* Navbar brand icon */
        .brand-icon {
            width: 36px; height: 36px; border-radius: 8px;
            background: #6366f1;
            display: inline-flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: .95rem;
            flex-shrink: 0;
        }

        /* Section headings */
        .section-eyebrow {
            font-size: .78rem; font-weight: 700; letter-spacing: .1em;
            text-transform: uppercase; color: #6366f1;
        }

        /* Feature icon circles */
        .feature-icon-wrap {
            width: 52px; height: 52px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 1.35rem;
        }
    </style>
</head>
<body class="bg-light">

{{-- ═══════════════════════════════════════════════════
     NAVBAR
═══════════════════════════════════════════════════ --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">

        {{-- Brand --}}
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('landing') }}">
            <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
            {{ config('app.name', 'SIM Alumni') }}
        </a>

        {{-- Hamburger toggler --}}
        <button class="navbar-toggler border-0" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Nav links --}}
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="{{ route('landing') }}">
                        <i class="bi bi-house me-1"></i>Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="{{ route('public-achievements.index') }}">
                        <i class="bi bi-trophy me-1"></i>Achievements
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="{{ route('login') }}">
                        <i class="bi bi-newspaper me-1"></i>News
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="{{ route('login') }}">
                        <i class="bi bi-briefcase me-1"></i>Career
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-medium" href="#contact">
                        <i class="bi bi-envelope me-1"></i>Contact
                    </a>
                </li>
            </ul>

            {{-- Auth buttons --}}
            <div class="d-flex align-items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary px-4">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary px-4">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
{{-- END NAVBAR --}}


{{-- ═══════════════════════════════════════════════════
     HERO SECTION
═══════════════════════════════════════════════════ --}}
<section class="hero-section text-white py-5">
    <div class="container py-4 py-lg-5">
        <div class="row align-items-center g-5">

            {{-- Left: text --}}
            <div class="col-lg-6">
                <p class="section-eyebrow text-info mb-2">
                    <i class="bi bi-mortarboard me-1"></i>School Alumni Portal
                </p>
                <h1 class="display-4 fw-bold lh-sm mb-4">
                    Sistem Informasi<br>
                    <span class="text-info">Manajemen Alumni</span>
                </h1>
                <p class="lead text-white-50 mb-4">
                    Terhubung dengan sesama alumni, pantau perkembangan karir, rayakan prestasi,
                    dan tetap update dengan berita terbaru sekolah. Bersama membangun komunitas alumni yang lebih kuat.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg px-4 fw-semibold">
                            <i class="bi bi-speedometer2 me-2"></i>Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light btn-lg px-4 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login Sekarang
                        </a>
                        <a href="{{ route('public-achievements.index') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-trophy me-2"></i>Lihat Prestasi
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Right: illustration placeholder --}}
            <div class="col-lg-6 d-none d-lg-flex justify-content-center">
                <div class="rounded-4 bg-white bg-opacity-10 p-5 text-center" style="width:380px; border: 2px dashed rgba(255,255,255,.25);">
                    <i class="bi bi-people-fill text-info" style="font-size:6rem;"></i>
                    <p class="mt-3 mb-0 text-white-50 small">Alumni Community Portal</p>
                </div>
            </div>

        </div>
    </div>
</section>
{{-- END HERO --}}

{{-- ═══════════════════════════════════════════════════
     STATISTICS SECTION
═══════════════════════════════════════════════════ --}}
<section class="py-5 bg-white border-bottom">
    <div class="container">
        <div class="text-center mb-4">
            <p class="section-eyebrow">Statistik Kami</p>
            <h2 class="fw-bold">Alumni dalam Angka</h2>
        </div>
        <div class="row g-4 justify-content-center">

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card stat-card border-0 shadow-sm h-100 text-center p-4 rounded-3">
                    <div class="mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary"
                              style="width:56px;height:56px;font-size:1.5rem;">
                            <i class="bi bi-people-fill"></i>
                        </span>
                    </div>
                    <h2 class="fw-bold text-primary mb-1">{{ number_format($stats['total_alumni']) }}</h2>
                    <p class="text-muted mb-0 small fw-medium">Total Alumni</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card stat-card border-0 shadow-sm h-100 text-center p-4 rounded-3">
                    <div class="mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success"
                              style="width:56px;height:56px;font-size:1.5rem;">
                            <i class="bi bi-trophy-fill"></i>
                        </span>
                    </div>
                    <h2 class="fw-bold text-success mb-1">{{ number_format($stats['total_achievements']) }}</h2>
                    <p class="text-muted mb-0 small fw-medium">Total Prestasi</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card stat-card border-0 shadow-sm h-100 text-center p-4 rounded-3">
                    <div class="mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10 text-warning"
                              style="width:56px;height:56px;font-size:1.5rem;">
                            <i class="bi bi-star-fill"></i>
                        </span>
                    </div>
                    <h2 class="fw-bold text-warning mb-1">{{ number_format($stats['featured_achievements']) }}</h2>
                    <p class="text-muted mb-0 small fw-medium">Prestasi Unggulan</p>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card stat-card border-0 shadow-sm h-100 text-center p-4 rounded-3">
                    <div class="mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger bg-opacity-10 text-danger"
                              style="width:56px;height:56px;font-size:1.5rem;">
                            <i class="bi bi-newspaper"></i>
                        </span>
                    </div>
                    <h2 class="fw-bold text-danger mb-1">{{ number_format($stats['total_news']) }}</h2>
                    <p class="text-muted mb-0 small fw-medium">Berita & Artikel</p>
                </div>
            </div>

        </div>
    </div>
</section>
{{-- END STATISTICS --}}


{{-- ═══════════════════════════════════════════════════
     FEATURED ACHIEVEMENTS
═══════════════════════════════════════════════════ --}}
@if($featuredAchievements->isNotEmpty())
<section class="py-5 bg-light" id="achievements">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
            <div>
                <p class="section-eyebrow mb-1"><i class="bi bi-trophy me-1"></i>Prestasi Alumni</p>
                <h2 class="fw-bold mb-1">Prestasi Unggulan</h2>
                <p class="text-muted mb-0">Merayakan pencapaian luar biasa dari komunitas alumni kami.</p>
            </div>
            <a href="{{ route('public-achievements.index') }}" class="btn btn-outline-primary">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($featuredAchievements as $item)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card content-card border-0 shadow-sm h-100 rounded-3">

                    {{-- Card image --}}
                    <div class="card-img-hover" style="height:200px;">
                        @if($item->photo)
                            <img src="{{ $item->photo_url }}"
                                 alt="{{ $item->title }}"
                                 class="w-100 h-100"
                                 style="object-fit:cover;">
                        @else
                            <div class="img-placeholder w-100 h-100">
                                <i class="bi bi-trophy text-primary" style="font-size:3.5rem; opacity:.4;"></i>
                            </div>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        {{-- Badges --}}
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-medium">
                                {{ $item->type_label }}
                            </span>
                            <span class="badge bg-success bg-opacity-10 text-success fw-medium">
                                {{ $item->level_label }}
                            </span>
                            <span class="badge bg-warning bg-opacity-10 text-warning fw-medium">
                                <i class="bi bi-star-fill me-1" style="font-size:.65rem;"></i>Unggulan
                            </span>
                        </div>

                        {{-- Title --}}
                        <h5 class="card-title fw-bold mb-2" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                            {{ $item->title }}
                        </h5>

                        {{-- Alumni & Year --}}
                        <div class="d-flex align-items-center justify-content-between text-muted small mb-3">
                            <span><i class="bi bi-person me-1"></i>{{ $item->alumni?->full_name ?? 'Unknown' }}</span>
                            @if($item->year)
                                <span><i class="bi bi-calendar me-1"></i>{{ $item->year }}</span>
                            @endif
                        </div>

                        {{-- Spacer + button --}}
                        <div class="mt-auto">
                            <a href="{{ route('public-achievements.show', $item->slug) }}"
                               class="btn btn-outline-primary btn-sm w-100">
                                <i class="bi bi-eye me-1"></i>Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
{{-- END ACHIEVEMENTS --}}

{{-- ═══════════════════════════════════════════════════
     LATEST NEWS
═══════════════════════════════════════════════════ --}}
@if($latestNews->isNotEmpty())
<section class="py-5 bg-white" id="news">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
            <div>
                <p class="section-eyebrow mb-1"><i class="bi bi-newspaper me-1"></i>Berita Terkini</p>
                <h2 class="fw-bold mb-1">Berita & Informasi</h2>
                <p class="text-muted mb-0">Tetap update dengan informasi terbaru dari sekolah dan komunitas alumni.</p>
            </div>
            <a href="{{ route('login') }}" class="btn btn-outline-primary">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($latestNews as $item)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card content-card border-0 shadow-sm h-100 rounded-3">

                    {{-- Card image --}}
                    <div class="card-img-hover" style="height:200px;">
                        @if($item->featured_image)
                            <img src="{{ $item->featured_image_url }}"
                                 alt="{{ $item->title }}"
                                 class="w-100 h-100"
                                 style="object-fit:cover;">
                        @else
                            <div class="img-placeholder w-100 h-100" style="background: linear-gradient(135deg,#f1f5f9 0%,#e2e8f0 100%);">
                                <i class="bi bi-newspaper text-secondary" style="font-size:3.5rem; opacity:.3;"></i>
                            </div>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column p-4">
                        {{-- Category badge --}}
                        <div class="mb-3">
                            <span class="badge bg-info bg-opacity-10 text-info fw-medium">
                                {{ $item->category_label }}
                            </span>
                        </div>

                        {{-- Title --}}
                        <h5 class="card-title fw-bold mb-2" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                            {{ $item->title }}
                        </h5>

                        {{-- Excerpt --}}
                        @if($item->excerpt)
                            <p class="text-muted small mb-3" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                                {{ $item->excerpt }}
                            </p>
                        @endif

                        {{-- Author & Date --}}
                        <div class="d-flex align-items-center justify-content-between text-muted small mb-3">
                            <span><i class="bi bi-person me-1"></i>{{ $item->author?->name ?? 'Unknown' }}</span>
                            @if($item->published_at)
                                <span><i class="bi bi-calendar me-1"></i>{{ $item->published_at->format('d M Y') }}</span>
                            @endif
                        </div>

                        {{-- Button --}}
                        <div class="mt-auto">
                            <a href="{{ route('login') }}"
                               class="btn btn-outline-info btn-sm w-100">
                                <i class="bi bi-book me-1"></i>Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif
{{-- END NEWS --}}


{{-- ═══════════════════════════════════════════════════
     CAREER OPPORTUNITIES
═══════════════════════════════════════════════════ --}}
<section class="py-5 bg-light" id="career">
    <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
            <div>
                <p class="section-eyebrow mb-1"><i class="bi bi-briefcase me-1"></i>Portal Karir</p>
                <h2 class="fw-bold mb-1">Lowongan Pekerjaan</h2>
                <p class="text-muted mb-0">Temukan peluang karir dari perusahaan mitra dan alumni kami.</p>
            </div>
            <a href="{{ route('login') }}" class="btn btn-outline-primary">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        {{-- Teaser cards – static placeholders because jobs require auth --}}
        <div class="row g-4">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 rounded-3 p-4 text-center d-flex flex-column align-items-center justify-content-center"
                     style="min-height:220px;">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary mb-3"
                          style="width:64px;height:64px;font-size:1.8rem;">
                        <i class="bi bi-lock-fill"></i>
                    </span>
                    <h6 class="fw-bold mb-1">Login untuk Melihat Lowongan</h6>
                    <p class="text-muted small mb-3">Masuk ke akun Anda untuk melihat dan melamar lowongan pekerjaan eksklusif.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm px-4">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login Sekarang
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4 d-none d-md-block">
                <div class="card border-0 shadow-sm h-100 rounded-3 p-4 d-flex flex-column justify-content-center"
                     style="min-height:220px; background: linear-gradient(135deg,#eff6ff,#e0e7ff);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-primary shadow-sm"
                              style="width:48px;height:48px;font-size:1.2rem; flex-shrink:0;">
                            <i class="bi bi-building"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0 text-primary">Bergabung sebagai Alumni</h6>
                            <small class="text-muted">Akses ratusan lowongan eksklusif</small>
                        </div>
                    </div>
                    <ul class="list-unstyled text-muted small mb-0">
                        <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Posting & lamar lowongan</li>
                        <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Notifikasi pekerjaan terbaru</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Jaringan sesama alumni</li>
                    </ul>
                </div>
            </div>

            <div class="col-12 col-lg-4 d-none d-lg-block">
                <div class="card border-0 shadow-sm h-100 rounded-3 p-4 d-flex flex-column justify-content-center"
                     style="min-height:220px; background: linear-gradient(135deg,#f0fdf4,#dcfce7);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-success shadow-sm"
                              style="width:48px;height:48px;font-size:1.2rem; flex-shrink:0;">
                            <i class="bi bi-graph-up-arrow"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0 text-success">Karir Lebih Baik</h6>
                            <small class="text-muted">Berkembang bersama komunitas</small>
                        </div>
                    </div>
                    <ul class="list-unstyled text-muted small mb-0">
                        <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Update profil profesional</li>
                        <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i>Tracer study karir</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Mentoring sesama alumni</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
{{-- END CAREER --}}

{{-- ═══════════════════════════════════════════════════
     CALL TO ACTION
═══════════════════════════════════════════════════ --}}
<section class="cta-section py-5 text-white">
    <div class="container py-3">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <p class="section-eyebrow text-info mb-2">
                    <i class="bi bi-people-fill me-1"></i>Komunitas Alumni
                </p>
                <h2 class="display-5 fw-bold mb-3">Bergabung dengan Komunitas Alumni Kami</h2>
                <p class="lead text-white-50 mb-4">
                    Tetap terhubung dengan sekolah dan sesama alumni. Bagikan pengalaman,
                    rayakan prestasi, dan raih peluang karir bersama.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg px-5 fw-semibold">
                            <i class="bi bi-speedometer2 me-2"></i>Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light btn-lg px-5 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login Sekarang
                        </a>
                        <a href="{{ route('public-achievements.index') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-trophy me-2"></i>Lihat Prestasi
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>
{{-- END CTA --}}

{{-- ═══════════════════════════════════════════════════
     FOOTER
═══════════════════════════════════════════════════ --}}
<footer class="footer-section text-white pt-5 pb-4" id="contact">
    <div class="container">
        <div class="row g-5 mb-4">

            {{-- Brand & description --}}
            <div class="col-12 col-md-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="brand-icon"><i class="bi bi-mortarboard-fill"></i></span>
                    <span class="fw-bold fs-5">{{ config('app.name', 'SIM Alumni') }}</span>
                </div>
                <p class="text-white-50 small mb-3">
                    Sistem Informasi Manajemen Alumni — menghubungkan alumni, merayakan prestasi,
                    dan membangun komunitas yang lebih kuat.
                </p>
                {{-- Social media placeholders --}}
                <div class="d-flex gap-2">
                    <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle p-2" aria-label="Facebook" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle p-2" aria-label="Instagram" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle p-2" aria-label="YouTube" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;">
                        <i class="bi bi-youtube"></i>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="col-6 col-md-2">
                <h6 class="fw-semibold mb-3 text-white">Tautan Cepat</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2">
                        <a href="{{ route('landing') }}" class="text-white-50 text-decoration-none hover-white">
                            <i class="bi bi-chevron-right me-1" style="font-size:.7rem;"></i>Beranda
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('public-achievements.index') }}" class="text-white-50 text-decoration-none">
                            <i class="bi bi-chevron-right me-1" style="font-size:.7rem;"></i>Prestasi
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('login') }}" class="text-white-50 text-decoration-none">
                            <i class="bi bi-chevron-right me-1" style="font-size:.7rem;"></i>Berita
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('login') }}" class="text-white-50 text-decoration-none">
                            <i class="bi bi-chevron-right me-1" style="font-size:.7rem;"></i>Karir
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Account --}}
            <div class="col-6 col-md-2">
                <h6 class="fw-semibold mb-3 text-white">Akun</h6>
                <ul class="list-unstyled small">
                    @auth
                        <li class="mb-2">
                            <a href="{{ route('dashboard') }}" class="text-white-50 text-decoration-none">
                                <i class="bi bi-chevron-right me-1" style="font-size:.7rem;"></i>Dashboard
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('profile.edit') }}" class="text-white-50 text-decoration-none">
                                <i class="bi bi-chevron-right me-1" style="font-size:.7rem;"></i>Profil Saya
                            </a>
                        </li>
                    @else
                        <li class="mb-2">
                            <a href="{{ route('login') }}" class="text-white-50 text-decoration-none">
                                <i class="bi bi-chevron-right me-1" style="font-size:.7rem;"></i>Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>

            {{-- Contact Info --}}
            <div class="col-12 col-md-4">
                <h6 class="fw-semibold mb-3 text-white">Kontak</h6>
                <ul class="list-unstyled small text-white-50">
                    <li class="d-flex align-items-start gap-2 mb-2">
                        <i class="bi bi-geo-alt-fill mt-1 text-info flex-shrink-0"></i>
                        <span>Jl. Contoh No. 1, Kota, Provinsi, Indonesia</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-envelope-fill text-info flex-shrink-0"></i>
                        <span>info@simaLumni.sch.id</span>
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <i class="bi bi-telephone-fill text-info flex-shrink-0"></i>
                        <span>(021) 000-0000</span>
                    </li>
                </ul>
            </div>

        </div>

        {{-- Divider & copyright --}}
        <hr class="border-secondary">
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2">
            <p class="text-white-50 small mb-0">
                &copy; {{ date('Y') }} {{ config('app.name', 'SIM Alumni') }}. All rights reserved.
            </p>
            <p class="text-white-50 small mb-0">
                Built with <i class="bi bi-heart-fill text-danger mx-1"></i> for alumni community
            </p>
        </div>
    </div>
</footer>
{{-- END FOOTER --}}

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
