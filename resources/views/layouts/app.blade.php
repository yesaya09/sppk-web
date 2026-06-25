<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SPK Varietas Padi') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts and Bootstrap -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Custom Style -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <div id="app" class="d-flex flex-column min-vh-100">
        <nav class="navbar navbar-expand-md navbar-light glass-nav sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold text-success d-flex align-items-center gap-2" href="{{ url('/') }}">
                    <i class="fa-solid fa-leaf"></i> {{ config('app.name', 'SPK Padi') }}
                </a>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            @if(Auth::user()->role == 'admin')
                                <li class="nav-item"><a class="nav-link" href="/admin/dashboard"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
                                <li class="nav-item"><a class="nav-link" href="/admin/kriteria"><i class="fa-solid fa-list-check"></i> Kriteria</a></li>
                                <li class="nav-item"><a class="nav-link" href="/admin/varietas"><i class="fa-solid fa-seedling"></i> Varietas</a></li>
                                <li class="nav-item"><a class="nav-link" href="/admin/nilai"><i class="fa-solid fa-star"></i> Nilai Alternatif</a></li>
                                <li class="nav-item"><a class="nav-link" href="/admin/ahp"><i class="fa-solid fa-scale-balanced"></i> Kelola Bobot AHP</a></li>
                            @else
                                <li class="nav-item"><a class="nav-link" href="/user/dashboard"><i class="fa-solid fa-house"></i> Home</a></li>
                                <li class="nav-item"><a class="nav-link" href="/user/hitung"><i class="fa-solid fa-calculator"></i> Mulai Perhitungan</a></li>
                                <li class="nav-item"><a class="nav-link" href="/user/panduan"><i class="fa-solid fa-book-open"></i> Cara Kerja Sistem</a></li>
                                <li class="nav-item"><a class="nav-link" href="/user/riwayat"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Konsultasi</a></li>
                            @endif
                        @endauth
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link btn btn-outline-success rounded-pill px-4 ms-2 fw-semibold" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="btn rounded-pill px-4 ms-2 fw-semibold shadow-sm" style="background-color: #1b4332; border-color: #1b4332; color: #ffffff !important;" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle fw-semibold text-dark" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <i class="fa-solid fa-user-circle fs-5 align-middle text-success"></i> {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-4" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        <i class="fa-solid fa-right-from-bracket text-danger"></i> {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="flex-grow-1">
            @yield('content')
        </main>
        
        <footer class="bg-white border-top py-4 mt-auto">
            <div class="container text-center text-muted">
                <p class="mb-0 small fw-medium">&copy; {{ date('Y') }} SPK Pemilihan Varietas Padi Adaptif Iklim (AHP-MOORA). All rights reserved.</p>
            </div>
        </footer>
    </div>
</body>
</html>
