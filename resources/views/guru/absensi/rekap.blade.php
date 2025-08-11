@extends('layouts.app')

@section('title', 'Rekap Absensi')

@section('content')
<div class="container-fluid">
    <div class="row">
        @foreach($kelas as $class)
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Kelas {{ $class->nama_kelas }} ({{ $class->siswa_count }} Siswa)</h3>
                </div>
                <div class="card-body">
                    @if(isset($mapels[$class->id]) && count($mapels[$class->id]) > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th rowspan="2">Mata Pelajaran</th>
                                        <th colspan="5" class="text-center">Jumlah Kehadiran</th>
                                        <th rowspan="2" class="text-center">Persentase</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">Pertemuan</th>
                                        <th class="text-center">Hadir</th>
                                        <th class="text-center">Sakit</th>
                                        <th class="text-center">Izin</th>
                                        <th class="text-center">Alpha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($mapels[$class->id] as $mapel)
                                        @php
                                            $stat = $stats[$class->id][$mapel->id] ?? null;
                                            if (!$stat) continue;
                                            
                                            $totalHadir = $stat['hadir'] + $stat['sakit'] + $stat['izin'];
                                            $totalPertemuan = $stat['total_pertemuan'] * $class->siswa_count;
                                            $persentase = $totalPertemuan > 0 
                                                ? round(($totalHadir / $totalPertemuan) * 100, 2) 
                                                : 0;
                                        @endphp
                                        <tr>
                                            <td>{{ $mapel->nama_mapel }}</td>
                                            <td class="text-center">{{ $stat['total_pertemuan'] }}</td>
                                            <td class="text-center">{{ $stat['hadir'] }}</td>
                                            <td class="text-center">{{ $stat['sakit'] }}</td>
                                            <td class="text-center">{{ $stat['izin'] }}</td>
                                            <td class="text-center">{{ $stat['alpha'] }}</td>
                                            <td class="text-center">
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar {{ $persentase >= 75 ? 'bg-success' : ($persentase >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                                         role="progressbar" 
                                                         style="width: {{ $persentase }}%" 
                                                         aria-valuenow="{{ $persentase }}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                        {{ $persentase }}%
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            Tidak ada mata pelajaran yang diampu di kelas ini.
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
        
        @if($kelas->isEmpty())
        <div class="col-12">
            <div class="alert alert-info">
                Tidak ada data kelas yang diajar.
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
