@extends('layouts.app')

@section('title', 'Isi Presensi')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Form Presensi</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Silakan isi presensi untuk tanggal: <strong>{{ $tanggal }}</strong>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($mapelHariIni->isEmpty())
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Tidak ada jadwal mata pelajaran untuk hari ini.
                        </div>
                    @else
                        <form action="{{ route('siswa.presensi.store') }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="mapel_id" class="form-label">Mata Pelajaran</label>
                                <select class="form-select @error('mapel_id') is-invalid @enderror" id="mapel_id" name="mapel_id" required>
                                    <option value="" selected disabled>-- Pilih Mata Pelajaran --</option>
                                    @foreach($mapelHariIni as $mapel)
                                        <option value="{{ $mapel->id }}" {{ old('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                            {{ $mapel->nama }} - {{ $mapel->kelas->nama }} ({{ $mapel->guru->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('mapel_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status Kehadiran</label>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="kehadiran" id="hadir" value="hadir" checked>
                                    <label class="form-check-label text-success" for="hadir">
                                        <i class="bi bi-check-circle-fill me-1"></i> Hadir
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="kehadiran" id="izin" value="izin">
                                    <label class="form-check-label text-primary" for="izin">
                                        <i class="bi bi-info-circle-fill me-1"></i> Izin
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="kehadiran" id="sakit" value="sakit">
                                    <label class="form-check-label text-warning" for="sakit">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Sakit
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="kehadiran" id="alpha" value="alpha">
                                    <label class="form-check-label text-danger" for="alpha">
                                        <i class="bi bi-x-circle-fill me-1"></i> Alpha
                                    </label>
                                </div>
                                @error('kehadiran')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan (Opsional)</label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                    id="keterangan" name="keterangan" rows="3" 
                                    placeholder="Masukkan keterangan jika diperlukan">{{ old('keterangan') }}</textarea>
                                @error('keterangan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send-check me-1"></i> Simpan Presensi
                                </button>
                                <a href="{{ route('siswa.menu-utama') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu Utama
                                </a>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script untuk menampilkan/sembunyikan field keterangan -->
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusHadir = document.getElementById('hadir');
        const statusIzin = document.getElementById('izin');
        const statusSakit = document.getElementById('sakit');
        const statusAlpha = document.getElementById('alpha');
        const keteranganGroup = document.querySelector('.mb-3:last-child');
        const keteranganInput = document.getElementById('keterangan');

        // Sembunyikan field keterangan secara default
        keteranganGroup.style.display = 'none';

        // Tampilkan field keterangan jika memilih izin atau sakit
        [statusIzin, statusSakit].forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    keteranganGroup.style.display = 'block';
                    keteranganInput.setAttribute('required', 'required');
                }
            });
        });

        // Sembunyikan field keterangan jika memilih hadir atau alpha
        [statusHadir, statusAlpha].forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.checked) {
                    keteranganGroup.style.display = 'none';
                    keteranganInput.removeAttribute('required');
                    keteranganInput.value = '';
                }
            });
        });
    });
</script>
@endpush
@endsection
