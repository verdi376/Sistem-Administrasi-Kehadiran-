@extends('layouts.admin')

@section('title', 'Tambah Nilai')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        height: 38px;
        padding: 5px 10px;
        border: 1px solid #d1d3e2;
        border-radius: 4px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tambah Nilai</h1>
        <a href="{{ route('admin.nilai.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.nilai.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tahun_ajaran">Tahun Ajaran</label>
                            <input type="text" class="form-control" id="tahun_ajaran" name="tahun_ajaran" 
                                   value="{{ old('tahun_ajaran', $tahun_ajaran) }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="semester">Semester</label>
                            <input type="text" class="form-control" id="semester" name="semester" 
                                   value="{{ old('semester', $semester) }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="kelas_id">Kelas <span class="text-danger">*</span></label>
                            <select name="kelas_id" id="kelas_id" class="form-control select2" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama_kelas }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="mapel_id">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select name="mapel_id" id="mapel_id" class="form-control select2" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                @foreach($mapel as $m)
                                    <option value="{{ $m->id }}" {{ old('mapel_id') == $m->id ? 'selected' : '' }}>
                                        {{ $m->nama_mapel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="siswa_id">Siswa <span class="text-danger">*</span></label>
                    <select name="siswa_id" id="siswa_id" class="form-control select2" required>
                        <option value="">Pilih Siswa</option>
                        @if(old('kelas_id'))
                            @php $selectedSiswa = \App\Models\User::where('kelas_id', old('kelas_id'))->where('role', 'siswa')->get(); @endphp
                            @foreach($selectedSiswa as $siswa)
                                <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                    {{ $siswa->name }} ({{ $siswa->nisn ?? 'NISN Kosong' }})
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="nilai_tugas">Nilai Tugas <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" max="100" class="form-control" id="nilai_tugas" 
                                   name="nilai_tugas" value="{{ old('nilai_tugas') }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="nilai_uts">Nilai UTS <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" max="100" class="form-control" id="nilai_uts" 
                                   name="nilai_uts" value="{{ old('nilai_uts') }}" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="nilai_uas">Nilai UAS <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" max="100" class="form-control" id="nilai_uas" 
                                   name="nilai_uas" value="{{ old('nilai_uas') }}" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2({
            width: '100%',
            placeholder: 'Pilih opsi',
            allowClear: true
        });

        // Load siswa based on selected kelas
        $('#kelas_id').change(function() {
            var kelasId = $(this).val();
            var siswaSelect = $('#siswa_id');
            
            if (kelasId) {
                $.ajax({
                    url: '{{ route("admin.get-siswa-by-kelas") }}',
                    type: 'GET',
                    data: {
                        kelas_id: kelasId
                    },
                    success: function(data) {
                        siswaSelect.empty().append('<option value="">Pilih Siswa</option>');
                        
                        $.each(data, function(key, value) {
                            var nisn = value.nisn ? value.nisn : 'NISN Kosong';
                            siswaSelect.append('<option value="' + value.id + '">' + value.name + ' (' + nisn + ')</option>');
                        });
                    }
                });
            } else {
                siswaSelect.empty().append('<option value="">Pilih Kelas terlebih dahulu</option>');
            }
        });

        // Auto calculate nilai akhir
        $('input[name^="nilai_"]').on('input', function() {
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
        });
    });
</script>
@endpush
