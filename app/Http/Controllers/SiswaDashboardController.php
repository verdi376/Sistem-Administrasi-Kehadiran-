<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Mapel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SiswaDashboardController extends Controller
{
    /**
     * Tampilkan dashboard siswa
     */
    public function index()
    {
        $user = Auth::user();
        $siswa = Siswa::where('user_id', $user->id)->first();
        
        if (!$siswa) {
            return redirect()->route('login')->with('error', 'Data siswa tidak ditemukan.');
        }
        
        $today = Carbon::today();
        
        // Data absensi bulan ini
        $absensiBulanIni = Absensi::where('siswa_id', $siswa->id)
            ->whereMonth('tanggal', $today->month)
            ->whereYear('tanggal', $today->year)
            ->orderBy('tanggal', 'desc')
            ->get();
            
        // Hitung statistik absensi
        $totalHadir = $absensiBulanIni->where('status', 'hadir')->count();
        $totalIzin = $absensiBulanIni->where('status', 'izin')->count();
        $totalSakit = $absensiBulanIni->where('status', 'sakit')->count();
        $totalAlpha = $absensiBulanIni->where('status', 'alpha')->count();
        
        // Hitung persentase kehadiran
        $totalPertemuan = $totalHadir + $totalIzin + $totalSakit + $totalAlpha;
        $persentaseKehadiran = $totalPertemuan > 0 
            ? round(($totalHadir / $totalPertemuan) * 100) 
            : 0;
        
        // Hitung nilai rata-rata
        $nilaiRataRata = Nilai::where('siswa_id', $siswa->id)
            ->avg('nilai') ?? 0;
            
        // Hitung jumlah mata pelajaran
        $jumlahMapel = Mapel::count();
        
        // Jadwal hari ini
        $jadwalHariIni = [];
        if ($siswa->kelas_id) {
            $jadwalHariIni = Jadwal::with('mapel', 'guru')
                ->where('kelas_id', $siswa->kelas_id)
                ->where('hari', strtolower($today->isoFormat('dddd')))
                ->orderBy('jam_mulai')
                ->get();
        }
        
        // Nilai terbaru
        $nilaiTerbaru = Nilai::with('mapel')
            ->where('siswa_id', $siswa->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Data untuk chart absensi
        $absensiChartData = [
            'labels' => ['Hadir', 'Izin', 'Sakit', 'Alpha'],
            'data' => [$totalHadir, $totalIzin, $totalSakit, $totalAlpha],
            'colors' => ['#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b']
        ];
        
        return view('dashboard.siswa', [
            'siswa' => $siswa,
            'user' => $user,
            'absensiBulanIni' => $absensiBulanIni,
            'jadwalHariIni' => $jadwalHariIni,
            'nilaiTerbaru' => $nilaiTerbaru,
            'absensiChartData' => $absensiChartData,
            'totalHadir' => $totalHadir,
            'totalIzin' => $totalIzin,
            'totalSakit' => $totalSakit,
            'totalAlpha' => $totalAlpha,
            'nilaiRataRata' => $nilaiRataRata,
            'jumlahMapel' => $jumlahMapel,
            'persentaseKehadiran' => $persentaseKehadiran
        ]);
    }
}
