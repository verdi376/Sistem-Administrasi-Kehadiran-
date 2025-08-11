@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Mata Pelajaran: {{ $mapel->nama_mapel }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.mapel.update', $mapel->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group mb-3">
                            <label for="kode_mapel">Kode Mapel <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('kode_mapel') is-invalid @enderror" 
                                   id="kode_mapel" name="kode_mapel" 
                                   value="{{ old('kode_mapel', $mapel->kode_mapel) }}" required>
                            @error('kode_mapel')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="nama_mapel">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_mapel') is-invalid @enderror" 
                                   id="nama_mapel" name="nama_mapel" 
                                   value="{{ old('nama_mapel', $mapel->nama_mapel) }}" required>
                            @error('nama_mapel')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="jenis">Jenis <span class="text-danger">*</span></label>
                            <select class="form-control @error('jenis') is-invalid @enderror" 
                                    id="jenis" name="jenis" required>
                                <option value="" disabled>Pilih Jenis</option>
                                <option value="Umum" {{ old('jenis', $mapel->jenis) == 'Umum' ? 'selected' : '' }}>Umum</option>
                                <option value="Kejuruan" {{ old('jenis', $mapel->jenis) == 'Kejuruan' ? 'selected' : '' }}>Kejuruan</option>
                                <option value="Muatan Lokal" {{ old('jenis', $mapel->jenis) == 'Muatan Lokal' ? 'selected' : '' }}>Muatan Lokal</option>
                            </select>
                            @error('jenis')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="deskripsi">Deskripsi</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                     id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $mapel->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="guru_id">Guru Pengampu</label>
                            <select name="guru_id[]" id="guru_id" 
                                    class="form-control select2 @error('guru_id') is-invalid @enderror" 
                                    multiple="multiple" 
                                    data-placeholder="Pilih guru pengampu">
                                @foreach($gurus as $guru)
                                    <option value="{{ $guru->id }}" 
                                        {{ in_array($guru->id, old('guru_id', $selectedGurus)) ? 'selected' : '' }}>
                                        {{ $guru->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('guru_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="{{ route('admin.mapel.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<!-- Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--multiple {
        min-height: 38px;
        padding-bottom: 5px;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #4e73df;
        border: 1px solid #4e73df;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: rgba(255,255,255,.7);
        margin-right: 5px;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #fff;
    }
</style>
@endpush

@push('scripts')
<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2
        $('.select2').select2({
            theme: 'bootstrap4',
            width: '100%',
            placeholder: $(this).data('placeholder')
        });
    });
</script>
@endpush
