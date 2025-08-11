@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Tugas</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('guru.tugas.update', $tugas->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="judul">Judul Tugas <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('judul') is-invalid @enderror" 
                                        id="judul" name="judul" value="{{ old('judul', $tugas->judul) }}" required>
                                    @error('judul')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                
                                <div class="form-group mt-3">
                                    <label for="mapel_id">Mata Pelajaran <span class="text-danger">*</span></label>
                                    <select class="form-control @error('mapel_id') is-invalid @enderror" 
                                        id="mapel_id" name="mapel_id" required>
                                        <option value="">Pilih Mata Pelajaran</option>
                                        @foreach($mapels as $mapel)
                                            <optgroup label="{{ $mapel->nama_mapel }}">
                                                @foreach($mapel->kelas as $kelas)
                                                    <option value="{{ $mapel->id }}" 
                                                        {{ old('mapel_id', $tugas->mapel_id) == $mapel->id ? 'selected' : '' }}>
                                                        {{ $mapel->nama_mapel }} - {{ $kelas->nama_kelas }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                    @error('mapel_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                
                                <div class="form-group mt-3">
                                    <label for="kelas_id">Kelas <span class="text-danger">*</span></label>
                                    <select class="form-control @error('kelas_id') is-invalid @enderror" 
                                        id="kelas_id" name="kelas_id" required>
                                        <option value="">Pilih Kelas</option>
                                        @foreach($kelas as $k)
                                            <option value="{{ $k->id }}" 
                                                {{ old('kelas_id', $tugas->kelas_id) == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kelas_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tenggat">Batas Waktu Pengumpulan <span class="text-danger">*</span></label>
                                    <input type="datetime-local" class="form-control @error('tenggat') is-invalid @enderror" 
                                        id="tenggat" name="tenggat" 
                                        value="{{ old('tenggat', \Carbon\Carbon::parse($tugas->tenggat)->format('Y-m-d\TH:i')) }}" required>
                                    @error('tenggat')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                
                                <div class="form-group mt-3">
                                    <label for="file_tugas">File Tugas (Opsional)</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('file_tugas') is-invalid @enderror" 
                                            id="file_tugas" name="file_tugas">
                                        <label class="custom-file-label" for="file_tugas">
                                            {{ $tugas->file_path ? basename($tugas->file_path) : 'Pilih file' }}
                                        </label>
                                        <small class="form-text text-muted">
                                            @if($tugas->file_path)
                                                File saat ini: 
                                                <a href="{{ asset('storage/' . $tugas->file_path) }}" target="_blank">
                                                    {{ basename($tugas->file_path) }}
                                                </a> | 
                                                <a href="#" class="text-danger" onclick="event.preventDefault(); document.getElementById('delete-file').submit();">
                                                    Hapus file
                                                </a>
                                            @else
                                                Format yang didukung: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ZIP, RAR (Maks. 10MB)
                                            @endif
                                        </small>
                                        @error('file_tugas')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mt-3">
                            <label for="deskripsi">Deskripsi Tugas <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $tugas->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('guru.tugas.show', $tugas->id) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                    
                    <!-- Form untuk hapus file -->
                    @if($tugas->file_path)
                        <form id="delete-file" action="{{ route('guru.tugas.delete-file', $tugas->id) }}" method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Show file name when selected
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        var fileName = document.getElementById('file_tugas').files[0].name;
        var nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });
    
    // Set minimum date to today
    document.addEventListener('DOMContentLoaded', function() {
        var today = new Date().toISOString().slice(0, 16);
        document.getElementById('tenggat').min = today;
    });
</script>
@endpush
@endsection
