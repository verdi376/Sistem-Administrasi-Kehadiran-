<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Mapel;
use App\Models\Kelas;
use App\Models\Jadwal;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    /**
     * Display a listing of attendance records for the teacher
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get all attendance records created by this teacher
        $absensi = Absensi::where('user_id', $user->id)
            ->with(['mapel', 'kelas'])
            ->orderBy('tanggal', 'desc')
            ->paginate(10);
            
        return view('guru.absensi.index', compact('absensi'));
    }

    /**
     * Show the form for creating a new attendance
     */
    public function create()
    {
        $user = Auth::user();
        
        // Get the teacher's schedule to populate the dropdown
        $jadwal = Jadwal::where('guru_id', $user->id)
            ->with(['mapel', 'kelas'])
            ->get()
            ->groupBy('mapel_id');
            
        return view('guru.absensi.create', compact('jadwal'));
    }

    /**
     * Store a newly created attendance in storage
     */
    public function store(Request $request)
    {
        // Debug log the request data
        \Log::info('Presensi store request data:', $request->all());
        
        $validated = $request->validate([
            'mapel_id' => 'required|exists:mapels,id',
            'kelas_id' => 'required|exists:kelas,id',
            'pertemuan_ke' => 'required|integer|min:1',
            'materi' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'kelas_id.required' => 'Silakan pilih mata pelajaran terlebih dahulu',
            'mapel_id.required' => 'Mata pelajaran harus dipilih',
            'pertemuan_ke.required' => 'Pertemuan ke- harus diisi',
            'materi.required' => 'Materi pembelajaran harus diisi',
        ]);
        
        try {
            // Check if attendance for this meeting already exists
            $existing = Absensi::where([
                'mapel_id' => $validated['mapel_id'],
                'kelas_id' => $validated['kelas_id'],
                'pertemuan_ke' => $validated['pertemuan_ke']
            ])->exists();
            
            if ($existing) {
                return back()->with('error', 'Presensi untuk pertemuan ini sudah ada.');
            }
            
            // Create new attendance record
            $absensi = new Absensi([
                'user_id' => Auth::id(),
                'mapel_id' => $validated['mapel_id'],
                'kelas_id' => $validated['kelas_id'],
                'pertemuan_ke' => $validated['pertemuan_ke'],
                'materi' => $validated['materi'],
                'keterangan' => $validated['keterangan'] ?? null,
                'tanggal' => now(),
                'status' => 'aktif', // aktif, selesai, batal
            ]);
            
            $absensi->save();
            
            return redirect()->route('guru.absensi.index')
                ->with('success', 'Presensi berhasil dibuat. Siswa sekarang bisa melakukan presensi.');
                
        } catch (\Exception $e) {
            \Log::error('Error creating presensi: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menyimpan presensi: ' . $e->getMessage())
                        ->withInput();
        }
    }

    /**
     * Display the specified attendance with student attendance list
     */
    public function show(string $id)
    {
        $absensi = Absensi::with(['mapel', 'kelas', 'details.siswa'])
            ->findOrFail($id);
            
        // Get all students in the class
        $siswa = Siswa::where('kelas_id', $absensi->kelas_id)
            ->orderBy('nama')
            ->get();
            
        return view('guru.absensi.show', compact('absensi', 'siswa'));
    }
    
    /**
     * Close the attendance so students can no longer submit
     */
    public function close(string $id)
    {
        $absensi = Absensi::findOrFail($id);
        
        // Only the teacher who created can close it
        if ($absensi->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $absensi->update(['status' => 'selesai']);
        
        return back()->with('success', 'Presensi telah ditutup.');
    }
    
    /**
     * Show attendance summary for a class
     */
    public function rekap()
    {
        $user = Auth::user();
        
        // Get all classes taught by the teacher
        $kelas = Kelas::whereHas('jadwals', function($query) use ($user) {
                $query->where('guru_id', $user->id);
            })
            ->withCount(['siswa'])
            ->get();
            
        // Get all subjects taught by the teacher with their classes
        $mapels = [];
        foreach ($kelas as $class) {
            $mapels[$class->id] = Jadwal::where('guru_id', $user->id)
                ->where('kelas_id', $class->id)
                ->with('mapel')
                ->get()
                ->pluck('mapel')
                ->unique('id')
                ->values();
        }
        
        // Get attendance statistics
        $stats = [];
        foreach ($kelas as $class) {
            if (isset($mapels[$class->id])) {
                foreach ($mapels[$class->id] as $mapel) {
                    $stats[$class->id][$mapel->id] = [
                        'nama_mapel' => $mapel->nama_mapel,
                        'total_pertemuan' => Absensi::where('mapel_id', $mapel->id)
                            ->where('kelas_id', $class->id)
                            ->where('user_id', $user->id)
                            ->count(),
                        'hadir' => $this->getAttendanceCount($mapel->id, $class->id, 'hadir'),
                        'sakit' => $this->getAttendanceCount($mapel->id, $class->id, 'sakit'),
                        'izin' => $this->getAttendanceCount($mapel->id, $class->id, 'izin'),
                        'alpha' => $this->getAttendanceCount($mapel->id, $class->id, 'alpha'),
                    ];
                }
            }
        }
        
        return view('guru.absensi.rekap', compact('kelas', 'mapels', 'stats'));
    }
    
    /**
     * Helper method to get attendance count by status
     */
    private function getAttendanceCount($mapelId, $kelasId, $status)
    {
        return DB::table('absensi_details')
            ->join('absensis', 'absensi_details.absensi_id', '=', 'absensis.id')
            ->where('absensis.mapel_id', $mapelId)
            ->where('absensis.kelas_id', $kelasId)
            ->where('absensi_details.status', $status)
            ->count();
    }
}
