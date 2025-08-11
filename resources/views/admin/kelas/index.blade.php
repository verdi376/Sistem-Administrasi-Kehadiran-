@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Manajemen Kelas</h3>
        <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Kelas
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @foreach($kelasByTingkat as $tingkat => $kelasTingkat)
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Kelas {{ $tingkat }}</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode Kelas</th>
                                <th>Nama Kelas</th>
                                <th>Jurusan</th>
                                <th>Wali Kelas</th>
                                <th>Jumlah Siswa</th>
                                <th>Kapasitas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kelasTingkat as $kelas)
                                <tr>
                                    <td>{{ $kelas->kode_kelas }}</td>
                                    <td>{{ $kelas->tingkat }} {{ $kelas->jurusan }} {{ $kelas->nama_kelas }}</td>
                                    <td>{{ $kelas->jurusan }}</td>
                                    <td>{{ $kelas->waliKelas->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $kelas->siswas_count >= $kelas->kapasitas ? 'bg-danger' : 'bg-success' }}">
                                            {{ $kelas->siswas_count }} Siswa
                                        </span>
                                    </td>
                                    <td>{{ $kelas->kapasitas }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.kelas.show', $kelas->id) }}" 
                                               class="btn btn-info" 
                                               title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.kelas.edit', $kelas->id) }}" 
                                               class="btn btn-warning" 
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('admin.kelas.destroy', $kelas->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada data kelas untuk tingkat {{ $tingkat }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
