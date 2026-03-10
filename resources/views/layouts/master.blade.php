<!DOCTYPE html>
<html lang="id">

<head>
    {{-- KONFIGURASI PWA AGAR BISA DI-INSTALL --}}
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#198754">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIGAP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- GREEN COLOR PALETTE OVERRIDE --}}
    <style>
        /* ===== GREEN COLOR VARIABLES ===== */
        :root {
            --bs-primary: #198754; /* Green */
            --bs-primary-rgb: 25, 135, 84;
            --bs-secondary: #6c757d; /* Gray */
            --bs-secondary-rgb: 108, 117, 125;
            --bs-success: #0f5132; /* Dark Green */
            --bs-success-rgb: 15, 81, 50;
            --bs-info: #d1e7dd; /* Light Green */
            --bs-info-rgb: 209, 231, 221;
            --bs-warning: #ffc107; /* Yellow */
            --bs-warning-rgb: 255, 193, 7;
            --bs-danger: #dc3545; /* Red */
            --bs-danger-rgb: 220, 53, 69;
            --bs-light: #f8f9fa; /* Light Background */
            --bs-light-rgb: 248, 249, 250;

            /* Link color */
            --bs-link-color: #198754;
            --bs-link-color-rgb: 25, 135, 84;
            --bs-link-hover-color: #146c43;

            /* Form focus ring */
            --bs-focus-ring-color: rgba(25, 135, 84, 0.25);
        }

        /* ===== BODY BACKGROUND ===== */
        body {
            background-color: #f4f7f6; /* Very light green-gray */
        }

        /* ===== NAVBAR ===== */
        .navbar.bg-primary {
            background-color: #198754 !important;
            background: linear-gradient(135deg, #198754 0%, #177a4c 100%) !important;
            box-shadow: 0 4px 12px rgba(25, 135, 84, 0.4);
            border-bottom: 3px solid #0f5132;
        }

        /* ===== BUTTONS ===== */
        .btn-primary {
            background-color: #198754;
            border-color: #198754;
            color: #fff;
        }

        .btn-primary:hover,
        .btn-primary:focus,
        .btn-primary:active {
            background-color: #146c43 !important;
            border-color: #13653f !important;
        }

        .btn-outline-primary {
            color: #198754;
            border-color: #198754;
        }

        .btn-outline-primary:hover {
            background-color: #198754;
            border-color: #198754;
            color: #fff;
        }

        .btn-success {
            background-color: #0f5132;
            border-color: #0f5132;
        }

        .btn-success:hover {
            background-color: #0c4128 !important;
            border-color: #0c4128 !important;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #bb2d3b !important;
            border-color: #b02a37 !important;
        }

        .btn-outline-secondary {
            color: #6c757d;
            border-color: #6c757d;
        }

        .btn-outline-secondary:hover {
            background-color: #6c757d;
            border-color: #6c757d;
            color: #fff;
        }

        /* ===== CARDS ===== */
        .card {
            border-color: #d1e7dd;
        }

        .card-header.bg-primary {
            background-color: #198754 !important;
        }

        .card-header.bg-info {
            background-color: #d1e7dd !important;
            color: #0f5132 !important;
        }

        .card-header.bg-success {
            background-color: #0f5132 !important;
        }

        .bg-primary {
            background-color: #198754 !important;
        }

        .bg-danger {
            background-color: #dc3545 !important;
        }

        .bg-success {
            background-color: #0f5132 !important;
        }

        .bg-warning {
            background-color: #ffc107 !important;
        }

        .bg-info {
            background-color: #d1e7dd !important;
        }

        /* ===== TEXT COLORS ===== */
        .text-primary {
            color: #198754 !important;
        }

        .text-danger {
            color: #dc3545 !important;
        }

        .text-success {
            color: #0f5132 !important;
        }

        .text-info {
            color: #d1e7dd !important;
        }

        /* ===== BADGES ===== */
        .badge.bg-primary {
            background-color: #198754 !important;
        }

        .badge.bg-danger {
            background-color: #dc3545 !important;
        }

        .badge.bg-success {
            background-color: #0f5132 !important;
        }

        .badge.bg-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }

        /* ===== ALERTS ===== */
        .alert-info {
            background-color: #d1e7dd;
            border-color: #badbcc;
            color: #0f5132;
        }

        .alert-success {
            background-color: #e8f5e9;
            border-color: #c8e6c9;
            color: #1b5e20;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c2c7;
            color: #842029;
        }

        .alert-secondary {
            background-color: #e2e3e5;
            border-color: #d3d6d8;
            color: #41464b;
        }

        /* ===== FORM CONTROLS ===== */
        .form-control:focus,
        .form-select:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.20);
        }

        /* ===== TABLE ===== */
        .table-light {
            background-color: #f8f9fa !important;
        }

        .table-hover tbody tr:hover {
            background-color: #e9ecef !important;
        }

        /* ===== LINKS ===== */
        a:not(.btn):not(.nav-link):not(.navbar-brand) {
            color: #198754;
        }

        a:not(.btn):not(.nav-link):not(.navbar-brand):hover {
            color: #146c43;
        }
    </style>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

</head>

<body>

    <nav class="navbar navbar-expand navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">SIGAP APLIKASI</a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">

                    {{-- LOGIKA 1: Jika yang datang adalah TAMU --}}
                    @guest
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('login') }}">
                                Login
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('register') }}">
                                Daftar Akun
                            </a>
                        </li>
                    @endguest


                    {{-- LOGIKA 2: Jika yang datang adalah PENGGUNA RESMI --}}
                    @auth

                        {{-- Jika dia ADMIN --}}
                        @if(Auth::user()->role == 'admin')
                            <li class="nav-item">
                                <a class="nav-link text-white fw-bold" href="{{ route('admin.dashboard') }}">
                                    Dashboard Admin
                                </a>
                            </li>

                            {{-- Jika dia WARGA --}}
                        @elseif(Auth::user()->role == 'warga')
                            <li class="nav-item">
                                <a class="nav-link text-white" href="{{ route('user.lapor') }}">
                                    Tulis Pengaduan
                                </a>
                            </li>
                        @endif


                        {{-- Tombol Logout --}}
                        <li class="nav-item ms-2">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm mt-1 rounded-pill px-3">
                                    Logout
                                </button>
                            </form>
                        </li>

                    @endauth
                </ul>
            </div>
        </div>
    </nav>


    <div class="container mt-4">
        @yield('content')
    </div>

</body>

</html>