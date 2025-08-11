@extends('layouts.app')

@section('title', 'Daftar Pengumpulan Tugas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Pengumpulan Tugas</h3>
                    <div>
                        <a href="{{ route('guru.tugas.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Tugas
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    <!-- Filter Form -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <form action="{{ route('guru.tugas.pengumpulan') }}" method="GET" class="row g-3">
                                <div class="col-md-4">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="">Semua Status</option>
                                        <option value="dikumpulkan" {{ request('status') == 'dikumpulkan' ? 'selected' : '' }}>Menunggu Penilaian</option>
                                        <option value="dinilai" {{ request('status') == 'dinilai' ? 'selected' : '' }}>Sudah Dinilai</option>
                                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="mapel_id" class="form-label">Mata Pelajaran</label>
                                    <select name="mapel_id" id="mapel_id" class="form-select">
                                        <option value="">Semua Mapel</option>
                                        @foreach($mapels as $mapel)
                                            <option value="{{ $mapel->id }}" {{ request('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                                {{ $mapel->nama_mapel }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="kelas_id" class="form-label">Kelas</label>
                                    <select name="kelas_id" id="kelas_id" class="form-select">
                                        <option value="">Semua Kelas</option>
                                        @foreach($kelas as $k)
                                            <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter"></i> Filter
                                    </button>
                                    <a href="{{ route('guru.tugas.pengumpulan') }}" class="btn btn-secondary">
                                        <i class="fas fa-sync"></i> Reset
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    @if($pengumpulan->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Tugas</th>
                                        <th>Siswa</th>
                                        <th>Kelas</th>
                                        <th>Mapel</th>
                                        <th>Waktu Kumpul</th>
                                        <th>Status</th>
                                        <th>Nilai</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pengumpulan as $item)
                                        <tr>
                                            <td>{{ ($pengumpulan->currentPage() - 1) * $pengumpulan->perPage() + $loop->iteration }}</td>
                                            <td>
                                                <a href="{{ route('guru.tugas.show', $item->tugas_id) }}">
                                                    {{ $item->tugas->judul }}
                                                </a>
                                            </td>
                                            <td>{{ $item->siswa->name }}</td>
                                            <td>{{ $item->tugas->kelas->nama_kelas }}</td>
                                            <td>{{ $item->tugas->mapel->nama_mapel }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y H:i') }}</td>
                                            <td>
                                                @if($item->status == 'dikumpulkan')
                                                    <span class="badge bg-warning">Menunggu Penilaian</span>
                                                @elseif($item->status == 'dinilai')
                                                    <span class="badge bg-success">Sudah Dinilai</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($item->status) }}</span>
                                                @endif
                                                
                                                @if($item->created_at > $item->tugas->tenggat)
                                                    <span class="badge bg-danger">Terlambat</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($item->nilai)
                                                    <span class="badge bg-primary">{{ $item->nilai }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('guru.tugas.penilaian', $item->id) }}" 
                                                    class="btn btn-sm btn-primary" title="Nilai Tugas">
                                                    <i class="fas fa-check-circle"></i>
                                                </a>
                                                @if($item->file_path)
                                                    <a href="{{ asset('storage/' . $item->file_path) }}" 
                                                        class="btn btn-sm btn-info" title="Unduh Tugas" download>
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('guru.tugas.show', $item->tugas_id) }}" 
                                                    class="btn btn-sm btn-secondary" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-3">
                            {{ $pengumpulan->withQueryString()->links() }}
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Belum ada pengumpulan tugas yang ditemukan.
                        </div>
                    @endif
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
