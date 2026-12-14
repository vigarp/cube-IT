<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — CUBE-IT 2026</title>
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
</head>
<body class="admin-body d-flex align-items-center justify-content-center p-3">
    <main class="w-100" style="max-width: 420px;">
        <div class="admin-card p-4 p-md-5">
            <div class="text-center mb-4">
                <a
                    href="{{ route('catalog.index') }}"
                    class="text-decoration-none d-inline-flex align-items-center gap-2 mb-3"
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
                    <span class="gdg-brand">CUBE-IT <span class="text-muted fw-normal">2026</span></span>
                </a>
                <h1 class="h4 fw-semibold mb-1">Admin Portal</h1>
                <p class="small text-muted mb-0">Masuk untuk mengelola inventaris merchandise expo.</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success py-2 small" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 small" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.process') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label small fw-medium">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        class="form-control gdg-filter-input @error('username') is-invalid @enderror"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                    >
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-medium">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control gdg-filter-input @error('password') is-invalid @enderror"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                    <label class="form-check-label small text-muted" for="remember">
                        Ingat sesi saya
                    </label>
                </div>

                <button type="submit" class="btn btn-gdg-primary w-100 mb-3">
                    <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i>Masuk
                </button>
            </form>

            <div class="text-center pt-3 border-top" style="border-color: var(--cube-border) !important;">
                <a href="{{ route('catalog.index') }}" class="small text-decoration-none text-muted">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Kembali ke Katalog Publik
                </a>
            </div>
        </div>
    </main>
</body>
</html>
