@extends('layouts.app')

@section('title', 'Absensi Siswa')

@section('content')
<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Absensi Harian</h4>
        </div>
        <div class="card-body">
            <div class="row align-items-center mb-3">
                <div class="col-md-6">
                    <h5 class="card-title mb-0">Status Absensi</h5>
                </div>
                <div class="col-md-6 text-md-end">
                    @if($absensiStatus === 'buka')
                        @if(!$sudahAbsen)
                            <form method="POST" action="{{ route('siswa.absensi.masuk') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-fingerprint me-2"></i>Presensi Masuk
                                </button>
                            </form>
                        @else
                            <span class="badge bg-success p-2">
                                <i class="fas fa-check-circle me-1"></i> Sudah Absen Hari Ini
                            </span>
                        @endif
                    @else
                        <span class="badge bg-secondary p-2">
                            <i class="fas fa-lock me-1"></i> Belum Dibuka
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Waktu Masuk</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatAbsensi as $absen)
                            <tr>
                                <td>{{ $absen->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $absen->tanggal->isoFormat('dddd') }}</td>
                                <td>{{ $absen->waktu_masuk ? \Carbon\Carbon::parse($absen->waktu_masuk)->format('H:i') : '-' }}</td>
                                <td>
                                    @php
                                        $badgeClass = [
                                            'hadir' => 'bg-success',
                                            'izin' => 'bg-info',
                                            'sakit' => 'bg-warning',
                                            'alpha' => 'bg-danger'
                                        ][$absen->status] ?? 'bg-secondary';
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">
                                        {{ ucfirst($absen->status) }}
                                    </span>
                                </td>
                                <td>{{ $absen->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada riwayat absensi</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .table th {
        white-space: nowrap;
    }
    .table td, .table th {
        vertical-align: middle;
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto close alert after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.classList.remove('show');
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 150);
            }, 5000);
        });
    });
</script>
@endpush
@endsection
