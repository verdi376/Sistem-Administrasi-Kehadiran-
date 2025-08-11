@extends('layouts.app')

@section('title', 'Tugas Aktif')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Daftar Tugas Aktif</h5>
                        <a href="{{ route('siswa.tugas.riwayat') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-clock-history me-1"></i> Riwayat Tugas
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

                    @if($tugasAktif->isEmpty())
                        <div class="text-center py-4">
                            <div class="mb-3">
                                <i class="bi bi-inbox display-4 text-muted"></i>
                            </div>
                            <h5 class="text-muted">Tidak ada tugas aktif saat ini</h5>
                            <p class="text-muted">Silakan periksa kembali nanti atau lihat riwayat tugas yang telah selesai.</p>
                            <a href="{{ route('siswa.menu-utama') }}" class="btn btn-primary mt-2">
                                <i class="bi bi-house-door me-1"></i> Kembali ke Menu Utama
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Judul Tugas</th>
                                        <th>Batas Waktu</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tugasAktif as $tugas)
                                        @php
                                            $isTerlambat = $now->gt($tugas->tanggal_selesai);
                                            $statusClass = $isTerlambat ? 'bg-danger' : 'bg-success';
                                            $statusText = $isTerlambat ? 'Terlambat' : 'Aktif';
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                @if($tugas->mapel)
                                                    <strong>{{ $tugas->mapel->nama_mapel }}</strong><br>
                                                    <small class="text-muted">{{ $tugas->mapel->kode_mapel ?? '-' }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ $tugas->judul }}</strong><br>
                                                <small class="text-muted">{{ Str::limit($tugas->deskripsi, 50) }}</small>
                                            </td>
                                            <td>
                                                {{ $tugas->tanggal_selesai->translatedFormat('d F Y H:i') }}<br>
                                                <small class="text-muted">
                                                    {{ $tugas->tanggal_mulai->translatedFormat('d M') }} - {{ $tugas->tanggal_selesai->translatedFormat('d M Y') }}
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge {{ $statusClass }}">
                                                    {{ $statusText }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('siswa.tugas.detail', $tugas->id) }}" class="btn btn-sm btn-primary">
                                                        <i class="bi bi-eye me-1"></i> Lihat
                                                    </a>
                                                    @php
                                                        $sudahDikumpulkan = $tugas->pengumpulan()->where('user_id', Auth::id())->exists();
                                                    @endphp
                                                    @if($sudahDikumpulkan)
                                                        <a href="{{ route('siswa.tugas.kumpulkan', $tugas->id) }}" class="btn btn-sm btn-info text-white">
                                                            <i class="bi bi-pencil-square me-1"></i> Edit
                                                        </a>
                                                    @else
                                                        <a href="{{ route('siswa.tugas.kumpulkan', $tugas->id) }}" class="btn btn-sm btn-success">
                                                            <i class="bi bi-upload me-1"></i> Kumpulkan
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($tugasAktif->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $tugasAktif->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .badge {
        font-size: 0.85em;
        padding: 0.4em 0.8em;
    }
    .table th, .table td {
        vertical-align: middle;
    }
    .table td small {
        font-size: 0.85em;
    }
</style>
@endpush
@endsection
