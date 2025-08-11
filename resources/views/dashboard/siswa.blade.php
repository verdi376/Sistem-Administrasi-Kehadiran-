@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@push('styles')
<!-- Google Fonts - Nunito -->
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    /* Card Styles */
    .card-dashboard {
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        transition: all 0.3s ease;
        height: 100%;
        border-top: 3px solid transparent;
    }
    .card-dashboard:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1);
    }
    .card-dashboard .card-header {
        background-color: #f8f9fc;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    /* Profil Image */
    .profile-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 10px;
        border: 3px solid #fff;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        transition: all 0.3s ease;
    }
    .profile-img:hover {
        transform: scale(1.05);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    /* Chart Area */
    .chart-area {
        position: relative;
        height: 20rem;
        width: 100%;
    }
    @media (min-width: 768px) {
        .chart-area {
            height: 25rem;
        }
    }
    
    /* Icon Circle */
    .icon-circle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 2.5rem;
        width: 2.5rem;
        border-radius: 50%;
        font-size: 1.1rem;
    }
    
    /* Status Indicator */
    .status-indicator {
        height: 1rem;
        width: 1rem;
        border-radius: 100%;
        border: 2px solid #fff;
        position: absolute;
        bottom: 0.5rem;
        right: 0.5rem;
    }
    .status-indicator.bg-success {
        background-color: #1cc88a !important;
    }
    
    /* Badge Custom */
    .badge {
        font-weight: 500;
        letter-spacing: 0.5px;
        padding: 0.35em 0.65em;
    }
    
    /* Table Styling */
    .table {
        width: 100%;
        margin-bottom: 1rem;
        color: #5a5c69;
        border-collapse: separate;
        border-spacing: 0 0.5rem;
    }
    .table th {
        font-weight: 600;
        color: #4e73df;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
        border: none;
        padding: 0.75rem 1rem;
        white-space: nowrap;
    }
    .table td {
        vertical-align: middle;
        padding: 1rem;
        background-color: #fff;
        border: none;
        transition: all 0.3s ease;
    }
    .table tbody tr {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border-radius: 0.35rem;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .table tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
    .table tbody tr:hover td {
        background-color: #f8f9fc;
    }
    
    /* Table in Cards */
    .card .table {
        margin-bottom: 0;
    }
    .card .table td:first-child,
    .card .table th:first-child {
        border-top-left-radius: 0.35rem;
        border-bottom-left-radius: 0.35rem;
    }
    .card .table td:last-child,
    .card .table th:last-child {
        border-top-right-radius: 0.35rem;
        border-bottom-right-radius: 0.35rem;
    }
    
    /* Animation */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; visibility: hidden; }
    }
    
    .animated {
        animation: fadeIn 0.5s ease-out;
    }
    
    .fade-out {
        animation: fadeOut 0.5s ease-out forwards;
    }
    
    /* Spinner Loading */
    .spinner-border {
        width: 2.5rem;
        height: 2.5rem;
        border-width: 0.25rem;
    }
    
    /* Statistic Cards */
    .stat-card {
        border-left: 4px solid #4e73df;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        height: 100%;
        position: relative;
        overflow: hidden;
        background: #fff;
        border-radius: 0.35rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }
    
    .stat-card .card-body {
        padding: 1.5rem;
        position: relative;
        z-index: 1;
    }
    
    /* Efek overlay saat hover */
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(78, 115, 223, 0.1) 0%, rgba(78, 115, 223, 0) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .stat-card:hover::before {
        opacity: 1;
    }
    
    /* Warna border kiri berdasarkan tipe statistik */
    .stat-card.primary {
        border-left-color: #4e73df;
    }
    
    .stat-card.success {
        border-left-color: #1cc88a;
    }
    
    .stat-card.warning {
        border-left-color: #f6c23e;
    }
    
    .stat-card.danger {
        border-left-color: #e74a3b;
    }
    
    /* Ikon pada statistik */
    .stat-icon {
        font-size: 2rem;
        opacity: 0.3;
        position: absolute;
        right: 1.5rem;
        top: 50%;
        transform: translateY(-50%);
        transition: all 0.3s ease;
    }
    
    .stat-card:hover .stat-icon {
        transform: translateY(-50%) scale(1.1);
        opacity: 0.5;
    }
    
    /* Teks pada statistik */
    .stat-title {
        color: #5a5c69;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }
    
    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2e2f3e;
        margin-bottom: 0.25rem;
        line-height: 1.2;
    }
    
    .stat-desc {
        font-size: 0.8rem;
        color: #858796;
        margin-bottom: 0;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .profile-img {
            width: 100px;
            height: 100px;
        }
        .card {
            margin-bottom: 1rem !important;
        }
    }
    
    /* Card Header Styling */
    .card-header {
        border-bottom: 1px solid #e3e6f0;
        font-weight: 700;
        padding: 1rem 1.25rem;
        background-color: #f8f9fc;
    }
    
    /* Card Body */
    .card-dashboard .card-body {
        padding: 1.5rem;
    }
    
    /* Info Box */
    .info-box {
        display: flex;
        align-items: center;
        padding: 1rem;
        border-radius: 0.35rem;
        margin-bottom: 1rem;
        background-color: #fff;
        border-left: 4px solid #4e73df;
        transition: all 0.3s ease;
    }
    .info-box:hover {
        transform: translateX(5px);
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
    }
    .info-box-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        font-size: 1.5rem;
        color: #fff;
        margin-right: 1rem;
        background-color: #4e73df;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(78, 115, 223, 0.3);
        transition: all 0.3s ease;
    }
    .info-box:hover .info-box-icon {
        transform: scale(1.1);
    }
    .info-box-content {
        flex: 1;
    }
    .info-box-text {
        display: block;
        font-size: 0.875rem;
        color: #858796;
    }
    .info-box-number {
        display: block;
        font-weight: 700;
        font-size: 1.25rem;
        margin-top: 0.25rem;
    }
    .profile-img {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        border: 5px solid #f8f9fc;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    .info-box-text {
        font-size: 0.875rem;
        color: #5a5c69;
        margin-bottom: 0.25rem;
    }
    .info-box-number {
        font-size: 1.25rem;
        font-weight: 700;
        color: #5a5c69;
    }
    .jadwal-item {
        padding: 0.75rem 0;
        border-bottom: 1px solid #e3e6f0;
    }
    .jadwal-item:last-child {
        border-bottom: none;
    }
    .jadwal-waktu {
        font-size: 0.875rem;
        color: #858796;
    }
    .jadwal-mapel {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    .jadwal-guru {
        font-size: 0.875rem;
        color: #858796;
    }
    .nilai-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid #e3e6f0;
    }
    .nilai-item:last-child {
        border-bottom: none;
    }
    .nilai-mapel {
        font-weight: 600;
    }
    .nilai-nilai {
        font-weight: 700;
        color: #4e73df;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Notifikasi -->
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
            <i class="fas fa-exclamation-triangle me-2"></i> Terjadi kesalahan. Silakan periksa form di bawah ini.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <div class="d-none d-sm-inline-block">
            <span class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>
    </div>

    <!-- Welcome Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Selamat Datang, {{ auth()->user()->name }}!</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Selamat belajar di Sistem Informasi Akademik</div>
                            <p class="mt-2 mb-0 text-muted">
                                <i class="fas fa-calendar-day me-2"></i> {{ now()->translatedFormat('l, d F Y') }}
                            </p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-graduate fa-3x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="row">
        <!-- Kehadiran Bulan Ini -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card primary h-100">
                <div class="card-body">
                    <div class="stat-title">Kehadiran Bulan Ini</div>
                    <div class="stat-value">
                        {{ $totalHadir ?? 0 }} <small class="text-muted">/ {{ $totalHariAktif ?? 0 }} hari</small>
                    </div>
                    <div class="stat-desc">
                        <span class="badge bg-success">
                            <i class="fas fa-check-circle me-1"></i> {{ $persentaseKehadiran }}% Kehadiran
                        </span>
                    </div>
                    <i class="fas fa-calendar-check stat-icon text-primary"></i>
                </div>
            </div>
        </div>

        <!-- Rata-rata Nilai -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card success h-100">
                <div class="card-body">
                    <div class="stat-title">Rata-rata Nilai</div>
                    <div class="stat-value">
                        {{ number_format($nilaiRataRata, 2) }}
                    </div>
                    <div class="stat-desc">
                        @php
                            $kategoriNilai = $nilaiRataRata >= 90 ? 'Sangat Baik' : 
                                          ($nilaiRataRata >= 80 ? 'Baik' : 
                                          ($nilaiRataRata >= 70 ? 'Cukup' : 'Perlu Perhatian'));
                            $badgeColor = $nilaiRataRata >= 90 ? 'success' : 
                                        ($nilaiRataRata >= 80 ? 'primary' : 
                                        ($nilaiRataRata >= 70 ? 'warning' : 'danger'));
                        @endphp
                        <span class="badge bg-{{ $badgeColor }}">
                            <i class="fas fa-{{ $nilaiRataRata >= 70 ? 'check' : 'exclamation' }}-circle me-1"></i> {{ $kategoriNilai }}
                        </span>
                    </div>
                    <i class="fas fa-star stat-icon text-success"></i>
                </div>
            </div>
        </div>

        <!-- Jumlah Mata Pelajaran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card warning h-100">
                <div class="card-body">
                    <div class="stat-title">Jumlah Mata Pelajaran</div>
                    <div class="stat-value">{{ $totalMapel ?? 0 }}</div>
                    <div class="stat-desc">
                        <span class="badge bg-info">
                            <i class="fas fa-book-open me-1"></i> Aktif
                        </span>
                    </div>
                    <i class="fas fa-book stat-icon text-warning"></i>
                </div>
            </div>
        </div>

        <!-- Persentase Kehadiran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card info h-100">
                <div class="card-body">
                    <div class="stat-title">Persentase Kehadiran</div>
                    <div class="stat-value">{{ $persentaseKehadiran }}%</div>
                    <div class="mt-2">
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-{{ $persentaseKehadiran >= 80 ? 'success' : ($persentaseKehadiran >= 60 ? 'warning' : 'danger') }}" 
                                 role="progressbar" 
                                 style="width: {{ $persentaseKehadiran }}%" 
                                 aria-valuenow="{{ $persentaseKehadiran }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                        <div class="mt-2">
                            @php
                                $statusKehadiran = $persentaseKehadiran >= 90 ? 'Sangat Baik' : 
                                                ($persentaseKehadiran >= 75 ? 'Baik' : 'Perlu Perhatian');
                                $statusColor = $persentaseKehadiran >= 90 ? 'success' : 
                                             ($persentaseKehadiran >= 75 ? 'primary' : 'danger');
                            @endphp
                            <span class="badge bg-{{ $statusColor }}">
                                <i class="fas fa-{{ $persentaseKehadiran >= 75 ? 'check' : 'exclamation' }}-circle me-1"></i> {{ $statusKehadiran }}
                            </span>
                        </div>
                    </div>
                    <i class="fas fa-clipboard-list stat-icon text-info"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik dan Data -->
    <div class="row">
        <!-- Grafik Absensi -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Grafik Kehadiran Bulan Ini</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownMenuLink">
                            <li><a class="dropdown-item" href="#">Minggu Ini</a></li>
                            <li><a class="dropdown-item" href="#">Bulan Ini</a></li>
                            <li><a class="dropdown-item" href="#">Semua</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="attendanceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jadwal Pelajaran Hari Ini -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Jadwal Hari Ini</h6>
                    <div class="dropdown no-arrow">
                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownMenuLink">
                            <li><a class="dropdown-item" href="#">Hari Ini</a></li>
                            <li><a class="dropdown-item" href="#">Besok</a></li>
                            <li><a class="dropdown-item" href="#">Minggu Ini</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @if($jadwalHariIni && count($jadwalHariIni) > 0)
                            @foreach($jadwalHariIni as $jadwal)
                                <div class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $jadwal->mapel->nama_mapel ?? 'Mata Pelajaran' }}</h6>
                                        <small>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</small>
                                    </div>
                                    <p class="mb-1">
                                        <i class="fas fa-chalkboard-teacher me-1"></i> {{ $jadwal->guru->name ?? 'Guru' }}
                                    </p>
                                    <small class="text-muted">
                                        <i class="fas fa-door-open me-1"></i> {{ $jadwal->kelas->nama_kelas ?? 'Kelas' }}
                                    </small>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="far fa-calendar-times fa-3x text-gray-300 mb-2"></i>
                                <p class="text-muted mb-0">Tidak ada jadwal hari ini</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Modal Alamat Lengkap -->
<div class="modal fade" id="alamatLengkap" tabindex="-1" role="dialog" aria-labelledby="alamatLengkapLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="alamatLengkapLabel">
                    <i class="fas fa-map-marker-alt text-danger me-2"></i>Alamat Lengkap
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if($user->alamat)
                    <div class="p-3 bg-light rounded">
                        <i class="fas fa-quote-left text-muted me-2"></i>
                        {{ $user->alamat }}
                        <i class="fas fa-quote-right text-muted ms-2"></i>
                    </div>
                    <div class="mt-3">
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($user->alamat) }}" 
                           target="_blank" 
                           class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-map-marked-alt me-1"></i> Lihat di Peta
                        </a>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
                        <p class="mb-0">Tidak ada alamat yang tersedia</p>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Grafik Absensi
    document.addEventListener('DOMContentLoaded', function() {
        var ctx = document.getElementById('attendanceChart');
        if (ctx) {
            // Data untuk grafik
            const data = {
                labels: ['Hadir', 'Izin', 'Sakit', 'Alpha'],
                datasets: [{
                    label: 'Jumlah',
                    data: [
                        {{ $totalHadir ?? 0 }}, 
                        {{ $totalIzin ?? 0 }}, 
                        {{ $totalSakit ?? 0 }}, 
                        {{ $totalAlpha ?? 0 }}
                    ],
                    backgroundColor: [
                        'rgba(28, 200, 138, 0.9)',
                        'rgba(54, 185, 204, 0.9)',
                        'rgba(246, 194, 62, 0.9)',
                        'rgba(231, 74, 59, 0.9)'
                    ],
                    borderColor: [
                        'rgba(28, 200, 138, 1)',
                        'rgba(54, 185, 204, 1)',
                        'rgba(246, 194, 62, 1)',
                        'rgba(231, 74, 59, 1)'
                    ],
                    borderWidth: 2,
                    borderRadius: 6,
                    barPercentage: 0.7,
                    categoryPercentage: 0.8,
                    hoverBackgroundColor: [
                        'rgba(28, 200, 138, 1)',
                        'rgba(54, 185, 204, 1)',
                        'rgba(246, 194, 62, 1)',
                        'rgba(231, 74, 59, 1)'
                    ],
                    hoverBorderWidth: 0,
                    hoverBorderRadius: 4
                }]
            };

            // Konfigurasi grafik
            const config = {
                type: 'bar',
                data: data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            top: 10,
                            right: 15,
                            left: 15,
                            bottom: 10
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                display: true,
                                drawBorder: false,
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                stepSize: 1,
                                precision: 0,
                                font: {
                                    size: 12,
                                    family: "'Nunito', sans-serif"
                                },
                                color: '#858796',
                                padding: 10
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    size: 12,
                                    family: "'Nunito', sans-serif",
                                    weight: 600
                                },
                                color: '#5a5c69'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#2e2f3e',
                            titleFont: {
                                size: 13,
                                weight: 'bold',
                                family: "'Nunito', sans-serif"
                            },
                            bodyFont: {
                                size: 13,
                                family: "'Nunito', sans-serif"
                            },
                            padding: 12,
                            cornerRadius: 6,
                            usePointStyle: true,
                            displayColors: false,
                            callbacks: {
                                title: function(context) {
                                    return context[0].label;
                                },
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        label += context.parsed.y + ' hari';
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    animation: {
                        duration: 1500,
                        easing: 'easeInOutQuart',
                        onComplete: function() {
                            var ctx = this.ctx;
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'bottom';
                            this.data.datasets.forEach(function(dataset, i) {
                                var meta = this.getDatasetMeta(i);
                                meta.data.forEach(function(bar, index) {
                                    var data = dataset.data[index];
                                    if (data > 0) {
                                        ctx.fillStyle = '#4e73df';
                                        ctx.fillText(data, bar.x, bar.y - 5);
                                    }
                                });
                            }, this);
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            };

            // Inisialisasi grafik
            const myChart = new Chart(ctx, config);
            
            // Fungsi untuk menampilkan nilai di atas setiap bar
            function drawChartValues(chart) {
                var ctx = chart.ctx;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'bottom';
                chart.data.datasets.forEach(function(dataset, i) {
                    var meta = chart.getDatasetMeta(i);
                    meta.data.forEach(function(bar, index) {
                        var data = dataset.data[index];
                        if (data > 0) {
                            // Atur style untuk teks
                            ctx.fillStyle = '#4e73df';
                            ctx.font = 'bold 12px Nunito, sans-serif';
                            
                            // Hitung posisi teks
                            var x = bar.x;
                            var y = bar.y - 5;
                            
                            // Tambahkan shadow untuk kontras yang lebih baik
                            ctx.shadowColor = 'rgba(255, 255, 255, 0.8)';
                            ctx.shadowBlur = 4;
                            
                            // Gambar teks
                            ctx.fillText(data, x, y);
                            
                            // Reset shadow
                            ctx.shadowBlur = 0;
                        }
                    });
                });
            }
            
            // Sembunyikan loading setelah grafik selesai dimuat
            myChart.options.animation.onComplete = function() {
                var loadingElement = document.getElementById('chartLoading');
                if (loadingElement) {
                    // Tambahkan class fade-out
                    loadingElement.classList.add('fade-out');
                    
                    // Hapus elemen setelah animasi selesai
                    setTimeout(function() {
                        loadingElement.remove();
                    }, 500); // Sesuaikan dengan durasi animasi
                }
                
                // Gambar nilai di atas bar
                drawChartValues(this);
            };
            
            // Pastikan nilai tetap terlihat saat hover
            myChart.options.plugins.tooltip.callbacks.afterBody = function(context) {
                drawChartValues(myChart);
                return '';
            };
        }
    });
</script>
@endpush
