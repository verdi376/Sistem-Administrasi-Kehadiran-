@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Tambah Mata Pelajaran Baru</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.mapel.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="kode_mapel">Kode Mapel <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('kode_mapel') is-invalid @enderror" 
                                   id="kode_mapel" name="kode_mapel" value="{{ old('kode_mapel') }}" required>
                            @error('kode_mapel')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="nama_mapel">Nama Mata Pelajaran <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_mapel') is-invalid @enderror" 
                                   id="nama_mapel" name="nama_mapel" value="{{ old('nama_mapel') }}" required>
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
                                <option value="" disabled selected>Pilih Jenis</option>
                                <option value="Umum" {{ old('jenis') == 'Umum' ? 'selected' : '' }}>Umum</option>
                                <option value="Kejuruan" {{ old('jenis') == 'Kejuruan' ? 'selected' : '' }}>Kejuruan</option>
                                <option value="Muatan Lokal" {{ old('jenis') == 'Muatan Lokal' ? 'selected' : '' }}>Muatan Lokal</option>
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
                                     id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('admin.mapel.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
