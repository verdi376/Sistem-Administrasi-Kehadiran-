<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\Mapel;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tahun_ajaran = $request->tahun_ajaran ?? date('Y');
        $semester = $request->semester ?? (date('m') > 6 ? 'Ganjil' : 'Genap');
        $kelas_id = $request->kelas_id;
        $mapel_id = $request->mapel_id;

        $query = Nilai::with(['siswa', 'mapel', 'kelas', 'guru'])
            ->where('tahun_ajaran', $tahun_ajaran)
            ->where('semester', $semester);

        if ($kelas_id) {
            $query->where('kelas_id', $kelas_id);
        }

        if ($mapel_id) {
            $query->where('mapel_id', $mapel_id);
        }

        $nilai = $query->paginate(20);
        $kelas = Kelas::all();
        $mapel = Mapel::all();

        return view('admin.nilai.index', compact('nilai', 'kelas', 'mapel', 'tahun_ajaran', 'semester'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = Kelas::all();
        $mapel = Mapel::all();
        $tahun_ajaran = date('Y');
        $semester = date('m') > 6 ? 'Ganjil' : 'Genap';
        
        return view('admin.nilai.create', compact('kelas', 'mapel', 'tahun_ajaran', 'semester'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'mapel_id' => 'required|exists:mapel,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_ajaran' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'semester' => 'required|in:Ganjil,Genap',
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
        ]);

        try {
            DB::beginTransaction();

            $nilai_akhir = ($request->nilai_tugas * 0.3) + ($request->nilai_uts * 0.3) + ($request->nilai_uas * 0.4);
            
            // Tentukan predikat berdasarkan nilai akhir
            $predikat = $this->getPredikat($nilai_akhir);

            Nilai::updateOrCreate(
                [
                    'siswa_id' => $request->siswa_id,
                    'mapel_id' => $request->mapel_id,
                    'tahun_ajaran' => $request->tahun_ajaran,
                    'semester' => $request->semester,
                ],
                [
                    'guru_id' => Auth::id(),
                    'kelas_id' => $request->kelas_id,
                    'nilai_tugas' => $request->nilai_tugas,
                    'nilai_uts' => $request->nilai_uts,
                    'nilai_uas' => $request->nilai_uas,
                    'nilai_akhir' => $nilai_akhir,
                    'predikat' => $predikat,
                    'deskripsi' => $this->getDeskripsi($predikat),
                ]
            );

            DB::commit();
            return redirect()->route('admin.nilai.index')
                ->with('success', 'Data nilai berhasil disimpan');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $nilai = Nilai::with(['siswa', 'mapel', 'kelas', 'guru'])->findOrFail($id);
        return view('admin.nilai.show', compact('nilai'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);
        $kelas = Kelas::all();
        $mapel = Mapel::all();
        
        return view('admin.nilai.edit', compact('nilai', 'kelas', 'mapel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nilai_tugas' => 'required|numeric|min:0|max:100',
            'nilai_uts' => 'required|numeric|min:0|max:100',
            'nilai_uas' => 'required|numeric|min:0|max:100',
        ]);

        try {
            DB::beginTransaction();

            $nilai = Nilai::findOrFail($id);
            $nilai_akhir = ($request->nilai_tugas * 0.3) + ($request->nilai_uts * 0.3) + ($request->nilai_uas * 0.4);
            $predikat = $this->getPredikat($nilai_akhir);

            $nilai->update([
                'nilai_tugas' => $request->nilai_tugas,
                'nilai_uts' => $request->nilai_uts,
                'nilai_uas' => $request->nilai_uas,
                'nilai_akhir' => $nilai_akhir,
                'predikat' => $predikat,
                'deskripsi' => $this->getDeskripsi($predikat),
            ]);

            DB::commit();
            return redirect()->route('admin.nilai.index')
                ->with('success', 'Data nilai berhasil diperbarui');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $nilai = Nilai::findOrFail($id);
            $nilai->delete();
            
            return response()->json(['success' => true, 'message' => 'Data nilai berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Get predikat berdasarkan nilai akhir
     */
    private function getPredikat($nilai)
    {
        if ($nilai >= 90) return 'A';
        if ($nilai >= 80) return 'B';
        if ($nilai >= 70) return 'C';
        if ($nilai >= 60) return 'D';
        return 'E';
    }
    
    /**
     * Get deskripsi berdasarkan predikat
     */
    private function getDeskripsi($predikat)
    {
        $deskripsi = [
            'A' => 'Sangat baik, menguasai seluruh kompetensi dengan sangat baik',
            'B' => 'Baik, menguasai seluruh kompetensi dengan baik',
            'C' => 'Cukup, menguasai sebagian besar kompetensi',
            'D' => 'Kurang, perlu peningkatan dalam menguasai kompetensi',
            'E' => 'Sangat kurang, perlu bimbingan lebih lanjut',
        ];
        
        return $deskripsi[$predikat] ?? '-';
    }
    
    /**
     * Get siswa by kelas for AJAX request
     */
    public function getSiswaByKelas(Request $request)
    {
        $kelasId = $request->query('kelas_id');
        
        if (!$kelasId) {
            return response()->json([]);
        }
        
        $siswa = User::where('kelas_id', $kelasId)
            ->where('role', 'siswa')
            ->select('id', 'name', 'nisn', 'kelas_id')
            ->orderBy('name')
            ->get();
            
        return response()->json($siswa);
    }
}
