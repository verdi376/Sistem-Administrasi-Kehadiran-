@extends('layouts.app')
@section('title', 'Jadwal Pelajaran')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Jadwal Pelajaran</h2>
    <div class="mb-3">
        <strong>Periode:</strong> {{ $periode ?? '-' }}
        <a href="{{ route('siswa.jadwal.download') }}" class="btn btn-success btn-sm float-end">Download Jadwal</a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th>Kelas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwals as $jadwal)
                    <tr>
                        <td>{{ $jadwal->hari }}</td>
                        <td>{{ $jadwal->jam }}</td>
                        <td>{{ $jadwal->mapel->nama }}</td>
                        <td>{{ $jadwal->guru->nama }}</td>
                        <td>{{ $jadwal->kelas->nama }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada jadwal ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
