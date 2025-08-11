<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Mapel;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MapelSiswaController extends Controller
{
    /**
     * Display a listing of the student's subjects.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Get the authenticated student
        $student = Auth::user();
        
        // Get the student's class
        $kelas = $student->kelas;
        
        if (!$kelas) {
            return redirect()->route('siswa.dashboard')
                ->with('error', 'Anda belum terdaftar di kelas manapun.');
        }
        
        // Get all subjects for the student's class
        $mapels = Jadwal::with(['mapel', 'guru'])
            ->where('kelas_id', $kelas->id)
            ->get()
            ->groupBy('mapel_id')
            ->map(function ($jadwals) {
                $firstJadwal = $jadwals->first();
                return [
                    'id' => $firstJadwal->mapel_id,
                    'nama_mapel' => $firstJadwal->mapel->nama_mapel,
                    'kode_mapel' => $firstJadwal->mapel->kode_mapel,
                    'guru' => $firstJadwal->guru->name,
                    'total_jam' => $jadwals->sum('jam_pelajaran'),
                    'jadwal' => $jadwals->map(function ($jadwal) {
                        return [
                            'hari' => $jadwal->hari,
                            'jam_mulai' => $jadwal->jam_mulai,
                            'jam_selesai' => $jadwal->jam_selesai,
                            'ruangan' => $jadwal->ruangan ?? 'Belum ditentukan'
                        ];
                    })
                ];
            });
        
        return view('siswa.mapel.index', [
            'mapels' => $mapels,
            'kelas' => $kelas
        ]);
    }
}
