@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.kelas.index') }}">Daftar Kelas</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail Kelas</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.kelas.edit', $kelas->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detail Kelas {{ $kelas->tingkat }} {{ $kelas->jurusan }} {{ $kelas->nama_kelas }}</h5>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Kode Kelas</th>
                            <td>: {{ $kelas->kode_kelas }}</td>
                        </tr>
                        <tr>
                            <th>Nama Kelas</th>
                            <td>: {{ $kelas->tingkat }} {{ $kelas->jurusan }} {{ $kelas->nama_kelas }}</td>
                        </tr>
                        <tr>
                            <th>Jurusan</th>
                            <td>: {{ $kelas->jurusan }}</td>
                        </tr>
                        <tr>
                            <th>Tahun Ajaran</th>
                            <td>: {{ $kelas->tahun_ajaran }}/{{ $kelas->tahun_ajaran + 1 }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Wali Kelas</th>
                            <td>: {{ $kelas->waliKelas->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah Siswa</th>
                            <td>: {{ $kelas->siswas_count }} dari {{ $kelas->kapasitas }} siswa</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if($kelas->siswas_count >= $kelas->kapasitas)
                                    <span class="badge bg-danger">Penuh</span>
                                @else
                                    <span class="badge bg-success">Tersedia</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>

            <h5 class="mb-3">Daftar Siswa</h5>
            
            @if($kelas->siswas->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th>Jenis Kelamin</th>
                                <th>Telepon</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kelas->siswas as $siswa)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $siswa->nisn ?? '-' }}</td>
                                    <td>{{ $siswa->name }}</td>
                                    <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    <td>{{ $siswa->telepon ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('admin.siswa.show', $siswa->id) }}" 
                                           class="btn btn-sm btn-info" 
                                           title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    Belum ada siswa yang terdaftar di kelas ini.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
