@extends('layouts.app')

@section('title', 'Menu Utama - Guru')

@push('styles')
<style>
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
        border-radius: 10px;
        overflow: hidden;
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    .card-header {
        background-color: #fff;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        font-weight: 600;
    }
    .stat-card {
        border-left: 4px solid;
    }
    .stat-card.primary {
        border-left-color: #4e73df;
    }
    .stat-card.success {
        border-left-color: #1cc88a;
    }
    .stat-card.info {
        border-left-color: #36b9cc;
    }
    .stat-card.warning {
        border-left-color: #f6c23e;
    }
    .stat-icon {
        font-size: 2rem;
        opacity: 0.3;
        position: absolute;
        right: 1rem;
        top: 1rem;
    }
    .activity-item {
        position: relative;
        padding: 0.5rem 0;
        border-left: 1px solid #e3e6f0;
        padding-left: 1.5rem;
    }
    .activity-item:before {
        content: '';
        position: absolute;
        left: -6px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: #4e73df;
        top: 1rem;
    }
    .activity-item:last-child {
        border-left-color: transparent;
    }
    .activity-time {
        font-size: 0.7rem;
        color: #b7b9cc;
    }
    .badge-class {
        font-size: 0.7rem;
        font-weight: 500;
    }
    .list-group-item {
        border-left: 0;
        border-right: 0;
        padding: 0.75rem 1.25rem;
        transition: all 0.2s;
    }
    .list-group-item:hover {
        background-color: #f8f9fc;
    }
    .list-group-item:first-child {
        border-top: 0;
        padding-top: 0.75rem;
    }
    .list-group-item:last-child {
        border-bottom: 0;
        padding-bottom: 0.75rem;
    }
    .list-group-item i.bi {
        width: 20px;
        text-align: center;
    }
    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #4e73df;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.1rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card primary h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Mata Pelajaran</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_mapel }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-journal-bookmark stat-icon text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Tugas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_tugas }}</div>
                            <div class="mt-2">
                                <span class="badge bg-success bg-opacity-10 text-success">
                                    +{{ $tugas_bulan_ini }} bulan ini
                                </span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-journal-text stat-icon text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card info h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Presensi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_presensi }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clipboard-check stat-icon text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Siswa</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $total_siswa ?? '0' }}</div>
                            <div class="mt-2">
                                <span class="badge bg-warning bg-opacity-10 text-warning">
                                    {{ $kelas_aktif ?? '0' }} Kelas
                                </span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-people stat-icon text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Fitur Utama -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Menu Utama</h6>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($fitur as $item)
                            <div class="mb-3">
                                <h6 class="text-gray-700 mb-2">
                                    <i class="bi {{ $item['icon'] }} me-2"></i>{{ $item['judul'] }}
                                </h6>
                                <div class="list-group">
                                    @foreach($item['menu'] as $menu)
                                        <a href="{{ $menu['route'] }}" class="list-group-item list-group-item-action d-flex align-items-center {{ $menu['class'] ?? '' }}">
                                            <i class="bi {{ $menu['icon'] }} me-2"></i>
                                            <span>{{ $menu['judul'] }}</span>
                                            @if(isset($menu['badge']))
                                                <span class="badge bg-light text-dark ms-auto badge-class">{{ $menu['badge'] }}</span>
                                            @else
                                                <i class="bi bi-chevron-right ms-auto"></i>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Mata Pelajaran -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Mata Pelajaran Anda</h6>
                    <a href="{{ route('guru.mapel.index') }}" class="btn btn-sm btn-link">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @if($mapel->count() > 0)
                        @foreach($mapel as $mpl)
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar me-3">
                                    {{ substr($mpl->nama, 0, 1) }}
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">{{ $mpl->nama }}</h6>
                                        <span class="badge bg-light text-dark">{{ $mpl->kelas->nama ?? '-' }}</span>
                                    </div>
                                    <div class="small text-muted">
                                        {{ $mpl->kode_mapel }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-journal-x text-muted" style="font-size: 2.5rem;"></i>
                            <p class="mt-2 mb-0">Anda belum memiliki mata pelajaran</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Aktivitas Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @php $activities = collect([]); @endphp
                        
                        @foreach($tugas_terbaru as $tugas)
                            @php
                                $activities->push([
                                    'type' => 'tugas',
                                    'title' => 'Tugas baru: ' . $tugas->judul,
                                    'time' => $tugas->created_at,
                                    'icon' => 'bi-journal-text text-primary',
                                    'link' => route('guru.tugas.show', $tugas->id)
                                ]);
                            @endphp
                        @endforeach
                        
                        @foreach($presensi_terbaru as $presensi)
                            @php
                                $activities->push([
                                    'type' => 'presensi',
                                    'title' => 'Presensi ' . $presensi->mapel->nama,
                                    'time' => $presensi->created_at,
                                    'icon' => 'bi-clipboard-check text-success',
                                    'link' => route('guru.absensi.show', $presensi->id)
                                ]);
                            @endphp
                        @endforeach
                        
                        @if($activities->count() > 0)
                            @foreach($activities->sortByDesc('time')->take(5) as $activity)
                                <div class="activity-item">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <i class="bi {{ $activity['icon'] }} me-2"></i>
                                            <a href="{{ $activity['link'] }}" class="text-dark">
                                                {{ $activity['title'] }}
                                            </a>
                                        </div>
                                        <small class="activity-time">
                                            {{ \Carbon\Carbon::parse($activity['time'])->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <i class="bi bi-activity text-muted" style="font-size: 2.5rem;"></i>
                                <p class="mt-2 mb-0">Tidak ada aktivitas terbaru</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Inisialisasi tooltip
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush

@endsection
