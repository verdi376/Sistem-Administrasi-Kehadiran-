@extends('layouts.app')

@section('title', 'Riwayat Tugas')

@section('content')
<style>
    .score-circle {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
    .table > :not(caption) > * > * {
        vertical-align: middle;
    }
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    .table-hover > tbody > tr:hover {
        --bs-table-accent-bg: rgba(var(--bs-primary-rgb), 0.05);
    }
    .empty-state {
        padding: 3rem 0;
        text-align: center;
    }
    .empty-state i {
        font-size: 3rem;
        color: #dee2e6;
        margin-bottom: 1rem;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Riwayat Pengumpulan Tugas</h5>
                        <a href="{{ route('siswa.tugas.aktif') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-list-task me-1"></i> Tugas Aktif
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($pengumpulan->isNotEmpty())
                        <!-- Statistik Ringkas -->
                        <div class="row mb-4">
                            <div class="col-md-3 col-6 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-muted mb-1">Total Tugas</h6>
                                        <h3 class="mb-0">{{ $statistik['total'] }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-muted mb-1">Tepat Waktu</h6>
                                        <h3 class="text-success mb-0">{{ $statistik['tepat_waktu'] }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-muted mb-1">Terlambat</h6>
                                        <h3 class="text-warning mb-0">{{ $statistik['terlambat'] }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-muted mb-1">Sudah Dinilai</h6>
                                        <h3 class="text-primary mb-0">{{ $statistik['sudah_dinilai'] }} <small class="text-muted">/ {{ $statistik['total'] }}</small></h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Filter dan Pencarian -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <form action="{{ route('siswa.tugas.riwayat') }}" method="GET" class="row g-3">
                                    <div class="col-md-4">
                                        <label for="status" class="form-label">Status</label>
                                        <select name="status" id="status" class="form-select">
                                            <option value="">Semua Status</option>
                                            <option value="terkirim" {{ request('status') == 'terkirim' ? 'selected' : '' }}>Terkirim</option>
                                            <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label for="mapel" class="form-label">Mata Pelajaran</label>
                                        <select name="mapel" id="mapel" class="form-select">
                                            <option value="">Semua Mapel</option>
                                            @foreach($mapelList as $id => $nama)
                                                <option value="{{ $id }}" {{ request('mapel') == $id ? 'selected' : '' }}>{{ $nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary me-2">
                                            <i class="bi bi-funnel me-1"></i> Filter
                                        </button>
                                        <a href="{{ route('siswa.tugas.riwayat') }}" class="btn btn-outline-secondary">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="mb-3">
                                <i class="bi bi-inbox display-4 text-muted"></i>
                            </div>
                            <h5 class="text-muted">Belum ada riwayat pengumpulan tugas</h5>
                            <p class="text-muted">Silakan kumpulkan tugas yang tersedia untuk melihat riwayat di sini.</p>
                            <a href="{{ route('siswa.tugas.aktif') }}" class="btn btn-primary mt-2">
                                <i class="bi bi-list-task me-1"></i> Lihat Tugas Aktif
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal Kumpul</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Judul Tugas</th>
                                        <th>Kelas</th>
                                        <th>Status</th>
                                        <th>Nilai</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pengumpulan as $item)
                                        @php
                                            $tugas = $item->tugas;
                                            $mapel = $tugas->mapel ?? new stdClass();
                                            $kelas = $tugas->kelas ?? new stdClass();
                                            $isLate = $item->status == 'terlambat';
                                            $hasGrade = !is_null($item->nilai);
                                            $bgClass = $hasGrade ? 'table-success' : ($isLate ? 'table-warning' : '');
                                        @endphp
                                        <tr class="{{ $bgClass }}">
                                            <td>
                                                <div class="d-flex flex-column">
                                                    <span class="fw-bold">{{ $item->waktu_pengumpulan->format('d M Y') }}</span>
                                                    <small class="text-muted">{{ $item->waktu_pengumpulan->format('H:i') }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0 me-2">
                                                        <i class="bi bi-journal-text fs-5 text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-medium">{{ $mapel->nama ?? 'Tidak Diketahui' }}</div>
                                                        <small class="text-muted">{{ $tugas->guru->name ?? 'Guru' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-medium">{{ $tugas->judul }}</div>
                                                <small class="text-muted">Batas: {{ $tugas->tanggal_selesai->format('d M Y H:i') }}</small>
                                            </td>
                                            <td>{{ $kelas->nama ?? '-' }}</td>
                                            <td>
                                                @if($isLate)
                                                    <span class="badge bg-warning text-dark" title="Dikumpulkan {{ $item->waktu_pengumpulan->diffForHumans($tugas->tanggal_selesai) }} setelah batas waktu">
                                                        <i class="bi bi-clock-history me-1"></i> Terlambat
                                                    </span>
                                                @else
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle me-1"></i> Tepat Waktu
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($hasGrade)
                                                    <div class="d-flex align-items-center">
                                                        <div class="score-circle bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                                            <span class="fw-bold">{{ $item->nilai }}</span>
                                                        </div>
                                                        @if($item->catatan_guru)
                                                            <i class="bi bi-chat-left-text text-muted" title="{{ $item->catatan_guru }}"></i>
                                                        @endif
                                                    </div>
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($item->nilai !== null)
                                                    <span class="badge bg-success">{{ $item->nilai }}</span>
                                                @else
                                                    <span class="badge bg-secondary">Belum dinilai</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('siswa.tugas.detail', $item->tugas_id) }}" class="btn btn-sm btn-info text-white" title="Lihat Detail">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="{{ route('siswa.tugas.kumpulkan', $item->tugas_id) }}" class="btn btn-sm btn-warning" title="Edit Pengumpulan">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    @if($item->file_path)
                                                        <a href="{{ asset('storage/' . $item->file_path) }}" class="btn btn-sm btn-primary" title="Unduh File" download>
                                                            <i class="bi bi-download"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($pengumpulan->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $pengumpulan->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table th, .table td {
        vertical-align: middle;
    }
    .badge {
        font-size: 0.85em;
        padding: 0.4em 0.8em;
    }
    .btn-group .btn {
        margin-right: 0.25rem;
    }
    .btn-group .btn:last-child {
        margin-right: 0;
    }
</style>
@endpush
