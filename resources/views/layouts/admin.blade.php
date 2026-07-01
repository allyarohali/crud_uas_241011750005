<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body class="bg-light">

<div class="d-flex">

    <!-- Sidebar -->

    <aside class="bg-primary text-white p-4"
        style="width:260px; min-height:100vh;">

        <h4 class="fw-bold mb-4">

            <i class="bi bi-shield-lock-fill"></i>

            Panel Admin

        </h4>

        <hr class="border-light">

        <ul class="nav flex-column">

            <li class="nav-item mb-2">

                <a href="{{ route('dashboard') }}"
                    class="nav-link text-white">

                    <i class="bi bi-speedometer2 me-2"></i>

                    Dashboard

                </a>

            </li>

            <li class="nav-item mb-2">

                <a href="{{ route('jadwal.index') }}" class="nav-link text-white">

                    <i class="bi bi-calendar-event me-2"></i>

                    Data Jadwal

                </a>

            </li>

        </ul>

        <hr class="border-light">

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button
                type="submit"
                class="nav-link text-white border-0 bg-transparent w-100 text-start">

                <i class="bi bi-box-arrow-right me-2"></i>

                Logout

            </button>

        </form>

    </aside>

    <!-- Content -->

    <main class="flex-grow-1">

        <nav class="navbar navbar-expand-lg bg-white shadow-sm">

            <div class="container-fluid">

                <span class="navbar-brand fw-bold">

                    Dashboard Admin

                </span>

            </div>

        </nav>

        <div class="container-fluid p-4">

            @yield('content')

        </div>

    </main>

</div>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

</body>

</html>
