@extends('layouts.app')

@section('title', 'Daftar Mata Pelajaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Mata Pelajaran - Kelas {{ $kelas->nama_kelas }}</h3>
                </div>
                <div class="card-body">
                    @if($mapels->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Kode Mapel</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Pengajar</th>
                                        <th>Total Jam</th>
                                        <th>Jadwal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($mapels as $index => $mapel)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $mapel['kode_mapel'] }}</td>
                                            <td>{{ $mapel['nama_mapel'] }}</td>
                                            <td>{{ $mapel['guru'] }}</td>
                                            <td class="text-center">{{ $mapel['total_jam'] }} JP</td>
                                            <td>
                                                @foreach($mapel['jadwal'] as $jadwal)
                                                    <div class="mb-1">
                                                        <strong>{{ ucfirst($jadwal['hari']) }}</strong>: 
                                                        {{ $jadwal['jam_mulai'] }} - {{ $jadwal['jam_selesai'] }}
                                                        @if(!empty($jadwal['ruangan']))
                                                            ({{ $jadwal['ruangan'] }})
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            Tidak ada mata pelajaran yang tersedia untuk kelas Anda.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
