<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Absensi;
use App\Models\Mapel;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guruId = Auth::id();
        
        // Ambil daftar presensi yang sudah dibuat oleh guru ini
        $absensi = Absensi::where('guru_id', $guruId)
            ->with(['mapel', 'kelas'])
            ->latest()
            ->paginate(10);
            
        return view('guru.absensi.index', compact('absensi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $guruId = Auth::id();
        
        // Ambil daftar jadwal mengajar guru
        $jadwal = Jadwal::whereHas('guru', function($q) use ($guruId) {
                $q->where('guru_id', $guruId);
            })
            ->with(['mapel', 'kelas'])
            ->get()
            ->groupBy('mapel_id');
            
        return view('guru.absensi.create', compact('jadwal'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mapel_id' => 'required|exists:mapels,id',
            'kelas_id' => 'required|exists:kelas,id',
            'pertemuan_ke' => 'required|integer|min:1',
            'materi' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);
        
        // Tambahkan guru_id dari user yang login
        $validated['guru_id'] = Auth::id();
        
        // Buat presensi baru
        $absensi = Absensi::create($validated);
        
        return redirect()
            ->route('guru.absensi.show', $absensi->id)
            ->with('success', 'Presensi berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $absensi = Absensi::with(['mapel', 'kelas', 'detail'])
            ->where('guru_id', Auth::id())
            ->findOrFail($id);
            
        return view('guru.absensi.show', compact('absensi'));
    }
}
