<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use App\Models\Tugas;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MenuUtamaController extends Controller
{
    /**
     * Menampilkan menu utama untuk guru
     */
    public function guru()
    {
        $user = Auth::user();
        
        // Ambil data mapel yang diajar oleh guru
        $mapel = $user->mapel()
            ->with(['kelas'])
            ->orderBy('nama_mapel')
            ->take(5)
            ->get();
            
        // Ambil tugas terbaru yang dibuat oleh guru
        $tugasTerbaru = Tugas::where('guru_id', $user->id)
            ->with(['mapel', 'kelas'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        // Ambil presensi terbaru
        $presensiTerbaru = Absensi::where('guru_id', $user->id)
            ->with(['mapel', 'kelas'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Hitung statistik
        $totalMapel = $user->mapel()->count();
        $totalTugas = Tugas::where('guru_id', $user->id)->count();
        $totalPresensi = Absensi::where('guru_id', $user->id)->count();
        $tugasBulanIni = Tugas::where('guru_id', $user->id)
            ->whereMonth('created_at', Carbon::now()->month)
            ->count();
        
        $data = [
            'nama' => $user->name,
            'jabatan' => $user->jabatan ?? 'Guru',
            'total_mapel' => $totalMapel,
            'total_tugas' => $totalTugas,
            'total_presensi' => $totalPresensi,
            'tugas_bulan_ini' => $tugasBulanIni,
            'mapel' => $mapel,
            'tugas_terbaru' => $tugasTerbaru,
            'presensi_terbaru' => $presensiTerbaru,
            'fitur' => [
                [
                    'judul' => 'Presensi',
                    'icon' => 'bi-clipboard-check',
                    'menu' => [
                        ['judul' => 'Buat Presensi Baru', 'route' => route('guru.absensi.create'), 'icon' => 'bi-plus-circle'],
                        ['judul' => 'Daftar Presensi', 'route' => route('guru.absensi.index'), 'icon' => 'bi-list-check'],
                        ['judul' => 'Rekap Presensi', 'route' => route('guru.absensi.rekap'), 'icon' => 'bi-card-checklist'],
                    ]
                ],
                [
                    'judul' => 'Tugas',
                    'icon' => 'bi-journal-text',
                    'menu' => [
                        ['judul' => 'Buat Tugas Baru', 'route' => route('guru.tugas.create'), 'icon' => 'bi-plus-circle'],
                        ['judul' => 'Daftar Tugas', 'route' => route('guru.tugas.index'), 'icon' => 'bi-list-ul'],
                        ['judul' => 'Pengumpulan Tugas', 'route' => route('guru.tugas.pengumpulan'), 'icon' => 'bi-collection'],
                        // Hanya tampilkan menu penilaian jika ada tugas yang perlu dinilai
                        // Link penilaian yang spesifik akan tersedia di halaman pengumpulan tugas
                    ]
                ],
                [
                    'judul' => 'Mata Pelajaran',
                    'icon' => 'bi-journal-bookmark',
                    'menu' => array_merge(
                        $mapel->map(function($mapel) {
                            return [
                                'judul' => $mapel->nama . ' - ' . $mapel->kelas->nama,
                                'route' => route('guru.mapel.show', $mapel->id),
                                'icon' => 'bi-book',
                                'badge' => $mapel->kelas->nama
                            ];
                        })->toArray(),
                        [
                            ['judul' => 'Lihat Semua Mapel', 'route' => route('guru.mapel.index'), 'icon' => 'bi-grid-3x3-gap', 'class' => 'text-primary']
                        ]
                    )
                ]
            ]
        ];
        
        return view('menu-utama.guru', $data);
    }

    /**
     * Menampilkan menu utama untuk siswa
     */
    public function siswa()
    {
        $user = Auth::user();
        
        // Data dummy untuk contoh
        $data = [
            'nama' => $user->name,
            'kelas' => 'XII IPA 1',
            'fitur' => [
                [
                    'judul' => 'Presensi',
                    'icon' => 'bi-clipboard-check',
                    'menu' => [
                        ['judul' => 'Isi Presensi Hari Ini', 'route' => route('siswa.presensi.create'), 'icon' => 'bi-check2-circle'],
                        ['judul' => 'Riwayat Presensi', 'route' => route('siswa.presensi.riwayat'), 'icon' => 'bi-clock-history'],
                    ]
                ],
                [
                    'judul' => 'Tugas',
                    'icon' => 'bi-journal-text',
                    'menu' => [
                        ['judul' => 'Tugas Aktif', 'route' => route('siswa.tugas.aktif'), 'icon' => 'bi-list-task'],
                        ['judul' => 'Tugas Dikumpulkan', 'route' => route('siswa.tugas.dikumpulkan'), 'icon' => 'bi-send-check'],
                        ['judul' => 'Tenggat Waktu', 'route' => route('siswa.tugas.tenggat'), 'icon' => 'bi-exclamation-triangle', 'class' => 'text-danger'],
                    ]
                ],
                [
                    'judul' => 'Mata Pelajaran',
                    'icon' => 'bi-journal-bookmark',
                    'menu' => [
                        ['judul' => 'Matematika', 'route' => route('siswa.mapel.show', ['id' => 1]), 'icon' => 'bi-book'],
                        ['judul' => 'Fisika', 'route' => route('siswa.mapel.show', ['id' => 2]), 'icon' => 'bi-brightness-high'],
                        ['judul' => 'Kimia', 'route' => route('siswa.mapel.show', ['id' => 3]), 'icon' => 'bi-flower1'],
                        ['judul' => 'Bahasa Inggris', 'route' => route('siswa.mapel.show', ['id' => 4]), 'icon' => 'bi-globe2'],
                        ['judul' => 'Semua Mata Pelajaran', 'route' => route('siswa.mapel.index'), 'icon' => 'bi-grid-3x3-gap', 'class' => 'text-primary'],
                    ]
                ]
            ]
        ];
        
        return view('menu-utama.siswa', $data);
    }
}
