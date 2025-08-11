@extends('layouts.app')

@section('title', 'Profil ' . ($user->role === 'siswa' ? 'Siswa' : ($user->role === 'guru' ? 'Guru' : 'Admin')))

@push('styles')
<style>
    .profile-header {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 4rem;
        border-radius: 0.35rem 0.35rem 0 0;
    }
    .profile-img-container {
        position: relative;
        width: 200px;
        height: 200px;
        margin: 0 auto;
    }
    .profile-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border: 5px solid white;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border-radius: 50%;
    }
    .profile-edit-btn {
        position: absolute;
        bottom: -10px;
        right: -10px;
        background: #1cc88a;
        color: white;
        border: 2px solid white;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 1.2rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        z-index: 10;
    }
    .profile-edit-btn:hover {
        background: #13855c;
        transform: scale(1.1);
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }
    .profile-info h3 {
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: #2e2f42;
    }
    .profile-info p {
        margin-bottom: 0.25rem;
        color: #5a5c69;
    }
    .card-profile {
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border: none;
        border-radius: 0.35rem;
        margin-bottom: 2rem;
    }
    .card-profile .card-header {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        font-weight: 700;
        color: #4e73df;
        padding: 1rem 1.25rem;
    }
    .card-profile .card-body {
        padding: 1.5rem;
    }
    .info-item {
        padding: 0.75rem 0;
        border-bottom: 1px solid #e3e6f0;
        display: flex;
    }
    .info-item:last-child {
        border-bottom: none;
    }
    .info-label {
        font-weight: 600;
        color: #5a5c69;
        min-width: 180px;
    }
    .info-value {
        color: #2e2f42;
        flex: 1;
    }
    .badge-role {
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.35rem 0.65rem;
        border-radius: 0.25rem;
        text-transform: uppercase;
    }
    .badge-admin {
        background-color: #f6c23e;
        color: #fff;
    }
    .badge-guru {
        background-color: #4e73df;
        color: #fff;
    }
    .badge-siswa {
        background-color: #1cc88a;
        color: #fff;
    }
    .action-buttons .btn {
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .social-links a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #f8f9fc;
        color: #5a5c69;
        margin-right: 0.5rem;
        transition: all 0.3s;
    }
    .social-links a:hover {
        background: #1cc88a;
        color: white;
        transform: translateY(-3px);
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
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Profil Saya</h1>
        <div class="action-buttons">
            <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                <i class="fas fa-edit fa-sm text-white-50"></i> Edit Profil
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Kolom Kiri -->
        <div class="col-lg-4">
            <!-- Card Profil -->
            <div class="card card-profile mb-4">
                <div class="card-body text-center">
                    <div class="profile-img-container">
                        <img src="{{ $user->foto_profil_url }}" alt="Foto Profil" class="profile-img">
                        <button class="profile-edit-btn" data-bs-toggle="modal" data-bs-target="#uploadPhotoModal">
                            <i class="bi bi-camera-fill"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Kolom Informasi -->
        <div class="col-lg-8">
            <div class="card card-info mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">Nama</div>
                                <div class="info-value">{{ $user->name }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Email</div>
                                <div class="info-value">{{ $user->email }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Role</div>
                                <div class="info-value">
                                    <span class="badge badge-role {{ $user->role === 'admin' ? 'badge-admin' : ($user->role === 'guru' ? 'badge-guru' : 'badge-siswa') }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Status</div>
                                <div class="info-value">
                                    <span class="status-badge {{ strtolower($user->status) === 'aktif' ? 'status-active' : 'status-inactive' }}">
                                        {{ $user->status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <div class="info-label">Tentang Saya</div>
                                <div class="info-value">
                                    @if($user->role === 'siswa' && $user->kelas)
                                        <div class="mb-2">
                                            <span class="text-muted">Kelas:</span>
                                            <span class="float-end">{{ $user->kelas->nama_kelas }}</span>
                                        </div>
                                    @elseif($user->role === 'guru' && $user->mapel)
                                        <div class="mb-2">
                                            <span class="text-muted">Mata Pelajaran:</span>
                                            <span class="float-end">{{ $user->mapel->nama_mapel }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>        
                        @if($user->tahun_masuk)
                        <div class="mb-2">
                            <span class="text-muted">Tahun Masuk:</span>
                            <span class="float-end">{{ $user->tahun_masuk }}</span>
                        </div>
                        @endif
                        
                        @if($user->status !== null)
                        <div>
                            <span class="text-muted">Status:</span>
                            <span class="float-end">
                                @if($user->status)
                                    <span class="text-success">Aktif</span>
                                @else
                                    <span class="text-danger">Tidak Aktif</span>
                                @endif
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Informasi Kontak -->
            <div class="card card-profile mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold">Kontak</h6>
                </div>
                <div class="card-body">
                    @if($user->telepon)
                    <div class="info-item">
                        <span class="info-label"><i class="fas fa-phone me-2"></i>Telepon</span>
                        <span class="info-value">{{ $user->telepon }}</span>
                    </div>
                    @endif
                    
                    <div class="info-item">
                        <span class="info-label"><i class="fas fa-envelope me-2"></i>Email</span>
                        <span class="info-value">{{ $user->email }}</span>
                    </div>
                    
                    @if($user->alamat)
                    <div class="info-item">
                        <span class="info-label"><i class="fas fa-map-marker-alt me-2"></i>Alamat</span>
                        <span class="info-value">{{ $user->alamat }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Kolom Kanan -->
        <div class="col-lg-8">
            <!-- Informasi Pribadi -->
            <div class="card card-profile mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">Informasi Pribadi</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Nama Lengkap</span>
                                <span class="info-value">{{ $user->name }}</span>
                            </div>
                            
                            @if($user->tempat_lahir || $user->tanggal_lahir)
                            <div class="info-item">
                                <span class="info-label">Tempat, Tgl. Lahir</span>
                                <span class="info-value">
                                    {{ $user->tempat_lahir ? $user->tempat_lahir . ',' : '' }}
                                    {{ $user->tanggal_lahir ? $user->tanggal_lahir->format('d F Y') : '' }}
                                </span>
                            </div>
                            @endif
                            
                            @if($user->jenis_kelamin)
                            <div class="info-item">
                                <span class="info-label">Jenis Kelamin</span>
                                <span class="info-value">
                                    {{ $user->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </span>
                            </div>
                            @endif
                            
                            @if($user->agama)
                            <div class="info-item">
                                <span class="info-label">Agama</span>
                                <span class="info-value">{{ ucfirst($user->agama) }}</span>
                            </div>
                            @endif
                        </div>
                        
                        <div class="col-md-6">
                            @if($user->role === 'siswa' && $user->nisn)
                            <div class="info-item">
                                <span class="info-label">NISN</span>
                                <span class="info-value">{{ $user->nisn }}</span>
                            </div>
                            @endif
                            
                            @if($user->role === 'guru' && $user->nip)
                            <div class="info-item">
                                <span class="info-label">NIP</span>
                                <span class="info-value">{{ $user->nip }}</span>
                            </div>
                            @endif
                            
                            @if($user->role === 'guru' && $user->pendidikan_terakhir)
                            <div class="info-item">
                                <span class="info-label">Pendidikan Terakhir</span>
                                <span class="info-value">{{ $user->pendidikan_terakhir }}</span>
                            </div>
                            @endif
                            
                            @if($user->hobi)
                            <div class="info-item">
                                <span class="info-label">Hobi</span>
                                <span class="info-value">{{ $user->hobi }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    @if($user->pengalaman_organisasi)
                    <div class="row">
                        <div class="col-12">
                            <div class="info-item">
                                <span class="info-label">Pengalaman Organisasi</span>
                                <div class="info-value">
                                    {!! nl2br(e($user->pengalaman_organisasi)) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Informasi Orang Tua (Khusus Siswa) -->
            @if($user->role === 'siswa' && ($user->nama_ayah || $user->nama_ibu))
            <div class="card card-profile mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold">Informasi Orang Tua</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            @if($user->nama_ayah)
                            <h6 class="text-primary">Ayah</h6>
                            <div class="info-item">
                                <span class="info-label">Nama</span>
                                <span class="info-value">{{ $user->nama_ayah }}</span>
                            </div>
                            
                            @if($user->pekerjaan_ayah)
                            <div class="info-item">
                                <span class="info-label">Pekerjaan</span>
                                <span class="info-value">{{ $user->pekerjaan_ayah }}</span>
                            </div>
                            @endif
                            @endif
                        </div>
                        
                        <div class="col-md-6">
                            @if($user->nama_ibu)
                            <h6 class="text-primary">Ibu</h6>
                            <div class="info-item">
                                <span class="info-label">Nama</span>
                                <span class="info-value">{{ $user->nama_ibu }}</span>
                            </div>
                            
                            @if($user->pekerjaan_ibu)
                            <div class="info-item">
                                <span class="info-label">Pekerjaan</span>
                                <span class="info-value">{{ $user->pekerjaan_ibu }}</span>
                            </div>
                            @endif
                            @endif
                        </div>
                    </div>
                    
                    @if($user->alamat_ortu || $user->telepon_ortu)
                    <div class="row mt-3">
                        <div class="col-12">
                            @if($user->alamat_ortu)
                            <div class="info-item">
                                <span class="info-label">Alamat Orang Tua</span>
                                <span class="info-value">{{ $user->alamat_ortu }}</span>
                            </div>
                            @endif
                            
                            @if($user->telepon_ortu)
                            <div class="info-item">
                                <span class="info-label">Telepon Orang Tua</span>
                                <span class="info-value">{{ $user->telepon_ortu }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Upload Foto Profil -->
<div class="modal fade" id="uploadPhotoModal" tabindex="-1" aria-labelledby="uploadPhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadPhotoModalLabel">Unggah Foto Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="photoUploadForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <div class="profile-img-container mx-auto">
                            <img id="previewImage" src="{{ $user->foto_profil_url }}" alt="Preview" class="profile-img">
                        </div>
                        <div class="mt-3">
                            <input type="file" name="foto_profil" id="foto_profil" class="form-control d-none" accept="image/*">
                            <button type="button" class="btn btn-outline-primary btn-sm" id="chooseImageBtn">
                                <i class="bi bi-camera-fill"></i> Pilih Gambar
                            </button>
                            @if($user->foto_profil)
                            <button type="button" class="btn btn-outline-danger btn-sm" id="removeImageBtn" data-url="{{ route('profile.delete-photo') }}">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                            @endif
                        </div>
                        <small class="text-muted d-block mt-2">Format: JPG, PNG, maksimal 2MB, rasio 1:1</small>
                        
                        @if(session('success'))
                            <div class="alert alert-success mt-3">
                                {{ session('success') }}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview image before upload
    document.addEventListener('DOMContentLoaded', function() {
        const chooseImageBtn = document.getElementById('chooseImageBtn');
        const fotoProfil = document.getElementById('foto_profil');
        const previewImage = document.getElementById('previewImage');
        const profileImgContainer = document.querySelector('.profile-img-container');
        const photoUploadForm = document.getElementById('photoUploadForm');
        
        // Fungsi untuk mengarahkan ke halaman edit profil
        function redirectToEditProfile() {
            window.location.href = '{{ route('profile.edit') }}';
        }
        
        // Jika foto profil belum ada
        if (!previewImage.src || previewImage.src === '') {
            profileImgContainer.addEventListener('click', redirectToEditProfile);
        }
        
        // Inisialisasi file input
        if (fotoProfil) {
            fotoProfil.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validasi ukuran file
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file terlalu besar! Maksimal 2MB.');
                        fotoProfil.value = '';
                        return;
                    }
                    
                    // Validasi jenis file
                    if (!file.type.startsWith('image/')) {
                        alert('Harap pilih file gambar (JPEG, PNG, atau JPG)');
                        fotoProfil.value = '';
                        return;
                    }
                    
                    // Preview gambar
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                    }
                    reader.readAsDataURL(file);
                }
            });
        }
        
        // Handle form submission
        if (photoUploadForm) {
            photoUploadForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const url = this.action;
                
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Foto profil berhasil diunggah!');
                        window.location.reload();
                    } else {
                        alert('Gagal mengunggah foto profil');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat mengunggah foto profil');
                });
            });
        }
    });
    
    // Handle delete photo
    document.addEventListener('DOMContentLoaded', function() {
        const removeImageBtn = document.getElementById('removeImageBtn');
        if (removeImageBtn) {
            removeImageBtn.addEventListener('click', function() {
                if (confirm('Apakah Anda yakin ingin menghapus foto profil?')) {
                    const url = this.getAttribute('data-url');
                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({_method: 'DELETE'})
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            alert('Gagal menghapus foto profil');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menghapus foto profil');
                    });
                }
            });
        }
    });
    
    // Auto close alert after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
</script>
@endpush
