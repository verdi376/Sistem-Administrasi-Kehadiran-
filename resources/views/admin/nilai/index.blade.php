@extends('layouts.admin')

@section('title', 'Manajemen Nilai')

@push('styles')
<link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
<style>
    .btn-action {
        padding: 0.25rem 0.5rem;
        margin: 0 0.1rem;
    }
    .badge {
        font-size: 0.85em;
        font-weight: 500;
    }
    .badge-success { background-color: #1cc88a; }
    .badge-primary { background-color: #4e73df; }
    .badge-warning { background-color: #f6c23e; }
    .badge-danger { background-color: #e74a3b; }
    .badge-secondary { background-color: #858796; }
    .filter-box {
        background: #f8f9fc;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Nilai</h1>
        <a href="{{ route('admin.nilai.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Nilai
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Filter Section -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Filter Data</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.nilai.index') }}" method="GET" class="form-inline">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <label for="tahun_ajaran" class="mr-2">Tahun Ajaran:</label>
                        <select name="tahun_ajaran" id="tahun_ajaran" class="form-control form-control-sm">
                            @for($i = date('Y') - 5; $i <= date('Y') + 1; $i++)
                                <option value="{{ $i }}" {{ $tahun_ajaran == $i ? 'selected' : '' }}>{{ $i }}/{{ $i+1 }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label for="semester" class="mr-2">Semester:</label>
                        <select name="semester" id="semester" class="form-control form-control-sm">
                            <option value="Ganjil" {{ $semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ $semester == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label for="kelas_id" class="mr-2">Kelas:</label>
                        <select name="kelas_id" id="kelas_id" class="form-control form-control-sm">
                            <option value="">Semua Kelas</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <label for="mapel_id" class="mr-2">Mata Pelajaran:</label>
                        <select name="mapel_id" id="mapel_id" class="form-control form-control-sm">
                            <option value="">Semua Mapel</option>
                            @foreach($mapel as $m)
                                <option value="{{ $m->id }}" {{ request('mapel_id') == $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-12 mt-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('admin.nilai.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-sync"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Nilai</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Tugas</th>
                            <th>UTS</th>
                            <th>UAS</th>
                            <th>Nilai Akhir</th>
                            <th>Predikat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($nilai as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->siswa->nisn ?? '-' }}</td>
                            <td>{{ $item->siswa->name }}</td>
                            <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                            <td>{{ $item->mapel->nama_mapel ?? '-' }}</td>
                            <td class="text-center">{{ number_format($item->nilai_tugas, 2) }}</td>
                            <td class="text-center">{{ number_format($item->nilai_uts, 2) }}</td>
                            <td class="text-center">{{ number_format($item->nilai_uas, 2) }}</td>
                            <td class="text-center font-weight-bold">{{ number_format($item->nilai_akhir, 2) }}</td>
                            <td class="text-center">
                                @if($item->predikat == 'A')
                                    <span class="badge badge-success">A</span>
                                @elseif($item->predikat == 'B')
                                    <span class="badge badge-primary">B</span>
                                @elseif($item->predikat == 'C')
                                    <span class="badge badge-warning">C</span>
                                @else
                                    <span class="badge badge-danger">{{ $item->predikat }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex">
                                    <a href="{{ route('admin.nilai.show', $item->id) }}" class="btn btn-sm btn-info btn-action mr-1" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.nilai.edit', $item->id) }}" class="btn btn-sm btn-primary btn-action mr-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.nilai.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger btn-action" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center">Tidak ada data nilai</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($nilai->hasPages())
            <div class="mt-3">
                {{ $nilai->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Page level plugins -->
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTable with export buttons
        var table = $('#dataTable').DataTable({
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excel',
                    className: 'btn btn-sm btn-success',
                    text: '<i class="fas fa-file-excel"></i> Export Excel',
                    title: 'Data Nilai - {{ now()->format("d-m-Y") }}',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]
                    }
                },
                {
                    extend: 'pdf',
                    className: 'btn btn-sm btn-danger',
                    text: '<i class="fas fa-file-pdf"></i> Export PDF',
                    title: 'Data Nilai - {{ now()->format("d-m-Y") }}',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9]
                    }
                }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json'
            },
            order: [[2, 'asc']],
            columnDefs: [
                { orderable: false, targets: [0, 10] },
                { orderable: true, targets: '_all' },
                { className: 'text-center', targets: [0, 5, 6, 7, 8, 9, 10] }
            ]
        });

        // Add margin to buttons
        $('.dt-buttons button').addClass('mr-1');
    });
</script>
@endpush
