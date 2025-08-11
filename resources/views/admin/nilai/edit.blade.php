@extends('layouts.admin')

@section('title', 'Edit Nilai')

@push('styles')
<style>
    .form-control:disabled, .form-control[readonly] {
        background-color: #f8f9fc;
        opacity: 1;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Nilai</h1>
        <a href="{{ route('admin.nilai.show', $nilai->id) }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali ke Detail
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.nilai.update', $nilai->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tahun_ajaran">Tahun Ajaran</label>
                            <input type="text" class="form-control" value="{{ $nilai->tahun_ajaran }}/{{ $nilai->tahun_ajaran + 1 }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="semester">Semester</label>
                            <input type="text" class="form-control" value="{{ $nilai->semester }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="kelas">Kelas</label>
                            <input type="text" class="form-control" value="{{ $nilai->kelas->nama_kelas ?? '-' }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="mapel">Mata Pelajaran</label>
                            <input type="text" class="form-control" value="{{ $nilai->mapel->nama_mapel ?? '-' }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="siswa">Siswa</label>
                    <input type="text" class="form-control" value="{{ $nilai->siswa->name }} ({{ $nilai->siswa->nisn ?? 'NISN Kosong' }})" readonly>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="nilai_tugas">Nilai Tugas <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" max="100" class="form-control" id="nilai_tugas" 
                                   name="nilai_tugas" value="{{ old('nilai_tugas', $nilai->nilai_tugas) }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="nilai_uts">Nilai UTS <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" max="100" class="form-control" id="nilai_uts" 
                                   name="nilai_uts" value="{{ old('nilai_uts', $nilai->nilai_uts) }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="nilai_uas">Nilai UAS <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" max="100" class="form-control" id="nilai_uas" 
                                   name="nilai_uas" value="{{ old('nilai_uas', $nilai->nilai_uas) }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nilai Akhir</label>
                            <input type="text" class="form-control" id="nilai_akhir" 
                                   value="{{ number_format($nilai->nilai_akhir, 2) }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Predikat</label>
                            <input type="text" class="form-control" id="predikat" 
                                   value="{{ $nilai->predikat }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" rows="3" readonly>{{ $nilai->deskripsi }}</textarea>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.nilai.show', $nilai->id) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Auto calculate nilai akhir
        function calculateNilaiAkhir() {
            var tugas = parseFloat($('#nilai_tugas').val()) || 0;
            var uts = parseFloat($('#nilai_uts').val()) || 0;
            var uas = parseFloat($('#nilai_uas').val()) || 0;
            
            // Validate input (0-100)
            if (tugas < 0) $('#nilai_tugas').val(0);
            if (tugas > 100) $('#nilai_tugas').val(100);
            if (uts < 0) $('#nilai_uts').val(0);
            if (uts > 100) $('#nilai_uts').val(100);
            if (uas < 0) $('#nilai_uas').val(0);
            if (uas > 100) $('#nilai_uas').val(100);
            
            // Recalculate if values were adjusted
            tugas = parseFloat($('#nilai_tugas').val()) || 0;
            uts = parseFloat($('#nilai_uts').val()) || 0;
            uas = parseFloat($('#nilai_uas').val()) || 0;
            
            var nilaiAkhir = (tugas * 0.3) + (uts * 0.3) + (uas * 0.4);
            $('#nilai_akhir').val(nilaiAkhir.toFixed(2));
            
            // Update predikat
            var predikat = '';
            if (nilaiAkhir >= 90) predikat = 'A';
            else if (nilaiAkhir >= 80) predikat = 'B';
            else if (nilaiAkhir >= 70) predikat = 'C';
            else if (nilaiAkhir >= 60) predikat = 'D';
            else predikat = 'E';
            
            $('#predikat').val(predikat);
            
            // Update deskripsi
            var deskripsi = '';
            switch(predikat) {
                case 'A':
                    deskripsi = 'Sangat baik, menguasai seluruh kompetensi dengan sangat baik';
                    break;
                case 'B':
                    deskripsi = 'Baik, menguasai seluruh kompetensi dengan baik';
                    break;
                case 'C':
                    deskripsi = 'Cukup, menguasai sebagian besar kompetensi';
                    break;
                case 'D':
                    deskripsi = 'Kurang, perlu peningkatan dalam menguasai kompetensi';
                    break;
                case 'E':
                    deskripsi = 'Sangat kurang, perlu bimbingan lebih lanjut';
                    break;
            }
            
            $('#deskripsi').val(deskripsi);
        }
        
        // Calculate on input change
        $('input[name^="nilai_"]').on('input', calculateNilaiAkhir);
        
        // Initial calculation
        calculateNilaiAkhir();
    });
</script>
@endpush
