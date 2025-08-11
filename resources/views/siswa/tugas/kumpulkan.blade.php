@extends('layouts.app')

@section('title', 'Kumpulkan Tugas')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Kumpulkan Tugas: {{ $tugas->judul }}</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-4">
                        <h6>Deskripsi Tugas</h6>
                        <p class="text-muted">{{ $tugas->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                    </div>

                    <div class="row mb-4">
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
                        <div class="col-md-6">
                            <h6>Status</h6>
                            @if($pengumpulan)
                                <span class="badge bg-info">Sudah Dikumpulkan</span>
                                <p class="text-muted small mt-1">Terakhir diperbarui: {{ $pengumpulan->updated_at->translatedFormat('d F Y H:i') }}</p>
                            @else
                                <span class="badge bg-warning text-dark">Belum Dikumpulkan</span>
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('siswa.tugas.store-pengumpulan', $tugas->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        @if($pengumpulan)
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                Anda sudah mengumpulkan tugas ini. Unggah file baru untuk memperbarui pengumpulan.
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="file_tugas" class="form-label">File Tugas</label>
                            <input class="form-control @error('file_tugas') is-invalid @enderror" type="file" id="file_tugas" name="file_tugas" required>
                            <div class="form-text">Format file: PDF, DOC, DOCX, ZIP, RAR (Maks: 10MB)</div>
                            @error('file_tugas')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            
                            @if($pengumpulan && $pengumpulan->file_path)
                                <div class="mt-2">
                                    <span>File saat ini: </span>
                                    <a href="{{ asset('storage/' . $pengumpulan->file_path) }}" target="_blank">
                                        <i class="bi bi-file-earmark-arrow-down"></i> {{ $pengumpulan->file_name }}
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan (Opsional)</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $pengumpulan->keterangan ?? '') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('siswa.tugas.detail', $tugas->id) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-send-check me-1"></i>
                                {{ $pengumpulan ? 'Perbarui Pengumpulan' : 'Kumpulkan Tugas' }}
                            </button>
                        </div>
                    </form>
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
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
</style>
@endpush
