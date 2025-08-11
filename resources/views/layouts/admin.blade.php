<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Sistem Akademik</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- ✅ Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ Ikon Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <!-- ✅ Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- ✅ DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap5.min.css">
    
    <!-- ✅ Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

    <style>
        body {
            background-color: #f5f7fa;
        }
        .sidebar {
            min-height: 100vh;
            height: 100%;
            background-color: #212529;
            position: fixed;
            width: 220px; /* Lebar dikurangi */
            left: 0;
            top: 0;
            overflow-y: auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            padding: 20px 0; /* Padding atas dan bawah */
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 12px 25px; /* Padding disesuaikan */
            text-decoration: none;
            transition: all 0.3s ease;
            margin: 2px 10px; /* Margin untuk jarak antar menu */
            border-radius: 4px; /* Sudut melengkung */
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #343a40;
            margin-left: 5px;
            margin-right: 5px;
        }
    </style>
    <link rel="stylesheet" href="/css/premium-dashboard.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body>
    <!-- Notifikasi -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1100; margin-top: 70px; right: 20px;">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> 
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- ✅ Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-dark sidebar">
                <div class="position-sticky">
                    <div class="d-flex justify-content-between align-items-center px-3 mb-3">
                        <a href="#" class="fs-4 fw-bold text-white d-block">👑 Admin Panel</a>
                    </div>
                    <div class="sidebar-menu">
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                            <i class="bi bi-house-door me-2"></i> Dashboard
                        </a>
                        
                        <!-- Menu Guru -->
                        <a href="{{ route('admin.menu.guru') }}" class="{{ request()->is('admin/menu/guru') ? 'active' : '' }}">
                            <i class="bi bi-people me-2"></i> Menu Guru
                        </a>
                        <!-- Menu Mapel -->
                        <a href="{{ route('admin.menu.mapel') }}" class="{{ request()->is('admin/menu/mapel') ? 'active' : '' }}">
                            <i class="bi bi-book me-2"></i> Menu Mapel
                        </a>
                        <!-- Menu Lainnya -->
                        <a href="{{ route('admin.siswa.index') }}" class="{{ request()->is('admin/siswa*') ? 'active' : '' }}">
                            <i class="bi bi-people me-2"></i> Siswa
                        </a>
                        <a href="{{ route('admin.kelas.index') }}" class="{{ request()->is('admin/kelas*') ? 'active' : '' }}">
                            <i class="bi bi-building me-2"></i> Kelas
                        </a>
                        <a href="{{ route('admin.jadwal.index') }}" class="{{ request()->is('admin/jadwal*') ? 'active' : '' }}">
                            <i class="bi bi-calendar-event me-2"></i> Jadwal
                        </a>
                        <a href="{{ route('admin.absensi.index') }}" class="{{ request()->is('admin/absensi*') ? 'active' : '' }}">
                            <i class="bi bi-check-square me-2"></i> Absensi
                        </a>
                        <a href="{{ route('admin.nilai.index') }}" class="{{ request()->is('admin/nilai*') ? 'active' : '' }}">
                            <i class="bi bi-bar-chart-line me-2"></i> Nilai
                        </a>
                        <a href="{{ route('admin.user.index') }}" class="{{ request()->is('admin/user*') ? 'active' : '' }}">
                            <i class="bi bi-people-fill me-2"></i> Manajemen User
                        </a>
                        
                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}" class="mt-3">
                            @csrf
                            <button type="submit" class="btn btn-outline-light w-100 text-start px-3">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            <!-- ✅ Konten -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-4 py-4" style="margin-left: 220px; padding-left: 30px !important;">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- ✅ jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- ✅ Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- ✅ DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap5.min.js"></script>
    
    <!-- ✅ Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <!-- ✅ SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- ✅ Custom Scripts -->
    <script>
        // Fungsi untuk toggle sidebar di mobile
        document.addEventListener('DOMContentLoaded', function() {
            const closeSidebar = document.getElementById('closeSidebar');
            const sidebar = document.querySelector('.sidebar');
            
            if (closeSidebar) {
                closeSidebar.addEventListener('click', function() {
                    sidebar.style.transform = 'translateX(-100%)';
                    document.body.classList.remove('sidebar-open');
                });
            }
            
            // Sembunyikan pesan debug jika ada
            const debugBar = document.getElementById('debug-bar');
            if (debugBar) {
                debugBar.style.display = 'none';
            }
        });
        
        // Sembunyikan pesan debug dari Laravel
        window.addEventListener('load', function() {
            const debugElements = document.querySelectorAll('[data-test*="debug"]');
            debugElements.forEach(el => el.style.display = 'none');
        });
    </script>
    
    @stack('scripts')
</body>
</html>
