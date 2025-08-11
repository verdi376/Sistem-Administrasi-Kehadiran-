@extends('layouts.app')

@section('title', 'Detail Mata Pelajaran')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Mata Pelajaran: {{ $mapel->nama_mapel }}</h6>
                    <a href="{{ route('guru.mapel.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <!-- Informasi Mapel -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">Kode Mapel</th>
                                    <td>{{ $mapel->kode_mapel }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Mata Pelajaran</th>
                                    <td>{{ $mapel->nama_mapel }}</td>
                                </tr>
                                <tr>
                                    <th>Kelas</th>
                                    <td>{{ $mapel->kelas->nama_kelas ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Guru Pengampu</th>
                                    <td>{{ $mapel->guru->name ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Tugas</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $mapel->tugas->count() }}</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-tasks fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card border-left-success shadow h-100 py-2 mt-3">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total Presensi</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $mapel->absensi->count() }}</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clipboard-check fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs -->
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tugas-tab" data-toggle="tab" data-target="#tugas" type="button" role="tab" aria-controls="tugas" aria-selected="true">
                                Daftar Tugas
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="presensi-tab" data-toggle="tab" data-target="#presensi" type="button" role="tab" aria-controls="presensi" aria-selected="false">
                                Daftar Presensi
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <!-- Tab Tugas -->
                        <div class="tab-pane fade show active" id="tugas" role="tabpanel" aria-labelledby="tugas-tab">
                            <div class="table-responsive mt-3">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Judul Tugas</th>
                                            <th>Deskripsi</th>
                                            <th>Batas Waktu</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($tugas as $t)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $t->judul }}</td>
                                                <td>{{ Str::limit($t->deskripsi, 50) }}</td>
                                                <td>{{ $t->batas_waktu ? $t->batas_waktu->format('d/m/Y H:i') : '-' }}</td>
                                                <td>
                                                    @if($t->batas_waktu && $t->batas_waktu->isPast())
                                                        <span class="badge badge-danger">Tenggat Terlewat</span>
                                                    @else
                                                        <span class="badge badge-success">Aktif</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Belum ada tugas untuk mata pelajaran ini.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{ $tugas->links() }}
                            </div>
                        </div>
                        
                        <!-- Tab Presensi -->
                        <div class="tab-pane fade" id="presensi" role="tabpanel" aria-labelledby="presensi-tab">
                            <div class="table-responsive mt-3">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Topik</th>
                                            <th>Jumlah Hadir</th>
                                            <th>Jumlah Tidak Hadir</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($absensi as $a)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $a->tanggal->format('d/m/Y') }}</td>
                                                <td>{{ $a->topik ?? '-' }}</td>
                                                <td>{{ $a->detail->where('status', 'hadir')->count() }}</td>
                                                <td>{{ $a->detail->whereIn('status', ['tidak_hadir', 'sakit', 'izin'])->count() }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Belum ada data presensi untuk mata pelajaran ini.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                {{ $absensi->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .nav-tabs .nav-link {
        color: #495057;
    }
    .nav-tabs .nav-link.active {
        font-weight: 600;
    }
</style>
@endpush

@push('scripts')
<script>
    // Aktifkan tab saat halaman dimuat
    $(document).ready(function() {
        // Aktifkan tab pertama secara default
        $('#myTab a').on('click', function (e) {
            e.preventDefault()
            $(this).tab('show')
        });
    });
</script>
@endpush
@endsection
