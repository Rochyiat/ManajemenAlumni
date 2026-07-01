<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIM Alumni') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">

    @vite(['resources/js/app.js'])

    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
        }
        .auth-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,.08);
        }
        .auth-logo {
            width: 48px; height: 48px; border-radius: 12px;
            background: #6366f1;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1.4rem; font-weight: 700;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div class="d-flex flex-column align-items-center justify-content-center min-vh-100 py-4 px-3">

        <div class="mb-4 text-center">
            <a href="/" class="text-decoration-none">
                <div class="auth-logo">S</div>
            </a>
            <div class="fw-semibold text-dark mt-2" style="font-size:.9rem;">{{ config('app.name', 'SIM Alumni') }}</div>
        </div>

        <div class="card auth-card w-100" style="max-width: 420px;">
            <div class="card-body p-4">
                {{ $slot }}
            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
