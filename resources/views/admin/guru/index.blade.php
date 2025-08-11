@extends('layouts.admin')

@section('title', 'Daftar Guru')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Guru</h6>
                    <div>
                        <a href="{{ route('admin.guru.create') }}" class="btn btn-sm btn-primary mr-2">
                            <i class="fas fa-plus"></i> Tambah Guru
                        </a>
                        <a href="{{ route('admin.menu.guru') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Menu Guru
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Search Form -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <form action="{{ route('admin.guru.index') }}" method="GET" class="form-inline">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Cari guru..." value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i> Cari
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Teachers Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>NIP</th>
                                    <th>Nama Lengkap</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Jabatan</th>
                                    <th>Status Kepegawaian</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($gurus as $index => $guru)
                                <tr>
                                    <td>{{ $gurus->firstItem() + $index }}</td>
                                    <td>{{ $guru->nip ?? '-' }}</td>
                                    <td>{{ $guru->nama_lengkap }}</td>
                                    <td>{{ $guru->jenis_kelamin_label }}</td>
                                    <td>{{ $guru->jabatan ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $guru->status_kepegawaian === 'PNS' ? 'badge-success' : 'badge-warning' }}">
                                            {{ $guru->status_kepegawaian_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.guru.show', $guru->id) }}" 
                                           class="btn btn-sm btn-info" 
                                           title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada data guru yang ditemukan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $gurus->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .table th, .table td {
        vertical-align: middle;
    }
    .badge {
        font-size: 0.8rem;
        padding: 0.35em 0.65em;
    }
</style>
@endpush

@push('scripts')
<script>
    // Inisialisasi DataTable
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "paging": false,
            "searching": false,
            "info": false,
            "ordering": false,
            "responsive": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
            }
        });
    });
</script>
@endpush

@endsection
