@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<div class="container mt-4">
    @if(isset($error))
        <div class="alert alert-danger">
            {{ $error }}
        </div>
    @endif

    <div class="container">
        <h2 class="mb-4">Dashboard Guru</h2>
        <p>Selamat datang, {{ auth()->user()->name }}</p>
        
        <div class="row">
            <!-- Statistik -->
            <div class="col-md-3 mb-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Mapel</h5>
                        <h2 class="mb-0">{{ $totalMapel ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Kelas</h5>
                        <h2 class="mb-0">{{ $totalKelas ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Siswa</h5>
                        <h2 class="mb-0">{{ $totalSiswa ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <h5 class="card-title">Jadwal Hari Ini</h5>
                        <h2 class="mb-0">{{ $jadwalHariIni->count() ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Jadwal Hari Ini -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-day me-2"></i>Jadwal Hari Ini</h5>
                    </div>
                    <div class="card-body">
                        @if($jadwalHariIni && $jadwalHariIni->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Jam</th>
                                            <th>Mapel</th>
                                            <th>Kelas</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($jadwalHariIni as $jadwal)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</td>
                                                <td>{{ $jadwal->mapel->nama_mapel ?? 'Tidak ada data' }}</td>
                                                <td>{{ $jadwal->kelas->nama_kelas ?? 'Tidak ada data' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info mb-0">Tidak ada jadwal mengajar hari ini.</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Daftar Kelas -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Daftar Kelas yang Diajar</h5>
                    </div>
                    <div class="card-body">
                        @if(count($kelasList) > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Kelas</th>
                                            <th>Jurusan</th>
                                            <th class="text-end">Jumlah Siswa</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($kelasList as $kelas)
                                            <tr>
                                                <td>{{ $kelas->nama_kelas ?? 'Tidak ada data' }}</td>
                                                <td>{{ $kelas->jurusan ?? '-' }}</td>
                                                <td class="text-end">{{ $kelas->siswas_count ?? 0 }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info mb-0">Anda belum memiliki jadwal mengajar.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Jadwal Mingguan -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-week me-2"></i>Jadwal Mengajar Minggu Ini</h5>
                    </div>
                    <div class="card-body">
                        @if($jadwals && $jadwals->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Hari</th>
                                            <th>Jam</th>
                                            <th>Mapel</th>
                                            <th>Kelas</th>
                                            <th>Ruang</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                        @endphp
                                        @foreach($days as $day)
                                            @php
                                                $daySchedules = $jadwals->where('hari', $day)->sortBy('jam_mulai');
                                            @endphp
                                            @if($daySchedules->count() > 0)
                                                @foreach($daySchedules as $index => $jadwal)
                                                    <tr>
                                                        @if($index === 0)
                                                            <td rowspan="{{ $daySchedules->count() }}" class="align-middle">
                                                                <strong>{{ $day }}</strong>
                                                            </td>
                                                        @endif
                                                        <td>{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</td>
                                                        <td>{{ $jadwal->mapel->nama_mapel ?? 'Tidak ada data' }}</td>
                                                        <td>{{ $jadwal->kelas->nama_kelas ?? 'Tidak ada data' }}</td>
                                                        <td>{{ $jadwal->kelas->ruangan ?? '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td><strong>{{ $day }}</strong></td>
                                                    <td colspan="4" class="text-muted">Tidak ada jadwal</td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info mb-0">Belum ada jadwal mengajar yang tersedia.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Detail Tugas -->
<div class="modal fade" id="tugasModal" tabindex="-1" aria-labelledby="tugasModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tugasModalLabel">Detail Tugas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Konten akan diisi oleh JavaScript -->
                <div id="tugasContent"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Fungsi untuk menampilkan detail tugas dalam modal
    function showTugasDetail(tugasId) {
        // Di sini Anda bisa menambahkan AJAX untuk mengambil detail tugas
        // Contoh sederhana:
        $('#tugasContent').html('<p>Memuat detail tugas...</p>');
        
        // Simulasi AJAX (ganti dengan kode AJAX sebenarnya)
        setTimeout(function() {
            $('#tugasContent').html(`
                <h4>Judul Tugas</h4>
                <p>Deskripsi tugas akan ditampilkan di sini.</p>
                <p><strong>Batas Waktu:</strong> 31 Desember 2023</p>
                <p><strong>Status:</strong> <span class="badge bg-warning">Belum Dikumpulkan</span></p>
            `);
        }, 500);
        
        // Tampilkan modal
        var myModal = new bootstrap.Modal(document.getElementById('tugasModal'));
        myModal.show();
    }
    
    // Inisialisasi tooltip
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush

<style>
    .card {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s, box-shadow 0.2s;
        margin-bottom: 20px;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
    }
    .card-header {
        border-top-left-radius: 10px !important;
        border-top-right-radius: 10px !important;
        font-weight: 600;
    }
    .table th {
        font-weight: 600;
    }
    .badge {
        font-size: 0.8em;
        padding: 0.4em 0.6em;
    }
    .text-muted {
        color: #6c757d !important;
    }
</style>
@endsection
