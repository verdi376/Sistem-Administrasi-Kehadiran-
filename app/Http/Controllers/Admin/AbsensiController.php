<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    /**
     * Menampilkan halaman rekap absensi
     */
    public function index(Request $request)
    {
        $kelas = Kelas::all();
        $selectedKelas = $request->get('kelas');
        $bulan = $request->get('bulan', date('Y-m'));
        
        $query = Absensi::with('user')
            ->whereYear('tanggal', '=', date('Y', strtotime($bulan)))
            ->whereMonth('tanggal', '=', date('m', strtotime($bulan)));
        
        if ($selectedKelas) {
            $query->whereHas('user', function($q) use ($selectedKelas) {
                $q->where('kelas_id', $selectedKelas);
            });
        }
        
        $absensi = $query->get();
        
        // Format data untuk ditampilkan di view
        $dataAbsensi = [];
        foreach ($absensi as $absen) {
            $dataAbsensi[$absen->user_id][$absen->tanggal->format('Y-m-d')] = [
                'status' => $absen->status,
                'keterangan' => $absen->keterangan
            ];
        }
        
        // Ambil daftar tanggal dalam bulan yang dipilih
        $startDate = Carbon::parse($bulan . '-01');
        $endDate = $startDate->copy()->endOfMonth();
        $dates = [];
        
        while ($startDate->lte($endDate)) {
            $dates[] = $startDate->format('Y-m-d');
            $startDate->addDay();
        }
        
        // Ambil daftar siswa berdasarkan kelas yang dipilih
        $siswaQuery = User::where('role', 'siswa');
        if ($selectedKelas) {
            $siswaQuery->where('kelas_id', $selectedKelas);
        }
        $siswa = $siswaQuery->orderBy('name')->get();
        
        return view('admin.absensi.index', compact('kelas', 'selectedKelas', 'bulan', 'siswa', 'dates', 'dataAbsensi'));
    }
    
    /**
     * Menyimpan data absensi
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit,alpha',
            'keterangan' => 'nullable|string|max:255'
        ]);
        
        Absensi::updateOrCreate(
            [
                'user_id' => $request->user_id,
                'tanggal' => $request->tanggal
            ],
            [
                'status' => $request->status,
                'keterangan' => $request->keterangan,
                'waktu_masuk' => $request->status === 'hadir' ? now() : null,
                'waktu_keluar' => null
            ]
        );
        
        return back()->with('success', 'Data absensi berhasil disimpan');
    }
    
    /**
     * Ekspor data absensi ke Excel
     */
    public function export(Request $request)
    {
        $bulan = $request->get('bulan', date('Y-m'));
        $selectedKelas = $request->get('kelas');
        
        $query = Absensi::with(['user', 'user.kelas'])
            ->whereYear('tanggal', '=', date('Y', strtotime($bulan)))
            ->whereMonth('tanggal', '=', date('m', strtotime($bulan)));
            
        if ($selectedKelas) {
            $query->whereHas('user', function($q) use ($selectedKelas) {
                $q->where('kelas_id', $selectedKelas);
            });
        }
        
        $absensi = $query->get();
        
        // Nama file untuk diunduh
        $filename = 'rekap-absensi-' . date('Y-m') . '.csv';
        
        // Header untuk file CSV
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        // Membuka output buffer
        $handle = fopen('php://output', 'w');
        
        // Header CSV
        fputcsv($handle, ['NIS', 'Nama Siswa', 'Kelas', 'Tanggal', 'Status', 'Keterangan']);
        
        // Data absensi
        foreach ($absensi as $absen) {
            fputcsv($handle, [
                $absen->user->nis ?? '-',
                $absen->user->name,
                $absen->user->kelas->nama_kelas ?? '-',
                $absen->tanggal->format('d/m/Y'),
                ucfirst($absen->status),
                $absen->keterangan ?? ''
            ]);
        }
        
        // Tutup handle
        fclose($handle);
        
        // Kembalikan response dengan stream
        return response()->stream(
            function() use ($handle) { 
                if (is_resource($handle)) {
                    fclose($handle);
                }
            },
            200,
            $headers
        );
    }
}
