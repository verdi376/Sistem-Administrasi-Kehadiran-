@extends('layouts.app')

@section('title', $title)

@push('styles')
<style>
    .card {
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transition: all 0.2s;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
    
    .stat-card {
        border-left: 4px solid;
        border-radius: 0.5rem;
    }
    
    .stat-card.primary {
        border-left-color: #4e73df;
    }
    
    .stat-card.warning {
        border-left-color: #f6c23e;
    }
    
    .task-item {
        border-left: 4px solid transparent;
        transition: all 0.2s;
    }
    
    .task-item:hover {
        background-color: #f8f9fc;
        border-left-color: #f6c23e;
    }
    
    .task-item.terlambat {
        border-left-color: #e74a3b;
    }
    
    .badge-status {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.35em 0.65em;
    }
    
    .empty-state {
        padding: 3rem 1.5rem;
        text-align: center;
        color: #6c757d;
    }
    
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    
    .pagination {
        justify-content: center;
    }
    
    .countdown {
        font-size: 1.5rem;
        font-weight: 600;
        color: #e74a3b;
    }
    
    .deadline-soon {
        background-color: #fff3cd;
    }
    
    .deadline-very-soon {
        background-color: #f8d7da;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ $title }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('siswa.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tugas Mendekati Tenggat</li>
            </ol>
        </nav>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card stat-card primary h-100">
                <div class="card-body py-2">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Tugas Mendekati Tenggat</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalTenggat }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-exclamation-triangle-fill text-warning fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card stat-card warning h-100">
                <div class="card-body py-2">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Waktu Tersisa Tugas Terdekat</div>
                            @if($waktuTersisa !== null)
                                <div class="countdown">
                                    @if($waktuTersisa > 24)
                                        {{ floor($waktuTersisa / 24) }} hari {{ $waktuTersisa % 24 }} jam
                                    @else
                                        {{ $waktuTersisa }} jam
                                    @endif
                                </div>
                            @else
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Tidak ada tugas</div>
                            @endif
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-clock-history text-warning fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tasks List -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Tugas Mendekati Tenggat Waktu</h6>
            <div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownMenuLink">
                    <li><a class="dropdown-item" href="{{ route('siswa.tugas.aktif') }}">Tugas Aktif</a></li>
                    <li><a class="dropdown-item" href="{{ route('siswa.tugas.dikumpulkan') }}">Tugas Dikumpulkan</a></li>
                    <li><a class="dropdown-item" href="{{ route('siswa.tugas.riwayat') }}">Riwayat Tugas</a></li>
                </ul>
            </div>
        </div>
        <div class="card-body">
            @if($tugasTenggat->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Judul Tugas</th>
                                <th>Mata Pelajaran</th>
                                <th>Kelas</th>
                                <th>Tenggat Waktu</th>
                                <th>Sisa Waktu</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tugasTenggat as $tugas)
                                @php
                                    $sisaWaktu = $now->diffInHours($tugas->tanggal_selesai, false);
                                    $rowClass = '';
                                    
                                    if($sisaWaktu < 24) {
                                        $rowClass = 'deadline-very-soon';
                                    } elseif($sisaWaktu < 72) {
                                        $rowClass = 'deadline-soon';
                                    }
                                    
                                    $status = '';
                                    $statusClass = '';
                                    
                                    if($sisaWaktu <= 0) {
                                        $status = 'Terlambat';
                                        $statusClass = 'bg-danger';
                                    } else if($sisaWaktu < 24) {
                                        $status = 'Hari Ini';
                                        $statusClass = 'bg-danger';
                                    } else if($sisaWaktu < 72) {
                                        $status = 'Mendekati';
                                        $statusClass = 'bg-warning';
                                    } else {
                                        $status = 'Aktif';
                                        $statusClass = 'bg-primary';
                                    }
                                @endphp
                                <tr class="task-item {{ $rowClass }}">
                                    <td>
                                        <div class="font-weight-bold">{{ $tugas->judul }}</div>
                                        <small class="text-muted">
                                            {{ $tugas->deskripsi ? \Illuminate\Support\Str::limit($tugas->deskripsi, 50) : 'Tidak ada deskripsi' }}
                                        </small>
                                    </td>
                                    <td>{{ $tugas->mapel->nama ?? '-' }}</td>
                                    <td>{{ $tugas->kelas->nama ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($tugas->tanggal_selesai)->format('d M Y H:i') }}</td>
                                    <td>
                                        @if($sisaWaktu > 0)
                                            @if($sisaWaktu > 24)
                                                {{ floor($sisaWaktu / 24) }} hari {{ $sisaWaktu % 24 }} jam
                                            @else
                                                {{ $sisaWaktu }} jam
                                            @endif
                                        @else
                                            <span class="text-danger">Terlambat</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $statusClass }}">{{ $status }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('siswa.tugas.detail', $tugas->id) }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($now <= $tugas->tanggal_selesai)
                                            <a href="{{ route('siswa.tugas.kumpulkan', $tugas->id) }}" class="btn btn-sm btn-success" data-bs-toggle="tooltip" title="Kumpulkan Tugas">
                                                <i class="fas fa-paper-plane"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $tugasTenggat->links() }}
                </div>
                
            @else
                <div class="empty-state">
                    <i class="bi bi-check2-circle"></i>
                    <h4>Tidak ada tugas yang mendekati tenggat waktu</h4>
                    <p class="mb-0">Tidak ada tugas dengan tenggat waktu dalam 3 hari ke depan. Cek <a href="{{ route('siswa.tugas.aktif') }}">tugas aktif</a> untuk melihat semua tugas yang tersedia.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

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
