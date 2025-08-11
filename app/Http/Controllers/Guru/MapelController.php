<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MapelController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Redirect back to the index page with an error message
        return redirect()->route('guru.mapel.index')
            ->with('error', 'Fitur ini tidak tersedia. Silakan hubungi administrator untuk menambahkan mata pelajaran baru.');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Ambil semua mapel yang diajar oleh guru
        $mapels = $user->mapel()
            ->with(['kelas', 'guru'])
            ->orderBy('nama_mapel')
            ->paginate(10);
            
        // Hitung statistik
        $totalMapel = $user->mapel()->count();
        
        // Hitung jumlah kelas unik yang diajar oleh guru melalui jadwal
        $totalKelas = $user->jadwals()
            ->distinct('kelas_id')
            ->count('kelas_id');
        
        return view('guru.mapel.index', compact('mapels', 'totalMapel', 'totalKelas'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = Auth::user();
        
        // Ambil detail mapel yang diajar oleh guru
        $mapel = $user->mapel()
            ->with(['kelas', 'guru', 'tugas', 'absensi'])
            ->findOrFail($id);
            
        // Ambil daftar tugas untuk mapel ini
        $tugas = $mapel->tugas()
            ->orderBy('created_at', 'desc')
            ->paginate(5, ['*'], 'tugas_page');
            
        // Ambil daftar presensi untuk mapel ini
        $absensi = $mapel->absensi()
            ->orderBy('tanggal', 'desc')
            ->paginate(5, ['*'], 'absensi_page');
            
        return view('guru.mapel.show', compact('mapel', 'tugas', 'absensi'));
    }
}
