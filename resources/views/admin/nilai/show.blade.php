@extends('layouts.admin')

@section('title', 'Detail Nilai')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Detail Nilai</h1>
        <a href="{{ route('admin.nilai.index') }}" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Informasi Nilai</h6>
            <div>
                <a href="{{ route('admin.nilai.edit', $nilai->id) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">NISN</th>
                            <td>{{ $nilai->siswa->nisn ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Nama Siswa</th>
                            <td>{{ $nilai->siswa->name }}</td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td>{{ $nilai->kelas->nama_kelas ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <td>{{ $nilai->mapel->nama_mapel ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tahun Ajaran</th>
                            <td>{{ $nilai->tahun_ajaran }}/{{ $nilai->tahun_ajaran + 1 }}</td>
                        </tr>
                        <tr>
                            <th>Semester</th>
                            <td>{{ $nilai->semester }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Nilai Tugas</th>
                            <td class="text-center">{{ number_format($nilai->nilai_tugas, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Nilai UTS</th>
                            <td class="text-center">{{ number_format($nilai->nilai_uts, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Nilai UAS</th>
                            <td class="text-center">{{ number_format($nilai->nilai_uas, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Nilai Akhir</th>
                            <td class="text-center font-weight-bold">{{ number_format($nilai->nilai_akhir, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Predikat</th>
                            <td class="text-center">
                                @if($nilai->predikat == 'A')
                                    <span class="badge badge-success p-2">{{ $nilai->predikat }}</span>
                                @elseif($nilai->predikat == 'B')
                                    <span class="badge badge-primary p-2">{{ $nilai->predikat }}</span>
                                @elseif($nilai->predikat == 'C')
                                    <span class="badge badge-warning p-2">{{ $nilai->predikat }}</span>
                                @else
                                    <span class="badge badge-danger p-2">{{ $nilai->predikat }}</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="m-0 font-weight-bold text-primary">Deskripsi</h6>
                        </div>
                        <div class="card-body">
                            <p>{{ $nilai->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="m-0 font-weight-bold text-primary">Informasi Guru</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Nama Guru:</strong> {{ $nilai->guru->name ?? '-' }}</p>
                                    <p><strong>Mata Pelajaran:</strong> {{ $nilai->mapel->nama_mapel ?? '-' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Terakhir Diperbarui:</strong> {{ $nilai->updated_at->format('d/m/Y H:i') }}</p>
                                    <p><strong>Dibuat Pada:</strong> {{ $nilai->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
