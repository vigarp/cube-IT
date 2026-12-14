<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — CUBE-IT 2026')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+"
        crossorigin="anonymous"
    >
    <link
        rel="stylesheet"
        href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css"
        integrity="sha384-Kpc+mQszh3/vUH/OusOZEQCoj2/fArR4w17g++67npFyTwNdldK7hGUdfHoHUX3b"
        crossorigin="anonymous"
    >
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="admin-body">
    <aside class="admin-sidebar" aria-label="Menu navigasi admin">
        <a
            class="d-flex align-items-center gap-2 px-2 pb-3 mb-3 border-bottom text-decoration-none gdg-brand"
            style="border-color: var(--cube-border) !important;"
            href="{{ route('admin.dashboard') }}"
        >
            <svg width="30" height="20" viewBox="0 0 34 24" fill="none" aria-hidden="true">
                <path
                    d="M12.5 4L4.5 12L12.5 20"
                    stroke="#4285F4"
                    stroke-width="3.2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
                <path
                    d="M21.5 4L29.5 12L21.5 20"
                    stroke="#EA4335"
                    stroke-width="3.2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
                <circle cx="17" cy="7.5" r="2.2" fill="#FBBC05"/>
                <circle cx="17" cy="16.5" r="2.2" fill="#34A853"/>
            </svg>
            <span>CUBE-IT <span class="text-muted fw-normal">Admin</span></span>
        </a>

        <nav class="nav flex-column">
            <a
                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                href="{{ route('admin.dashboard') }}"
            >
                <i class="bi bi-speedometer2" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
            <a
                class="nav-link {{ request()->routeIs('admin.merchandises.*') ? 'active' : '' }}"
                href="{{ route('admin.merchandises.index') }}"
            >
                <i class="bi bi-bag-check" aria-hidden="true"></i>
                <span>Data Merchandise</span>
            </a>
            <a
                class="nav-link {{ request()->routeIs('admin.tracks.*') ? 'active' : '' }}"
                href="{{ route('admin.tracks.index') }}"
            >
                <i class="bi bi-tags" aria-hidden="true"></i>
                <span>Event Tracks</span>
            </a>
            <a
                class="nav-link"
                href="{{ route('admin.merchandises.pdf') }}"
                target="_blank"
                rel="noopener noreferrer"
            >
                <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                <span>Export PDF</span>
            </a>
            <a
                class="nav-link"
                href="{{ route('catalog.index') }}"
                target="_blank"
                rel="noopener noreferrer"
            >
                <i class="bi bi-globe" aria-hidden="true"></i>
                <span>Lihat Katalog</span>
            </a>
        </nav>

        <div class="mt-4 pt-3 border-top px-2" style="border-color: var(--cube-border) !important;">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1" aria-hidden="true"></i>Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h5 fw-semibold mb-0">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="d-flex align-items-center gap-2 small text-muted">
                <i class="bi bi-person-circle fs-5 text-primary" aria-hidden="true"></i>
                <span>{{ Auth::user()->name }} (<strong>{{ Auth::user()->username }}</strong>)</span>
            </div>
        </header>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <main>
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
