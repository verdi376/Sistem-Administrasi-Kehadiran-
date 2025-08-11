@extends('layouts.app')

@section('title', 'Detail Tugas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Detail Tugas</h3>
                    <div class="btn-group">
                        <a href="{{ route('guru.tugas.edit', $tugas->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('guru.tugas.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    <div class="row">
                        <div class="col-md-8">
                            <h4>{{ $tugas->judul }}</h4>
                            <p class="text-muted">
                                <i class="fas fa-book mr-1"></i> {{ $tugas->mapel->nama_mapel }} | 
                                <i class="fas fa-users mr-1"></i> {{ $tugas->kelas->nama_kelas }} | 
                                <i class="far fa-calendar-alt mr-1"></i> 
                                {{ \Carbon\Carbon::parse($tugas->tenggat)->format('d M Y H:i') }}
                                @if($tugas->tenggat < now())
                                    <span class="badge bg-danger ml-2">Kadaluarsa</span>
                                @else
                                    <span class="badge bg-success ml-2">Aktif</span>
                                @endif
                            </p>
                            
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5>Deskripsi Tugas</h5>
                                </div>
                                <div class="card-body">
                                    {!! nl2br(e($tugas->deskripsi)) !!}
                                </div>
                            </div>
                            
                            @if($tugas->file_path)
                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h5>File Tugas</h5>
                                    </div>
                                    <div class="card-body">
                                        <a href="{{ asset('storage/' . $tugas->file_path) }}" class="btn btn-outline-primary" download>
                                            <i class="fas fa-download"></i> Unduh File
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Statistik Pengumpulan</h5>
                                </div>
                                <div class="card-body">
                                    @php
                                        $totalSiswa = $tugas->kelas->siswa->count();
                                        $terkumpul = $tugas->pengumpulan->count();
                                        $belumTerkumpul = $totalSiswa - $terkumpul;
                                        $persentase = $totalSiswa > 0 ? round(($terkumpul / $totalSiswa) * 100) : 0;
                                    @endphp
                                    
                                    <div class="progress mb-3" style="height: 20px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                            style="width: {{ $persentase }}%" 
                                            aria-valuenow="{{ $persentase }}" 
                                            aria-valuemin="0" 
                                            aria-valuemax="100">
                                            {{ $persentase }}%
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Terkumpul:</span>
                                        <span class="font-weight-bold">{{ $terkumpul }} dari {{ $totalSiswa }} siswa</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Belum Terkumpul:</span>
                                        <span class="font-weight-bold">{{ $belumTerkumpul }} siswa</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Batas Waktu:</span>
                                        <span class="font-weight-bold">{{ \Carbon\Carbon::parse($tugas->tenggat)->format('d M Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5>Aksi</h5>
                                </div>
                                <div class="card-body">
                                    <a href="{{ route('guru.tugas.pengumpulan') }}?tugas_id={{ $tugas->id }}" 
                                        class="btn btn-primary btn-block mb-2">
                                        <i class="fas fa-tasks"></i> Lihat Pengumpulan
                                    </a>
                                    <a href="{{ route('guru.tugas.edit', $tugas->id) }}" 
                                        class="btn btn-warning btn-block mb-2">
                                        <i class="fas fa-edit"></i> Edit Tugas
                                    </a>
                                    <form action="{{ route('guru.tugas.destroy', $tugas->id) }}" method="POST" 
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-block">
                                            <i class="fas fa-trash"></i> Hapus Tugas
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5>Daftar Pengumpulan Siswa</h5>
                        </div>
                        <div class="card-body">
                            @if($tugas->pengumpulan->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Siswa</th>
                                                <th>NIS</th>
                                                <th>Waktu Pengumpulan</th>
                                                <th>Status</th>
                                                <th>Nilai</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($tugas->pengumpulan as $pengumpulan)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $pengumpulan->siswa->name }}</td>
                                                    <td>{{ $pengumpulan->siswa->nis ?? '-' }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($pengumpulan->created_at)->format('d M Y H:i') }}</td>
                                                    <td>
                                                        @if($pengumpulan->status == 'dikumpulkan')
                                                            <span class="badge bg-warning">Menunggu Penilaian</span>
                                                        @elseif($pengumpulan->status == 'dinilai')
                                                            <span class="badge bg-success">Sudah Dinilai</span>
                                                        @else
                                                            <span class="badge bg-secondary">{{ ucfirst($pengumpulan->status) }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($pengumpulan->nilai)
                                                            <span class="badge bg-primary">{{ $pengumpulan->nilai }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('guru.tugas.penilaian', $pengumpulan->id) }}" 
                                                            class="btn btn-sm btn-primary" title="Nilai Tugas">
                                                            <i class="fas fa-check-circle"></i>
                                                        </a>
                                                        @if($pengumpulan->file_path)
                                                            <a href="{{ asset('storage/' . $pengumpulan->file_path) }}" 
                                                                class="btn btn-sm btn-info" title="Unduh Tugas" download>
                                                                <i class="fas fa-download"></i>
                                                            </a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    Belum ada pengumpulan tugas dari siswa.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
