<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CUBE-IT 2026 — Official Tech Expo & Merch Catalog')</title>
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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg gdg-navbar sticky-top" aria-label="Navigasi utama">
            <div class="container gdg-catalog-container">
                <a
                    class="navbar-brand gdg-brand d-flex align-items-center gap-2 text-decoration-none"
                    href="{{ route('catalog.index') }}"
                >
                    <svg width="34" height="24" viewBox="0 0 34 24" fill="none" aria-hidden="true">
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
                    <span class="d-flex flex-column lh-sm">
                        <span>CUBE-IT <span class="text-muted fw-normal">2026</span></span>
                        <span class="text-muted fw-normal" style="font-size: 0.72rem;">by FILKOM UNPAM</span>
                    </span>
                </a>

                <button
                    class="navbar-toggler border-0"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigasi"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 mt-3 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link gdg-nav-link" href="#about-expo">About Expo</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link gdg-nav-link" href="#event-tracks">Event Tracks</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link gdg-nav-link" href="#catalog">Catalog</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="gdg-footer py-4">
        <div class="container gdg-catalog-container">
            <div class="row align-items-center gy-3">
                <div class="col-md-5">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <svg width="26" height="18" viewBox="0 0 34 24" fill="none" aria-hidden="true">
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
                        <strong class="text-dark">CUBE-IT 2026</strong>
                    </div>
                    <p class="small mb-0">
                        Fakultas Ilmu Komputer (FILKOM) — Himpunan Mahasiswa Sistem Informasi &amp;
                        Teknik Informatika, Universitas Pamulang.
                    </p>
                </div>
                <div class="col-md-4">
                    <ul class="list-inline mb-0 small text-md-center">
                        <li class="list-inline-item me-3">
                            <a class="text-decoration-none text-muted" href="#about-expo">About Expo</a>
                        </li>
                        <li class="list-inline-item me-3">
                            <a class="text-decoration-none text-muted" href="#event-tracks">Event Tracks</a>
                        </li>
                        <li class="list-inline-item">
                            <a class="text-decoration-none text-muted" href="#catalog">Catalog</a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-3 text-md-end small">
                    &copy; 2026 CUBE-IT FILKOM. All rights reserved.
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
