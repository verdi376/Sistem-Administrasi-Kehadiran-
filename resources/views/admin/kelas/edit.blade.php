@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Edit Kelas: {{ $kelas->tingkat }} {{ $kelas->jurusan }} {{ $kelas->nama_kelas }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="tingkat" class="form-label">Tingkat</label>
                                <select name="tingkat" id="tingkat" class="form-select @error('tingkat') is-invalid @enderror" required>
                                    <option value="X" {{ old('tingkat', $kelas->tingkat) == 'X' ? 'selected' : '' }}>X</option>
                                    <option value="XI" {{ old('tingkat', $kelas->tingkat) == 'XI' ? 'selected' : '' }}>XI</option>
                                    <option value="XII" {{ old('tingkat', $kelas->tingkat) == 'XII' ? 'selected' : '' }}>XII</option>
                                </select>
                                @error('tingkat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label for="jurusan" class="form-label">Jurusan</label>
                                <select name="jurusan" id="jurusan" class="form-select @error('jurusan') is-invalid @enderror" required>
                                    <option value="IPA" {{ old('jurusan', $kelas->jurusan) == 'IPA' ? 'selected' : '' }}>IPA</option>
                                    <option value="IPS" {{ old('jurusan', $kelas->jurusan) == 'IPS' ? 'selected' : '' }}>IPS</option>
                                    <option value="Bahasa" {{ old('jurusan', $kelas->jurusan) == 'Bahasa' ? 'selected' : '' }}>Bahasa</option>
                                    <option value="Agama" {{ old('jurusan', $kelas->jurusan) == 'Agama' ? 'selected' : '' }}>Agama</option>
                                    <option value="Umum" {{ old('jurusan', $kelas->jurusan) == 'Umum' ? 'selected' : '' }}>Umum</option>
                                </select>
                                @error('jurusan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4">
                                <label for="nama_kelas" class="form-label">Nama Kelas</label>
                                <input type="text" class="form-control @error('nama_kelas') is-invalid @enderror" 
                                       id="nama_kelas" name="nama_kelas" 
                                       value="{{ old('nama_kelas', $kelas->nama_kelas) }}" 
                                       placeholder="Contoh: A" required maxlength="1">
                                @error('nama_kelas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="wali_kelas" class="form-label">Wali Kelas</label>
                                <select name="wali_kelas" id="wali_kelas" class="form-select @error('wali_kelas') is-invalid @enderror" required>
                                    <option value="" disabled>Pilih Wali Kelas</option>
                                    @foreach($waliKelas as $guru)
                                        <option value="{{ $guru->id }}" 
                                            {{ old('wali_kelas', $kelas->guru_id) == $guru->id ? 'selected' : '' }}>
                                            {{ $guru->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('wali_kelas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="kapasitas" class="form-label">Kapasitas Siswa</label>
                                <input type="number" class="form-control @error('kapasitas') is-invalid @enderror" 
                                       id="kapasitas" name="kapasitas" 
                                       value="{{ old('kapasitas', $kelas->kapasitas) }}" 
                                       min="{{ $kelas->siswas_count }}" max="40" required>
                                <small class="text-muted">Minimal {{ $kelas->siswas_count }} (jumlah siswa saat ini)</small>
                                @error('kapasitas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('admin.kelas.show', $kelas->id) }}" class="btn btn-secondary me-md-2">
                                <i class="bi bi-x-circle"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Validasi form sebelum submit
    document.querySelector('form').addEventListener('submit', function(e) {
        const kapasitas = parseInt(document.getElementById('kapasitas').value);
        const jumlahSiswa = {{ $kelas->siswas_count }};
        
        if (kapasitas < jumlahSiswa) {
            e.preventDefault();
            alert('Kapasitas tidak boleh kurang dari jumlah siswa saat ini (' + jumlahSiswa + ' siswa)');
            return false;
        }
    });
</script>
@endpush
@endsection
