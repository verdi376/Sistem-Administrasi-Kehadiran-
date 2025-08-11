@extends('layouts.app')

@section('title', 'Penilaian Tugas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Penilaian Tugas</h3>
                    <div>
                        <a href="{{ route('guru.tugas.show', $pengumpulan->tugas_id) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Detail Tugas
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
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <h5>Informasi Tugas</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="35%">Judul Tugas</th>
                                            <td>{{ $pengumpulan->tugas->judul }}</td>
                                        </tr>
                                        <tr>
                                            <th>Mata Pelajaran</th>
                                            <td>{{ $pengumpulan->tugas->mapel->nama_mapel }}</td>
                                        </tr>
                                        <tr>
                                            <th>Kelas</th>
                                            <td>{{ $pengumpulan->tugas->kelas->nama_kelas }}</td>
                                        </tr>
                                        <tr>
                                            <th>Batas Waktu</th>
                                            <td>{{ \Carbon\Carbon::parse($pengumpulan->tugas->tenggat)->format('d M Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header">
                                    <h5>Informasi Siswa</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="35%">Nama Siswa</th>
                                            <td>{{ $pengumpulan->siswa->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>NIS</th>
                                            <td>{{ $pengumpulan->siswa->nis ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Waktu Kumpul</th>
                                            <td>{{ $pengumpulan->created_at->format('d M Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td>
                                                @if($pengumpulan->status == 'dikumpulkan')
                                                    <span class="badge bg-warning">Menunggu Penilaian</span>
                                                @elseif($pengumpulan->status == 'dinilai')
                                                    <span class="badge bg-success">Sudah Dinilai</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($pengumpulan->status) }}</span>
                                                @endif
                                                
                                                @if($pengumpulan->created_at > $pengumpulan->tugas->tenggat)
                                                    <span class="badge bg-danger">Terlambat</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Form Penilaian</h5>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('guru.tugas.penilaian.update', $pengumpulan->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        
                                        <div class="form-group mb-3">
                                            <label for="nilai">Nilai (0-100) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control @error('nilai') is-invalid @enderror" 
                                                id="nilai" name="nilai" min="0" max="100" 
                                                value="{{ old('nilai', $pengumpulan->nilai) }}" required>
                                            @error('nilai')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group mb-3">
                                            <label for="catatan">Catatan / Komentar</label>
                                            <textarea class="form-control @error('catatan') is-invalid @enderror" 
                                                id="catatan" name="catatan" rows="5">{{ old('catatan', $pengumpulan->catatan) }}</textarea>
                                            @error('catatan')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-group mt-4">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> Simpan Nilai
                                            </button>
                                            <a href="{{ route('guru.tugas.show', $pengumpulan->tugas_id) }}" class="btn btn-secondary">
                                                <i class="fas fa-times"></i> Batal
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            @if($pengumpulan->file_path)
                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h5>File Tugas</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-file-pdf fa-3x text-danger me-3"></i>
                                            <div>
                                                <p class="mb-0">
                                                    <a href="{{ asset('storage/' . $pengumpulan->file_path) }}" 
                                                       target="_blank" class="text-primary">
                                                        Lihat File Tugas
                                                    </a>
                                                </p>
                                                <small class="text-muted">
                                                    {{ pathinfo($pengumpulan->file_path, PATHINFO_BASENAME) }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .badge {
        font-size: 0.8rem;
        padding: 0.35em 0.65em;
    }
</style>
@endpush

@push('scripts')
<script>
    // Auto-calculate grade based on score
    document.getElementById('nilai').addEventListener('input', function() {
        const nilai = parseInt(this.value) || 0;
        const gradeElement = document.getElementById('grade');
        
        if (nilai >= 85) {
            gradeElement.textContent = 'A';
            gradeElement.className = 'badge bg-success';
        } else if (nilai >= 70) {
            gradeElement.textContent = 'B';
            gradeElement.className = 'badge bg-primary';
        } else if (nilai >= 55) {
            gradeElement.textContent = 'C';
            gradeElement.className = 'badge bg-warning';
        } else if (nilai >= 40) {
            gradeElement.textContent = 'D';
            gradeElement.className = 'badge bg-orange';
        } else {
            gradeElement.textContent = 'E';
            gradeElement.className = 'badge bg-danger';
        }
    });
</script>
@endpush
@endsection
