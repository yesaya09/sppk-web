<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - SPK Varietas Padi</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.20/dist/sweetalert2.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f6f9; }
        .sidebar { min-width: 250px; max-width: 250px; min-height: 100vh; background-color: #1b4332; transition: all 0.3s; }
        .sidebar .nav-link { color: rgba(255,255,255,.8); padding: 12px 20px; font-weight: 500; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background-color: rgba(255,255,255,.1); border-radius: 5px; }
        .sidebar .nav-link i { width: 24px; }
        .sidebar-heading { font-size: 0.75rem; text-transform: uppercase; letter-spacing: .1rem; color: rgba(255,255,255,.5); padding: 10px 20px; margin-top: 15px;}
        .main-content { width: 100%; transition: all 0.3s; }
        .navbar-custom { background-color: #fff; box-shadow: 0 2px 10px rgba(0,0,0,.05); }
        .card-custom { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,.04); }
    </style>
    @stack('styles')
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <nav class="sidebar py-4 d-none d-md-block">
        <div class="text-center mb-4">
            <h4 class="text-white fw-bold"><i class="fa-solid fa-leaf text-success"></i> SPK Admin</h4>
        </div>
        
        <div class="nav flex-column px-3">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
            
            <div class="sidebar-heading">Master Data</div>
            <a class="nav-link {{ request()->routeIs('admin.varietas.*') ? 'active' : '' }}" href="{{ route('admin.varietas.index') ?? '#' }}">
                <i class="fa-solid fa-seedling"></i> Varietas Padi
            </a>
            <a class="nav-link {{ request()->routeIs('admin.kriteria.*') ? 'active' : '' }}" href="{{ route('admin.kriteria.index') ?? '#' }}">
                <i class="fa-solid fa-list-check"></i> Kriteria
            </a>
            <a class="nav-link {{ request()->routeIs('admin.nilai') ? 'active' : '' }}" href="{{ route('admin.nilai') }}">
                <i class="fa-solid fa-star"></i> Nilai Alternatif
            </a>
            
            <div class="sidebar-heading">Perhitungan</div>
            <a class="nav-link {{ request()->routeIs('admin.ahp') ? 'active' : '' }}" href="{{ route('admin.ahp') }}">
                <i class="fa-solid fa-scale-balanced"></i> Kelola Bobot AHP
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand navbar-light navbar-custom py-3 px-4 mb-4">
            <button class="btn btn-outline-success d-md-none me-3"><i class="fa-solid fa-bars"></i></button>
            <div class="ms-auto d-flex align-items-center">
                <span class="fw-semibold me-3 text-dark">{{ Auth::user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="container-fluid px-4 pb-5">
            @yield('content')
        </div>
    </div>
</div>

<!-- jQuery & Bootstrap -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.20/dist/sweetalert2.all.min.js"></script>

<script>
    $(document).ready(function() {
        $('.datatable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json',
            }
        });
    });

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 2500,
            showConfirmButton: false
        });
    @endif
    
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '{{ session('error') }}',
        });
    @endif
</script>

@stack('scripts')
</body>
</html>
