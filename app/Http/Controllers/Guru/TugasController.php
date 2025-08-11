<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\Mapel;
use App\Models\Kelas;
use App\Models\PengumpulanTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    public function __construct()
    {
        \Log::info('TugasController instantiated');
        $this->middleware('auth');
        $this->middleware('role:guru');
        
        // Log the authenticated user
        if (auth()->check()) {
            \Log::info('Authenticated user', [
                'id' => auth()->id(),
                'name' => auth()->user()->name,
                'role' => auth()->user()->role
            ]);
        } else {
            \Log::warning('No authenticated user in TugasController');
        }
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get all tasks created by the teacher
        $tugas = Tugas::with(['mapel', 'kelas'])
            ->where('guru_id', $user->id)
            ->orderBy('tenggat', 'desc')
            ->paginate(10);
            
        return view('guru.tugas.index', compact('tugas'));
    }

    /**
     * Display a listing of task submissions.
     */
    public function pengumpulan()
    {
        \Log::info('TugasController@pengumpulan method called');
        $user = Auth::user();
        \Log::info('User ID: ' . $user->id . ', Role: ' . $user->role);
        
        try {
            // Get all subjects and classes taught by the teacher for filters
            $mapels = $user->mapel()->with('kelas')->get();
            \Log::info('Mapels count: ' . $mapels->count());
            
            $kelas = Kelas::whereHas('jadwals', function($query) use ($user) {
                $query->where('guru_id', $user->id);
            })->get();
            \Log::info('Kelas count: ' . $kelas->count());
            
            // Get all task submissions for the teacher's tasks
            $pengumpulan = PengumpulanTugas::with(['tugas', 'siswa', 'tugas.mapel', 'tugas.kelas'])
                ->whereHas('tugas', function($query) use ($user) {
                    $query->where('guru_id', $user->id);
                })
                ->when(request('status') == 'dikumpulkan', function($query) {
                    $query->where('status', 'dikumpulkan');
                })
                ->when(request('status') == 'dinilai', function($query) {
                    $query->where('status', 'dinilai');
                })
                ->when(request('status') == 'terlambat', function($query) {
                    $query->where('created_at', '>', \DB::raw('(SELECT tenggat FROM tugas WHERE tugas.id = pengumpulan_tugas.tugas_id)'));
                })
                ->when(request('mapel_id'), function($query, $mapelId) {
                    $query->whereHas('tugas', function($q) use ($mapelId) {
                        $q->where('mapel_id', $mapelId);
                    });
                })
                ->when(request('kelas_id'), function($query, $kelasId) {
                    $query->whereHas('tugas', function($q) use ($kelasId) {
                        $q->where('kelas_id', $kelasId);
                    });
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10)
                ->withQueryString();
                
            \Log::info('Pengumpulan count: ' . $pengumpulan->count());
            
            return view('guru.tugas.pengumpulan', compact('pengumpulan', 'mapels', 'kelas'));
            
        } catch (\Exception $e) {
            \Log::error('Error in pengumpulan method: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat halaman pengumpulan tugas.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        
        // Get all subjects taught by the teacher
        $mapels = $user->mapel()->with('kelas')->get();
        
        // Get all classes taught by the teacher
        $kelas = Kelas::whereHas('jadwals', function($query) use ($user) {
                $query->where('guru_id', $user->id);
            })
            ->get();
            
        return view('guru.tugas.create', compact('mapels', 'kelas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'mapel_id' => 'required|exists:mapels,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tenggat' => 'required|date',
            'file_tugas' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar|max:10240',
        ]);
        
        // Handle file upload if exists
        $filePath = null;
        if ($request->hasFile('file_tugas')) {
            $filePath = $request->file('file_tugas')->store('tugas', 'public');
        }
        
        // Create new task
        $tugas = new Tugas([
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'mapel_id' => $validated['mapel_id'],
            'kelas_id' => $validated['kelas_id'],
            'guru_id' => Auth::id(),
            'tenggat' => $validated['tenggat'],
            'file_path' => $filePath,
        ]);
        
        $tugas->save();
        
        return redirect()->route('guru.tugas.index')
            ->with('success', 'Tugas berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tugas = Tugas::with(['mapel', 'kelas', 'pengumpulan.siswa'])
            ->where('id', $id)
            ->where('guru_id', Auth::id())
            ->firstOrFail();
            
        return view('guru.tugas.show', compact('tugas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tugas = Tugas::where('id', $id)
            ->where('guru_id', Auth::id())
            ->firstOrFail();
            
        $user = Auth::user();
        $mapels = $user->mapel()->with('kelas')->get();
        $kelas = Kelas::whereHas('jadwals', function($query) use ($user) {
                $query->where('guru_id', $user->id);
            })
            ->get();
            
        return view('guru.tugas.edit', compact('tugas', 'mapels', 'kelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tugas = Tugas::where('id', $id)
            ->where('guru_id', Auth::id())
            ->firstOrFail();
            
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'mapel_id' => 'required|exists:mapels,id',
            'kelas_id' => 'required|exists:kelas,id',
            'tenggat' => 'required|date',
            'file_tugas' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar|max:10240',
        ]);
        
        // Handle file upload if exists
        if ($request->hasFile('file_tugas')) {
            // Delete old file if exists
            if ($tugas->file_path) {
                \Storage::disk('public')->delete($tugas->file_path);
            }
            $filePath = $request->file('file_tugas')->store('tugas', 'public');
            $tugas->file_path = $filePath;
        }
        
        // Update task
        $tugas->judul = $validated['judul'];
        $tugas->deskripsi = $validated['deskripsi'];
        $tugas->mapel_id = $validated['mapel_id'];
        $tugas->kelas_id = $validated['kelas_id'];
        $tugas->tenggat = $validated['tenggat'];
        
        $tugas->save();
        
        return redirect()->route('guru.tugas.show', $tugas->id)
            ->with('success', 'Tugas berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tugas = Tugas::where('id', $id)
            ->where('guru_id', Auth::id())
            ->firstOrFail();
            
        // Delete associated file if exists
        if ($tugas->file_path) {
            \Storage::disk('public')->delete($tugas->file_path);
        }
        
        $tugas->delete();
        
        return redirect()->route('guru.tugas.index')
            ->with('success', 'Tugas berhasil dihapus');
    }

    /**
     * Menampilkan halaman penilaian tugas
     */
    public function penilaian()
    {
        $user = Auth::user();
        
        // Ambil semua mapel yang diajar oleh guru
        $mapels = $user->mapel()->with('kelas')->get();
        
        // Ambil daftar tugas yang sudah dikumpulkan dan perlu dinilai
        $tugasDinilai = PengumpulanTugas::with(['tugas', 'siswa', 'tugas.mapel', 'tugas.kelas'])
            ->whereHas('tugas', function($query) use ($user) {
                $query->where('guru_id', $user->id);
            })
            ->where('status', 'dikumpulkan')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        // Hitung statistik penilaian
        $totalTugas = $user->tugas()->count();
        $totalDinilai = PengumpulanTugas::whereHas('tugas', function($query) use ($user) {
                $query->where('guru_id', $user->id);
            })
            ->where('status', 'dinilai')
            ->count();
            
        $belumDinilai = PengumpulanTugas::whereHas('tugas', function($query) use ($user) {
                $query->where('guru_id', $user->id);
            })
            ->where('status', 'dikumpulkan')
            ->count();
        
        return view('guru.tugas.penilaian', compact('tugasDinilai', 'mapels', 'totalTugas', 'totalDinilai', 'belumDinilai'));
    }

    /**
     * Show the form for grading a task submission
     */
    public function penilaianTugas($id)
    {
        $pengumpulan = PengumpulanTugas::with(['tugas', 'siswa', 'tugas.mapel', 'tugas.kelas'])
            ->whereHas('tugas', function($query) {
                $query->where('guru_id', Auth::id());
            })
            ->findOrFail($id);
            
        return view('guru.tugas.penilaian', compact('pengumpulan'));
    }
    
    /**
     * Update the specified task submission with grade and feedback
     */
    public function updatePenilaian(Request $request, $id)
    {
        $validated = $request->validate([
            'nilai' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string',
        ]);
        
        $pengumpulan = PengumpulanTugas::with('tugas')
            ->whereHas('tugas', function($query) {
                $query->where('guru_id', Auth::id());
            })
            ->findOrFail($id);
            
        $pengumpulan->update([
            'nilai' => $validated['nilai'],
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'dinilai',
            'tgl_penilaian' => now(),
        ]);
        
        return redirect()->route('guru.tugas.show', $pengumpulan->tugas_id)
            ->with('success', 'Nilai berhasil disimpan');
    }
    
    /**
     * Show the list of tasks that need grading
     */
    public function daftarPenilaian()
    {
        $user = Auth::user();
        
        // Get all subjects taught by the teacher
        $mapels = $user->mapel()->with('kelas')->get();
        
        // Get all classes taught by the teacher
        $kelas = Kelas::whereHas('jadwals', function($query) use ($user) {
                $query->where('guru_id', $user->id);
            })
            ->get();
        
        // Get task submissions that need grading
        $query = PengumpulanTugas::with(['tugas', 'siswa', 'tugas.mapel', 'tugas.kelas'])
            ->whereHas('tugas', function($query) use ($user) {
                $query->where('guru_id', $user->id);
            });
            
        // Apply filters
        if (request('status') == 'dikumpulkan') {
            $query->where('status', 'dikumpulkan');
        } elseif (request('status') == 'dinilai') {
            $query->where('status', 'dinilai');
        } elseif (request('status') == 'terlambat') {
            $query->where('created_at', '>', DB::raw('(SELECT tenggat FROM tugas WHERE tugas.id = pengumpulan_tugas.tugas_id)'));
        }
        
        if (request('mapel_id')) {
            $query->whereHas('tugas', function($q) {
                $q->where('mapel_id', request('mapel_id'));
            });
        }
        
        if (request('kelas_id')) {
            $query->whereHas('tugas', function($q) {
                $q->where('kelas_id', request('kelas_id'));
            });
        }
        
        $pengumpulan = $query->orderBy('created_at', 'desc')
            ->paginate(15)
            ->withQueryString();
            
        // Get statistics
        $totalTugas = $user->tugas()->count();
        $totalDinilai = PengumpulanTugas::whereHas('tugas', function($query) use ($user) {
                $query->where('guru_id', $user->id);
            })
            ->where('status', 'dinilai')
            ->count();
            
        $belumDinilai = PengumpulanTugas::whereHas('tugas', function($query) use ($user) {
                $query->where('guru_id', $user->id);
            })
            ->where('status', 'dikumpulkan')
            ->count();
            
        return view('guru.tugas.daftar-penilaian', compact(
            'mapels', 'kelas', 'pengumpulan', 'totalTugas', 'totalDinilai', 'belumDinilai'
        ));
    }
}
