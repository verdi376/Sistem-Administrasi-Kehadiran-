@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.jadwal.index') }}">Daftar Jadwal</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail Jadwal</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Detail Jadwal Pelajaran</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Mata Pelajaran</th>
                            <td>: {{ $jadwal->mapel->nama_mapel }}</td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td>: {{ $jadwal->kelas->tingkat }} {{ $jadwal->kelas->jurusan }} {{ $jadwal->kelas->nama_kelas }}</td>
                        </tr>
                        <tr>
                            <th>Guru Pengampu</th>
                            <td>: {{ $jadwal->guru->name }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Hari</th>
                            <td>: {{ $jadwal->hari }}</td>
                        </tr>
                        <tr>
                            <th>Jam</th>
                            <td>: {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Ruang/Tempat</th>
                            <td>: {{ $jadwal->keterangan ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                <h5>Daftar Siswa</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>NISN</th>
                                <th>Nama Siswa</th>
                                <th>Jenis Kelamin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwal->kelas->siswas as $siswa)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $siswa->nisn ?? '-' }}</td>
                                    <td>{{ $siswa->name }}</td>
                                    <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada data siswa</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
