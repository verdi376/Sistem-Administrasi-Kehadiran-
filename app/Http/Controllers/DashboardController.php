<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Absensi;
use App\Models\Nilai;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard berdasarkan role user
     */
    public function index()
    {
        $user = Auth::user();
        
        // Redirect berdasarkan role
        if ($user->role === 'admin') {
            return $this->admin();
        } elseif ($user->role === 'guru') {
            return $this->guru();
        } elseif ($user->role === 'siswa') {
            return $this->siswa();
        }
        
        // Default view jika role tidak dikenali
        return view('dashboard.index');
    }

    /**
     * Dashboard untuk Admin
     */
    public function admin()
    {
        // Hitung total siswa
        $totalSiswa = \App\Models\User::where('role', 'siswa')->count();
        
        // Hitung total guru
        $totalGuru = \App\Models\User::where('role', 'guru')->count();
        
        // Hitung total kelas
        $totalKelas = \App\Models\Kelas::count();
        
        // Hitung total mapel
        $totalMapel = \App\Models\Mapel::count();
        
        return view('dashboard.admin', compact(
            'totalSiswa',
            'totalGuru',
            'totalKelas',
            'totalMapel'
        ));
    }

    /**
     * Dashboard untuk Guru
     */
    public function guru()
    {
        $user = auth()->user();

        try {
            // Ambil jadwal mengajar guru
            $jadwals = Jadwal::where('guru_id', $user->id)
                ->with(['mapel', 'kelas'])
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->get();

            // Ambil daftar mapel yang diampu
            $mapels = $user->mapels ?? $jadwals->pluck('mapel')->unique('id');

            // Ambil daftar kelas yang diajar beserta jumlah siswanya
            $kelasList = [];
            foreach ($jadwals as $jadwal) {
                if ($jadwal->kelas && !in_array($jadwal->kelas->id, array_column($kelasList, 'id'))) {
                    $kelasList[] = (object)[
                        'id' => $jadwal->kelas->id,
                        'nama' => $jadwal->kelas->nama_kelas, // Diperbarui dari 'nama' ke 'nama_kelas'
                        'siswas_count' => $jadwal->kelas->siswas->count()
                    ];
                }
            }
            
            // Hitung total siswa yang diajar
            $totalSiswa = array_sum(array_column($kelasList, 'siswas_count'));
            
            // Hitung total mapel yang diajar
            $totalMapel = $mapels->count();
            
            // Hitung total kelas yang diajar
            $totalKelas = count($kelasList);
            
            // Ambil jadwal hari ini
            $hariIni = now()->format('l');
            $jadwalHariIni = $jadwals->filter(function($jadwal) use ($hariIni) {
                return $jadwal->hari === $this->getDayInIndonesian($hariIni);
            });

            return view('dashboard.guru', compact(
                'user', 
                'jadwals', 
                'mapels', 
                'kelasList', 
                'totalSiswa',
                'totalMapel',
                'totalKelas',
                'jadwalHariIni'
            ));
            
        } catch (\Exception $e) {
            // Log error untuk keperluan debugging
            \Log::error('Error in DashboardController@guru: ' . $e->getMessage());
            
            // Kembalikan view dengan pesan error
            return view('dashboard.guru', [
                'error' => 'Terjadi kesalahan saat memuat data. Silakan coba lagi nanti.',
                'user' => $user,
                'jadwals' => collect(),
                'mapels' => collect(),
                'kelasList' => [],
                'totalSiswa' => 0,
                'totalMapel' => 0,
                'totalKelas' => 0,
                'jadwalHariIni' => collect()
            ]);
        }
    }

    /**
     * Dashboard untuk Siswa
     */
    /**
     * Konversi nama hari dari Inggris ke Indonesia
     */
    private function getDayInIndonesian($dayInEnglish)
    {
        $days = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];
        
        return $days[$dayInEnglish] ?? $dayInEnglish;
    }
    
    /**
     * Dashboard untuk Siswa
     */
    public function siswa()
    {
        $user = Auth::user();
        $today = now();
        
        // Data absensi bulan ini
        $absensiBulanIni = Absensi::where('guru_id', $user->id)
            ->whereMonth('tanggal', $today->month)
            ->whereYear('tanggal', $today->year)
            ->orderBy('tanggal', 'desc')
            ->get();
            
        // Hitung statistik absensi
        $totalHadir = $absensiBulanIni->where('status', 'hadir')->count();
        $totalIzin = $absensiBulanIni->where('status', 'izin')->count();
        $totalSakit = $absensiBulanIni->where('status', 'sakit')->count();
        $totalAlpha = $absensiBulanIni->where('status', 'alpha')->count();
        
        // Hitung total hari aktif (hadir + izin + sakit + alpha)
        $totalHariAktif = $totalHadir + $totalIzin + $totalSakit + $totalAlpha;
        
        // Hitung persentase kehadiran (hadir / total hari aktif * 100)
        $persentaseKehadiran = $totalHariAktif > 0 
            ? round(($totalHadir / $totalHariAktif) * 100, 1) 
            : 0;
            
        // Jadwal hari ini
        $jadwalHariIni = [];
        if ($user->kelas_id) {
            $jadwalHariIni = Jadwal::with('mapel', 'guru')
                ->where('kelas_id', $user->kelas_id)
                ->where('hari', strtolower($today->isoFormat('dddd')))
                ->orderBy('jam_mulai')
                ->get();
        }
        
        // Nilai terbaru
        $nilaiTerbaru = $user->nilai()
            ->with('mapel')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        // Hitung rata-rata nilai
        $nilaiRataRata = $user->nilai()->avg('nilai_akhir') ?? 0;
        
        // Data untuk chart absensi
        $absensiChartData = [
            'labels' => ['Hadir', 'Izin', 'Sakit', 'Alpha'],
            'data' => [$totalHadir, $totalIzin, $totalSakit, $totalAlpha],
            'backgroundColor' => ['#4e73df', '#f6c23e', '#1cc88a', '#e74a3b']
        ];
        
        return view('dashboard.siswa', compact(
            'user', 
            'jadwalHariIni', 
            'absensiBulanIni', 
            'nilaiTerbaru',
            'absensiChartData',
            'totalHadir',
            'totalIzin',
            'totalSakit',
            'totalAlpha',
            'totalHariAktif',
            'persentaseKehadiran',
            'nilaiRataRata'
        ));
    }
}
