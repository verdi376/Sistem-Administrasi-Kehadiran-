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
    
    .stat-card.success {
        border-left-color: #1cc88a;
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
        border-left-color: #4e73df;
    }
    
    .task-item.terlambat {
        border-left-color: #e74a3b;
    }
    
    .task-item.sudah-dinilai {
        border-left-color: #1cc88a;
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
                <li class="breadcrumb-item active" aria-current="page">Tugas Dikumpulkan</li>
            </ol>
        </nav>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card primary h-100">
                <div class="card-body py-2">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Dikumpulkan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistik['total'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card success h-100">
                <div class="card-body py-2">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Tepat Waktu</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistik['tepat_waktu'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card warning h-100">
                <div class="card-body py-2">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Terlambat</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $statistik['terlambat'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tasks List -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Tugas Dikumpulkan</h6>
            <div class="dropdown no-arrow">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownMenuLink">
                    <li><a class="dropdown-item" href="{{ route('siswa.tugas.aktif') }}">Tugas Aktif</a></li>
                    <li><a class="dropdown-item" href="{{ route('siswa.tugas.riwayat') }}">Riwayat Tugas</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-download fa-sm me-2"></i>Ekspor Data</a></li>
                </ul>
            </div>
        </div>
        <div class="card-body">
            @if($pengumpulan->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Judul Tugas</th>
                                <th>Mata Pelajaran</th>
                                <th>Kelas</th>
                                <th>Tanggal Kumpul</th>
                                <th>Status</th>
                                <th>Nilai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengumpulan as $item)
                                @php
                                    $statusClass = '';
                                    if($item->status == 'terlambat') {
                                        $statusClass = 'bg-danger';
                                    } elseif($item->nilai !== null) {
                                        $statusClass = 'bg-success';
                                    } else {
                                        $statusClass = 'bg-primary';
                                    }
                                    
                                    $rowClass = '';
                                    if($item->status == 'terlambat') {
                                        $rowClass = 'terlambat';
                                    } elseif($item->nilai !== null) {
                                        $rowClass = 'sudah-dinilai';
                                    }
                                @endphp
                                <tr class="task-item {{ $rowClass }}">
                                    <td>
                                        <div class="font-weight-bold">{{ $item->tugas->judul }}</div>
                                        <small class="text-muted">
                                            {{ $item->tugas->deskripsi ? \Illuminate\Support\Str::limit($item->tugas->deskripsi, 50) : 'Tidak ada deskripsi' }}
                                        </small>
                                    </td>
                                    <td>{{ $item->tugas->mapel->nama ?? '-' }}</td>
                                    <td>{{ $item->tugas->kelas->nama ?? '-' }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($item->waktu_pengumpulan)->format('d M Y H:i') }}
                                        @if($item->status == 'terlambat')
                                            <div class="text-danger small">
                                                <i class="fas fa-exclamation-triangle"></i> Terlambat
                                            </div>
                                        @else
                                            <div class="text-success small">
                                                <i class="fas fa-check"></i> Tepat Waktu
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->status == 'terlambat')
                                            <span class="badge bg-danger">Terlambat</span>
                                        @else
                                            <span class="badge bg-success">Tepat Waktu</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->nilai !== null)
                                            <span class="badge bg-success">{{ $item->nilai }}</span>
                                        @else
                                            <span class="badge bg-secondary">Belum dinilai</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('siswa.tugas.detail', $item->tugas_id) }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($now <= $item->tugas->tanggal_selesai)
                                            <a href="{{ route('siswa.tugas.kumpulkan', $item->tugas_id) }}" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit Pengumpulan">
                                                <i class="fas fa-edit"></i>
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
                    {{ $pengumpulan->links() }}
                </div>
                
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h4>Belum ada tugas yang dikumpulkan</h4>
                    <p class="mb-0">Anda belum mengumpulkan tugas apapun. Lihat <a href="{{ route('siswa.tugas.aktif') }}">tugas aktif</a> untuk mulai mengerjakan.</p>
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
