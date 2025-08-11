@extends('layouts.admin')

@section('title', 'Detail Guru: ' . $guru->nama_lengkap)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user-tie mr-2"></i>Detail Guru
                    </h6>
                    <div>
                        <a href="{{ route('admin.guru.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Foto Profil -->
                        <div class="col-md-4 text-center">
                            <div class="mb-4">
                                @if($guru->foto_profil)
                                    <img src="{{ asset('storage/' . $guru->foto_profil) }}" 
                                         alt="Foto {{ $guru->nama_lengkap }}" 
                                         class="img-fluid rounded-circle mb-3" 
                                         style="width: 200px; height: 200px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3" 
                                         style="width: 200px; height: 200px; margin: 0 auto;">
                                        <i class="fas fa-user-tie fa-5x text-muted"></i>
                                    </div>
                                @endif
                                <h4 class="mt-2">{{ $guru->nama_lengkap }}</h4>
                                <span class="badge {{ $guru->status_kepegawaian === 'PNS' ? 'badge-success' : 'badge-warning' }} p-2">
                                    {{ $guru->status_kepegawaian_label }}
                                </span>
                            </div>
                        </div>

                        <!-- Data Pribadi -->
                        <div class="col-md-8">
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-id-card mr-2"></i>Data Pribadi
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <th width="40%">NIP</th>
                                                    <td>{{ $guru->nip ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Nama Lengkap</th>
                                                    <td>{{ $guru->nama_lengkap }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Jenis Kelamin</th>
                                                    <td>{{ $guru->jenis_kelamin_label }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Tempat, Tgl. Lahir</th>
                                                    <td>
                                                        {{ $guru->tempat_lahir ?? '-' }}, 
                                                        @if($guru->tanggal_lahir)
                                                            @if($guru->tanggal_lahir instanceof \Carbon\Carbon)
                                                                {{ $guru->tanggal_lahir->format('d/m/Y') }}
                                                            @else
                                                                {{ \Carbon\Carbon::parse($guru->tanggal_lahir)->format('d/m/Y') }}
                                                            @endif
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <th width="40%">Jabatan</th>
                                                    <td>{{ $guru->jabatan ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Pendidikan Terakhir</th>
                                                    <td>{{ $guru->pendidikan_terakhir ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Email</th>
                                                    <td>{{ $guru->email }}</td>
                                                </tr>
                                                <tr>
                                                    <th>No. Telepon</th>
                                                    <td>{{ $guru->no_telepon ?? '-' }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="card mb-4">
                                <div class="card-header bg-light">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-map-marker-alt mr-2"></i>Alamat
                                    </h6>
                                </div>
                                <div class="card-body">
                                    {{ $guru->alamat ?? 'Alamat belum diisi' }}
                                </div>
                            </div>

                            <!-- Informasi Akun -->
                            @if($guru->user)
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-user-shield mr-2"></i>Informasi Akun
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <th width="40%">Username</th>
                                                    <td>{{ $guru->user->name }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Email</th>
                                                    <td>{{ $guru->user->email }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-borderless">
                                                <tr>
                                                    <th width="40%">Status Akun</th>
                                                    <td>
                                                        @if($guru->user->email_verified_at)
                                                            <span class="badge badge-success">Terverifikasi</span>
                                                        @else
                                                            <span class="badge badge-warning">Belum Verifikasi</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th>Terakhir Login</th>
                                                    <td>
                                                        @if($guru->user->last_login_at)
                                                            {{ $guru->user->last_login_at->diffForHumans() }}
                                                        @else
                                                            Belum pernah login
                                                        @endif
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <div class="text-right">
                        <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                        <a href="#" class="btn btn-primary">
                            <i class="fas fa-edit mr-1"></i> Edit Data
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card {
        border: none;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    .card-header {
        border-bottom: 1px solid #e3e6f0;
    }
    .table th {
        font-weight: 600;
        color: #4e73df;
        white-space: nowrap;
    }
    .badge {
        font-size: 0.8rem;
        padding: 0.35em 0.65em;
        font-weight: 600;
    }
</style>
@endpush

@endsection
