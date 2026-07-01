<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel Login</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body class="login-page">

<div class="container-fluid">

    <div class="row min-vh-100">

        <!-- LEFT -->

        <div class="col-lg-6 d-none d-lg-flex login-left">

            <div class="text-center text-white">

                <img src="{{ asset('images/about.webp') }}"
                    class="login-image mb-4">

                <h1 class="fw-bold">

                    Sistem Informasi
                    Jadwal Pertandingan

                </h1>

                <p class="mt-3">

                    Kelola seluruh informasi pertandingan olahraga
                    secara mudah, cepat, dan terintegrasi
                    melalui Panel Admin.

                </p>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="col-lg-6 bg-white d-flex align-items-center">

            <div class="login-form">

                <div class="text-center mb-4">

                    <div class="login-icon">

                        <i class="bi bi-trophy-fill"></i>

                    </div>

                    <h2 class="fw-bold mt-3">

                        Panel Admin

                    </h2>

                    <p class="text-muted">

                        Masukkan email dan password untuk melanjutkan.

                    </p>

                </div>

                @if(session('error'))

                    <div class="alert alert-danger">

                        {{ session('error') }}

                    </div>

                @endif

                <form method="POST" action="{{ route('login.post') }}">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">

                            Email

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="bi bi-envelope-fill"></i>

                            </span>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Masukkan email"
                                required>

                        </div>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Password

                        </label>

                        <div class="input-group">

                            <span class="input-group-text">

                                <i class="bi bi-lock-fill"></i>

                            </span>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                required>

                            <button
                                class="btn btn-outline-secondary"
                                type="button"
                                onclick="togglePassword()">

                                <i id="eyeIcon" class="bi bi-eye"></i>

                            </button>

                        </div>

                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <div class="form-check">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="remember">

                            <label
                                class="form-check-label"
                                for="remember">

                                Ingat Saya

                            </label>

                        </div>

                    </div>

                    <div class="d-grid gap-3">

                        <button
                            type="submit"
                            class="btn btn-primary rounded-pill py-3">

                            <i class="bi bi-box-arrow-in-right me-2"></i>

                            <span>Login</span>

                        </button>

                        <a
                            href="{{ route('home') }}"
                            class="btn btn-outline-primary rounded-pill py-3 d-flex justify-content-center align-items-center">

                            <i class="bi bi-arrow-left me-2"></i>

                            <span>Kembali ke Website</span>

                        </a>

                    </div>

                </form>

                <div class="text-center mt-4">

                    <small class="text-muted">

                        Allya Rohali © 2026 Sistem Informasi Jadwal Pertandingan

                    </small>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

<script>

function togglePassword(){

    const password = document.getElementById("password");
    const icon = document.getElementById("eyeIcon");

    if(password.type === "password"){

        password.type = "text";
        icon.classList.replace("bi-eye","bi-eye-slash");

    }else{

        password.type = "password";
        icon.classList.replace("bi-eye-slash","bi-eye");

    }

}

</script>

</body>

</html>