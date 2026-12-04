<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - {{ config('app.name') }}</title>
    @include('layouts._display-scale')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <main class="auth-page">
        <section class="auth-card" aria-labelledby="login-title">
            <a href="{{ route('login') }}" class="brand-mark text-decoration-none" aria-label="{{ config('app.name') }}">
                <img src="{{ asset('images/permigastara-logo.png') }}" alt="" aria-hidden="true">
            </a>
            <div class="auth-heading h3" id="login-title">Masuk ke akun Anda</div>
            <p class="auth-subtitle mb-4">Kelola informasi proyek Anda dalam satu tempat.</p>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2" aria-hidden="true"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-medium">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        autocomplete="username"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-medium">Kata sandi</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        autocomplete="current-password"
                        required
                    >
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small muted" for="remember">Ingat saya di perangkat ini</label>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    Masuk
                    <i class="fa-solid fa-arrow-right ms-2" aria-hidden="true"></i>
                </button>
            </form>

            <div class="small muted text-center mt-4">
                Akses hanya untuk pengguna yang telah terdaftar.
            </div>
        </section>
    </main>
</body>
</html>
