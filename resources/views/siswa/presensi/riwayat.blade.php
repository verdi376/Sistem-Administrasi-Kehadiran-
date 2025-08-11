@extends('layouts.app')

@section('title', 'Riwayat Presensi')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Riwayat Presensi</h5>
                        <a href="{{ route('siswa.presensi.create') }}" class="btn btn-light btn-sm">
                            <i class="bi bi-plus-circle me-1"></i> Isi Presensi
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Tanggal</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayat as $item)
                                    <tr>
                                        <td>{{ $loop->iteration + (($riwayat->currentPage() - 1) * $riwayat->perPage()) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->isoFormat('dddd, D MMMM YYYY') }}</td>
                                        <td>
                                            @if($item->mapel)
                                                <strong>{{ $item->mapel->nama ?? 'Mapel tidak ditemukan' }}</strong><br>
                                                @if($item->mapel->kelas)
                                                    <small class="text-muted">{{ $item->mapel->kelas->nama ?? 'Kelas tidak ditemukan' }}</small>
                                                @else
                                                    <small class="text-muted text-warning">Kelas tidak ditemukan</small>
                                                @endif
                                            @else
                                                <strong class="text-warning">Mapel tidak ditemukan</strong>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $badgeClass = [
                                                    'hadir' => 'bg-success',
                                                    'izin' => 'bg-primary',
                                                    'sakit' => 'bg-warning',
                                                    'alpha' => 'bg-danger'
                                                ][$item->status] ?? 'bg-secondary';
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">
                                                {{ ucfirst($item->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $item->keterangan ?? '-' }}</td>
                                        <td>{{ $item->created_at->format('H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                Belum ada riwayat presensi.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($riwayat->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $riwayat->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk melihat detail presensi -->
<div class="modal fade" id="detailPresensiModal" tabindex="-1" aria-labelledby="detailPresensiModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailPresensiModalLabel">Detail Presensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Konten akan diisi oleh JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .badge {
        font-size: 0.85em;
        padding: 0.4em 0.8em;
    }
    .table th, .table td {
        vertical-align: middle;
    }
</style>
@endpush

@push('scripts')
<script>
    // Fungsi untuk menampilkan detail presensi di modal
    function showDetailPresensi(id) {
        // Di sini Anda bisa menambahkan AJAX untuk mengambil detail presensi
        // Contoh menggunakan data dari baris yang diklik
        const row = document.querySelector(`tr[data-presensi-id="${id}"]`);
        const modalBody = document.querySelector('#detailPresensiModal .modal-body');
        
        // Contoh konten modal (bisa disesuaikan dengan kebutuhan)
        modalBody.innerHTML = `
            <div class="mb-3">
                <h6>Informasi Presensi</h6>
                <p>Tanggal: ${row.querySelector('td:nth-child(2)').textContent}</p>
                <p>Mata Pelajaran: ${row.querySelector('td:nth-child(3)').textContent.trim().split('\n')[0]}</p>
                <p>Status: ${row.querySelector('td:nth-child(4)').textContent.trim()}</p>
                <p>Keterangan: ${row.querySelector('td:nth-child(5)').textContent.trim()}</p>
            </div>
        `;
        
        // Tampilkan modal
        const modal = new bootstrap.Modal(document.getElementById('detailPresensiModal'));
        modal.show();
    }

    // Tambahkan event listener untuk baris yang bisa diklik
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('tr[data-presensi-id]').forEach(row => {
            row.style.cursor = 'pointer';
            row.addEventListener('click', function() {
                const presensiId = this.getAttribute('data-presensi-id');
                showDetailPresensi(presensiId);
            });
        });
    });
</script>
@endpush
@endsection
