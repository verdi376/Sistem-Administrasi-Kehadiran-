@extends('layouts.admin')

@section('title', 'Rekap Absensi')

@push('styles')
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap5.min.css">

<style>
    .status-hadir { background-color: #d4edda; color: #155724; }
    .status-izin { background-color: #fff3cd; color: #856404; }
    .status-sakit { background-color: #cce5ff; color: #004085; }
    .status-alpha { background-color: #f8d7da; color: #721c24; }
    .table-absensi th, .table-absensi td {
        vertical-align: middle;
        text-align: center;
    }
    .table-absensi th {
        white-space: nowrap;
        position: sticky;
        top: 0;
        background: #f8f9fa;
        z-index: 10;
    }
    .table-absensi td {
        min-width: 80px;
    }
    .sticky-col {
        position: sticky;
        left: 0;
        background: #f8f9fa;
        z-index: 5;
    }
    /* Menambahkan style untuk tooltip */
    .tooltip-inner {
        max-width: 300px;
        padding: 8px 12px;
        text-align: left;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rekap Absensi Siswa</h1>
        <div>
            <a href="#" class="btn btn-success" data-toggle="modal" data-target="#exportModal">
                <i class="fas fa-file-export"></i> Ekspor Excel
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.absensi.index') }}" method="GET" class="form-inline">
                <div class="form-group mr-3 mb-2">
                    <label for="kelas" class="mr-2">Kelas</label>
                    <select name="kelas" id="kelas" class="form-control">
                        <option value="">Semua Kelas</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}" {{ $selectedKelas == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mr-3 mb-2">
                    <label for="bulan" class="mr-2">Bulan</label>
                    <input type="month" name="bulan" id="bulan" class="form-control" 
                           value="{{ $bulan }}" max="{{ date('Y-m') }}">
                </div>
                <button type="submit" class="btn btn-primary mb-2">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Absensi -->
    <div class="card shadow mb-4">
        <div class="card-body">
            @if(count($siswa) > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-absensi" id="dataTable">
                        <thead>
                            <tr>
                                <th class="sticky-col">NIS</th>
                                <th class="sticky-col" style="left: 100px; min-width: 200px;">Nama Siswa</th>
                                @foreach($dates as $date)
                                    @php 
                                        $dateObj = \Carbon\Carbon::parse($date);
                                        $dayMap = [
                                            'Sun' => 'Min',
                                            'Mon' => 'Sen',
                                            'Tue' => 'Sel',
                                            'Wed' => 'Rab',
                                            'Thu' => 'Kam',
                                            'Fri' => 'Jum',
                                            'Sat' => 'Sab'
                                        ];
                                        $dayName = $dateObj->format('D');
                                        $dayId = $dayMap[$dayName] ?? $dayName;
                                        $dayFullMap = [
                                            'Sunday' => 'Minggu',
                                            'Monday' => 'Senin',
                                            'Tuesday' => 'Selasa',
                                            'Wednesday' => 'Rabu',
                                            'Thursday' => 'Kamis',
                                            'Friday' => 'Jumat',
                                            'Saturday' => 'Sabtu'
                                        ];
                                        $dayFullName = $dayFullMap[$dateObj->format('l')] ?? $dateObj->format('l');
                                    @endphp
                                    <th title="{{ $dayFullName }}, {{ $dateObj->format('d/m/Y') }}">
                                        {{ $dateObj->format('d') }}
                                        <div class="small">{{ $dayId }}</div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($siswa as $s)
                                <tr>
                                    <td class="sticky-col">{{ $s->nis ?? '-' }}</td>
                                    <td class="sticky-col" style="left: 100px;">{{ $s->name }}</td>
                                    @foreach($dates as $date)
                                        @php 
                                            $absensi = $dataAbsensi[$s->id][$date] ?? null;
                                            $status = $absensi['status'] ?? '';
                                            $keterangan = $absensi['keterangan'] ?? '';
                                            $statusClass = $status ? 'status-' . $status : '';
                                            $statusText = $status ? ucfirst($status) : '';
                                            
                                            // Cek apakah tanggal sudah lewat
                                            $isPast = \Carbon\Carbon::parse($date)->isPast();
                                            $isFuture = !$isPast;
                                            $isToday = \Carbon\Carbon::parse($date)->isToday();
                                            
                                            // Tentukan apakah tombol edit ditampilkan
                                            $showEdit = $isPast || $isToday;
                                        @endphp
                                        <td class="{{ $statusClass }} position-relative" 
                                            data-toggle="tooltip" 
                                            title="{{ $keterangan }}">
                                            
                                            @if($showEdit)
                                                <a href="#" 
                                                   class="stretched-link" 
                                                   data-toggle="modal" 
                                                   data-target="#absensiModal" 
                                                   data-user-id="{{ $s->id }}" 
                                                   data-nama="{{ $s->name }}" 
                                                   data-tanggal="{{ $date }}" 
                                                   data-status="{{ $status }}" 
                                                   data-keterangan="{{ $keterangan }}">
                                                    {{ $statusText }}
                                                </a>
                                            @else
                                                {{ $statusText }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info">
                    Tidak ada data siswa yang ditemukan untuk kelas yang dipilih.
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Input Absensi -->
<div class="modal fade" id="absensiModal" tabindex="-1" role="dialog" aria-labelledby="absensiModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('admin.absensi.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="absensiModalLabel">Input Absensi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="user_id">
                    <input type="hidden" name="tanggal" id="tanggal">
                    
                    <div class="form-group">
                        <label>Nama Siswa</label>
                        <input type="text" class="form-control" id="nama_siswa" readonly>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="text" class="form-control" id="tgl_absensi" readonly>
                    </div>
                    <div class="form-group">
                        <label>Status Kehadiran</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alpha">Alpha</option>
                        </select>
                    </div>
                    <div class="form-group" id="waktu_masuk_group">
                        <label>Waktu Masuk</label>
                        <input type="time" name="waktu_masuk" id="waktu_masuk" class="form-control">
                    </div>
                    <div class="form-group" id="waktu_keluar_group">
                        <label>Waktu Keluar</label>
                        <input type="time" name="waktu_keluar" id="waktu_keluar" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" id="keterangan" class="form-control" rows="3" placeholder="Opsional"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Export -->
<div class="modal fade" id="exportModal" tabindex="-1" role="dialog" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('admin.absensi.export') }}" method="GET">
                <div class="modal-header">
                    <h5 class="modal-title" id="exportModalLabel">Ekspor Data Absensi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="kelas" value="{{ $selectedKelas }}">
                    <div class="form-group">
                        <label for="export_bulan">Bulan</label>
                        <input type="month" name="bulan" id="export_bulan" class="form-control" 
                               value="{{ $bulan }}" max="{{ date('Y-m') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Ekspor ke Excel</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- DataTables JS -->
<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/responsive.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // Inisialisasi DataTable
        $('#dataTable').DataTable({
            responsive: true,
            scrollX: true,
            paging: false,
            searching: false,
            info: false,
            order: [],
            columnDefs: [
                { orderable: false, targets: '_all' }
            ]
        });
        
        // Inisialisasi tooltip
        $('[data-toggle="tooltip"]').tooltip();
        
        // Handle modal absensi
        $('#absensiModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var userId = button.data('user-id');
            var nama = button.data('nama');
            var tanggal = button.data('tanggal');
            var status = button.data('status') || 'hadir';
            var keterangan = button.data('keterangan') || '';
            
            var modal = $(this);
            modal.find('#user_id').val(userId);
            modal.find('#nama_siswa').val(nama);
            modal.find('#tanggal').val(tanggal);
            modal.find('#tgl_absensi').val(formatTanggal(tanggal));
            modal.find('#status').val(status);
            modal.find('#keterangan').val(keterangan);
        });
        
        // Format tanggal untuk tampilan
        function formatTanggal(dateString) {
            var options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('id-ID', options);
        }
        
        // Tangani perubahan status di modal
        $('body').on('change', '#status', function() {
            if ($(this).val() === 'hadir') {
                $('#waktu_masuk_group').show();
                $('#waktu_keluar_group').show();
            } else {
                $('#waktu_masuk_group').hide();
                $('#waktu_keluar_group').hide();
            }
        });
    });
</script>
@endpush
