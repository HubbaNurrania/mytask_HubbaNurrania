<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laziz Corner Mini Menu App')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --laziz-primary: #c2410c;
            --laziz-primary-dark: #9a3412;
            --laziz-accent: #f59e0b;
            --laziz-bg: #faf7f2;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--laziz-bg);
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-laziz {
            background: linear-gradient(135deg, var(--laziz-primary-dark), var(--laziz-primary));
            box-shadow: 0 4px 14px rgba(154, 52, 18, 0.18);
        }
        .brand-icon {
            width: 38px;
            height: 38px;
            background-color: rgba(255, 255, 255, 0.18);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #fde68a;
        }
        .card {
            border: none;
            border-radius: 14px;
            overflow: hidden;
        }
        .btn-primary {
            background-color: var(--laziz-primary);
            border-color: var(--laziz-primary);
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--laziz-primary-dark);
            border-color: var(--laziz-primary-dark);
        }
        .main-content {
            flex: 1;
        }
        .footer-laziz {
            border-top: 1px solid #ece5db;
            background-color: #ffffff;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-laziz py-3 mb-4">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('menus.index') }}">
            <span class="brand-icon"><i class="bi bi-shop"></i></span>
            <div class="lh-sm">
                <span class="d-block fs-5">Laziz Corner</span>
                <small class="fw-normal text-white-50" style="font-size: 0.75rem;">Mini Menu App</small>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLaziz" aria-controls="navbarLaziz" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarLaziz">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-3 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('menus.index') ? 'active fw-semibold' : '' }}" href="{{ route('menus.index') }}">
                        <i class="bi bi-grid me-1"></i> Daftar Menu
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5 main-content">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show d-flex align-items-center gap-2 rounded-3" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show d-flex align-items-center gap-2 rounded-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer-laziz py-3 mt-auto">
    <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center small text-muted gap-1">
        <span><strong class="text-dark">Laziz Corner</strong> — Mini Menu App</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>