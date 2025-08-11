<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sistem Akademik') }}</title>
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- ✅ Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- ✅ Optional custom styles -->
    <style>
        .logout-btn {
            cursor: pointer;
        }
        /* Navbar Fixed */
        body {
            padding-top: 60px; /* Sesuaikan dengan tinggi navbar */
            background-color: #f5f7fa;
            min-height: 100vh;
            overflow-x: hidden;
        }
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            height: 60px;
            overflow: hidden;
        }
        /* Memastikan konten tidak tertutup navbar */
        .container.main-content {
            padding-top: 20px;
            padding-bottom: 20px;
        }
        /* Menghilangkan scroll pada body saat menu mobile aktif */
        body.navbar-expanded {
            overflow: hidden;
        }
    </style>
    <link rel="stylesheet" href="/css/premium-dashboard.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
    <!-- ✅ Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Sistem Akademik</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto">
                    @auth
                        @if(auth()->user()->hasRole('admin'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                                </a>
                            </li>
                        @elseif(auth()->user()->hasRole('guru'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('guru.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i> Beranda
                                </a>
                            </li>
                            
                            <!-- Menu Utama untuk Guru -->
                            <li class="nav-item">
                                <a class="nav-link fw-bold" href="{{ route('guru.menu-utama') }}">
                                    <i class="bi bi-grid me-1"></i> Menu Utama
                                </a>
                            </li>
                            
                        @elseif(auth()->user()->hasRole('siswa'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('siswa.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-1"></i> Beranda
                                </a>
                            </li>
                            
                            <!-- Menu Utama untuk Siswa -->
                            <li class="nav-item">
                                <a class="nav-link fw-bold" href="{{ route('siswa.menu-utama') }}">
                                    <i class="bi bi-grid me-1"></i> Menu Utama
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav ms-auto">
                    @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile.show') }}">👤 Profil</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link logout-btn bg-transparent border-0">
                                🔓 Logout
                            </button>
                        </form>
                    </li>
                @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- ✅ Main Content -->
    <div class="container">
        @yield('content')
    </div>
    <!-- ✅ Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Inisialisasi saat dokumen siap
        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi tooltip dan popover
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
            
            // Inisialisasi dropdown
            var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });
            
            // Menangani navbar di mobile
            const navbarToggler = document.querySelector('.navbar-toggler');
            const navbarCollapse = document.querySelector('.navbar-collapse');
            
            if (navbarToggler && navbarCollapse) {
                navbarToggler.addEventListener('click', function() {
                    document.body.classList.toggle('navbar-expanded');
                    // Toggle manual untuk collapse
                    const bsCollapse = new bootstrap.Collapse(navbarCollapse, {toggle: true});
                });
                
                // Menutup navbar saat mengklik link di navbar (untuk mobile)
                const navLinks = document.querySelectorAll('.nav-link:not(.dropdown-toggle)');
                navLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        if (window.innerWidth < 992 && navbarCollapse.classList.contains('show')) {
                            const bsCollapse = new bootstrap.Collapse(navbarCollapse, {toggle: false});
                            bsCollapse.hide();
                            document.body.classList.remove('navbar-expanded');
                        }
                    });
                });
            }
            
            // Menutup navbar saat mengklik di luar (untuk mobile)
            document.addEventListener('click', function(event) {
                if (window.innerWidth < 992) {
                    const isClickInsideNav = document.querySelector('.navbar').contains(event.target);
                    if (!isClickInsideNav && navbarCollapse.classList.contains('show')) {
                        const bsCollapse = new bootstrap.Collapse(navbarCollapse, {toggle: false});
                        bsCollapse.hide();
                        document.body.classList.remove('navbar-expanded');
                    }
                }
            });
            
            // Mencegah dropdown tertutup saat mengklik dropdown item
            document.querySelectorAll('.dropdown-menu').forEach(dropdownMenu => {
                dropdownMenu.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            });
        });
    </script>
</body>
</html>
