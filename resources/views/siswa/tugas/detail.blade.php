@extends('layouts.app')

@section('title', 'Detail Tugas')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Detail Tugas: {{ $tugas->judul }}</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5>Deskripsi Tugas</h5>
                        <p class="text-muted">{{ $tugas->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Mata Pelajaran</h6>
                            <p>{{ $tugas->mapel->nama_mapel ?? 'Tidak ada data' }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Kelas</h6>
                            <p>{{ $tugas->kelas->nama_kelas ?? 'Tidak ada data' }}</p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6>Tanggal Mulai</h6>
                            <p>{{ $tugas->tanggal_mulai->translatedFormat('l, d F Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Batas Waktu</h6>
                            <p class="fw-bold {{ now() > $tugas->tanggal_selesai ? 'text-danger' : 'text-success' }}">
                                {{ $tugas->tanggal_selesai->translatedFormat('l, d F Y H:i') }}
                                @if(now() > $tugas->tanggal_selesai)
                                    <span class="badge bg-danger ms-2">Telah Berakhir</span>
                                @else
                                    <span class="badge bg-success ms-2">Aktif</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($tugas->file_path)
                    <div class="mb-4">
                        <h6>File Tugas</h6>
                        <a href="{{ asset('storage/' . $tugas->file_path) }}" class="btn btn-outline-primary" download>
                            <i class="bi bi-download me-1"></i> Unduh File Tugas
                        </a>
                    </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('siswa.tugas.aktif') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        
                        @php
                            $pengumpulan = $tugas->pengumpulan()->where('user_id', auth()->id())->first();
                            $sudahDikumpulkan = $pengumpulan !== null;
                            $masihAktif = now() <= $tugas->tanggal_selesai;
                        @endphp
                        
                        @if($masihAktif)
                            @if($sudahDikumpulkan)
                                <div class="d-flex gap-2">
                                    <a href="{{ route('siswa.tugas.kumpulkan', $tugas->id) }}" class="btn btn-info text-white">
                                        <i class="bi bi-pencil-square me-1"></i> Edit Pengumpulan
                                    </a>
                                    @if($pengumpulan->file_path)
                                        <a href="{{ asset('storage/' . $pengumpulan->file_path) }}" class="btn btn-primary" download>
                                            <i class="bi bi-download me-1"></i> Unduh File
                                        </a>
                                    @endif
                                </div>
                            @else
                                <a href="{{ route('siswa.tugas.kumpulkan', $tugas->id) }}" class="btn btn-primary">
                                    <i class="bi bi-upload me-1"></i> Kumpulkan Tugas
                                </a>
                            @endif
                        @elseif($sudahDikumpulkan)
                            <div class="d-flex gap-2">
                                <span class="text-muted align-self-center">Tugas telah dikumpulkan</span>
                                @if($pengumpulan->file_path)
                                    <a href="{{ asset('storage/' . $pengumpulan->file_path) }}" class="btn btn-sm btn-outline-primary" download>
                                        <i class="bi bi-download me-1"></i> Unduh File
                                    </a>
                                @endif
                            </div>
                        @else
                            <span class="text-danger">Batas waktu pengumpulan telah berakhir</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border-radius: 10px;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
    .card-header {
        border-top-left-radius: 10px !important;
        border-top-right-radius: 10px !important;
    }
    h5, h6 {
        color: #2c3e50;
    }
    .text-muted {
        color: #6c757d !important;
    }
</style>
@endpush
