@extends('layouts.admin')

@section('title', 'Guru Mapel')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="my-0">Guru Mapel</h2>
            <p class="text-muted">Kelola data guru untuk setiap mata pelajaran</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="{{ route('admin.menu.mapel') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Menu Mapel
            </a>
        </div>
    </div>
    
    <!-- Statistik -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-left-primary h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase text-primary font-weight-bold mb-0">Total Mapel</h6>
                            <h2 class="mb-0">{{ $totalMapel }}</h2>
                        </div>
                        <div class="icon-circle bg-primary text-white">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase text-success font-weight-bold mb-0">Total Guru</h6>
                            <h2 class="mb-0">{{ $totalGuru }}</h2>
                        </div>
                        <div class="icon-circle bg-success text-white">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabel Guru Mapel -->
    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Daftar Guru per Mata Pelajaran</h5>
            <div class="input-group" style="max-width: 300px;">
                <input type="text" id="searchInput" class="form-control" placeholder="Cari mapel/guru...">
                <button class="btn btn-outline-secondary" type="button">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <div class="table-responsive">
                <table class="table table-hover" id="guruMapelTable">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">#</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru Pengampu</th>
                            <th>Jumlah Guru</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mapels as $index => $mapel)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $mapel->nama_mapel }}</strong><br>
                                    <small class="text-muted">{{ $mapel->kode_mapel ?? 'Tanpa Kode' }}</small>
                                </td>
                                <td>
                                    @if($mapel->gurus->count() > 0)
                                        <ul class="list-unstyled mb-0">
                                            @foreach($mapel->gurus as $guru)
                                                <li>{{ $guru->name }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <span class="text-muted">Belum ada guru</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $mapel->gurus->count() }} Guru</span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editGuruMapelModal" 
                                            data-mapel-id="{{ $mapel->id }}" data-mapel-nama="{{ $mapel->nama_mapel }}">
                                        <i class="fas fa-edit"></i> Kelola
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-2"></i>
                                        <p>Tidak ada data mata pelajaran</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Guru Mapel -->
<div class="modal fade" id="editGuruMapelModal" tabindex="-1" aria-labelledby="editGuruMapelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editGuruMapelModalLabel">Kelola Guru Mapel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formGuruMapel" action="#" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <h5 id="modalMapelTitle" class="mb-4"></h5>
                    
                    <div class="mb-3">
                        <label class="form-label">Pilih Guru</label>
                        <select class="form-select select2" name="guru_id[]" multiple="multiple" id="selectGuru" style="width: 100%;">
                            @foreach(\App\Models\User::where('role', 'guru')->orderBy('name')->get() as $guru)
                                <option value="{{ $guru->id }}">{{ $guru->name }} ({{ $guru->nip ?? 'Tanpa NIP' }})</option>
                            @endforeach
                        </select>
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

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .icon-circle {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        font-size: 1.5rem;
    }
    .select2-container--default .select2-selection--multiple {
        min-height: 38px;
        border: 1px solid #ced4da;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Inisialisasi Select2 di luar modal
        var select2Initialized = false;
        
        // Handle modal show event
        $('#editGuruMapelModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var mapelId = button.data('mapel-id');
            var mapelNama = button.data('mapel-nama');
            
            var modal = $(this);
            modal.find('#modalMapelTitle').text('Kelola Guru untuk: ' + mapelNama);
            modal.find('form').attr('action', '{{ url("admin/mapel") }}/' + mapelId + '/update-guru');
            
            // Inisialisasi Select2 di dalam modal jika belum diinisialisasi
            if (!select2Initialized) {
                $('#selectGuru').select2({
                    placeholder: 'Pilih guru',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#editGuruMapelModal')
                });
                select2Initialized = true;
            }
            
            // Reset form
            $('#selectGuru').val(null).trigger('change');
            
            // Tampilkan loading state
            $('#selectGuru').prop('disabled', true).html('<option>Memuat data guru...</option>');
            
            // Load data guru untuk mapel ini
            $.ajax({
                url: '{{ route("admin.mapel.get-guru", "__ID__") }}'.replace('__ID__', mapelId),
                method: 'GET',
                success: function(response) {
                    // Kosongkan select
                    $('#selectGuru').empty();
                    
                    // Tambahkan opsi guru
                    var guruOptions = '';
                    @foreach(\App\Models\User::where('role', 'guru')->orderBy('name')->get() as $guru)
                        guruOptions += '<option value="{{ $guru->id }}">{{ $guru->name }} ({{ $guru->nip ?? 'Tanpa NIP' }})</option>';
                    @endforeach
                    
                    $('#selectGuru').html(guruOptions);
                    
                    // Set nilai yang dipilih jika ada
                    if (response.guru && response.guru.length > 0) {
                        $('#selectGuru').val(response.guru).trigger('change');
                    }
                    
                    // Inisialisasi ulang Select2
                    $('#selectGuru').select2({
                        placeholder: 'Pilih guru',
                        allowClear: true,
                        width: '100%',
                        dropdownParent: $('#editGuruMapelModal')
                    });
                    
                    // Aktifkan kembali select
                    $('#selectGuru').prop('disabled', false);
                },
                error: function(xhr) {
                    console.error('Gagal memuat data guru', xhr);
                    alert('Gagal memuat data guru. Silakan coba lagi.');
                    $('#selectGuru').html('<option>Gagal memuat data guru</option>');
                }
            });
        });
        
        // Reset select2 saat modal ditutup
        $('#editGuruMapelModal').on('hidden.bs.modal', function () {
            $('#selectGuru').val(null).trigger('change');
            $('#selectGuru').html('');
        });
        
        // Pencarian di tabel
        $('#searchInput').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#guruMapelTable tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    });
</script>
@endpush
