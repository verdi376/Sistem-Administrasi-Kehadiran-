@extends('layouts.app')

@section('title', 'Edit Profil')

@push('styles')
<style>
    .profile-photo-container {
        position: relative;
        width: 80px;
        height: 80px;
        margin: 0 auto 1rem;
        cursor: pointer;
    }
    .profile-photo {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    .profile-photo-container:hover .profile-photo {
        opacity: 0.8;
    }
    .profile-photo-container:hover .upload-overlay {
        opacity: 1;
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
    .upload-overlay i {
        font-size: 14px;
        color: #4e73df;
    }
    .default-avatar {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: #4e73df;
        color: white;
        font-size: 14px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Default avatar styles */
    .nav-tabs .nav-link {
        color: #5a5c69;
        font-weight: 600;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 0;
    }
    .nav-tabs .nav-link.active {
        color: #1cc88a;
        border-bottom: 3px solid #1cc88a;
        background: transparent;
    }
    .nav-tabs .nav-link:hover:not(.active) {
        border-color: transparent;
        color: #1cc88a;
    }
    .form-label {
        font-weight: 600;
        color: #5a5c69;
    }
    .form-control, .form-select {
        border-radius: 0.35rem;
        padding: 0.65rem 0.75rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: #bac8f3;
        box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
    }
    .btn-primary {
        background-color: #1cc88a;
        border-color: #1cc88a;
    }
    .btn-primary:hover {
        background-color: #17a673;
        border-color: #169b6b;
    }
    .btn-outline-secondary {
        color: #5a5c69;
        border-color: #d1d3e2;
    }
    .btn-outline-secondary:hover {
        background-color: #eaecf4;
        color: #5a5c69;
        border-color: #d1d3e2;
    }
    .card {
        border: none;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        margin-bottom: 2rem;
    }
    .card-header {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        padding: 1rem 1.5rem;
    }
    .card-header h6 {
        font-weight: 700;
        color: #4e73df;
        margin: 0;
    }
    .card-body {
        padding: 1.5rem;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Inisialisasi tooltip
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Ketika foto diklik, trigger input file
        $('.profile-photo-container').click(function() {
            $('#fotoProfil').click();
        });

        // Preview gambar yang dipilih
        $('#fotoProfil').change(function(e) {
            const file = this.files[0];
            if (file) {
                // Validasi ukuran file
                if (file.size > 2 * 1024 * 1024) { // 2MB
                    alert('Ukuran file terlalu besar! Maksimal 2MB.');
                    this.value = '';
                    return;
                }
                
                // Validasi jenis file
                if (!file.type.startsWith('image/')) {
                    alert('Harap pilih file gambar (JPEG, PNG, atau JPG)');
                    this.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('.profile-photo').attr('src', e.target.result);
                }
                reader.readAsDataURL(file);
            }
        });

        // Handle form submit
        $('#profileForm').submit(function(e) {
            const fotoProfil = $('#fotoProfil')[0].files[0];
            const hapusFoto = $('#hapusFoto').val();
            
            // Validasi jika tidak ada perubahan foto
            if (!fotoProfil && !hapusFoto) {
                e.preventDefault();
                alert('Tidak ada perubahan foto yang diterapkan.');
                return false;
            }
        });
    });
</script>
@endpush

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Profil</h1>
        <div>
            <a href="{{ route('profil.show') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Kolom Kiri -->
            <div class="col-lg-4">
                <!-- Informasi Akun -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Informasi Akun</h6>
                    </div>
                    <div class="card-body">
                        <!-- Foto Profil -->
                        <div class="text-center mb-3">
                            <div class="profile-photo-container">
                                @if($user->foto_profil)
                                    <img src="{{ asset('storage/' . $user->foto_profil) }}" 
                                         alt="Foto Profil" 
                                         class="profile-photo">
                                @else
                                    <div class="default-avatar">
                                        {{ strtoupper($user->name[0]) }}
                                    </div>
                                @endif
                                
                                <div class="upload-overlay">
                                    <i class="fas fa-plus"></i>
                                </div>
                                
                                <!-- Input file tersembunyi -->
                                <input type="file" name="foto_profil" id="fotoProfil" accept="image/*" class="d-none">
                                
                                <!-- Input untuk hapus foto -->
                                <input type="hidden" name="hapus_foto" id="hapusFoto" value="0">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required readonly>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru (kosongkan jika tidak ingin mengubah)</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation">
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Kolom Kanan -->
            <div class="col-lg-8">
                <!-- Informasi Pribadi -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Informasi Pribadi</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                    <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $user->tempat_lahir) }}">
                                    @error('tempat_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                    <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir ? $user->tanggal_lahir->format('Y-m-d') : '') }}">
                                    @error('tanggal_lahir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Jenis Kelamin</label>
                                    @php
                                        $jenisKelamin = old('jenis_kelamin', $user->jenis_kelamin);
                                        $isLakiLaki = in_array($jenisKelamin, ['L', 'Laki-laki']);
                                        $isPerempuan = in_array($jenisKelamin, ['P', 'Perempuan']);
                                    @endphp
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki_laki" value="L" {{ $isLakiLaki ? 'checked' : '' }}>
                                        <label class="form-check-label" for="laki_laki">Laki-laki</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="P" {{ $isPerempuan ? 'checked' : '' }}>
                                        <label class="form-check-label" for="perempuan">Perempuan</label>
                                    </div>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="agama" class="form-label">Agama</label>
                                    <select class="form-select @error('agama') is-invalid @enderror" id="agama" name="agama">
                                        <option value="">Pilih Agama</option>
                                        <option value="islam" {{ old('agama', $user->agama) === 'islam' ? 'selected' : '' }}>Islam</option>
                                        <option value="kristen" {{ old('agama', $user->agama) === 'kristen' ? 'selected' : '' }}>Kristen</option>
                                        <option value="katolik" {{ old('agama', $user->agama) === 'katolik' ? 'selected' : '' }}>Katolik</option>
                                        <option value="hindu" {{ old('agama', $user->agama) === 'hindu' ? 'selected' : '' }}>Hindu</option>
                                        <option value="buddha" {{ old('agama', $user->agama) === 'buddha' ? 'selected' : '' }}>Buddha</option>
                                        <option value="konghucu" {{ old('agama', $user->agama) === 'konghucu' ? 'selected' : '' }}>Konghucu</option>
                                    </select>
                                    @error('agama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="telepon" class="form-label">Nomor Telepon</label>
                                    <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon" name="telepon" value="{{ old('telepon', $user->telepon) }}">
                                    @error('telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3">{{ old('alamat', $user->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="hobi" class="form-label">Hobi</label>
                            <input type="text" class="form-control @error('hobi') is-invalid @enderror" id="hobi" name="hobi" value="{{ old('hobi', $user->hobi) }}" placeholder="Contoh: Membaca, Menulis, Olahraga">
                            @error('hobi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="pengalaman_organisasi" class="form-label">Pengalaman Organisasi</label>
                            <textarea class="form-control @error('pengalaman_organisasi') is-invalid @enderror" id="pengalaman_organisasi" name="pengalaman_organisasi" rows="3">{{ old('pengalaman_organisasi', $user->pengalaman_organisasi) }}</textarea>
                            @error('pengalaman_organisasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Tuliskan pengalaman organisasi Anda, pisahkan dengan tanda koma atau baris baru.</div>
                        </div>
                    </div>
                </div>
                
                <!-- Informasi Tambahan Berdasarkan Role -->
                @if($user->role === 'siswa')
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Informasi Akademik</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nisn" class="form-label">NISN</label>
                                    <input type="text" class="form-control @error('nisn') is-invalid @enderror" id="nisn" name="nisn" value="{{ old('nisn', $user->nisn) }}">
                                    @error('nisn')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                                    <input type="text" class="form-control @error('asal_sekolah') is-invalid @enderror" id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah', $user->asal_sekolah) }}">
                                    @error('asal_sekolah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @elseif($user->role === 'guru')
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Informasi Mengajar</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nip" class="form-label">NIP</label>
                                    <input type="text" class="form-control @error('nip') is-invalid @enderror" id="nip" name="nip" value="{{ old('nip', $user->nip) }}">
                                    @error('nip')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir</label>
                                    <select class="form-select @error('pendidikan_terakhir') is-invalid @enderror" id="pendidikan_terakhir" name="pendidikan_terakhir">
                                        <option value="">Pilih Pendidikan Terakhir</option>
                                        <option value="SMA/SMK" {{ old('pendidikan_terakhir', $user->pendidikan_terakhir) === 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                                        <option value="D3" {{ old('pendidikan_terakhir', $user->pendidikan_terakhir) === 'D3' ? 'selected' : '' }}>D3</option>
                                        <option value="S1" {{ old('pendidikan_terakhir', $user->pendidikan_terakhir) === 'S1' ? 'selected' : '' }}>S1</option>
                                        <option value="S2" {{ old('pendidikan_terakhir', $user->pendidikan_terakhir) === 'S2' ? 'selected' : '' }}>S2</option>
                                        <option value="S3" {{ old('pendidikan_terakhir', $user->pendidikan_terakhir) === 'S3' ? 'selected' : '' }}>S3</option>
                                    </select>
                                    @error('pendidikan_terakhir')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tahun_masuk" class="form-label">Tahun Masuk</label>
                                    <input type="number" class="form-control @error('tahun_masuk') is-invalid @enderror" id="tahun_masuk" name="tahun_masuk" min="1900" max="{{ date('Y') }}" value="{{ old('tahun_masuk', $user->tahun_masuk) }}">
                                    @error('tahun_masuk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- Informasi Orang Tua (Khusus Siswa) -->
                @if($user->role === 'siswa')
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Informasi Orang Tua</h6>
                    </div>
                    <div class="card-body">
                        <ul class="nav nav-tabs mb-4" id="ortuTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="ayah-tab" data-bs-toggle="tab" data-bs-target="#ayah" type="button" role="tab" aria-controls="ayah" aria-selected="true">Ayah</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="ibu-tab" data-bs-toggle="tab" data-bs-target="#ibu" type="button" role="tab" aria-controls="ibu" aria-selected="false">Ibu</button>
                            </li>
                        </ul>
                        
                        <div class="tab-content" id="ortuTabContent">
                            <!-- Tab Ayah -->
                            <div class="tab-pane fade show active" id="ayah" role="tabpanel" aria-labelledby="ayah-tab">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nama_ayah" class="form-label">Nama Ayah</label>
                                            <input type="text" class="form-control @error('nama_ayah') is-invalid @enderror" id="nama_ayah" name="nama_ayah" value="{{ old('nama_ayah', $user->nama_ayah) }}">
                                            @error('nama_ayah')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="pekerjaan_ayah" class="form-label">Pekerjaan Ayah</label>
                                            <input type="text" class="form-control @error('pekerjaan_ayah') is-invalid @enderror" id="pekerjaan_ayah" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah', $user->pekerjaan_ayah) }}">
                                            @error('pekerjaan_ayah')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab Ibu -->
                            <div class="tab-pane fade" id="ibu" role="tabpanel" aria-labelledby="ibu-tab">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nama_ibu" class="form-label">Nama Ibu</label>
                                            <input type="text" class="form-control @error('nama_ibu') is-invalid @enderror" id="nama_ibu" name="nama_ibu" value="{{ old('nama_ibu', $user->nama_ibu) }}">
                                            @error('nama_ibu')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="pekerjaan_ibu" class="form-label">Pekerjaan Ibu</label>
                                            <input type="text" class="form-control @error('pekerjaan_ibu') is-invalid @enderror" id="pekerjaan_ibu" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu', $user->pekerjaan_ibu) }}">
                                            @error('pekerjaan_ibu')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="alamat_ortu" class="form-label">Alamat Orang Tua</label>
                                    <textarea class="form-control @error('alamat_ortu') is-invalid @enderror" id="alamat_ortu" name="alamat_ortu" rows="2">{{ old('alamat_ortu', $user->alamat_ortu) }}</textarea>
                                    @error('alamat_ortu')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telepon_ortu" class="form-label">Telepon Orang Tua</label>
                                    <input type="text" class="form-control @error('telepon_ortu') is-invalid @enderror" id="telepon_ortu" name="telepon_ortu" value="{{ old('telepon_ortu', $user->telepon_ortu) }}">
                                    @error('telepon_ortu')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <!-- Tombol Simpan -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('profile.show') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal Hapus Foto -->
<div class="modal fade" id="deletePhotoModal" tabindex="-1" aria-labelledby="deletePhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deletePhotoModalLabel">Hapus Foto Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus foto profil ini? Foto yang dihapus tidak dapat dikembalikan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('profile.delete-photo') }}" method="POST" id="deletePhotoForm">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Handle delete photo
    document.getElementById('deletePhotoForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (confirm('Apakah Anda yakin ingin menghapus foto profil ini?')) {
            fetch(this.action, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update UI
                    const preview = document.getElementById('previewImage');
                    const defaultPhoto = data.default_photo || '{{ asset("images/default-avatar.png") }}';
                    preview.src = defaultPhoto;
                    
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('deletePhotoModal'));
                    modal.hide();
                    
                    // Show success message
                    alert(data.message);
                } else {
                    alert(data.message || 'Gagal menghapus foto profil');
                }
            })
        // Initialize tabs
        const tabElms = document.querySelectorAll('button[data-bs-toggle="tab"]');
        tabElms.forEach(tabEl => {
            tabEl.addEventListener('click', function (e) {
                e.preventDefault();
                const tab = new bootstrap.Tab(tabEl);
                tab.show();
            });
        });
    });
    
    // Form validation
    (function() {
        'use strict';
        
        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        const forms = document.querySelectorAll('.needs-validation');
        
        // Loop over them and prevent submission
        Array.prototype.slice.call(forms).forEach(function(form) {
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                
                form.classList.add('was-validated');
            }, false);
        });
    })();
</script>
@endpush
