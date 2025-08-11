@extends('layouts.app')

@section('title', 'Buat Presensi Baru')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Buat Presensi Baru</h3>
                </div>
                <form action="{{ route('guru.absensi.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <div class="form-group">
                            <label for="mapel_id">Mata Pelajaran <span class="text-danger">*</span></label>
                            <select name="mapel_id" id="mapel_id" class="form-control @error('mapel_id') is-invalid @enderror" required>
                                <option value="">Pilih Mata Pelajaran</option>
                                @foreach($jadwal as $mapelId => $schedules)
                                    @php 
                                        $mapel = $schedules->first()->mapel;
                                        $kelas = $schedules->first()->kelas;
                                    @endphp
                                    <option value="{{ $mapel->id }}" data-kelas="{{ $kelas->id }}">
                                        {{ $mapel->nama_mapel }} ({{ $kelas->nama_kelas }})
                                    </option>
                                @endforeach
                            </select>
                            @error('mapel_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Hidden field for kelas_id -->
                        <input type="hidden" name="kelas_id" id="kelas_id" value="{{ old('kelas_id') }}" required>
                        @error('kelas_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                        
                        <div class="form-group">
                            <label for="pertemuan_ke">Pertemuan Ke <span class="text-danger">*</span></label>
                            <input type="number" name="pertemuan_ke" id="pertemuan_ke" 
                                class="form-control @error('pertemuan_ke') is-invalid @enderror" 
                                value="{{ old('pertemuan_ke') }}" min="1" required>
                            @error('pertemuan_ke')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="materi">Materi Pembelajaran <span class="text-danger">*</span></label>
                            <input type="text" name="materi" id="materi" 
                                class="form-control @error('materi') is-invalid @enderror" 
                                value="{{ old('materi') }}" required>
                            @error('materi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="keterangan">Keterangan (Opsional)</label>
                            <textarea name="keterangan" id="keterangan" 
                                class="form-control @error('keterangan') is-invalid @enderror" 
                                rows="3">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a href="{{ route('guru.absensi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Set kelas_id when mapel is selected
        $('#mapel_id').change(function() {
            const selectedOption = $(this).find('option:selected');
            if (selectedOption.val()) {
                const kelasId = selectedOption.data('kelas');
                $('#kelas_id').val(kelasId);
            } else {
                $('#kelas_id').val('');
            }
        });
        
        // Trigger change on page load if there's a selected value
        if ($('#mapel_id').val()) {
            $('#mapel_id').trigger('change');
        }
    });
</script>
@endpush
