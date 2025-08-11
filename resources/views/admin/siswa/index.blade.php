@extends('layouts.admin')

@section('title', 'Manajemen Siswa')

@push('styles')
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap5.min.css" rel="stylesheet">
<style>
    .btn-action {
        padding: 0.25rem 0.5rem;
        margin: 0 0.1rem;
    }
    .table-responsive {
        padding: 1rem 0;
    }
    .badge {
        font-size: 0.85em;
        font-weight: 500;
    }
    .badge-success {
        background-color: #1cc88a;
    }
    .badge-warning {
        background-color: #f6c23e;
    }
    .badge-danger {
        background-color: #e74a3b;
    }
    .badge-secondary {
        background-color: #858796;
    }
    .badge-primary {
        background-color: #4e73df;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Siswa</h1>
        <a href="{{ route('admin.siswa.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Siswa
        </a>
    </div>

    <!-- Alert Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Siswa</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th>Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswas as $index => $siswa)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $siswa->nisn ?? '-' }}</td>
                            <td>{{ $siswa->name }}</td>
                            <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $siswa->jenis_kelamin ?? '-' }}</td>
                            <td>
                                @if($siswa->status == 'AKTIF')
                                    <span class="badge badge-success">Aktif</span>
                                @elseif($siswa->status == 'TIDAK AKTIF')
                                    <span class="badge badge-secondary">Tidak Aktif</span>
                                @elseif($siswa->status == 'LULUS')
                                    <span class="badge badge-primary">Lulus</span>
                                @elseif($siswa->status == 'DROPOUT')
                                    <span class="badge badge-danger">Drop Out</span>
                                @else
                                    <span class="badge badge-warning">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex">
                                    <a href="{{ route('admin.siswa.edit', $siswa->id) }}" class="btn btn-sm btn-primary btn-action mr-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger btn-action mr-1" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-info btn-action" title="Detail" data-toggle="modal" data-target="#detailModal{{ $siswa->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Detail Modal -->
                        <div class="modal fade" id="detailModal{{ $siswa->id }}" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="detailModalLabel">Detail Siswa: {{ $siswa->name }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6>Data Pribadi</h6>
                                                <table class="table table-bordered table-sm">
                                                    <tr>
                                                        <th width="40%">NISN</th>
                                                        <td>{{ $siswa->nisn ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Nama Lengkap</th>
                                                        <td>{{ $siswa->name }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Email</th>
                                                        <td>{{ $siswa->email }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Jenis Kelamin</th>
                                                        <td>{{ $siswa->jenis_kelamin ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Tempat, Tgl Lahir</th>
                                                        <td>{{ $siswa->tempat_lahir ?? '-' }}, {{ $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Agama</th>
                                                        <td>{{ $siswa->agama ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Alamat</th>
                                                        <td>{{ $siswa->alamat ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Telepon</th>
                                                        <td>{{ $siswa->telepon ?? '-' }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <h6>Data Akademik</h6>
                                                <table class="table table-bordered table-sm">
                                                    <tr>
                                                        <th width="40%">Kelas</th>
                                                        <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Status</th>
                                                        <td>
                                                            @if($siswa->status == 'AKTIF')
                                                                <span class="badge badge-success">Aktif</span>
                                                            @elseif($siswa->status == 'TIDAK AKTIF')
                                                                <span class="badge badge-secondary">Tidak Aktif</span>
                                                            @elseif($siswa->status == 'LULUS')
                                                                <span class="badge badge-primary">Lulus</span>
                                                            @elseif($siswa->status == 'DROPOUT')
                                                                <span class="badge badge-danger">Drop Out</span>
                                                            @else
                                                                <span class="badge badge-warning">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                </table>

                                                <h6 class="mt-4">Data Orang Tua</h6>
                                                <table class="table table-bordered table-sm">
                                                    <tr>
                                                        <th width="40%">Nama Ayah</th>
                                                        <td>{{ $siswa->nama_ayah ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Pekerjaan Ayah</th>
                                                        <td>{{ $siswa->pekerjaan_ayah ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Nama Ibu</th>
                                                        <td>{{ $siswa->nama_ibu ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Pekerjaan Ibu</th>
                                                        <td>{{ $siswa->pekerjaan_ibu ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Alamat Orang Tua</th>
                                                        <td>{{ $siswa->alamat_ortu ?? $siswa->alamat ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Telepon Orang Tua</th>
                                                        <td>{{ $siswa->telepon_ortu ?? $siswa->telepon ?? '-' }}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data siswa</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Page level plugins -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

<!-- Page level custom scripts -->
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/Indonesian.json"
            },
            "order": [[1, "asc"]],
            "columnDefs": [
                { "orderable": false, "targets": [0, 6] },
                { "orderable": true, "targets": '_all' }
            ]
        });
    });
</script>
@endpush
