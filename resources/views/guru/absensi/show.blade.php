@extends('layouts.app')

@section('title', 'Detail Presensi')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Presensi</h3>
                    <div class="card-tools">
                        <a href="{{ route('guru.absensi.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Mata Pelajaran</th>
                                    <td>{{ $absensi->mapel->nama_mapel }}</td>
                                </tr>
                                <tr>
                                    <th>Kelas</th>
                                    <td>{{ $absensi->kelas->nama_kelas }}</td>
                                </tr>
                                <tr>
                                    <th>Pertemuan Ke</th>
                                    <td>{{ $absensi->pertemuan_ke }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Tanggal</th>
                                    <td>{{ $absensi->tanggal->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        @if($absensi->status === 'aktif')
                                            <span class="badge badge-success">Aktif</span>
                                        @elseif($absensi->status === 'selesai')
                                            <span class="badge badge-primary">Selesai</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($absensi->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Materi</th>
                                    <td>{{ $absensi->materi }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Siswa</h3>
                            @if($absensi->status === 'aktif')
                                <div class="card-tools">
                                    <form action="{{ route('guru.absensi.close', $absensi->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-sm">
                                            <i class="fas fa-lock"></i> Tutup Presensi
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>NISN</th>
                                            <th>Nama Siswa</th>
                                            <th>Status</th>
                                            <th>Waktu Presensi</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $attendanceDetails = $absensi->details->keyBy('siswa_id');
                                        @endphp
                                        
                                        @foreach($siswa as $student)
                                            @php
                                                $detail = $attendanceDetails->get($student->id);
                                                $status = $detail ? $detail->status : 'alpha';
                                                $waktu = $detail ? $detail->created_at->format('d/m/Y H:i') : '-';
                                                $keterangan = $detail ? $detail->keterangan : 'Belum mengisi presensi';
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $student->nisn }}</td>
                                                <td>{{ $student->nama }}</td>
                                                <td>
                                                    @if($status === 'hadir')
                                                        <span class="badge badge-success">Hadir</span>
                                                    @elseif($status === 'sakit')
                                                        <span class="badge badge-info">Sakit</span>
                                                    @elseif($status === 'izin')
                                                        <span class="badge badge-warning">Izin</span>
                                                    @else
                                                        <span class="badge badge-danger">Alpha</span>
                                                    @endif
                                                </td>
                                                <td>{{ $waktu }}</td>
                                                <td>{{ $keterangan }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
