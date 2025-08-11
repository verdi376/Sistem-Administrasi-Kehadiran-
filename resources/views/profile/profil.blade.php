@extends('layouts.app')

@section('title', 'Profil ' . ($user->role === 'siswa' ? 'Siswa' : ($user->role === 'guru' ? 'Guru' : 'Admin')))

@push('styles')
<style>
    .profile-header {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        border-radius: 0.35rem 0.35rem 0 0;
    }
    .profile-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border: 5px solid white;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }
    .profile-photo-container {
        position: relative;
        width: 150px;
        height: 150px;
        cursor: pointer;
    }
    .upload-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.3s ease;
    }
    .profile-photo-container:hover .upload-overlay {
        opacity: 1;
    }
    .upload-overlay i {
        font-size: 24px;
        color: #4e73df;
    }
    .default-avatar {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: #4e73df;
        color: white;
        font-size: 40px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .profile-info h3 {
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    .profile-info p {
        margin-bottom: 0.25rem;
        opacity: 0.9;
    }
    .card-profile {
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border: none;
        border-radius: 0.35rem;
    }
    .card-profile .card-header {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        font-weight: 700;
    }
    .info-item {
        padding: 0.75rem 0;
        border-bottom: 1px solid #e3e6f0;
    }
    .info-item:last-child {
        border-bottom: none;
    }
    .info-label {
        font-weight: 600;
        color: #5a5c69;
        margin-bottom: 0.25rem;
    }
    .info-value {
        color: #4e73df;
        font-weight: 500;
    }
    .status-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.35em 0.65em;
        border-radius: 50rem;
    }
    .status-active {
        background-color: #1cc88a1a;
        color: #1cc88a;
    }
    .status-inactive {
        background-color: #e74a3b1a;
        color: #e74a3b;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Header Profil -->
    <div class="profile-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="profile-photo-container">
                        @if($user->foto_profil)
                            <img src="{{ asset('storage/' . $user->foto_profil) }}" 
                                 alt="Foto Profil" 
                                 class="profile-img rounded-circle">
                        @else
                            <div class="default-avatar rounded-circle">
                                {{ strtoupper($user->name[0]) }}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col">
                    <h3>{{ $user->name }}</h3>
                    <p class="mb-1">{{ $user->email }}</p>
                    <p class="mb-0">
                        <span class="badge bg-primary">{{ ucfirst($user->role) }}</span>
                        <span class="ms-2 status-badge {{ strtolower($user->status) === 'aktif' ? 'status-active' : 'status-inactive' }}">
                            {{ $user->status }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card card-profile mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Informasi Pribadi</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">NISN</div>
                                    <div class="info-value">{{ $user->nisn ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">Jenis Kelamin</div>
                                    <div class="info-value">{{ $user->jenis_kelamin ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">Tempat, Tanggal Lahir</div>
                                    <div class="info-value">
                                        {{ $user->tempat_lahir ? $user->tempat_lahir . ', ' . ($user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->isoFormat('D MMMM Y') : '-') : '-' }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">Agama</div>
                                    <div class="info-value">{{ $user->agama ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="info-item">
                                    <div class="info-label">Alamat</div>
                                    <div class="info-value">{{ $user->alamat ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">Telepon/HP</div>
                                    <div class="info-value">{{ $user->telepon ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">Hobi</div>
                                    <div class="info-value">{{ $user->hobi ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($user->role === 'siswa')
                <div class="card card-profile mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Data Sekolah</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">Asal Sekolah</div>
                                    <div class="info-value">{{ $user->asal_sekolah ?? '-' }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">Kelas</div>
                                    <div class="info-value">
                                        {{ isset($user->kelas) && $user->kelas ? $user->kelas->nama : '-' }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="info-item">
                                    <div class="info-label">Pengalaman Organisasi</div>
                                    <div class="info-value">{{ $user->pengalaman_organisasi ? nl2br(e($user->pengalaman_organisasi)) : '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <div class="col-lg-4">
                <div class="card card-profile mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Data Orang Tua</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="text-primary mb-3">Ayah</h6>
                        <div class="mb-3">
                            <div class="info-label">Nama</div>
                            <div class="info-value">{{ $user->nama_ayah ?? '-' }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label">Pekerjaan</div>
                            <div class="info-value">{{ $user->pekerjaan_ayah ?? '-' }}</div>
                        </div>

                        <h6 class="text-primary mb-3 mt-4">Ibu</h6>
                        <div class="mb-3">
                            <div class="info-label">Nama</div>
                            <div class="info-value">{{ $user->nama_ibu ?? '-' }}</div>
                        </div>
                        <div class="mb-3">
                            <div class="info-label">Pekerjaan</div>
                            <div class="info-value">{{ $user->pekerjaan_ibu ?? '-' }}</div>
                        </div>

                        <div class="mt-4">
                            <div class="info-label">Alamat Orang Tua</div>
                            <div class="info-value">{{ $user->alamat_ortu ?? '-' }}</div>
                        </div>
                        <div class="mt-3">
                            <div class="info-label">Telepon/HP Orang Tua</div>
                            <div class="info-value">{{ $user->telepon_ortu ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                <div class="card card-profile">
                    <div class="card-header">
                        <h5 class="mb-0">Akun</h5>
                    </div>
                    <div class="card-body">
                        <div class="info-item">
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $user->email }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Username</div>
                            <div class="info-value">{{ $user->username ?? '-' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Tanggal Daftar</div>
                            <div class="info-value">{{ $user->created_at->isoFormat('D MMMM Y HH:mm') }}</div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('profile.edit') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit me-1"></i> Edit Profil
                            </a>
                            <a href="{{ route('password.request') }}" class="btn btn-outline-secondary btn-sm ms-2">
                                <i class="fas fa-key me-1"></i> Ubah Password
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto close alert after 5 seconds
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);
</script>
@endpush
@endsection
